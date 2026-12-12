<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function index(): View
    {
        $applications = Application::with('scholarship')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.applications.status', compact('applications'));
    }
}
