<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Interview;
use App\Models\InterviewBooking;
use App\Models\InterviewEvaluation;
use App\Notifications\StudentPortalNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InterviewController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Interview::STATUSES)],
            'room' => ['nullable', 'string', 'max:150'],
            'interview_id' => ['nullable', 'integer'],
            'application_id' => ['nullable', 'integer'],
        ]);
        $filters['search'] = trim($filters['search'] ?? '');
        $date = Carbon::createFromFormat('Y-m-d', $filters['date'] ?? today()->toDateString())->startOfDay();
        $dayQuery = Interview::with(['application', 'bookings.application', 'evaluations'])
            ->whereDate('starts_at', $date->toDateString());
        $roomOptions = (clone $dayQuery)->select('venue')->distinct()->orderBy('venue')->pluck('venue');
        $filteredQuery = (clone $dayQuery)
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['room'] ?? null, fn (Builder $query, string $room) => $query->where('venue', $room))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $matchApplicant = function (Builder $applicantQuery) use ($search): void {
                        $applicantQuery->where('full_name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    };

                    $searchQuery->whereHas('application', $matchApplicant)
                        ->orWhereHas('bookings.application', $matchApplicant);

                    if (ctype_digit($search)) {
                        $searchQuery->orWhere(
                            $searchQuery->getModel()->getQualifiedKeyName(),
                            (int) $search
                        );
                    }
                });
            });

        $dayInterviews = (clone $dayQuery)->orderBy('starts_at')->get();
        $interviews = $filteredQuery->orderBy('starts_at')->get();
        $dayAppointments = $this->appointmentsFor($dayInterviews);
        $appointments = $this->appointmentsFor($interviews);
        $search = $filters['search'];
        if ($search !== '') {
            $appointments = $appointments->filter(function (array $appointment) use ($search): bool {
                $application = $appointment['application'];
                $matchesApplicant = stripos($application->full_name, $search) !== false
                    || stripos($application->email ?? '', $search) !== false;
                $matchesId = ctype_digit($search)
                    && ((int) $appointment['interview']->id === (int) $search
                        || (int) $application->id === (int) $search);

                return $matchesApplicant || $matchesId;
            })->values();
        }
        $selectedAppointment = $appointments->first(function (array $appointment) use ($filters): bool {
            return (int) $appointment['interview']->id === (int) ($filters['interview_id'] ?? 0)
                && (int) ($appointment['application']?->id ?? 0) === (int) ($filters['application_id'] ?? 0);
        }) ?? $appointments->first();
        $availableSlots = Interview::withCount('bookings')
            ->where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->whereNull('application_id')
            ->orderBy('starts_at')
            ->get()
            ->filter(fn ($slot): bool => $slot->capacity > $slot->bookings_count)
            ->values();
        $completedCount = $dayAppointments->filter(fn (array $appointment): bool => $appointment['evaluation']?->attendance_status === 'attended')->count();
        $noShowCount = $dayAppointments->filter(fn (array $appointment): bool => $appointment['evaluation']?->attendance_status === 'no_show')->count();
        $rescheduledCount = AuditLog::query()
            ->where('module', 'interviews')
            ->where('action', 'rescheduled')
            ->whereDate('created_at', $date->toDateString())
            ->count();
        $auditLogs = $selectedAppointment && $selectedAppointment['application']
            ? AuditLog::query()
                ->where('module', 'interviews')
                ->where('description', 'like', '%application #'.$selectedAppointment['application']->id.'%')
                ->latest()
                ->limit(8)
                ->get()
            : collect();

        return view('admin.interviews.index', [
            'date' => $date,
            'filters' => $filters,
            'roomOptions' => $roomOptions,
            'appointments' => $appointments,
            'scheduledCount' => $dayAppointments->filter(fn (array $appointment): bool => $appointment['interview']->status === 'scheduled')->count(),
            'completedCount' => $completedCount,
            'noShowCount' => $noShowCount,
            'rescheduledCount' => $rescheduledCount,
            'awaitingCount' => $dayAppointments->filter(fn (array $appointment): bool => $appointment['interview']->status === 'scheduled' && $appointment['evaluation'] === null)->count(),
            'activePanelCount' => $dayInterviews->where('status', 'scheduled')->pluck('venue')->unique()->count(),
            'selectedAppointment' => $selectedAppointment,
            'availableSlots' => $availableSlots,
            'auditLogs' => $auditLogs,
        ]);
    }

    public function saveEvaluation(Request $request, Interview $interview, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['evaluate', 'no_show'])],
            'score' => ['nullable', 'required_if:action,evaluate', 'numeric', 'min:0', 'max:100'],
            'outcome' => ['nullable', 'required_if:action,evaluate', Rule::in(['recommended', 'not_recommended'])],
            'notes' => ['nullable', 'string', 'max:3000'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $noShowState = DB::transaction(function () use ($request, $interview, $application, $validated): array {
            $lockedInterview = Interview::whereKey($interview->id)->lockForUpdate()->firstOrFail();
            $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            $isParticipant = $lockedInterview->application_id === $lockedApplication->id
                || $lockedInterview->bookings()->where('application_id', $lockedApplication->id)->exists();
            abort_unless($isParticipant, 404);

            $isNoShow = $validated['action'] === 'no_show';
            $evaluation = InterviewEvaluation::where('interview_id', $lockedInterview->id)
                ->where('application_id', $lockedApplication->id)
                ->lockForUpdate()
                ->first();
            $wasAlreadyNoShow = $evaluation?->attendance_status === 'no_show';
            $evaluation ??= new InterviewEvaluation([
                'interview_id' => $lockedInterview->id,
                'application_id' => $lockedApplication->id,
            ]);
            $evaluation->fill([
                'evaluated_by' => $request->user()->id,
                'score' => $isNoShow ? null : $validated['score'],
                'outcome' => $isNoShow ? null : $validated['outcome'],
                'attendance_status' => $isNoShow ? 'no_show' : 'attended',
                'notes' => $validated['notes'] ?? null,
            ])->save();

            if (! $isNoShow || ! $wasAlreadyNoShow) {
                AuditLog::record(
                    $isNoShow ? 'no_show' : 'evaluated',
                    'interviews',
                    'Interview #'.$lockedInterview->id.' '.($isNoShow ? 'marked no-show for' : 'evaluated for')
                        .' application #'.$lockedApplication->id.'.'
                );
            }

            return ['should_notify_student' => $isNoShow && ! $wasAlreadyNoShow];
        });

        $studentNotified = $noShowState['should_notify_student'] && $application->user?->role === 'student';
        if ($studentNotified) {
            $application->user->notify(StudentPortalNotification::interviewNoShow($application));
        }

        $redirect = redirect()->route('admin.interviews.index', [
            'date' => $validated['date'],
            'interview_id' => $interview->id,
            'application_id' => $application->id,
        ])->with('success', $validated['action'] === 'no_show'
            ? 'The applicant was marked as a no-show.'
            : 'Interview evaluation saved.');

        if ($validated['action'] === 'no_show') {
            $redirect->with('noShowConfirmation', true)
                ->with('noShowStudentNotified', $studentNotified);
        }

        return $redirect;
    }

    public function reschedule(Request $request, Interview $interview, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'new_interview_id' => ['required', 'integer', 'exists:interviews,id'],
        ]);

        $newInterview = DB::transaction(function () use ($interview, $application, $validated): Interview {
            $lockedCurrent = Interview::whereKey($interview->id)->lockForUpdate()->firstOrFail();
            $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            $isParticipant = $lockedCurrent->application_id === $lockedApplication->id
                || $lockedCurrent->bookings()->where('application_id', $lockedApplication->id)->exists();
            abort_unless($isParticipant, 404);

            $evaluation = InterviewEvaluation::where('interview_id', $lockedCurrent->id)
                ->where('application_id', $lockedApplication->id)
                ->first();
            if ($evaluation && $evaluation->attendance_status === 'attended') {
                throw ValidationException::withMessages([
                    'new_interview_id' => 'An applicant with a completed evaluation cannot be rescheduled.',
                ]);
            }

            $newInterview = Interview::whereKey($validated['new_interview_id'])->lockForUpdate()->firstOrFail();
            if ($newInterview->status !== 'scheduled'
                || $newInterview->starts_at->isPast()
                || $newInterview->application_id !== null
                || $newInterview->id === $lockedCurrent->id) {
                throw ValidationException::withMessages([
                    'new_interview_id' => 'Choose an available future interview slot.',
                ]);
            }

            $occupiedSeats = $newInterview->bookings()->count();
            if ($occupiedSeats >= $newInterview->capacity) {
                throw ValidationException::withMessages([
                    'new_interview_id' => 'The selected interview slot has reached capacity.',
                ]);
            }

            $booking = InterviewBooking::where('application_id', $lockedApplication->id)
                ->lockForUpdate()
                ->first();
            if ($booking) {
                $booking->update([
                    'interview_id' => $newInterview->id,
                    'rescheduled_at' => now(),
                ]);
            } else {
                $lockedCurrent->update(['application_id' => null]);
                InterviewBooking::create([
                    'interview_id' => $newInterview->id,
                    'application_id' => $lockedApplication->id,
                    'rescheduled_at' => now(),
                ]);
            }

            AuditLog::record(
                'rescheduled',
                'interviews',
                'Interview moved from slot #'.$lockedCurrent->id.' to slot #'.$newInterview->id
                    .' for application #'.$lockedApplication->id.'.'
            );

            return $newInterview;
        });

        $studentNotified = $application->user?->role === 'student';
        if ($studentNotified) {
            $application->user->notify(
                StudentPortalNotification::interviewScheduled($application, $newInterview, true)
            );
        }

        return redirect()->route('admin.interviews.index', [
            'date' => $newInterview->starts_at->toDateString(),
            'interview_id' => $validated['new_interview_id'],
            'application_id' => $application->id,
        ])
            ->with('success', 'Interview appointment rescheduled.')
            ->with('rescheduleConfirmation', true)
            ->with('rescheduleStudentNotified', $studentNotified);
    }

    public function create(): View
    {
        return $this->form(new Interview);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureApplicationIsNotAlreadyScheduled($data['application_id'] ?? null);
        $this->ensureNoRoomConflict($data);
        $data['created_by'] = $request->user()->id;
        $interview = Interview::create($data)->load('application.user');
        if ($interview->application?->user?->role === 'student') {
            $interview->application->user->notify(
                StudentPortalNotification::interviewScheduled($interview->application, $interview)
            );
        }

        return redirect()->route('admin.interviews.index')->with('success', 'Interview slot created.');
    }

    public function edit(Interview $interview): View
    {
        return $this->form($interview);
    }

    public function update(Request $request, Interview $interview): RedirectResponse
    {
        $data = $this->validated($request);
        if (($data['application_id'] ?? null) !== $interview->application_id) {
            $this->ensureApplicationIsNotAlreadyScheduled($data['application_id'] ?? null, $interview);
        }
        $this->ensureNoRoomConflict($data, $interview);
        $interview->update($data);
        if ($interview->wasChanged(['application_id', 'starts_at', 'ends_at', 'venue', 'status'])) {
            $interview->load('application.user');
            if ($interview->application?->user?->role === 'student') {
                $interview->application->user->notify(
                    StudentPortalNotification::interviewScheduled($interview->application, $interview)
                );
            }
        }

        return redirect()->route('admin.interviews.index')->with('success', 'Interview slot updated.');
    }

    public function destroy(Interview $interview): RedirectResponse
    {
        $interview->bookings()->delete();
        $interview->evaluations()->delete();
        $interview->delete();

        return redirect()->route('admin.interviews.index')->with('success', 'Interview slot deleted.');
    }

    private function form(Interview $interview): View
    {
        return view('admin.interviews.form', [
            'interview' => $interview,
            'applications' => Application::orderBy('full_name')->get(['id', 'full_name', 'email']),
            'statuses' => Interview::STATUSES,
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'application_id' => ['nullable', 'integer', 'exists:applications,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'venue' => ['required', 'string', 'max:150'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:'.implode(',', Interview::STATUSES)],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function ensureApplicationIsNotAlreadyScheduled(?int $applicationId, ?Interview $ignore = null): void
    {
        if (! $applicationId) {
            return;
        }

        $hasBooking = InterviewBooking::where('application_id', $applicationId)->exists();
        $assignedInterview = Interview::where('application_id', $applicationId)
            ->where('status', 'scheduled')
            ->where('starts_at', '>=', now())
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists();

        if ($hasBooking || $assignedInterview) {
            throw ValidationException::withMessages([
                'application_id' => 'This application already has an interview assigned or booked.',
            ]);
        }
    }

    private function appointmentsFor(EloquentCollection $interviews): Collection
    {
        return $interviews->flatMap(function (Interview $interview): array {
            $applications = collect([$interview->application])
                ->merge($interview->bookings->pluck('application'))
                ->filter()
                ->unique('id');

            if ($applications->isEmpty()) {
                return [[
                    'interview' => $interview,
                    'application' => null,
                    'evaluation' => null,
                    'booking' => null,
                ]];
            }

            return $applications->map(function (Application $application) use ($interview): array {
                $booking = $interview->bookings->firstWhere('application_id', $application->id);

                return [
                    'interview' => $interview,
                    'application' => $application,
                    'evaluation' => $interview->evaluations->firstWhere('application_id', $application->id),
                    'booking' => $booking,
                ];
            })->all();
        })->values();
    }

    private function ensureNoRoomConflict(array $data, ?Interview $ignore = null): void
    {
        if ($data['status'] !== 'scheduled') {
            return;
        }

        $hasConflict = Interview::where('venue', $data['venue'])
            ->where('status', 'scheduled')
            ->where('starts_at', '<', Carbon::parse($data['ends_at']))
            ->where('ends_at', '>', Carbon::parse($data['starts_at']))
            ->when($ignore, fn (Builder $query) => $query->whereKeyNot($ignore->getKey()))
            ->exists();

        if ($hasConflict) {
            throw ValidationException::withMessages([
                'venue' => 'This room already has an interview scheduled during that time.',
            ]);
        }
    }
}
