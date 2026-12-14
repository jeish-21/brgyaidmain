<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ReportDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly ReportDataService $reports) {}

    public function index(Request $request): View
    {
        $filters = $this->reports->validatedFilters($request);

        return view('admin.reports.index', $this->reports->dashboardData($filters));
    }

    public function totalDisbursed(Request $request): View
    {
        return $this->detail($request, 'total-disbursed', 'Confirmed disbursements');
    }

    public function activeBeneficiaries(Request $request): View
    {
        return $this->detail($request, 'active-beneficiaries', 'Approved beneficiary applications');
    }

    public function gwaAnalysis(Request $request): View
    {
        return $this->detail($request, 'average-gwa', 'Academic merit analysis');
    }

    public function renewalAnalysis(Request $request): View
    {
        return $this->detail($request, 'renewal', 'Renewal and retention analysis');
    }

    public function masterlist(Request $request): View
    {
        $filters = $this->reports->validatedFilters($request);

        return view('admin.reports.masterlist-print', [
            'filters' => $filters,
            'generatedAt' => now(),
            'applications' => $this->reports->approvedApplicationsQuery($filters, true)
                ->orderBy('full_name')
                ->get(),
        ]);
    }

    private function detail(Request $request, string $report, string $title): View
    {
        $filters = $this->reports->validatedFilters($request);

        return view('admin.reports.detail', [
            ...$this->reports->dashboardData($filters),
            'report' => $report,
            'title' => $title,
        ]);
    }
}
