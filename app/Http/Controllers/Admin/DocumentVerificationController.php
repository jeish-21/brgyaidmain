<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Interview;
use App\Notifications\StudentPortalNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentVerificationController extends Controller
{
    private const PENDING_STATUSES = ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'application_id' => ['nullable', 'integer'],
            'document' => ['nullable', 'string', 'max:30'],
        ]);

        $queueQuery = Application::with(['user', 'scholarship'])
            ->whereIn('status', self::PENDING_STATUSES)
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery->where('full_name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');

                    if (ctype_digit($search)) {
                        $searchQuery->orWhereKey((int) $search);
                    }
                });
            });

        $applications = (clone $queueQuery)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $selectedApplication = ! empty($filters['application_id'])
            ? (clone $queueQuery)->whereKey($filters['application_id'])->firstOrFail()
            : $applications->first();

        $reviewDocuments = collect();
        if ($selectedApplication) {
            foreach ($selectedApplication->documents ?? [] as $index => $path) {
                $reviewDocuments->push([
                    'key' => 'supporting-'.$index,
                    'label' => 'Supporting document '.($index + 1),
                    'file_name' => basename($path),
                    'preview_url' => route('admin.document-verification.documents.preview', [$selectedApplication, $index]),
                    'download_url' => route('admin.applications.documents.download', [$selectedApplication, $index]),
                ]);
            }

            if ($selectedApplication->valid_id_path && $selectedApplication->valid_id_submitted_at) {
                $reviewDocuments->push([
                    'key' => 'valid-id',
                    'label' => Application::VALID_ID_TYPES[$selectedApplication->valid_id_type] ?? 'Valid ID',
                    'file_name' => basename($selectedApplication->valid_id_path),
                    'preview_url' => route('admin.document-verification.valid-id.preview', $selectedApplication),
                    'download_url' => route('admin.applications.valid-id.download', $selectedApplication),
                ]);
            }
        }

        $selectedDocument = $reviewDocuments->firstWhere('key', $filters['document'] ?? '')
            ?? $reviewDocuments->first();
        $interview = $selectedApplication
            ? Interview::where('application_id', $selectedApplication->id)
                ->where('status', 'scheduled')
                ->orderBy('starts_at')
                ->first()
            : null;
        $auditLogs = $selectedApplication
            ? AuditLog::with('actor')
                ->where('module', 'document_verification')
                ->where('description', 'like', 'Application #'.$selectedApplication->id.'%')
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('admin.document-verification.index', [
            'applications' => $applications,
            'filters' => $filters,
            'selectedApplication' => $selectedApplication,
            'reviewDocuments' => $reviewDocuments,
            'selectedDocument' => $selectedDocument,
            'interview' => $interview,
            'auditLogs' => $auditLogs,
            'deficiencyReasons' => Application::DOCUMENT_DEFICIENCIES,
        ]);
    }

    public function updateReview(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['verify', 'flag_deficiency', 'request_upload'])],
            'deficiency' => ['nullable', Rule::in(array_keys(Application::DOCUMENT_DEFICIENCIES))],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['action'] !== 'verify' && empty($validated['deficiency'])) {
            throw ValidationException::withMessages([
                'deficiency' => 'Choose a deficiency before requesting another upload.',
            ]);
        }

        DB::transaction(function () use ($application, $request, $validated): void {
            $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($lockedApplication->status, self::PENDING_STATUSES, true), 404);

            $hasSupportingDocument = collect($lockedApplication->documents ?? [])
                ->contains(fn (string $path): bool => Storage::disk('local')->exists($path)
                    || Storage::disk('public')->exists($path));
            $hasSubmittedValidId = $lockedApplication->valid_id_path
                && $lockedApplication->valid_id_submitted_at
                && Storage::disk('local')->exists($lockedApplication->valid_id_path);

            if ($validated['action'] === 'verify' && ! $hasSupportingDocument && ! $hasSubmittedValidId) {
                throw ValidationException::withMessages([
                    'action' => 'Upload at least one supporting document or submit a valid ID before verifying.',
                ]);
            }

            $isVerified = $validated['action'] === 'verify';
            $nextStatus = $isVerified ? 'Verified' : 'Incomplete Docs';
            $previousStatus = $lockedApplication->status;
            $reason = $validated['action'] === 'request_upload'
                ? 'requested a replacement upload'
                : ($isVerified ? 'verified submitted documents' : 'flagged a document deficiency');

            $lockedApplication->update([
                'status' => $nextStatus,
                'document_deficiency' => $isVerified ? null : $validated['deficiency'],
                'document_review_notes' => $validated['review_notes'] ?? null,
                'document_reviewed_at' => now(),
                'document_reviewed_by' => $request->user()->id,
            ]);

            if ($lockedApplication->user?->role === 'student') {
                $notification = $isVerified
                    ? StudentPortalNotification::applicationStatusChanged($lockedApplication, $previousStatus)
                    : StudentPortalNotification::documentCorrectionRequested(
                        $lockedApplication,
                        $validated['deficiency']
                    );
                $lockedApplication->user->notify($notification);
            }

            $auditAction = match ($validated['action']) {
                'verify' => 'verified',
                'request_upload' => 'requested',
                default => 'flagged',
            };

            AuditLog::record(
                $auditAction,
                'document_verification',
                'Application #'.$lockedApplication->id.' '.$reason.'.'
            );
        });

        $message = match ($validated['action']) {
            'verify' => 'Documents verified. The application status is now Verified.',
            'request_upload' => 'A replacement upload was requested. The application is marked Incomplete Docs.',
            default => 'The deficiency was saved. The application is marked Incomplete Docs.',
        };

        return redirect()->route('admin.document-verification.certi')->with('success', $message);
    }

    public function previewSupportingDocument(Application $application, int $index): StreamedResponse
    {
        $path = $application->documents[$index] ?? abort(404);

        return $this->inlineDocumentResponse($path);
    }

    public function previewValidId(Application $application): StreamedResponse
    {
        abort_unless($application->valid_id_path && $application->valid_id_submitted_at, 404);

        return $this->inlineDocumentResponse($application->valid_id_path);
    }

    private function inlineDocumentResponse(string $path): StreamedResponse
    {
        $localDisk = Storage::disk('local');
        if ($localDisk->exists($path)) {
            return $localDisk->response($path, basename($path), [], 'inline');
        }

        $publicDisk = Storage::disk('public');
        abort_unless($publicDisk->exists($path), 404);

        return $publicDisk->response($path, basename($path), [], 'inline');
    }
}
