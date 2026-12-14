<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ReportExport;
use App\Models\ScholarshipRenewal;
use App\Services\Admin\ReportDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ExportController extends Controller
{
    private const EXPORT_SECTIONS = [
        'beneficiaries' => 'Beneficiary masterlist',
        'disbursements' => 'Confirmed disbursements',
        'gwa' => 'Academic GWA records',
        'renewals' => 'Renewal tracking',
        'audit' => 'Cryptographic audit trail',
    ];

    private const ADMIN_AUDIT_MODULES = [
        'auth',
        'applications',
        'scholarships',
        'budget',
        'announcements',
        'interviews',
        'settings',
        'document_verification',
        'reports',
    ];

    public function __construct(private readonly ReportDataService $reports) {}

    public function generateCsv(Request $request): StreamedResponse
    {
        $filters = $this->reports->validatedFilters($request);
        $validated = $request->validate([
            'sections' => ['required', 'array', 'min:1'],
            'sections.*' => ['required', Rule::in(array_keys(self::EXPORT_SECTIONS))],
        ]);
        $sections = array_values(array_unique($validated['sections']));
        $fileName = 'scholarship-report-'.now()->format('Ymd-His').'.csv';
        $contents = $this->buildCsv($filters, $sections);
        $reportExport = $this->persistExport(
            $request,
            'csv',
            $fileName,
            $contents,
            $filters,
            $sections
        );

        return Storage::disk('local')->download($reportExport->file_path, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function generatePostAuditReport(Request $request): StreamedResponse
    {
        $filters = $this->reports->validatedFilters($request);
        $data = $this->reports->dashboardData($filters);
        $data['generatedAt'] = now();
        $data['printApplications'] = $this->reports->approvedApplicationsQuery($filters)
            ->orderBy('full_name')
            ->limit(100)
            ->get();
        $data['printTransactions'] = $this->reports->disbursementsQuery($filters)
            ->orderBy('transaction_date')
            ->limit(100)
            ->get();
        $data['printTransactionCount'] = $this->reports->disbursementsQuery($filters)->count();
        $data['printRenewals'] = $this->reports->renewalsQuery($filters)
            ->orderBy('applicant_name')
            ->limit(100)
            ->get();
        $data['printRenewalCount'] = $this->reports->renewalsQuery($filters)->count();
        $fileName = 'post-audit-report-'.now()->format('Ymd-His').'.html';
        $contents = view('admin.reports.post-audit', $data)->render();
        $reportExport = $this->persistExport(
            $request,
            'html',
            $fileName,
            $contents,
            $filters,
            array_keys(self::EXPORT_SECTIONS)
        );

        return Storage::disk('local')->download($reportExport->file_path, $fileName, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    public function downloadExport(ReportExport $reportExport): StreamedResponse
    {
        $disk = Storage::disk('local');
        $expectedDirectory = 'reports/exports/'.auth()->user()->barangay_id.'/';
        abort_unless(str_starts_with($reportExport->file_path, $expectedDirectory), 404);
        abort_unless($disk->exists($reportExport->file_path), 404);

        $stream = $disk->readStream($reportExport->file_path);
        if (! is_resource($stream)) {
            throw new RuntimeException('The generated report file could not be read.');
        }
        $context = hash_init('sha256');
        hash_update_stream($context, $stream);
        fclose($stream);
        if (! hash_equals($reportExport->sha256, hash_final($context))) {
            throw new RuntimeException('The generated report failed its SHA-256 integrity check and was not served.');
        }

        $contentType = $reportExport->format === 'html'
            ? 'text/html; charset=UTF-8'
            : 'text/csv; charset=UTF-8';

        return $disk->download($reportExport->file_path, $reportExport->file_name, [
            'Content-Type' => $contentType,
        ]);
    }

    private function persistExport(
        Request $request,
        string $format,
        string $fileName,
        string $contents,
        array $filters,
        array $sections
    ): ReportExport {
        $barangayId = (int) $request->user()->barangay_id;
        if ($barangayId <= 0) {
            throw new RuntimeException('A barangay assignment is required to generate reports.');
        }
        $path = 'reports/exports/'.$barangayId.'/'.Str::uuid().'.'.$format;
        $disk = Storage::disk('local');
        if (! $disk->put($path, $contents)) {
            throw new RuntimeException('The report export file could not be written.');
        }

        try {
            return DB::transaction(function () use ($request, $format, $fileName, $path, $contents, $filters, $sections): ReportExport {
                $export = ReportExport::create([
                    'barangay_id' => $request->user()->barangay_id,
                    'generated_by' => $request->user()->id,
                    'format' => $format,
                    'file_name' => $fileName,
                    'file_path' => $path,
                    'filters' => $filters,
                    'sections' => $sections,
                    'sha256' => hash('sha256', $contents),
                    'file_size' => strlen($contents),
                ]);
                AuditLog::record(
                    'report_exported',
                    'reports',
                    ucfirst($format).' report export #'.$export->id.' generated (SHA-256 '.$export->sha256.').'
                );

                return $export;
            });
        } catch (Throwable $exception) {
            if (! $disk->delete($path)) {
                report(new RuntimeException('A failed report export file could not be cleaned up.'));
            }
            throw $exception;
        }
    }

    private function buildCsv(array $filters, array $sections): string
    {
        $output = fopen('php://temp', 'w+');
        if (! is_resource($output)) {
            throw new RuntimeException('A temporary report stream could not be opened.');
        }
        fwrite($output, "\xEF\xBB\xBF");

        foreach ($sections as $section) {
            fputcsv($output, []);
            fputcsv($output, [self::EXPORT_SECTIONS[$section]]);
            match ($section) {
                'beneficiaries' => $this->writeBeneficiaryRows($output, $filters),
                'disbursements' => $this->writeDisbursementRows($output, $filters),
                'gwa' => $this->writeGwaRows($output, $filters),
                'renewals' => $this->writeRenewalRows($output, $filters),
                'audit' => $this->writeAuditRows($output),
            };
        }

        rewind($output);
        $contents = stream_get_contents($output);
        fclose($output);
        if ($contents === false) {
            throw new RuntimeException('The report CSV could not be read after generation.');
        }

        return $contents;
    }

    private function writeBeneficiaryRows($output, array $filters): void
    {
        fputcsv($output, ['Application ID', 'Applicant', 'Academic year', 'Year level', 'Scholarship type', 'School', 'Course', 'GWA', 'GWA scale', 'Status']);
        foreach ($this->reports->applicationsQuery($filters)->orderBy('id')->cursor() as $application) {
            $this->writeCsvRow($output, [
                $application->id,
                $application->full_name,
                $application->academic_year ?? 'Unassigned / legacy',
                $application->year_level,
                $application->scholarship_type,
                $application->school,
                $application->course,
                $application->gwa,
                $application->gwa_scale,
                $application->status,
            ]);
        }
    }

    private function writeDisbursementRows($output, array $filters): void
    {
        fputcsv($output, ['Reference', 'Transaction date', 'Fiscal year', 'Program', 'Beneficiary', 'Application ID', 'Amount paid', 'Status']);
        foreach ($this->reports->disbursementsQuery($filters)->with('application')->orderBy('transaction_date')->cursor() as $transaction) {
            $this->writeCsvRow($output, [
                $transaction->reference,
                $transaction->transaction_date?->format('Y-m-d'),
                $transaction->fiscal_year,
                $transaction->program,
                $transaction->beneficiary ?? $transaction->application?->full_name,
                $transaction->application_id,
                number_format((float) $transaction->amount, 2, '.', ''),
                $transaction->status,
            ]);
        }
    }

    private function writeGwaRows($output, array $filters): void
    {
        fputcsv($output, ['Application ID', 'Applicant', 'Academic year', 'Scholarship type', 'GWA as entered', 'GWA scale', 'School', 'Course']);
        foreach ($this->reports->approvedApplicationsQuery($filters)->whereNotNull('gwa')->where('gwa', '<>', '')->orderBy('id')->cursor() as $application) {
            $this->writeCsvRow($output, [
                $application->id,
                $application->full_name,
                $application->academic_year ?? 'Unassigned / legacy',
                $application->scholarship_type,
                $application->gwa,
                $application->gwa_scale,
                $application->school,
                $application->course,
            ]);
        }
    }

    private function writeRenewalRows($output, array $filters): void
    {
        fputcsv($output, ['Renewal ID', 'Applicant', 'Academic year', 'Beneficiary type', 'Status', 'Renewal GWA', 'Grades submitted at', 'Decision date', 'Notes']);
        foreach ($this->reports->renewalsQuery($filters)->orderBy('id')->cursor() as $renewal) {
            $this->writeCsvRow($output, [
                $renewal->id,
                $renewal->applicant_name,
                $renewal->academic_year,
                $renewal->beneficiary_type,
                ScholarshipRenewal::STATUSES[$renewal->status] ?? $renewal->status,
                $renewal->renewal_gwa,
                $renewal->grades_submitted_at,
                $renewal->decision_at,
                $renewal->notes,
            ]);
        }
    }

    private function writeAuditRows($output): void
    {
        $integrity = AuditLog::verifyChainForBarangay((int) auth()->user()->barangay_id);
        fputcsv($output, ['Chain integrity', $integrity['integrity_ok'] ? 'Verified' : 'Verification failed']);
        fputcsv($output, ['Events verified', $integrity['verified'].' / '.$integrity['total']]);
        fputcsv($output, ['Event ID', 'Timestamp', 'Actor', 'Module', 'Action', 'Description', 'IP address', 'Record hash', 'Previous hash']);
        foreach (AuditLog::query()
            ->whereIn('module', self::ADMIN_AUDIT_MODULES)
            ->orderBy('id')
            ->cursor() as $event) {
            $this->writeCsvRow($output, [
                $event->id,
                $event->created_at?->format('Y-m-d H:i:s'),
                $event->actor_name,
                $event->module,
                $event->action,
                $event->description,
                $event->ip_address,
                $event->record_hash,
                $event->previous_hash,
            ]);
        }
    }

    private function writeCsvRow($output, array $values): void
    {
        fputcsv($output, array_map(fn ($value): string => $this->safeCsvValue($value), $values));
    }

    private function safeCsvValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[\t\r\n ]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
