<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppSetting;
use App\Models\Scholarship;
use App\Models\User;
use App\Notifications\StudentPortalNotification;
use App\Rules\AcademicYear;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationReviewController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $pendingStatuses = ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'];

        $applications = $this->applicationsQuery($filters)
            ->paginate(15)
            ->withQueryString();
        $isSuperadmin = $request->user()->role === 'superadmin';
        $metricsQuery = Application::query();

        return view('admin.applications.crud-index', [
            'applications' => $applications,
            'filters' => $filters,
            'isSuperadmin' => $isSuperadmin,
            'applicationRoutePrefix' => $isSuperadmin ? 'superadmin.applications' : 'admin.applications',
            'beneficiaryTypes' => Application::query()
                ->whereNotNull('scholarship_type')
                ->distinct()
                ->orderBy('scholarship_type')
                ->pluck('scholarship_type'),
            'totalApplications' => (clone $metricsQuery)->count(),
            'pendingCount' => (clone $metricsQuery)->whereIn('status', $pendingStatuses)->count(),
            'verifiedCount' => (clone $metricsQuery)->where('status', 'Verified')->count(),
            'shortlistedCount' => (clone $metricsQuery)->where('status', 'Shortlisted')->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        return response()->streamDownload(function () use ($filters): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('The applications report could not be opened for writing.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Application ID',
                'Applicant',
                'Email',
                'Jurisdiction',
                'Beneficiary type',
                'Submitted at',
                'GWA',
                'Supporting documents',
                'Valid ID status',
                'Application status',
            ]);

            foreach ($this->applicationsQuery($filters)->cursor() as $application) {
                $validIdStatus = $application->valid_id_submitted_at
                    ? 'Submitted'
                    : ($application->valid_id_saved_at ? 'Draft saved' : 'Not submitted');

                $values = [
                    $application->id,
                    $application->full_name,
                    $application->email,
                    $application->barangay,
                    $application->scholarship_type,
                    $application->created_at?->format('Y-m-d H:i:s'),
                    $application->gwa,
                    count($application->documents ?? []),
                    $validIdStatus,
                    $application->status,
                ];

                fputcsv($output, array_map(fn ($value): string => $this->safeCsvValue($value), $values));
            }

            fclose($output);
        }, 'applications-report-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(): View
    {
        $scholarships = Scholarship::where('status', 'active')->orderBy('name')->get();
        $activeAcademicYear = AppSetting::getValue(
            'active_academic_year',
            $this->currentAcademicYear(),
            auth()->user()->barangay_id
        );
        $students = User::where('role', 'student')
            ->where('barangay_id', auth()->user()->barangay_id)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.applications.create', compact('scholarships', 'students', 'activeAcademicYear'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedApplication($request);
        $scholarship = Scholarship::findOrFail($validated['scholarship_id']);

        Application::create([
            ...$this->applicationFields($validated, $request->user()->barangay->name),
            'user_id' => $validated['user_id'] ?? null,
            'scholarship_id' => $scholarship->id,
            'scholarship_type' => $scholarship->scholarship_type,
            'documents' => $this->storeDocuments($request),
            'status' => 'Document Review',
        ]);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application created successfully.');
    }

    public function show(Application $application): View
    {
        $application->load(['user', 'scholarship']);
        $prescreening = $this->prescreeningAssessment($application);

        return view('admin.applications.show', compact('application', 'prescreening'));
    }

    public function downloadDocument(Application $application, int $index): StreamedResponse
    {
        $path = $application->documents[$index] ?? abort(404);

        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            return $disk->download($path, basename($path));
        }

        $legacyDisk = Storage::disk('public');
        abort_unless($legacyDisk->exists($path), 404);

        return $legacyDisk->download($path, basename($path));
    }

    public function downloadValidId(Application $application): StreamedResponse
    {
        $path = $application->valid_id_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, basename($path));
    }

    public function edit(Application $application): View
    {
        $scholarships = Scholarship::orderBy('name')->get();
        $students = User::where('role', 'student')
            ->where('barangay_id', auth()->user()->barangay_id)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        $statuses = Application::STATUSES;

        return view('admin.applications.edit', compact('application', 'scholarships', 'students', 'statuses'));
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $validated = $this->validatedApplication($request, $application);
        $scholarship = Scholarship::findOrFail($validated['scholarship_id']);
        $previousStatus = $application->status;

        $application->update([
            ...$this->applicationFields($validated, $request->user()->barangay->name),
            'user_id' => array_key_exists('user_id', $validated) ? $validated['user_id'] : $application->user_id,
            'scholarship_id' => $scholarship->id,
            'scholarship_type' => $scholarship->scholarship_type,
            'status' => $validated['status'],
            'documents' => array_merge($application->documents ?? [], $this->storeDocuments($request)),
        ]);

        if ($application->status !== $previousStatus) {
            $application->refresh();
            if ($application->user?->role === 'student') {
                $application->user->notify(
                    StudentPortalNotification::applicationStatusChanged($application, $previousStatus)
                );
            }
        }

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Application::STATUSES)],
        ]);

        $previousStatus = $application->status;
        $application->update(['status' => $validated['status']]);

        if ($application->status !== $previousStatus) {
            $application->refresh();
            if ($application->user?->role === 'student') {
                $application->user->notify(
                    StudentPortalNotification::applicationStatusChanged($application, $previousStatus)
                );
            }
        }

        return back()->with('success', 'Application status updated successfully.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $this->deleteDocuments($application);
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'scope' => ['nullable', Rule::in(['all', 'pending', 'approved', 'qualified', 'incomplete'])],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Application::STATUSES)],
            'beneficiary_type' => ['nullable', 'string', 'max:255'],
            'date_period' => ['nullable', Rule::in(['all', 'today', 'yesterday', 'this_week', 'this_month', 'this_year'])],
            'submitted_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        return $filters;
    }

    private function applicationsQuery(array $filters): Builder
    {
        $statusesByScope = [
            'pending' => ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'],
            'approved' => ['Approved'],
            'qualified' => ['Verified', 'Shortlisted', 'Approved'],
            'incomplete' => ['Incomplete Docs'],
        ];

        $query = Application::with(['user', 'scholarship'])
            ->when(isset($statusesByScope[$filters['scope'] ?? '']), function (Builder $query) use ($filters, $statusesByScope): void {
                $query->whereIn('status', $statusesByScope[$filters['scope']]);
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['beneficiary_type'] ?? null, fn (Builder $query, string $type) => $query->where('scholarship_type', $type))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('full_name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');

                    if (ctype_digit($search)) {
                        $searchQuery->orWhereKey((int) $search);
                    }
                });
            });

        $displayTimezone = config('app.display_timezone') ?: config('app.timezone', 'UTC');
        $localNow = now($displayTimezone);
        $periodStart = null;
        $periodEnd = null;

        if ($filters['submitted_date'] ?? null) {
            $periodStart = \Illuminate\Support\Carbon::createFromFormat('!Y-m-d', $filters['submitted_date'], $displayTimezone);
            $periodEnd = $periodStart->copy()->addDay();
        } else {
            switch ($filters['date_period'] ?? 'all') {
                case 'today':
                    $periodStart = $localNow->copy()->startOfDay();
                    $periodEnd = $periodStart->copy()->addDay();
                    break;
                case 'yesterday':
                    $periodStart = $localNow->copy()->subDay()->startOfDay();
                    $periodEnd = $periodStart->copy()->addDay();
                    break;
                case 'this_week':
                    $periodStart = $localNow->copy()->startOfWeek();
                    $periodEnd = $periodStart->copy()->addWeek();
                    break;
                case 'this_month':
                    $periodStart = $localNow->copy()->startOfMonth();
                    $periodEnd = $periodStart->copy()->addMonth();
                    break;
                case 'this_year':
                    $periodStart = $localNow->copy()->startOfYear();
                    $periodEnd = $periodStart->copy()->addYear();
                    break;
            }
        }

        if ($periodStart && $periodEnd) {
            $storageTimezone = config('app.timezone', 'UTC');
            $query->where('created_at', '>=', $periodStart->copy()->setTimezone($storageTimezone))
                ->where('created_at', '<', $periodEnd->copy()->setTimezone($storageTimezone));
        }

        return $query->latest();
    }

    private function safeCsvValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[\t\r\n ]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }

    private function validatedApplication(Request $request, ?Application $application = null): array
    {
        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where('role', 'student')
                    ->where('barangay_id', auth()->user()->barangay_id),
            ],
            'scholarship_id' => [
                'required',
                Rule::exists('scholarships', 'id')->where(function ($query): void {
                    $query->where('barangay_id', auth()->user()->barangay_id)->orWhereNull('barangay_id');
                }),
            ],
            'school' => ['required', 'string', 'max:255'],
            'course' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', new AcademicYear],
            'year_level' => ['nullable', 'string', 'max:50'],
            'gwa' => ['required', 'string', 'max:10'],
            'gwa_scale' => ['required', Rule::in(array_keys(Application::GWA_SCALES))],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf', 'max:10240'],
        ];

        if ($application) {
            $rules['status'] = ['required', Rule::in(Application::STATUSES)];
        }

        $validated = $request->validate($rules);
        $this->validateGwaValue($validated['gwa'], $validated['gwa_scale']);

        return $validated;
    }

    private function validateGwaValue(string $gwa, string $scale): void
    {
        if ($scale === 'unclassified') {
            return;
        }

        if (! is_numeric($gwa)) {
            throw ValidationException::withMessages([
                'gwa' => 'Enter a numeric GWA for the selected grading scale.',
            ]);
        }

        $value = (float) $gwa;
        $valid = $scale === 'percentage'
            ? $value >= 0 && $value <= 100
            : $value >= 1 && $value <= 5;
        if (! $valid) {
            throw ValidationException::withMessages([
                'gwa' => $scale === 'percentage'
                    ? 'A percentage GWA must be from 0 to 100.'
                    : 'A point-scale GWA must be from 1.00 to 5.00.',
            ]);
        }
    }

    private function applicationFields(array $validated, string $barangay): array
    {
        return [
            'full_name' => $validated['full_name'],
            'barangay' => $barangay,
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'] ?? null,
            'monthly_income' => $validated['monthly_income'],
            'school' => $validated['school'],
            'course' => $validated['course'],
            'academic_year' => $validated['academic_year'],
            'year_level' => $validated['year_level'] ?? null,
            'gwa' => $validated['gwa'],
            'gwa_scale' => $validated['gwa_scale'],
        ];
    }

    private function prescreeningAssessment(Application $application): array
    {
        if (! $application->barangay_id) {
            return [
                'gwa' => 'Manual review: barangay is not assigned',
                'income' => 'Not configured',
                'grade_floor' => null,
                'grade_floor_scale' => null,
                'income_limit' => null,
            ];
        }

        $barangayId = (int) $application->barangay_id;
        $configuredScale = AppSetting::getValue('review_gwa_scale', '', $barangayId);
        $gradeFloor = AppSetting::getValue('review_gwa_floor', '', $barangayId);
        $incomeLimit = AppSetting::getValue('review_monthly_income_limit', '', $barangayId);

        $gwa = is_numeric($application->gwa) ? (float) $application->gwa : null;
        if ($configuredScale === '' || ! is_numeric($gradeFloor)) {
            $gwaStatus = 'Not configured';
        } elseif (! $application->gwa_scale || $application->gwa_scale === 'unclassified') {
            $gwaStatus = 'Manual review: GWA scale not recorded';
        } elseif ($application->gwa_scale !== $configuredScale || $gwa === null) {
            $gwaStatus = 'Manual review: scale does not match configured floor';
        } elseif (($configuredScale === 'percentage' && ($gwa < 0 || $gwa > 100))
            || ($configuredScale === 'point_lower_better' && ($gwa < 1 || $gwa > 5))) {
            $gwaStatus = 'Manual review: GWA falls outside the recorded scale';
        } else {
            $meetsFloor = $configuredScale === 'percentage'
                ? $gwa >= (float) $gradeFloor
                : $gwa <= (float) $gradeFloor;
            $gwaStatus = $meetsFloor ? 'Meets configured floor' : 'Below configured floor';
        }

        $incomeStatus = ! is_numeric($incomeLimit)
            ? 'Not configured'
            : ((float) $application->monthly_income <= (float) $incomeLimit
                ? 'Within configured limit'
                : 'Above configured limit');

        return [
            'gwa' => $gwaStatus,
            'income' => $incomeStatus,
            'grade_floor' => is_numeric($gradeFloor) ? $gradeFloor : null,
            'grade_floor_scale' => $configuredScale ?: null,
            'income_limit' => is_numeric($incomeLimit) ? $incomeLimit : null,
        ];
    }

    private function currentAcademicYear(): string
    {
        $startYear = today()->month < 6 ? today()->year - 1 : today()->year;

        return $startYear.'-'.($startYear + 1);
    }

    private function storeDocuments(Request $request): array
    {
        $paths = [];

        foreach ($request->file('documents', []) as $file) {
            $paths[] = $file->store('application_documents', 'local');
        }

        return $paths;
    }

    private function deleteDocuments(Application $application): void
    {
        foreach ($application->documents ?? [] as $path) {
            Storage::disk('local')->delete($path);
            Storage::disk('public')->delete($path);
        }
    }
}
