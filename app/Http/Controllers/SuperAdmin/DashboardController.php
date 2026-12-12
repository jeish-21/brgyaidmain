<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\PasswordResetApproval;
use App\Models\StaffAccessRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $barangayFilters = $request->validate([
            'barangay_search' => ['nullable', 'string', 'max:100'],
            'barangay_status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
        $pendingApplicationStatuses = [
            'Document Review',
            'Pending Review',
            'Under Review',
            'Incomplete Docs',
        ];
        $applicationStatusCounts = Application::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $applicationStatusBreakdown = collect(Application::STATUSES)
            ->map(fn (string $status): array => [
                'status' => $status,
                'total' => (int) $applicationStatusCounts->get($status, 0),
            ])
            ->concat($applicationStatusCounts
                ->except(Application::STATUSES)
                ->map(fn ($total, $status): array => [
                    'status' => $status ?: 'Unclassified',
                    'total' => (int) $total,
                ])
                ->values());

        $barangayOverview = Barangay::query()
            ->withCount([
                'applications',
                'applications as pending_applications_count' => fn ($query) => $query->whereIn('status', $pendingApplicationStatuses),
                'users as admin_accounts_count' => fn ($query) => $query->where('role', 'admin'),
            ])
            ->when(
                $barangayFilters['barangay_search'] ?? null,
                fn ($query, string $search) => $query->where('name', 'like', '%'.$search.'%')
            )
            ->when(
                isset($barangayFilters['barangay_status']),
                fn ($query) => $query->where('is_active', $barangayFilters['barangay_status'] === 'active')
            )
            ->orderByDesc('pending_applications_count')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $roleLabels = [
            'student' => 'Students',
            'admin' => 'Barangay Admins',
            'superadmin' => 'Super Admins',
        ];
        $accountsByRole = collect($roleLabels)->map(function (string $label, string $role): array {
            $query = User::query()->where('role', $role);

            return [
                'role' => $label,
                'total' => (clone $query)->count(),
                'active' => (clone $query)->where('is_active', true)->count(),
                'inactive' => (clone $query)->where('is_active', false)->count(),
            ];
        })->values();

        $currentPeriodStart = now()->subDays(29)->startOfDay();
        $currentPeriodEnd = now()->endOfDay();
        $previousPeriodStart = $currentPeriodStart->copy()->subDays(30);
        $previousPeriodEnd = $currentPeriodStart->copy()->subSecond();
        $dailySubmissionCounts = Application::query()
            ->whereBetween('created_at', [$currentPeriodStart, $currentPeriodEnd])
            ->selectRaw('DATE(created_at) as trend_date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'trend_date');
        $dailySubmissions = collect(range(0, 29))->map(function (int $offset) use (
            $currentPeriodStart,
            $dailySubmissionCounts
        ): array {
            $date = $currentPeriodStart->copy()->addDays($offset);
            $key = $date->toDateString();

            return [
                'date' => $key,
                'label' => $date->format('M j'),
                'total' => (int) $dailySubmissionCounts->get($key, 0),
            ];
        });
        $current30DaySubmissions = (int) $dailySubmissionCounts->sum();
        $previous30DaySubmissions = Application::query()
            ->whereBetween('created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->count();
        $submissionChange = $current30DaySubmissions - $previous30DaySubmissions;
        $submissionChangePercent = $previous30DaySubmissions > 0
            ? ($submissionChange / $previous30DaySubmissions) * 100
            : null;

        $barangayChains = Barangay::query()->orderBy('name')->get(['id', 'name'])
            ->map(fn (Barangay $barangay): array => [
                'name' => $barangay->name,
                'integrity' => AuditLog::verifyChainForBarangay($barangay->id),
            ]);
        $systemChain = AuditLog::verifySystemChain();
        $brokenChains = $barangayChains
            ->filter(fn (array $chain): bool => ! $chain['integrity']['integrity_ok'])
            ->map(fn (array $chain): array => [
                'name' => $chain['name'],
                'first_invalid_id' => $chain['integrity']['first_invalid_id'],
            ])
            ->values();
        if (! $systemChain['integrity_ok']) {
            $brokenChains->prepend([
                'name' => 'System-wide events',
                'first_invalid_id' => $systemChain['first_invalid_id'],
            ]);
        }
        $checkedChains = $barangayChains->count() + 1;
        $recentRequests = StaffAccessRequest::with('user')
            ->where('status', 'pending')
            ->whereHas('user')
            ->oldest()
            ->limit(5)
            ->get();
        $oldestPendingRequest = $recentRequests->first();

        return view('superadmin.dashboard.index', [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'inactiveUsers' => User::where('is_active', false)->count(),
            'adminsWithoutBarangay' => User::where('role', 'admin')->whereNull('barangay_id')->count(),
            'totalApplications' => Application::count(),
            'pendingApplications' => Application::whereIn('status', $pendingApplicationStatuses)->count(),
            'applicationStatusBreakdown' => $applicationStatusBreakdown,
            'unassignedApplications' => Application::whereNull('barangay_id')->count(),
            'totalBarangays' => Barangay::count(),
            'activeBarangays' => Barangay::where('is_active', true)->count(),
            'inactiveBarangays' => Barangay::where('is_active', false)->count(),
            'barangayOverview' => $barangayOverview,
            'barangayFilters' => $barangayFilters,
            'accountsByRole' => $accountsByRole,
            'current30DaySubmissions' => $current30DaySubmissions,
            'previous30DaySubmissions' => $previous30DaySubmissions,
            'submissionChange' => $submissionChange,
            'submissionChangePercent' => $submissionChangePercent,
            'submissionPeriodLabel' => $currentPeriodStart->format('M j').' - '.now()->format('M j, Y'),
            'dailySubmissions' => $dailySubmissions,
            'maxDailySubmissions' => max(1, (int) $dailySubmissions->max('total')),
            'pendingRequests' => StaffAccessRequest::where('status', 'pending')->count(),
            'pendingPasswordResetApprovals' => PasswordResetApproval::where('status', 'pending')->count(),
            'oldestPendingRequest' => $oldestPendingRequest,
            'oldestPendingRequestDays' => $oldestPendingRequest
                ? (int) $oldestPendingRequest->created_at->diffInDays(now())
                : null,
            'todayActivity' => AuditLog::whereDate('created_at', today())->count(),
            'failedSignIns' => AuditLog::where('module', 'auth')
                ->where('action', 'failed_login')
                ->where('created_at', '>=', now()->subDay())
                ->count(),
            'checkedAuditChains' => $checkedChains,
            'verifiedAuditChains' => $checkedChains - $brokenChains->count(),
            'brokenAuditChains' => $brokenChains,
            'recentRequests' => $recentRequests,
            'recentActivity' => AuditLog::latest()->limit(8)->get(),
        ]);
    }
}
