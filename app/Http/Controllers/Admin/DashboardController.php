<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\BudgetTransaction;
use App\Models\Interview;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Main Dashboard
    public function index(): View
    {
        $pendingStatuses = ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'];
        $qualifiedStatuses = ['Verified', 'Shortlisted', 'Approved'];
        $allotted = (float) BudgetTransaction::where('type', 'allotment')->sum('amount');
        $disbursed = (float) BudgetTransaction::where('type', 'disbursement')->sum('amount');

        return view('admin.dashboard.dashboard', [
            'totalApplicants' => Application::count(),
            'pendingCount' => Application::whereIn('status', $pendingStatuses)->count(),
            'scheduledInterviewCount' => Interview::where('status', 'scheduled')->where('starts_at', '>=', now())->count(),
            'qualifiedCount' => Application::whereIn('status', $qualifiedStatuses)->count(),
            'allotted' => $allotted,
            'disbursed' => $disbursed,
            'balance' => $allotted - $disbursed,
            'utilization' => $allotted > 0 ? ($disbursed / $allotted) * 100 : 0,
            'verificationQueue' => Application::whereIn('status', $pendingStatuses)->latest()->limit(8)->get(),
            'qualifiedApplications' => Application::with('scholarship')
                ->whereIn('status', $qualifiedStatuses)
                ->latest()
                ->limit(5)
                ->get(),
            'recentApplications' => Application::with('scholarship')->latest()->limit(5)->get(),
            'recentAuditLogs' => AuditLog::with('actor')->latest()->limit(5)->get(),
            'upcomingInterviews' => Interview::with('application')
                ->where('status', 'scheduled')
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get(),
        ]);
    }

    // Pending Verification Page (pending.blade.php)
    public function pending(): RedirectResponse
    {
        return redirect()->route('admin.applications.index', ['scope' => 'pending']);
    }

    public function total(): RedirectResponse
    {
        return redirect()->route('admin.applications.index');
    }

    public function approve(): RedirectResponse
    {
        return redirect()->route('admin.applications.index', ['scope' => 'approved']);
    }

    public function allocated(): RedirectResponse
    {
        return redirect()->route('admin.budget.index');
    }

    public function interview(): RedirectResponse
    {
        return redirect()->route('admin.interviews.index');
    }

    public function qualified(): RedirectResponse
    {
        return redirect()->route('admin.applications.index', ['scope' => 'qualified']);
    }

    public function flag(): RedirectResponse
    {
        return redirect()->route('admin.applications.index', ['scope' => 'incomplete']);
    }

    public function request(): RedirectResponse
    {
        return redirect()->route('admin.applications.index', ['scope' => 'pending']);
    }

    public function editSchedule(): RedirectResponse
    {
        return redirect()->route('admin.interviews.index');
    }

    public function showApplicantDetails(): RedirectResponse
    {
        return redirect()->route('admin.applications.index');
    }
}