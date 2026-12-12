<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppSetting;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Rules\AcademicYear;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $applications = Application::with('scholarship')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('student.applications.index', compact('applications'));
    }

    public function uploadIdLatest(): RedirectResponse
    {
        $application = Application::where('user_id', auth()->id())->latest()->first();

        if (! $application) {
            return redirect()->route('student.applications.create')
                ->with('error', 'Create an application before uploading your ID.');
        }

        return redirect()->route('student.applications.valid-id.edit', $application);
    }

    public function editValidId(Application $application): View
    {
        $this->ensureOwner($application);

        return view('student.applications.upload-id', [
            'application' => $application,
            'idTypes' => Application::VALID_ID_TYPES,
        ]);
    }

    public function updateValidId(Request $request, Application $application): RedirectResponse
    {
        $this->ensureOwner($application);

        $validated = $request->validate([
            'intent' => ['required', Rule::in(['draft', 'submit'])],
            'valid_id_type' => [
                'nullable',
                'required_if:intent,submit',
                Rule::in(array_keys(Application::VALID_ID_TYPES)),
            ],
            'valid_id_number' => ['nullable', 'required_if:intent,submit', 'string', 'max:100'],
            'valid_id_expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
            'valid_id_file' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'],
        ]);

        if ($validated['intent'] === 'submit'
            && ! $request->hasFile('valid_id_file')
            && ! $application->valid_id_path) {
            throw ValidationException::withMessages([
                'valid_id_file' => 'Upload a clear photo or scan of your valid ID before submitting.',
            ]);
        }

        $newPath = $request->file('valid_id_file')?->store('application_valid_ids/'.$application->id, 'local');
        if ($request->hasFile('valid_id_file') && ! $newPath) {
            throw new RuntimeException('The valid ID document could not be stored.');
        }

        $oldPath = $application->valid_id_path;

        try {
            DB::transaction(function () use ($application, $validated, $newPath): void {
                $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
                $this->ensureOwner($lockedApplication);

                $lockedApplication->update([
                    'valid_id_path' => $newPath ?? $lockedApplication->valid_id_path,
                    'valid_id_type' => $validated['valid_id_type'] ?? null,
                    'valid_id_number' => $validated['valid_id_number'] ?? null,
                    'valid_id_expiration_date' => $validated['valid_id_expiration_date'] ?? null,
                    'valid_id_saved_at' => now(),
                    'valid_id_submitted_at' => $validated['intent'] === 'submit' ? now() : null,
                ]);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredDocumentsAfterFailure($newPath ? [$newPath] : []);
            throw $exception;
        }

        if ($newPath && $oldPath && $oldPath !== $newPath && ! Storage::disk('local')->delete($oldPath)) {
            throw new RuntimeException('The replaced valid ID document could not be deleted.');
        }

        $message = $validated['intent'] === 'submit'
            ? 'Your valid ID has been submitted for verification.'
            : 'Your valid ID information has been saved as a draft.';

        return redirect()->route('student.applications.valid-id.edit', $application)
            ->with('success', $message)
            ->with('validIdSubmitted', $validated['intent'] === 'submit');
    }

    public function downloadValidId(Application $application): StreamedResponse
    {
        $this->ensureOwner($application);
        $path = $application->valid_id_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, basename($path));
    }

    public function create(): View
    {
        $barangayId = auth()->user()->barangay_id;
        $barangays = Barangay::where('is_active', true)->orderBy('name')->get();
        $scholarships = $barangayId ? $this->activeScholarshipsFor($barangayId) : collect();
        $activeAcademicYear = $barangayId
            ? AppSetting::getValue('active_academic_year', $this->currentAcademicYear(), $barangayId)
            : $this->currentAcademicYear();
        $submissionWindow = $this->submissionWindow($barangayId);

        return view('student.applications.create', compact('barangays', 'scholarships', 'activeAcademicYear', 'submissionWindow'));
    }

    public function availableScholarships(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'barangay_id' => ['required', 'integer', Rule::exists('barangays', 'id')->where('is_active', true)],
        ]);
        $barangayId = (int) $validated['barangay_id'];
        $student = $request->user()->fresh();

        if ($student->barangay_id && $student->barangay_id !== $barangayId) {
            abort(403);
        }

        return response()->json(
            $this->activeScholarshipsFor($barangayId)
                ->map(fn (Scholarship $scholarship): array => [
                    'id' => $scholarship->id,
                    'name' => $scholarship->name,
                    'scholarship_type' => $scholarship->scholarship_type,
                ])
                ->values()
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedApplication($request, $request->user()->barangay_id);
        $this->ensureSubmissionWindowOpen((int) $validated['barangay_id']);
        $barangay = Barangay::where('is_active', true)->findOrFail($validated['barangay_id']);
        $documents = $this->storeDocuments($request);

        try {
            DB::transaction(function () use ($request, $validated, $barangay, $documents): void {
                $student = $request->user()->newQuery()->whereKey($request->user()->getKey())->lockForUpdate()->firstOrFail();
                $this->ensureBarangayAssignment($student->barangay_id, $barangay->id);
                $student->forceFill(['barangay_id' => $barangay->id])->save();
                $scholarship = $this->findActiveScholarship($validated['scholarship_id'], $barangay->id);

                Application::create([
                    ...$this->applicationFields($validated, $barangay->name),
                    'user_id' => $student->id,
                    'barangay_id' => $barangay->id,
                    'scholarship_id' => $scholarship->id,
                    'scholarship_type' => $scholarship->scholarship_type,
                    'documents' => $documents,
                    'status' => 'Document Review',
                ]);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredDocumentsAfterFailure($documents);
            throw $exception;
        }

        return redirect()->route('student.applications.index')
            ->with('success', 'Application submitted successfully.');
    }

    public function show(Application $application): View
    {
        $this->ensureOwner($application);
        $application->load('scholarship');

        return view('student.applications.show', compact('application'));
    }

    public function downloadDocument(Application $application, int $index): StreamedResponse
    {
        $this->ensureOwner($application);
        $path = $application->documents[$index] ?? abort(404);

        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            return $disk->download($path, basename($path));
        }

        $legacyDisk = Storage::disk('public');
        abort_unless($legacyDisk->exists($path), 404);

        return $legacyDisk->download($path, basename($path));
    }

    public function edit(Application $application): View
    {
        $this->ensureOwner($application);
        $barangayId = auth()->user()->barangay_id ?? $application->barangay_id;
        $barangays = Barangay::where('is_active', true)->orderBy('name')->get();
        $scholarships = $barangayId ? $this->activeScholarshipsFor($barangayId) : collect();
        $activeAcademicYear = $barangayId
            ? AppSetting::getValue('active_academic_year', $this->currentAcademicYear(), $barangayId)
            : $this->currentAcademicYear();

        return view('student.applications.edit', compact('application', 'barangays', 'scholarships', 'activeAcademicYear'));
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $this->ensureOwner($application);
        $barangayId = $request->user()->barangay_id ?? $application->barangay_id;
        if (! $barangayId || ($application->barangay_id && $application->barangay_id !== $barangayId)) {
            abort(403);
        }

        $validated = $this->validatedApplication($request, $barangayId);
        $barangay = Barangay::where('is_active', true)->findOrFail($validated['barangay_id']);
        $newDocuments = $this->storeDocuments($request);
        $documents = array_merge($application->documents ?? [], $newDocuments);

        try {
            DB::transaction(function () use ($request, $application, $validated, $barangay, $documents): void {
                $student = $request->user()->newQuery()->whereKey($request->user()->getKey())->lockForUpdate()->firstOrFail();
                $this->ensureBarangayAssignment($student->barangay_id, $barangay->id);
                $student->forceFill(['barangay_id' => $barangay->id])->save();
                $scholarship = $this->findActiveScholarship($validated['scholarship_id'], $barangay->id);

                $application->update([
                    ...$this->applicationFields($validated, $barangay->name),
                    'barangay_id' => $barangay->id,
                    'scholarship_id' => $scholarship->id,
                    'scholarship_type' => $scholarship->scholarship_type,
                    'documents' => $documents,
                ]);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredDocumentsAfterFailure($newDocuments);
            throw $exception;
        }

        return redirect()->route('student.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $this->ensureOwner($application);
        $documents = array_merge($application->documents ?? [], array_filter([$application->valid_id_path]));
        DB::transaction(function () use ($application): void {
            $application->delete();
        });
        $this->deleteDocuments($documents);

        return redirect()->route('student.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    private function validatedApplication(Request $request, ?int $fixedBarangayId = null): array
    {
        $selectedBarangayId = (int) $request->input('barangay_id', $fixedBarangayId ?? 0);
        $barangayRules = [
            'required',
            'integer',
            Rule::exists('barangays', 'id')->where('is_active', true),
        ];
        if ($fixedBarangayId) {
            $barangayRules[] = Rule::in([$fixedBarangayId]);
        }

        $validated = $request->validate([
            'barangay_id' => $barangayRules,
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'scholarship_id' => [
                'required',
                Rule::exists('scholarships', 'id')
                    ->where('status', 'active')
                    ->where(function ($query) use ($selectedBarangayId): void {
                        $query->where('barangay_id', $selectedBarangayId)->orWhereNull('barangay_id');
                    }),
            ],
            'school' => ['required', 'string', 'max:255'],
            'course' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', new AcademicYear],
            'year_level' => ['nullable', 'string', 'max:50'],
            'gwa' => ['required', 'string', 'max:10'],
            'gwa_scale' => ['required', Rule::in(array_keys(Application::STUDENT_GWA_SCALES))],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf', 'max:10240'],
        ]);
        $this->validateGwaValue($validated['gwa'], $validated['gwa_scale']);

        return $validated;
    }

    private function validateGwaValue(string $gwa, string $scale): void
    {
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

    private function ensureSubmissionWindowOpen(?int $barangayId): void
    {
        $window = $this->submissionWindow($barangayId);
        if ($window['open']) {
            return;
        }

        throw ValidationException::withMessages([
            'application_period' => $window['message'],
        ]);
    }

    private function submissionWindow(?int $barangayId): array
    {
        $start = $barangayId
            ? AppSetting::getValue('application_start_date', '', $barangayId)
            : '';
        $deadline = $barangayId
            ? AppSetting::getValue('student_submission_deadline', '', $barangayId)
            : '';
        $today = today()->toDateString();
        $message = null;
        if ($start !== '' && $today < $start) {
            $message = 'Applications open on '.$start.'.';
        } elseif ($deadline !== '' && $today > $deadline) {
            $message = 'The submission deadline has passed. Contact the Barangay Admin if you believe an exception applies.';
        }

        return [
            'start' => $start ?: null,
            'deadline' => $deadline ?: null,
            'open' => $message === null,
            'message' => $message,
        ];
    }

    private function currentAcademicYear(): string
    {
        $startYear = today()->month < 6 ? today()->year - 1 : today()->year;

        return $startYear.'-'.($startYear + 1);
    }

    private function activeScholarshipsFor(int $barangayId)
    {
        return Scholarship::where('status', 'active')
            ->where(function ($query) use ($barangayId): void {
                $query->where('barangay_id', $barangayId)->orWhereNull('barangay_id');
            })
            ->orderBy('name')
            ->get();
    }

    private function findActiveScholarship(int $scholarshipId, int $barangayId): Scholarship
    {
        return Scholarship::where('status', 'active')
            ->where(function ($query) use ($barangayId): void {
                $query->where('barangay_id', $barangayId)->orWhereNull('barangay_id');
            })
            ->findOrFail($scholarshipId);
    }

    private function ensureBarangayAssignment(?int $assignedBarangayId, int $selectedBarangayId): void
    {
        if ($assignedBarangayId && $assignedBarangayId !== $selectedBarangayId) {
            throw ValidationException::withMessages([
                'barangay_id' => 'Your account is already assigned to another barangay. Contact the Super Admin if this is incorrect.',
            ]);
        }
    }

    private function storeDocuments(Request $request): array
    {
        $paths = [];

        try {
            foreach ($request->file('documents', []) as $file) {
                $path = $file->store('application_documents', 'local');
                if (! $path) {
                    throw new RuntimeException('An application document could not be stored.');
                }

                $paths[] = $path;
            }
        } catch (Throwable $exception) {
            $this->cleanupStoredDocumentsAfterFailure($paths);
            throw $exception;
        }

        return $paths;
    }

    private function cleanupStoredDocumentsAfterFailure(array $paths): void
    {
        if ($paths === []) {
            return;
        }

        try {
            if (! Storage::disk('local')->delete($paths)) {
                throw new RuntimeException('One or more newly uploaded application documents could not be cleaned up.');
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function deleteDocuments(array $paths): void
    {
        foreach ($paths as $path) {
            foreach (['local', 'public'] as $diskName) {
                $disk = Storage::disk($diskName);
                if ($disk->exists($path) && ! $disk->delete($path)) {
                    throw new RuntimeException('An application document could not be deleted: '.$path);
                }
            }
        }
    }

    private function ensureOwner(Application $application): void
    {
        abort_unless($application->user_id === auth()->id(), 404);
    }
}
