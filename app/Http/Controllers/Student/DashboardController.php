<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\InterviewBooking;
use App\Models\Scholarship;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index(): View
    {
        $student = auth()->user();
        $latestApplication = $student->applications()
            ->with('scholarship')
            ->latest()
            ->first();
        $applicationsCount = $student->applications()->count();
        $activeScholarshipsCount = Scholarship::where('status', 'active')->count();
        $interviewBooking = $latestApplication
            ? InterviewBooking::with('interview')
                ->where('application_id', $latestApplication->id)
                ->first()
            : null;
        $assignedInterview = $latestApplication
            ? Interview::where('application_id', $latestApplication->id)
                ->where('barangay_id', $student->barangay_id)
                ->whereIn('status', ['scheduled', 'completed'])
                ->latest('starts_at')
                ->first()
            : null;
        $bookingInterview = $interviewBooking?->interview;
        $activeInterview = $assignedInterview
            && $assignedInterview->status === 'scheduled'
            && $assignedInterview->starts_at->isFuture()
                ? $assignedInterview
                : ($bookingInterview
                    && $bookingInterview->status === 'scheduled'
                    && $bookingInterview->starts_at->isFuture()
                        ? $bookingInterview
                        : null);
        $interviewCompleted = $assignedInterview?->status === 'completed'
            || $bookingInterview?->status === 'completed';
        $attachments = collect($latestApplication?->documents ?? [])
            ->values()
            ->map(function (string $path, int $index): array {
                return [
                    'index' => $index,
                    'label' => 'Document '.($index + 1),
                    'available' => Storage::disk('local')->exists($path)
                        || Storage::disk('public')->exists($path),
                ];
            });
        $progress = [];

        if ($latestApplication) {
            $status = $latestApplication->status;
            $decisionResolved = in_array($status, ['Approved', 'Rejected'], true);
            $verificationComplete = in_array($status, ['Verified', 'Shortlisted', 'Approved', 'Rejected'], true);
            $interviewRelevant = in_array($status, ['Verified', 'Shortlisted'], true);
            $interviewStageComplete = $decisionResolved || $interviewCompleted;

            $progress = [
                [
                    'label' => 'Submitted',
                    'detail' => 'Submitted '.$latestApplication->created_at?->format('M d, Y'),
                    'state' => 'complete',
                ],
                [
                    'label' => 'Verification',
                    'detail' => $verificationComplete ? 'Review completed' : $status,
                    'state' => $verificationComplete ? 'complete' : 'current',
                ],
                [
                    'label' => 'Interview',
                    'detail' => $activeInterview
                        ? $activeInterview->starts_at->format('M d, Y · g:i A')
                        : ($interviewCompleted
                            ? 'Completed'
                                : ($interviewRelevant ? 'Awaiting admin scheduling' : 'Pending')),
                    'state' => $interviewStageComplete
                        ? 'complete'
                        : ($interviewRelevant ? 'current' : 'pending'),
                ],
                [
                    'label' => 'Decision',
                    'detail' => $decisionResolved ? $status : 'Pending',
                    'state' => $decisionResolved
                        ? 'complete'
                        : ($interviewCompleted ? 'current' : 'pending'),
                ],
            ];
        }
        return view('student.dashboard', compact(
            'latestApplication',
            'applicationsCount',
            'activeScholarshipsCount',
            'attachments',
            'activeInterview',
            'interviewCompleted',
            'progress',
        ));
    }
}
