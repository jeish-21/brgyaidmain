<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Interview;
use App\Models\InterviewBooking;
use App\Notifications\StudentPortalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InterviewScheduleController extends Controller
{
    private const ELIGIBLE_APPLICATION_STATUSES = ['Verified', 'Shortlisted'];

    public function index(): View
    {
        $application = Application::where('user_id', auth()->id())
            ->latest()
            ->first();

        $booking = $application
            ? InterviewBooking::with('interview')
                ->where('application_id', $application->id)
                ->first()
            : null;

        $assignedInterview = $application
            ? Interview::where('application_id', $application->id)
                ->where('barangay_id', auth()->user()->barangay_id)
                ->where('status', 'scheduled')
                ->where('starts_at', '>=', now())
                ->first()
            : null;

        $slots = Interview::query()
            ->withCount('bookings')
            ->where('barangay_id', auth()->user()->barangay_id)
            ->whereNull('application_id')
            ->where('status', 'scheduled')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get()
            ->filter(fn (Interview $interview): bool => $interview->capacity > $interview->bookings_count);

        return view('student.editsched', [
            'application' => $application,
            'booking' => $booking,
            'assignedInterview' => $assignedInterview,
            'slots' => $slots,
            'canBook' => $application
                && ! $assignedInterview
                && in_array($application->status, self::ELIGIBLE_APPLICATION_STATUSES, true),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'interview_id' => ['required', 'integer', 'exists:interviews,id'],
            'return_to' => ['nullable', 'in:dashboard,schedule'],
        ]);
        $returnTo = $validated['return_to'] ?? 'schedule';

        $application = Application::where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        $bookingAction = DB::transaction(function () use ($validated, $application): string {
            $lockedApplication = Application::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();
            if (! in_array($lockedApplication->status, self::ELIGIBLE_APPLICATION_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'interview_id' => 'Interview booking is available after your application is verified or shortlisted.',
                ]);
            }

            if (Interview::where('application_id', $lockedApplication->id)
                ->where('status', 'scheduled')
                ->where('starts_at', '>=', now())
                ->exists()) {
                throw ValidationException::withMessages([
                    'interview_id' => 'Your application already has an interview assigned by the program.',
                ]);
            }

            $interview = Interview::whereKey($validated['interview_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($interview->status !== 'scheduled'
                || $interview->starts_at->isPast()
                || $interview->application_id !== null) {
                throw ValidationException::withMessages([
                    'interview_id' => 'This interview slot is no longer available.',
                ]);
            }

            $booking = InterviewBooking::where('application_id', $lockedApplication->id)
                ->lockForUpdate()
                ->first();

            $auditAction = 'booked';
            if ($booking?->interview_id !== $interview->id) {
                $occupiedSeats = InterviewBooking::where('interview_id', $interview->id)->count();
                if ($occupiedSeats >= $interview->capacity) {
                    throw ValidationException::withMessages([
                        'interview_id' => 'This interview slot has reached capacity.',
                    ]);
                }

                if ($booking) {
                    $booking->update([
                        'interview_id' => $interview->id,
                        'rescheduled_at' => now(),
                    ]);
                    $auditAction = 'rescheduled';
                } else {
                    InterviewBooking::create([
                        'interview_id' => $interview->id,
                        'application_id' => $lockedApplication->id,
                    ]);
                }
            } else {
                return 'unchanged';
            }

            AuditLog::record($auditAction, 'interviews', 'Interview slot '.$auditAction.' for application #'.$lockedApplication->id.'.');

            return $auditAction;
        });

        $booking = InterviewBooking::with(['application', 'interview'])
            ->where('application_id', $application->id)
            ->firstOrFail();

        if ($bookingAction !== 'unchanged') {
            $request->user()->notify(StudentPortalNotification::interviewBooked(
                $booking->application,
                $booking->interview,
                $bookingAction === 'rescheduled'
            ));
        }

        return redirect()
            ->route($returnTo === 'dashboard' ? 'student.dashboard' : 'student.applications.editsched')
            ->with('success', 'Your interview booking has been saved.')
            ->with('interviewBookingSuccess', true)
            ->with('interviewBookingAction', $bookingAction);
    }
}
