<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewBooking;
use Illuminate\View\View;

class InterviewScheduleController extends Controller
{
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
                ->first()
            : null;

        return view('student.editsched', [
            'application' => $application,
            'booking' => $booking,
            'assignedInterview' => $assignedInterview,
        ]);
    }
}
