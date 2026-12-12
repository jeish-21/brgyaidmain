<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotificationRead;
use App\Models\Application;
use App\Models\AppSetting;
use App\Models\BudgetTransaction;
use App\Models\Interview;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        $notifications = $this->notificationsForAdmin();
        $keys = $notifications->pluck('key')->all();
        $readKeys = AdminNotificationRead::where('user_id', auth()->id())
            ->whereIn('notification_key', $keys)
            ->pluck('notification_key')
            ->flip();
        $notifications = $notifications->map(function (array $notification) use ($readKeys): array {
            $notification['read'] = $readKeys->has($notification['key']);

            return $notification;
        });

        return response()->json([
            'count' => $notifications->where('read', false)->count(),
            'notifications' => $notifications->values()->map(fn (array $notification): array => collect($notification)->except('key')->all()),
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        $userId = auth()->id();
        $now = now();

        foreach ($this->notificationsForAdmin() as $notification) {
            AdminNotificationRead::updateOrCreate(
                ['user_id' => $userId, 'notification_key' => $notification['key']],
                ['read_at' => $now]
            );
        }

        return response()->json(['message' => 'Current notifications marked as read.']);
    }

    private function notificationsForAdmin()
    {
        $pendingStatuses = ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'];

        $applications = collect();
        $barangayId = auth()->user()->barangay_id;
        if (AppSetting::getValue('notify_pending_applications', '1', $barangayId) === '1') {
            $applications = Application::with('scholarship')
                ->whereIn('status', $pendingStatuses)
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Application $application): array => [
                    'key' => 'application:'.$application->id,
                    'title' => 'Application needs review',
                    'message' => $application->full_name.' · '.($application->scholarship?->name ?? $application->scholarship_type),
                    'date' => $application->created_at?->toIso8601String(),
                    'url' => route('admin.applications.show', $application),
                    'severity' => $application->status === 'Incomplete Docs' ? 'warning' : 'info',
                ]);
        }

        $interviews = collect();
        if (AppSetting::getValue('notify_upcoming_interviews', '1', $barangayId) === '1') {
            $interviews = Interview::with('application')
                ->where('status', 'scheduled')
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
                ->map(fn (Interview $interview): array => [
                    'key' => 'interview:'.$interview->id,
                    'title' => 'Upcoming interview',
                    'message' => ($interview->application?->full_name ?? 'Availability slot')
                        .' · '.$interview->starts_at->format('M d, Y g:i A'),
                    'date' => $interview->starts_at->toIso8601String(),
                    'url' => route('admin.interviews.index'),
                    'severity' => 'info',
                ]);
        }

        $year = (int) (BudgetTransaction::max('fiscal_year') ?? now()->year);
        $programAlerts = BudgetTransaction::where('fiscal_year', $year)
            ->get()
            ->groupBy('program')
            ->map(function ($entries, string $program) use ($year): ?array {
                $allotted = (float) $entries->where('type', 'allotment')->sum('amount');
                $obligated = (float) $entries->where('type', 'disbursement')->sum('amount');
                $utilization = $allotted > 0 ? ($obligated / $allotted) * 100 : 0;
                if ($utilization < 80) {
                    return null;
                }

                $latest = $entries->sortByDesc('updated_at')->first();

                return [
                    'key' => 'budget-limit:'.$year.':'.substr(hash('sha256', $program), 0, 12).':'.number_format($utilization, 1),
                    'title' => 'Budget utilization alert',
                    'message' => $program.' · '.number_format($utilization, 1).'% of allotment committed or disbursed',
                    'date' => ($latest?->updated_at ?? now())->toIso8601String(),
                    'url' => route('admin.budget.index', ['fiscal_year' => $year, 'program' => $program]),
                    'severity' => 'warning',
                ];
            })
            ->filter()
            ->values();

        $upcomingReleases = BudgetTransaction::where('type', 'disbursement')
            ->where('status', 'committed')
            ->orderBy('transaction_date')
            ->limit(3)
            ->get()
            ->map(fn (BudgetTransaction $transaction): array => [
                'key' => 'budget-release:'.$transaction->id,
                'title' => $transaction->transaction_date->isBefore(today()) ? 'Overdue budget release' : 'Upcoming budget release',
                'message' => ($transaction->beneficiary ?: $transaction->program)
                    .' · ₱'.number_format((float) $transaction->amount, 2).' · '.$transaction->transaction_date->format('M d, Y'),
                'date' => $transaction->transaction_date->toIso8601String(),
                'url' => route('admin.budget.show', $transaction),
                'severity' => $transaction->transaction_date->isBefore(today()) ? 'warning' : 'info',
            ]);

        $auditFlags = BudgetTransaction::whereNotNull('audit_flagged_at')
            ->latest('audit_flagged_at')
            ->limit(3)
            ->get()
            ->map(fn (BudgetTransaction $transaction): array => [
                'key' => 'budget-audit:'.$transaction->id.':'.$transaction->audit_flagged_at->timestamp,
                'title' => 'Transaction flagged for re-audit',
                'message' => $transaction->reference.' · '.($transaction->audit_flag_note ?: $transaction->program),
                'date' => $transaction->audit_flagged_at->toIso8601String(),
                'url' => route('admin.budget.show', $transaction),
                'severity' => 'warning',
            ]);

        $budgetActivity = BudgetTransaction::where('updated_at', '>=', now()->subDays(30))
            ->where(function ($query): void {
                $query->where('type', 'allotment')
                    ->orWhere(function ($query): void {
                        $query->where('type', 'disbursement')->where('status', '!=', 'committed');
                    });
            })
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->map(fn (BudgetTransaction $transaction): array => [
                'key' => 'budget-activity:'.$transaction->id.':'.$transaction->updated_at->timestamp,
                'title' => $transaction->type === 'allotment' ? 'Budget allotment recorded' : 'Disbursement recorded',
                'message' => $transaction->reference.' · '.$transaction->program.' · ₱'.number_format((float) $transaction->amount, 2),
                'date' => $transaction->updated_at->toIso8601String(),
                'url' => route('admin.budget.show', $transaction),
                'severity' => 'info',
            ]);

        return $applications->concat($interviews)
            ->concat($programAlerts)
            ->concat($upcomingReleases)
            ->concat($auditFlags)
            ->concat($budgetActivity)
            ->sortByDesc('date')
            ->take(12)
            ->values();
    }
}
