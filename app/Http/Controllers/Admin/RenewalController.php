<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\ScholarshipRenewal;
use App\Rules\AcademicYear;
use App\Services\Admin\ReportDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class RenewalController extends Controller
{
    public function __construct(private readonly ReportDataService $reports) {}

    public function storeRenewal(Request $request, Application $application): RedirectResponse
    {
        $data = $request->validate([
            'academic_year' => ['required', new AcademicYear],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $application, $data): void {
            $source = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if ($source->status !== 'Approved') {
                throw ValidationException::withMessages([
                    'application_id' => 'Only approved applications can be added to renewal tracking.',
                ]);
            }
            if (! $source->academic_year) {
                throw ValidationException::withMessages([
                    'academic_year' => 'Add the source application academic year before tracking its renewal.',
                ]);
            }
            if ($this->reports->academicYearStart($data['academic_year']) <= $this->reports->academicYearStart($source->academic_year)) {
                throw ValidationException::withMessages([
                    'academic_year' => 'The renewal year must be later than the source application year.',
                ]);
            }
            if (ScholarshipRenewal::where('application_id', $source->id)
                ->where('academic_year', $data['academic_year'])
                ->exists()) {
                throw ValidationException::withMessages([
                    'academic_year' => 'A renewal record already exists for this applicant and academic year.',
                ]);
            }

            ScholarshipRenewal::create([
                'barangay_id' => $source->barangay_id,
                'application_id' => $source->id,
                'recorded_by' => $request->user()->id,
                'applicant_name' => $source->full_name,
                'beneficiary_type' => $source->scholarship_type,
                'school' => $source->school,
                'course' => $source->course,
                'academic_year' => $data['academic_year'],
                'status' => 'eligible',
                'notes' => $data['notes'] ?? null,
            ]);
            AuditLog::record(
                'renewal_candidate_added',
                'reports',
                'Renewal tracking opened for application #'.$source->id.' for AY '.$data['academic_year'].'.'
            );
        });

        return redirect()->route('admin.reports.renew', [
            'academic_year' => $data['academic_year'],
        ])->with('success', 'Renewal tracking record created.');
    }

    public function updateRenewal(Request $request, ScholarshipRenewal $renewal): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ScholarshipRenewal::STATUSES))],
            'renewal_gwa' => ['nullable', 'required_if:status,grades_submitted,renewed', 'numeric', 'min:0', 'max:100'],
            'grades_document' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'],
            'notes' => ['nullable', 'required_if:status,not_renewed', 'string', 'max:1000'],
        ]);
        $newDocumentPath = $request->file('grades_document')?->store(
            'reports/renewal-grades/'.$renewal->id,
            'local'
        );
        if ($request->hasFile('grades_document') && ! $newDocumentPath) {
            throw new RuntimeException('The renewal grade document could not be stored.');
        }
        $oldDocumentPath = $renewal->grades_document_path;

        try {
            DB::transaction(function () use ($renewal, $data, $newDocumentPath): void {
                $locked = ScholarshipRenewal::whereKey($renewal->id)->lockForUpdate()->firstOrFail();
                $allowedTransitions = [
                    'eligible' => ['eligible', 'grades_submitted', 'not_renewed'],
                    'grades_submitted' => ['grades_submitted', 'renewed', 'not_renewed'],
                    'renewed' => ['renewed'],
                    'not_renewed' => ['not_renewed'],
                ];
                if (! in_array($data['status'], $allowedTransitions[$locked->status] ?? [], true)) {
                    throw ValidationException::withMessages([
                        'status' => 'That renewal status transition is not allowed.',
                    ]);
                }

                $documentPath = $newDocumentPath ?? $locked->grades_document_path;
                if (in_array($data['status'], ['grades_submitted', 'renewed'], true) && ! $documentPath) {
                    throw ValidationException::withMessages([
                        'grades_document' => 'Upload the grade report before marking grades submitted or approving renewal.',
                    ]);
                }

                $gradesSubmittedAt = $locked->grades_submitted_at;
                if (in_array($data['status'], ['grades_submitted', 'renewed'], true) && ! $gradesSubmittedAt) {
                    $gradesSubmittedAt = now();
                }

                $locked->update([
                    'status' => $data['status'],
                    'renewal_gwa' => $data['renewal_gwa'] ?? $locked->renewal_gwa,
                    'grades_document_path' => $documentPath,
                    'grades_submitted_at' => $gradesSubmittedAt,
                    'decision_at' => in_array($data['status'], ['renewed', 'not_renewed'], true)
                        ? ($locked->decision_at ?? now())
                        : null,
                    'notes' => $data['notes'] ?? $locked->notes,
                ]);
                AuditLog::record(
                    'renewal_status_'.$data['status'],
                    'reports',
                    'Renewal record #'.$locked->id.' for '.$locked->applicant_name.' updated to '.$data['status'].'.'
                );
            });
        } catch (Throwable $exception) {
            if ($newDocumentPath && ! Storage::disk('local')->delete($newDocumentPath)) {
                report(new RuntimeException('A replacement renewal document could not be cleaned up.'));
            }
            throw $exception;
        }

        if ($newDocumentPath && $oldDocumentPath && $oldDocumentPath !== $newDocumentPath
            && ! Storage::disk('local')->delete($oldDocumentPath)) {
            throw new RuntimeException('The replaced renewal grade document could not be deleted.');
        }

        return back()->with('success', 'Renewal record updated.');
    }

    public function downloadRenewalDocument(ScholarshipRenewal $renewal): StreamedResponse
    {
        $path = $renewal->grades_document_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, basename($path));
    }
}
