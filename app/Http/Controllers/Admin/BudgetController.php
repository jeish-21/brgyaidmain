<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\BudgetProgramCap;
use App\Models\BudgetSafeguardRequest;
use App\Models\BudgetTransaction;
use App\Models\Scholarship;
use App\Notifications\StudentPortalNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'program' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['committed', 'recorded'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $latestFiscalYear = BudgetTransaction::max('fiscal_year');
        $fiscalYear = (int) ($filters['fiscal_year'] ?? $latestFiscalYear ?? now()->year);
        $program = $filters['program'] ?? null;

        $query = BudgetTransaction::with(['application', 'creator'])
            ->where('fiscal_year', $fiscalYear)
            ->when($program, fn ($builder, string $value) => $builder->where('program', $value))
            ->when($filters['search'] ?? null, function ($builder, string $search): void {
                $builder->where(function ($builder) use ($search): void {
                    $pattern = '%'.$search.'%';
                    $builder->where('reference', 'like', $pattern)
                        ->orWhere('beneficiary', 'like', $pattern)
                        ->orWhere('program', 'like', $pattern)
                        ->orWhere('description', 'like', $pattern);
                });
            })
            ->when($filters['status'] ?? null, fn ($builder, string $status) => $builder->where('status', $status))
            ->when($filters['date_from'] ?? null, fn ($builder, string $date) => $builder->whereDate('transaction_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($builder, string $date) => $builder->whereDate('transaction_date', '<=', $date));

        $transactions = (clone $query)
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $ledger = BudgetTransaction::where('fiscal_year', $fiscalYear)
            ->when($program, fn ($builder, string $value) => $builder->where('program', $value))
            ->get()
            ->groupBy('program');
        $programSummaries = $ledger->map(function (Collection $entries, string $name) use ($fiscalYear): array {
            $allotted = (float) $entries->where('type', 'allotment')->sum('amount');
            $disbursements = $entries->where('type', 'disbursement');
            $committed = (float) $disbursements->where('status', 'committed')->sum('amount');
            $disbursed = (float) $disbursements->reject(fn (BudgetTransaction $entry): bool => $entry->status === 'committed')->sum('amount');
            $obligated = $committed + $disbursed;
            $cap = BudgetProgramCap::where('program', $name)
                ->where('fiscal_year', $fiscalYear)
                ->first();
            $balance = $allotted - $obligated;
            $available = $cap
                ? min($balance, (float) $cap->cap_amount - $obligated)
                : $balance;

            return [
                'program' => $name,
                'allotted' => $allotted,
                'committed' => $committed,
                'disbursed' => $disbursed,
                'balance' => $balance,
                'cap' => $cap,
                'available' => $available,
                'utilization' => $allotted > 0 ? ($obligated / $allotted) * 100 : 0,
            ];
        })->sortBy('program')->values();

        $allotted = (float) $ledger->flatten(1)->where('type', 'allotment')->sum('amount');
        $disbursements = $ledger->flatten(1)->where('type', 'disbursement');
        $committed = (float) $disbursements->where('status', 'committed')->sum('amount');
        $disbursed = (float) $disbursements->reject(fn (BudgetTransaction $entry): bool => $entry->status === 'committed')->sum('amount');
        $balance = $allotted - $committed - $disbursed;
        $availableBalance = (float) $programSummaries->sum('available');
        $upcomingReleases = BudgetTransaction::with('application')
            ->where('type', 'disbursement')
            ->where('status', 'committed')
            ->where('fiscal_year', $fiscalYear)
            ->when($program, fn ($builder, string $value) => $builder->where('program', $value))
            ->orderBy('transaction_date')
            ->limit(5)
            ->get();
        $incompleteDocuments = Application::where('status', 'Incomplete Docs')
            ->when($program, function ($builder, string $selectedProgram): void {
                $builder->whereHas('scholarship', function ($scholarshipQuery) use ($selectedProgram): void {
                    $scholarshipQuery->where('name', $selectedProgram)
                        ->orWhere('scholarship_type', $selectedProgram);
                });
            })
            ->count();

        $years = BudgetTransaction::query()
            ->select('fiscal_year')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year')
            ->map(fn ($year): int => (int) $year)
            ->push((int) now()->year)
            ->unique()
            ->sortDesc()
            ->values();
        $programOptions = BudgetTransaction::query()->distinct()->orderBy('program')->pluck('program')
            ->merge(Scholarship::query()->where('status', 'active')->orderBy('name')->pluck('name'))
            ->unique()
            ->sort()
            ->values();

        return view('admin.budget.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'fiscalYear' => $fiscalYear,
            'years' => $years,
            'programOptions' => $programOptions,
            'programSummaries' => $programSummaries,
            'allotted' => $allotted,
            'committed' => $committed,
            'disbursed' => $disbursed,
            'balance' => $balance,
            'availableBalance' => $availableBalance,
            'utilization' => $allotted > 0 ? (($committed + $disbursed) / $allotted) * 100 : 0,
            'upcomingReleases' => $upcomingReleases,
            'incompleteDocuments' => $incompleteDocuments,
        ]);
    }

    public function createAllotment(Request $request): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $fiscalYear = (int) ($filters['fiscal_year'] ?? BudgetTransaction::max('fiscal_year') ?? now()->year);

        return view('admin.budget.allotment.create', [
            'programOptions' => $this->programOptions(),
            'fiscalYear' => $fiscalYear,
            'programSummaries' => $this->summariesForYear($fiscalYear),
        ]);
    }

    public function createMilestone(Request $request): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'program' => ['nullable', 'string', 'max:100'],
        ]);
        $fiscalYear = (int) ($filters['fiscal_year'] ?? BudgetTransaction::max('fiscal_year') ?? now()->year);
        $programs = BudgetTransaction::where('type', 'allotment')
            ->where('fiscal_year', $fiscalYear)
            ->distinct()
            ->orderBy('program')
            ->pluck('program');
        $program = $filters['program'] ?? null;
        $eligibleApplications = collect();
        $blockedApplications = 0;

        if ($program) {
            $releasedApplicationIds = BudgetTransaction::where('type', 'disbursement')
                ->where('fiscal_year', $fiscalYear)
                ->whereNotNull('application_id')
                ->pluck('application_id');
            $eligibleApplications = Application::with('scholarship')
                ->where('status', 'Approved')
                ->whereNotIn('id', $releasedApplicationIds)
                ->whereHas('scholarship', function ($query) use ($program): void {
                    $query->where('name', $program)->orWhere('scholarship_type', $program);
                })
                ->orderBy('full_name')
                ->get()
                ->filter(fn (Application $application): bool => (float) ($application->scholarship?->amount ?? 0) > 0)
                ->values();
            $blockedApplications = Application::where('status', 'Incomplete Docs')
                ->whereHas('scholarship', function ($query) use ($program): void {
                    $query->where('name', $program)->orWhere('scholarship_type', $program);
                })
                ->count();
        }

        return view('admin.budget.milestone.create', [
            'programs' => $programs,
            'program' => $program,
            'fiscalYear' => $fiscalYear,
            'eligibleApplications' => $eligibleApplications,
            'blockedApplications' => $blockedApplications,
        ]);
    }

    public function createDisbursement(): View
    {
        return $this->form('disbursement');
    }

    public function edit(BudgetTransaction $budgetTransaction): View
    {
        return $this->form($budgetTransaction->type, $budgetTransaction);
    }

    public function show(BudgetTransaction $budgetTransaction): View
    {
        $budgetTransaction->load(['application.scholarship', 'creator']);

        return view('admin.budget.show', [
            'transaction' => $budgetTransaction,
            'auditLogs' => AuditLog::where('module', 'budget')
                ->where('description', 'like', '%'.$budgetTransaction->reference.'%')
                ->latest()
                ->get(),
        ]);
    }

    public function voucher(BudgetTransaction $budgetTransaction): View
    {
        abort_unless($budgetTransaction->type === 'disbursement', 404);

        return view('admin.budget.voucher', [
            'transaction' => $budgetTransaction->load(['application.scholarship', 'creator']),
        ]);
    }

    public function downloadSupportingDocument(BudgetTransaction $budgetTransaction)
    {
        abort_unless($budgetTransaction->supporting_document_path, 404);
        abort_unless(Storage::disk('local')->exists($budgetTransaction->supporting_document_path), 404);

        return Storage::disk('local')->download(
            $budgetTransaction->supporting_document_path,
            'supporting-document-'.$budgetTransaction->reference.'-'.basename($budgetTransaction->supporting_document_path)
        );
    }

    public function flagForAudit(Request $request, BudgetTransaction $budgetTransaction): RedirectResponse
    {
        $data = $request->validate([
            'audit_flag_note' => ['required', 'string', 'max:2000'],
        ]);

        $budgetTransaction->update([
            'audit_flagged_at' => now(),
            'audit_flag_note' => $data['audit_flag_note'],
        ]);
        AuditLog::record(
            'flagged_for_audit',
            'budget',
            'Budget transaction '.$budgetTransaction->reference.' flagged for re-audit: '.Str::limit($data['audit_flag_note'], 150)
        );

        return redirect()->route('admin.budget.show', $budgetTransaction)->with('success', 'Transaction flagged for re-audit.');
    }

    public function completeRelease(Request $request, BudgetTransaction $budgetTransaction): RedirectResponse
    {
        abort_unless($budgetTransaction->type === 'disbursement', 404);
        $request->validate(['payment_confirmed' => ['accepted']]);

        DB::transaction(function () use ($budgetTransaction): void {
            if ($budgetTransaction->application_id) {
                $application = Application::whereKey($budgetTransaction->application_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                if ($application->status !== 'Approved') {
                    throw ValidationException::withMessages([
                        'status' => 'The linked application must still be approved before the release can be completed.',
                    ]);
                }
            }

            $transaction = BudgetTransaction::whereKey($budgetTransaction->id)
                ->lockForUpdate()
                ->firstOrFail();
            if ($transaction->status !== 'committed') {
                throw ValidationException::withMessages([
                    'status' => 'Only committed releases can be marked as completed.',
                ]);
            }
            if ($transaction->transaction_date->isFuture()) {
                throw ValidationException::withMessages([
                    'status' => 'A future-dated release cannot be completed before its scheduled date.',
                ]);
            }

            $transaction->update(['status' => 'recorded']);
            AuditLog::record(
                'release_completed',
                'budget',
                'Budget transaction '.$transaction->reference.' marked as disbursed after admin confirmation.'
            );
        });

        return redirect()->route('admin.budget.show', $budgetTransaction)->with('success', 'Release marked as disbursed.');
    }

    public function storeAllotment(Request $request): RedirectResponse
    {
        return $this->store($request, 'allotment');
    }

    public function storeMilestone(Request $request): RedirectResponse
    {
        return $this->store($request, 'disbursement');
    }

    public function releaseMilestones(Request $request): RedirectResponse
    {
        $programs = BudgetTransaction::where('type', 'allotment')
            ->where('fiscal_year', $request->input('fiscal_year'))
            ->distinct()
            ->pluck('program')
            ->all();
        $data = $request->validate([
            'program' => ['required', 'string', Rule::in($programs)],
            'fiscal_year' => ['required', 'integer', 'between:2000,2100'],
            'release_date' => ['required', 'date', 'after_or_equal:today'],
            'application_ids' => ['required', 'array', 'min:1'],
            'application_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('applications', 'id')->where('barangay_id', $request->user()->barangay_id),
            ],
            'authorization_confirmed' => ['accepted'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $releasedCount = DB::transaction(function () use ($data, $request): int {
            $applications = Application::query()
                ->whereIn('id', $data['application_ids'])
                ->where('status', 'Approved')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($applications->count() !== count($data['application_ids'])) {
                throw ValidationException::withMessages([
                    'application_ids' => 'Only approved applications in your barangay can be released.',
                ]);
            }

            $scholarships = Scholarship::whereIn('id', $applications->pluck('scholarship_id')->filter())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            foreach ($applications as $application) {
                $scholarship = $scholarships->get($application->scholarship_id);
                $application->setRelation('scholarship', $scholarship);
                $matchesProgram = $scholarship
                    && ($scholarship->name === $data['program'] || $scholarship->scholarship_type === $data['program']);

                if (! $matchesProgram || (float) $scholarship->amount <= 0) {
                    throw ValidationException::withMessages([
                        'application_ids' => 'Each selected applicant must have a linked scholarship with a valid amount for this program.',
                    ]);
                }
            }

            $alreadyReleased = BudgetTransaction::where('type', 'disbursement')
                ->where('fiscal_year', $data['fiscal_year'])
                ->whereIn('application_id', $applications->pluck('id'))
                ->exists();
            if ($alreadyReleased) {
                throw ValidationException::withMessages([
                    'application_ids' => 'One or more selected applicants already have a release in this fiscal year.',
                ]);
            }

            $ledger = BudgetTransaction::where('program', $data['program'])
                ->where('fiscal_year', $data['fiscal_year'])
                ->lockForUpdate()
                ->get();
            $total = round((float) $applications->sum(fn (Application $application): float => (float) $application->scholarship->amount), 2);
            if ($this->exceedsAvailable(
                $total,
                $this->availableForDisbursement($data['program'], $data['fiscal_year'], $ledger)
            )) {
                throw ValidationException::withMessages([
                    'application_ids' => 'The selected scholarship amounts exceed the available allotment for this program and fiscal year.',
                ]);
            }

            foreach ($applications as $application) {
                $transaction = BudgetTransaction::create([
                    'reference' => 'BT-'.now()->format('Y').'-'.Str::upper(Str::random(8)),
                    'type' => 'disbursement',
                    'program' => $data['program'],
                    'amount' => $application->scholarship->amount,
                    'fiscal_year' => $data['fiscal_year'],
                    'transaction_date' => $data['release_date'],
                    'beneficiary' => $application->full_name,
                    'application_id' => $application->id,
                    'description' => $data['description'] ?? 'Scholarship disbursement based on the linked scholarship amount.',
                    'status' => 'committed',
                    'created_by' => $request->user()->id,
                ]);

                AuditLog::record(
                    'disbursement_recorded',
                    'budget',
                    'Budget transaction '.$transaction->reference.' committed for approved application #'.$application->id.'; payment has not been confirmed.'
                );
            }

            return $applications->count();
        });

        return redirect()->route('admin.budget.index', [
            'fiscal_year' => $data['fiscal_year'],
            'program' => $data['program'],
        ])->with('success', $releasedCount.' applicant release(s) committed and funds reserved. After actual payment, open each committed ledger entry and click “Mark as disbursed.”');
    }

    public function export(Request $request)
    {
        $fields = [
            'reference' => 'Reference',
            'transaction_date' => 'Date',
            'type' => 'Type',
            'program' => 'Program',
            'beneficiary' => 'Beneficiary',
            'amount' => 'Amount',
            'fiscal_year' => 'Fiscal year',
            'status' => 'Status',
            'description' => 'Description',
        ];
        $filters = $request->validate([
            'format' => ['required', Rule::in(['csv', 'excel', 'pdf'])],
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'program' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:150'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'columns' => ['required', 'array', 'min:1'],
            'columns.*' => ['required', Rule::in(array_keys($fields))],
        ]);
        $transactions = $this->filteredTransactions($filters)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        $selectedFields = array_intersect_key($fields, array_flip($filters['columns']));

        if ($filters['format'] === 'pdf') {
            return view('admin.budget.print', [
                'transactions' => $transactions,
                'fields' => $selectedFields,
                'title' => 'Budget Ledger Export',
                'filters' => $filters,
                'summary' => $this->summarize($transactions),
            ]);
        }

        $rows = $transactions->map(function (BudgetTransaction $transaction) use ($selectedFields): array {
            $values = [];
            foreach (array_keys($selectedFields) as $field) {
                $values[] = $field === 'transaction_date'
                    ? $transaction->transaction_date?->format('Y-m-d')
                    : ($field === 'amount' ? number_format((float) $transaction->amount, 2, '.', '') : ($transaction->{$field} ?? ''));
            }

            return $values;
        });
        $filename = 'budget-ledger-'.($filters['fiscal_year'] ?? 'all-years').'-'.now()->format('Ymd-His');

        if ($filters['format'] === 'csv') {
            return new StreamedResponse(function () use ($selectedFields, $rows): void {
                $output = fopen('php://output', 'w');
                fputcsv($output, array_values($selectedFields));
                foreach ($rows as $row) {
                    fputcsv($output, array_map(fn ($value): string => $this->csvSafeValue($value), $row));
                }
                fclose($output);
            }, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'.csv"',
            ]);
        }

        $xmlRows = collect([array_values($selectedFields)])->merge($rows);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<?mso-application progid="Excel.Sheet"?>'
            .'<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            .'<Worksheet ss:Name="Budget Ledger"><Table>';
        foreach ($xmlRows as $row) {
            $xml .= '<Row>';
            foreach ($row as $value) {
                $xml .= '<Cell><Data ss:Type="String">'.htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</Data></Cell>';
            }
            $xml .= '</Row>';
        }
        $xml .= '</Table></Worksheet></Workbook>';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'.xml"',
        ]);
    }

    public function postAuditReport(Request $request): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'program' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:150'],
            'include_program_metrics' => ['nullable', 'boolean'],
            'include_compliance' => ['nullable', 'boolean'],
        ]);
        $transactions = $this->filteredTransactions($filters)
            ->with(['application', 'creator'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        return view('admin.budget.report', [
            'transactions' => $transactions,
            'filters' => $filters,
            'summary' => $this->summarize($transactions),
            'programSummaries' => $this->summarizeByProgram($transactions),
            'includeProgramMetrics' => (bool) ($filters['include_program_metrics'] ?? false),
            'includeCompliance' => (bool) ($filters['include_compliance'] ?? false),
            'incompleteDocuments' => Application::where('status', 'Incomplete Docs')->count(),
            'approvedApplications' => Application::where('status', 'Approved')->count(),
        ]);
    }

    public function update(Request $request, BudgetTransaction $budgetTransaction): RedirectResponse
    {
        $data = $this->validated($request);
        if ($budgetTransaction->type === 'disbursement'
            && (int) ($data['application_id'] ?? 0) !== (int) ($budgetTransaction->application_id ?? 0)) {
            throw ValidationException::withMessages([
                'application_id' => 'The linked applicant cannot be changed after a disbursement has been recorded.',
            ]);
        }
        if ($budgetTransaction->schedule_locked_at
            && Carbon::parse($data['transaction_date'])->toDateString() !== $budgetTransaction->transaction_date->toDateString()) {
            throw ValidationException::withMessages([
                'transaction_date' => 'This release schedule is locked and cannot be changed.',
            ]);
        }
        $supportingDocument = $data['supporting_document'] ?? null;
        unset($data['supporting_document']);
        $oldDocumentPath = $budgetTransaction->supporting_document_path;
        $newDocumentPath = null;
        if ($supportingDocument) {
            $newDocumentPath = $this->storeSupportingDocument($supportingDocument);
            $data['supporting_document_path'] = $newDocumentPath;
        }
        try {
            DB::transaction(function () use ($data, $budgetTransaction): void {
                if ($budgetTransaction->type === 'disbursement' && ! empty($data['application_id'])) {
                    $application = Application::whereKey($data['application_id'])
                        ->lockForUpdate()
                        ->firstOrFail();
                    if ($application->status !== 'Approved') {
                        throw ValidationException::withMessages([
                            'application_id' => 'Only approved applications can be linked to a disbursement.',
                        ]);
                    }
                }
                $locked = BudgetTransaction::where('program', $data['program'])
                    ->where('fiscal_year', $data['fiscal_year'])
                    ->lockForUpdate()
                    ->get();

                if ($budgetTransaction->type === 'disbursement') {
                    $available = $this->availableForDisbursement(
                        $data['program'],
                        $data['fiscal_year'],
                        $locked,
                        $budgetTransaction->id
                    );
                    if ($this->exceedsAvailable($data['amount'], $available)) {
                        throw ValidationException::withMessages([
                            'amount' => 'This disbursement exceeds the available allotment for this program and fiscal year.',
                        ]);
                    }
                    if (! empty($data['application_id']) && BudgetTransaction::where('type', 'disbursement')
                        ->where('fiscal_year', $data['fiscal_year'])
                        ->where('application_id', $data['application_id'])
                        ->whereKeyNot($budgetTransaction->id)
                        ->exists()) {
                        throw ValidationException::withMessages([
                            'application_id' => 'This applicant already has a disbursement in this fiscal year.',
                        ]);
                    }
                } elseif ($budgetTransaction->type === 'allotment') {
                    if ($budgetTransaction->program !== $data['program']
                        || (int) $budgetTransaction->fiscal_year !== (int) $data['fiscal_year']) {
                        $oldLedger = BudgetTransaction::where('program', $budgetTransaction->program)
                            ->where('fiscal_year', $budgetTransaction->fiscal_year)
                            ->lockForUpdate()
                            ->get();

                        if (round($this->availableFrom($oldLedger, $budgetTransaction->id), 2) < 0) {
                            throw ValidationException::withMessages([
                                'program' => 'This allotment cannot be moved because its funds have already been disbursed.',
                            ]);
                        }
                    }

                    $availableWithoutCurrent = $this->availableFrom($locked, $budgetTransaction->id);
                    if (round($availableWithoutCurrent + (float) $data['amount'], 2) < 0) {
                        throw ValidationException::withMessages([
                            'amount' => 'This change would make the program budget negative.',
                        ]);
                    }
                }

                $budgetTransaction->update($data);
                AuditLog::record(
                    'transaction_updated',
                    'budget',
                    'Budget transaction '.$budgetTransaction->reference.' updated.'
                );
            });
        } catch (Throwable $exception) {
            if ($newDocumentPath) {
                try {
                    $this->cleanupFailedSupportingDocument($newDocumentPath);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            throw $exception;
        }
        if ($supportingDocument && $oldDocumentPath) {
            Storage::disk('local')->delete($oldDocumentPath);
        }

        return redirect()->route('admin.budget.index')->with('success', 'Budget transaction updated.');
    }

    public function destroy(BudgetTransaction $budgetTransaction): RedirectResponse
    {
        if ($budgetTransaction->schedule_locked_at) {
            throw ValidationException::withMessages([
                'transaction' => 'A locked release schedule cannot be deleted.',
            ]);
        }

        DB::transaction(function () use ($budgetTransaction): void {
            $locked = BudgetTransaction::where('program', $budgetTransaction->program)
                ->where('fiscal_year', $budgetTransaction->fiscal_year)
                ->lockForUpdate()
                ->get();

            if ($budgetTransaction->type === 'allotment'
                && $this->availableFrom($locked, $budgetTransaction->id) < 0) {
                throw ValidationException::withMessages([
                    'budget' => 'This allotment cannot be removed because funds from it have already been disbursed.',
                ]);
            }

            AuditLog::record(
                'transaction_deleted',
                'budget',
                'Budget transaction '.$budgetTransaction->reference.' deleted.'
            );
            $budgetTransaction->delete();
        });
        if ($budgetTransaction->supporting_document_path) {
            Storage::disk('local')->delete($budgetTransaction->supporting_document_path);
        }

        return redirect()->route('admin.budget.index')->with('success', 'Budget transaction deleted.');
    }

    public function block(Request $request): View
    {
        $filters = $request->validate([
            'program' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $applications = Application::with(['scholarship', 'user'])
            ->where('status', 'Incomplete Docs')
            ->when($filters['program'] ?? null, function ($query, string $program): void {
                $query->whereHas('scholarship', function ($scholarshipQuery) use ($program): void {
                    $scholarshipQuery->where('name', $program)
                        ->orWhere('scholarship_type', $program);
                });
            })
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery->where('full_name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                    if (ctype_digit($search)) {
                        $searchQuery->orWhereKey((int) $search);
                    }
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.budget.block.index', [
            'applications' => $applications,
            'filters' => $filters,
            'programOptions' => $this->programOptions(),
            'deficiencies' => Application::DOCUMENT_DEFICIENCIES,
        ]);
    }

    public function limit(Request $request): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'program' => ['nullable', 'string', 'max:100'],
        ]);
        $fiscalYear = (int) ($filters['fiscal_year'] ?? BudgetTransaction::max('fiscal_year') ?? now()->year);
        $programSummaries = $this->summariesForYear($fiscalYear)
            ->map(function (array $summary) use ($fiscalYear): array {
                $summary['utilization'] = $summary['allotted'] > 0
                    ? (($summary['committed'] + $summary['disbursed']) / $summary['allotted']) * 100
                    : 0;
                $summary['cap'] = BudgetProgramCap::where('program', $summary['program'])
                    ->where('fiscal_year', $fiscalYear)
                    ->first();

                return $summary;
            });
        $recommendedProgram = $programSummaries->first(
            fn (array $summary): bool => $summary['utilization'] >= 80
        ) ?? $programSummaries->first();
        $program = $filters['program'] ?? $recommendedProgram['program'] ?? null;
        $selectedSummary = $programSummaries->firstWhere('program', $program);
        if ($selectedSummary) {
            $obligated = $selectedSummary['committed'] + $selectedSummary['disbursed'];
            $selectedSummary['available_under_cap'] = $selectedSummary['cap']
                ? min($selectedSummary['balance'], (float) $selectedSummary['cap']->cap_amount - $obligated)
                : $selectedSummary['balance'];
        }
        $requests = BudgetSafeguardRequest::with(['application', 'creator', 'resolver'])
            ->where('fiscal_year', $fiscalYear)
            ->when($program, fn ($query, string $selected) => $query->where('program', $selected))
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.budget.limit.index', [
            'fiscalYear' => $fiscalYear,
            'program' => $program,
            'programSummaries' => $programSummaries,
            'selectedSummary' => $selectedSummary,
            'programOptions' => $this->programOptions(),
            'requests' => $requests,
        ]);
    }

    public function batch3Index(Request $request): View
    {
        return $this->scheduledReleasesPage($request, 'tertiary');
    }

    public function skillsIndex(Request $request): View
    {
        return $this->scheduledReleasesPage($request, 'skills');
    }

    public function sendComplianceReminder(Application $application): RedirectResponse
    {
        abort_unless($application->status === 'Incomplete Docs', 404);
        abort_unless($application->user?->role === 'student', 404);

        $application->user->notify(StudentPortalNotification::complianceReminder($application));
        AuditLog::record(
            'reminder_in_app',
            'budget',
            'In-app compliance reminder created for application #'.$application->id.'.'
        );

        return redirect()->route('admin.budget.block.block')
            ->with('success', 'In-app compliance reminder added to the applicant’s notification inbox.');
    }

    public function uploadComplianceDocument(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->status === 'Incomplete Docs', 404);
        $data = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $path = $data['document']->store('application-documents', 'local');
        if (! $path) {
            throw new \RuntimeException('The applicant document could not be stored.');
        }

        $application->update([
            'documents' => array_values(array_merge($application->documents ?? [], [$path])),
            'document_review_notes' => trim(collect([
                $application->document_review_notes,
                'Admin uploaded '.basename($path).' on '.now()->format('Y-m-d H:i').'. '.($data['notes'] ?? ''),
            ])->filter()->implode("\n")),
        ]);
        AuditLog::record(
            'document_uploaded_by_admin',
            'document_verification',
            'Admin uploaded supporting document for application #'.$application->id.'.'
        );

        return redirect()->route('admin.budget.block.block')->with('success', 'Document uploaded. It remains unverified until reviewed in Document Verification.');
    }

    public function storeSafeguardRequest(Request $request): RedirectResponse
    {
        $programs = $this->programOptions()->all();
        $data = $request->validate([
            'request_type' => ['required', Rule::in(['reallocation', 'addendum', 'compliance_exception'])],
            'fiscal_year' => ['required', 'integer', 'between:2000,2100'],
            'program' => ['required', 'string', 'max:100'],
            'related_program' => ['nullable', 'required_if:request_type,reallocation', 'string', Rule::in($programs)],
            'application_id' => [
                'nullable',
                'required_if:request_type,compliance_exception',
                'integer',
                Rule::exists('applications', 'id')->where('barangay_id', $request->user()->barangay_id),
            ],
            'amount' => ['nullable', 'required_if:request_type,reallocation,addendum', 'numeric', 'gt:0', 'max:9999999999.99'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        if ($data['request_type'] === 'compliance_exception') {
            $application = Application::whereKey($data['application_id'])
                ->where('status', 'Incomplete Docs')
                ->firstOrFail();
            $programLabel = $application->scholarship?->name
                ?? $application->scholarship?->scholarship_type
                ?? $data['program'];
            $data['program'] = Str::limit($programLabel, 100, '');
        } elseif (! in_array($data['program'], $programs, true)) {
            throw ValidationException::withMessages([
                'program' => 'Choose a program that exists in this barangay’s budget or scholarship records.',
            ]);
        }

        if ($data['request_type'] === 'reallocation' && $data['program'] === $data['related_program']) {
            throw ValidationException::withMessages([
                'related_program' => 'Choose a different destination program.',
            ]);
        }

        if ($data['request_type'] === 'reallocation') {
            $sourceLedger = BudgetTransaction::where('program', $data['program'])
                ->where('fiscal_year', $data['fiscal_year'])
                ->get();
            if ($this->exceedsAvailable($data['amount'], $this->availableForDisbursement($data['program'], $data['fiscal_year'], $sourceLedger))) {
                throw ValidationException::withMessages([
                    'amount' => 'The requested amount exceeds the source program’s available balance.',
                ]);
            }
        }

        $safeguardRequest = BudgetSafeguardRequest::create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);
        AuditLog::record(
            'safeguard_request_created',
            'budget',
            'Budget safeguard request #'.$safeguardRequest->id.' ('.$safeguardRequest->request_type.') recorded for '.$safeguardRequest->program.'.'
        );

        $returnRoute = $data['request_type'] === 'compliance_exception'
            ? 'admin.budget.block.block'
            : 'admin.budget.limit.limit';

        return redirect()->route($returnRoute, [
            'fiscal_year' => $data['fiscal_year'],
            'program' => $data['program'],
        ])->with('success', 'Request recorded for follow-up. It has not changed the budget ledger or waived document requirements.');
    }

    public function resolveSafeguardRequest(Request $request, BudgetSafeguardRequest $safeguardRequest): RedirectResponse
    {
        $data = $request->validate([
            'resolution_note' => ['required', 'string', 'max:2000'],
        ]);
        abort_unless($safeguardRequest->status === 'open', 404);
        $safeguardRequest->update([
            'status' => 'closed',
            'resolved_at' => now(),
            'resolved_by' => $request->user()->id,
            'resolution_note' => $data['resolution_note'],
        ]);
        AuditLog::record(
            'safeguard_request_closed',
            'budget',
            'Budget safeguard request #'.$safeguardRequest->id.' marked handled: '.Str::limit($data['resolution_note'], 150)
        );

        return back()->with('success', 'Request marked handled with an audit note. No transfer or waiver was applied.');
    }

    public function setProgramCap(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'program' => ['required', 'string', Rule::in($this->programOptions()->all())],
            'fiscal_year' => ['required', 'integer', 'between:2000,2100'],
            'cap_amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data, $request): void {
            $ledger = BudgetTransaction::where('program', $data['program'])
                ->where('fiscal_year', $data['fiscal_year'])
                ->lockForUpdate()
                ->get();
            $allotted = (float) $ledger->where('type', 'allotment')->sum('amount');
            $obligated = (float) $ledger->where('type', 'disbursement')->sum('amount');
            if ($allotted <= 0 || (float) $data['cap_amount'] > $allotted) {
                throw ValidationException::withMessages([
                    'cap_amount' => 'The cap must be positive and cannot exceed recorded allotments for this program and fiscal year.',
                ]);
            }
            if ((float) $data['cap_amount'] < $obligated) {
                throw ValidationException::withMessages([
                    'cap_amount' => 'The cap cannot be lower than funds already committed or disbursed.',
                ]);
            }

            BudgetProgramCap::updateOrCreate(
                ['program' => $data['program'], 'fiscal_year' => $data['fiscal_year']],
                [
                    'cap_amount' => $data['cap_amount'],
                    'reason' => $data['reason'],
                    'set_by' => $request->user()->id,
                ]
            );
        });
        AuditLog::record(
            'program_cap_set',
            'budget',
            'Spending cap for '.$data['program'].' FY '.$data['fiscal_year'].' set to ₱'.number_format((float) $data['cap_amount'], 2).'.'
        );

        return redirect()->route('admin.budget.limit.limit', [
            'program' => $data['program'],
            'fiscal_year' => $data['fiscal_year'],
        ])->with('success', 'Program cap saved and will limit future releases.');
    }

    public function manageScheduledRelease(Request $request, BudgetTransaction $budgetTransaction): RedirectResponse
    {
        abort_unless($budgetTransaction->type === 'disbursement' && $budgetTransaction->status === 'committed', 404);
        $data = $request->validate([
            'action' => ['required', Rule::in(['bring_forward', 'lock', 'postpone'])],
            'scheduled_date' => ['nullable', 'required_if:action,postpone', 'date', 'after:today'],
        ]);

        DB::transaction(function () use ($data, $budgetTransaction): void {
            if ($budgetTransaction->application_id) {
                $application = Application::whereKey($budgetTransaction->application_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                if ($application->status !== 'Approved') {
                    throw ValidationException::withMessages([
                        'action' => 'The linked application must still be approved before changing its release schedule.',
                    ]);
                }
            }

            $transaction = BudgetTransaction::whereKey($budgetTransaction->id)->lockForUpdate()->firstOrFail();
            abort_unless($transaction->status === 'committed', 404);
            if ($transaction->schedule_locked_at && $data['action'] !== 'lock') {
                throw ValidationException::withMessages([
                    'action' => 'This release date is locked and cannot be changed.',
                ]);
            }

            if ($data['action'] === 'bring_forward') {
                $transaction->transaction_date = today();
            } elseif ($data['action'] === 'postpone') {
                $transaction->transaction_date = $data['scheduled_date'];
            } else {
                $transaction->schedule_locked_at = now();
            }
            $transaction->save();
            AuditLog::record(
                'release_schedule_'.$data['action'],
                'budget',
                'Release '.$transaction->reference.' schedule action recorded: '.$data['action'].'.'
            );
        });

        $message = match ($data['action']) {
            'bring_forward' => 'Release moved to today. Confirm actual payment from its transaction page; this did not transfer funds.',
            'postpone' => 'Release schedule updated.',
            default => 'Release schedule locked. It still requires confirmation after actual payment.',
        };

        return back()->with('success', $message);
    }

    private function form(string $type, ?BudgetTransaction $transaction = null): View
    {
        return view('admin.budget.form', [
            'type' => $type,
            'transaction' => $transaction,
            'applications' => Application::when(
                $type === 'disbursement',
                fn ($query) => $query->where('status', 'Approved')
            )->orderBy('full_name')->get(['id', 'full_name', 'email']),
            'programOptions' => $this->programOptions(),
            'fiscalYear' => (int) ($transaction->fiscal_year ?? BudgetTransaction::max('fiscal_year') ?? now()->year),
        ]);
    }

    private function store(Request $request, string $type): RedirectResponse
    {
        $data = $this->validated($request);
        $supportingDocument = $data['supporting_document'] ?? null;
        unset($data['supporting_document']);
        $newDocumentPath = null;
        if ($supportingDocument) {
            $newDocumentPath = $this->storeSupportingDocument($supportingDocument);
            $data['supporting_document_path'] = $newDocumentPath;
        }
        $data['type'] = $type;
        $data['reference'] = 'BT-'.now()->format('Y').'-'.Str::upper(Str::random(8));
        $data['status'] = $type === 'disbursement' ? 'committed' : 'recorded';
        $data['created_by'] = $request->user()->id;

        try {
            DB::transaction(function () use ($data, $type): void {
                if ($data['type'] === 'disbursement' && ! empty($data['application_id'])) {
                    $application = Application::whereKey($data['application_id'])
                        ->lockForUpdate()
                        ->firstOrFail();
                    if ($application->status !== 'Approved') {
                        throw ValidationException::withMessages([
                            'application_id' => 'Only approved applications can be linked to a disbursement.',
                        ]);
                    }
                }
                $locked = BudgetTransaction::where('program', $data['program'])
                    ->where('fiscal_year', $data['fiscal_year'])
                    ->lockForUpdate()
                    ->get();

                if ($data['type'] === 'disbursement'
                    && $this->exceedsAvailable(
                        $data['amount'],
                        $this->availableForDisbursement($data['program'], $data['fiscal_year'], $locked)
                    )) {
                    throw ValidationException::withMessages([
                        'amount' => 'This disbursement exceeds the available allotment for this program and fiscal year.',
                    ]);
                }

                if ($data['type'] === 'disbursement' && ! empty($data['application_id'])
                    && BudgetTransaction::where('type', 'disbursement')
                        ->where('fiscal_year', $data['fiscal_year'])
                        ->where('application_id', $data['application_id'])
                        ->exists()) {
                    throw ValidationException::withMessages([
                        'application_id' => 'This applicant already has a disbursement in this fiscal year.',
                    ]);
                }

                $transaction = BudgetTransaction::create($data);
                AuditLog::record(
                    $data['type'] === 'allotment' ? 'allotment_recorded' : 'disbursement_recorded',
                    'budget',
                    $type === 'allotment'
                        ? 'Budget transaction '.$transaction->reference.' recorded.'
                        : 'Budget transaction '.$transaction->reference.' committed for release; payment has not been confirmed.'
                );
            });
        } catch (Throwable $exception) {
            if ($newDocumentPath) {
                try {
                    $this->cleanupFailedSupportingDocument($newDocumentPath);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            throw $exception;
        }

        return redirect()->route('admin.budget.index')->with(
            'success',
            $type === 'allotment'
                ? 'Budget allotment recorded.'
                : 'One-off release committed and reserved. After actual payment, open its transaction and click “Mark as disbursed.”'
        );
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'program' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fiscal_year' => ['required', 'integer', 'between:2000,2100'],
            'transaction_date' => ['required', 'date'],
            'beneficiary' => ['nullable', 'string', 'max:255'],
            'application_id' => [
                'nullable',
                'integer',
                Rule::exists('applications', 'id')
                    ->where('barangay_id', auth()->user()->barangay_id),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
    }

    private function programOptions()
    {
        return BudgetTransaction::query()->distinct()->orderBy('program')->pluck('program')
            ->merge(Scholarship::query()->where('status', 'active')->orderBy('name')->pluck('name'))
            ->unique()
            ->sort()
            ->values();
    }

    private function summariesForYear(int $fiscalYear)
    {
        return BudgetTransaction::where('fiscal_year', $fiscalYear)
            ->get()
            ->groupBy('program')
            ->map(function ($entries, string $program): array {
                $allotted = (float) $entries->where('type', 'allotment')->sum('amount');
                $disbursements = $entries->where('type', 'disbursement');
                $committed = (float) $disbursements->where('status', 'committed')->sum('amount');
                $disbursed = (float) $disbursements->reject(fn (BudgetTransaction $entry): bool => $entry->status === 'committed')->sum('amount');

                return [
                    'program' => $program,
                    'allotted' => $allotted,
                    'committed' => $committed,
                    'disbursed' => $disbursed,
                    'balance' => $allotted - $committed - $disbursed,
                ];
            })
            ->values();
    }

    private function filteredTransactions(array $filters)
    {
        return BudgetTransaction::query()
            ->when($filters['fiscal_year'] ?? null, fn ($query, int $year) => $query->where('fiscal_year', $year))
            ->when($filters['program'] ?? null, fn ($query, string $program) => $query->where('program', $program))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $pattern = '%'.$search.'%';
                    $query->where('reference', 'like', $pattern)
                        ->orWhere('beneficiary', 'like', $pattern)
                        ->orWhere('program', 'like', $pattern)
                        ->orWhere('description', 'like', $pattern);
                });
            })
            ->when($filters['date_from'] ?? null, fn ($query, string $date) => $query->whereDate('transaction_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, string $date) => $query->whereDate('transaction_date', '<=', $date));
    }

    private function summarize(Collection $transactions): array
    {
        $allotted = (float) $transactions->where('type', 'allotment')->sum('amount');
        $disbursements = $transactions->where('type', 'disbursement');
        $committed = (float) $disbursements->where('status', 'committed')->sum('amount');
        $disbursed = (float) $disbursements->reject(fn (BudgetTransaction $entry): bool => $entry->status === 'committed')->sum('amount');

        return [
            'allotted' => $allotted,
            'committed' => $committed,
            'disbursed' => $disbursed,
            'balance' => $allotted - $committed - $disbursed,
        ];
    }

    private function summarizeByProgram(Collection $transactions)
    {
        return $transactions->groupBy('program')->map(function (Collection $entries, string $program): array {
            $summary = $this->summarize($entries);

            return ['program' => $program] + $summary;
        })->values();
    }

    private function storeSupportingDocument($file): string
    {
        $path = $file->store('budget-documents', 'local');
        if (! $path) {
            throw new \RuntimeException('The supporting document could not be stored.');
        }

        return $path;
    }

    private function cleanupFailedSupportingDocument(string $path): void
    {
        if (! Storage::disk('local')->delete($path)) {
            throw new \RuntimeException('Failed to remove a budget document after its database transaction failed.');
        }
    }

    private function csvSafeValue($value): string
    {
        $value = (string) $value;

        return preg_match('/^\s*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }

    private function exceedsAvailable(float|string $amount, float $available): bool
    {
        return round((float) $amount, 2) > round($available, 2);
    }

    private function availableFrom(Collection $transactions, ?int $exceptId = null): float
    {
        $entries = $transactions->reject(
            fn (BudgetTransaction $transaction): bool => $transaction->id === $exceptId
        );

        return (float) $entries->where('type', 'allotment')->sum('amount')
            - (float) $entries->where('type', 'disbursement')->sum('amount');
    }

    private function availableForDisbursement(
        string $program,
        int $fiscalYear,
        Collection $transactions,
        ?int $exceptId = null
    ): float {
        $entries = $transactions->reject(
            fn (BudgetTransaction $transaction): bool => $transaction->id === $exceptId
        );
        $ledgerAvailable = $this->availableFrom($entries);
        $cap = BudgetProgramCap::where('program', $program)
            ->where('fiscal_year', $fiscalYear)
            ->value('cap_amount');
        if ($cap === null) {
            return $ledgerAvailable;
        }

        $remainingCap = (float) $cap - (float) $entries->where('type', 'disbursement')->sum('amount');

        return min($ledgerAvailable, $remainingCap);
    }

    private function scheduledReleasesPage(Request $request, string $category): View
    {
        $filters = $request->validate([
            'fiscal_year' => ['nullable', 'integer', 'between:2000,2100'],
            'program' => ['nullable', 'string', 'max:100'],
        ]);
        $fiscalYear = (int) ($filters['fiscal_year'] ?? BudgetTransaction::max('fiscal_year') ?? now()->year);
        $query = BudgetTransaction::with(['application.scholarship', 'creator'])
            ->where('type', 'disbursement')
            ->where('status', 'committed')
            ->where('fiscal_year', $fiscalYear)
            ->when($filters['program'] ?? null, fn ($builder, string $program) => $builder->where('program', $program));

        $pattern = $category === 'skills'
            ? ['%skill%', '%tvet%', '%technical%', '%vocational%']
            : ['%tertiary%', '%tap%'];
        $query->where(function ($builder) use ($pattern): void {
            foreach ($pattern as $index => $match) {
                $method = $index === 0 ? 'where' : 'orWhere';
                $builder->{$method}('program', 'like', $match)
                    ->orWhereHas('application.scholarship', function ($scholarshipQuery) use ($match): void {
                        $scholarshipQuery->where('name', 'like', $match)
                            ->orWhere('scholarship_type', 'like', $match);
                    });
            }
        });

        $releases = (clone $query)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.budget.releases', [
            'releases' => $releases,
            'category' => $category,
            'fiscalYear' => $fiscalYear,
            'filters' => $filters,
            'programOptions' => $this->programOptions(),
            'totalAmount' => (float) (clone $query)->sum('amount'),
            'releaseCount' => (clone $query)->count(),
        ]);
    }
}
