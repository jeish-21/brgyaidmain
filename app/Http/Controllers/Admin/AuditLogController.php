<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    private const ADMIN_MODULES = [
        'auth',
        'applications',
        'scholarships',
        'budget',
        'announcements',
        'interviews',
        'settings',
        'document_verification',
        'reports',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'module' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:255'],
            'severity' => ['nullable', Rule::in(['success', 'warning', 'critical'])],
            'event' => ['nullable', 'integer'],
        ]);
        $baseQuery = AuditLog::whereIn('module', self::ADMIN_MODULES);
        $actionCounts = (clone $baseQuery)
            ->select('action', DB::raw('COUNT(*) as total'))
            ->groupBy('action')
            ->get();
        $severityCounts = ['success' => 0, 'warning' => 0, 'critical' => 0];
        foreach ($actionCounts as $actionCount) {
            $severity = AuditLog::severityForAction($actionCount->action);
            $severityCounts[$severity] += (int) $actionCount->total;
        }
        $integrity = AuditLog::verifyChainForBarangay((int) $request->user()->barangay_id);
        $logs = $this->filteredAdminQuery($filters)
            ->with('actor')
            ->orderByDesc('id')
            ->paginate(8)
            ->appends(Arr::except($filters, ['event']));
        $selectedEvent = isset($filters['event'])
            ? $this->filteredAdminQuery($filters)->with('actor')->whereKey($filters['event'])->firstOrFail()
            : $logs->first();
        $selectedEventIntegrity = null;
        if ($selectedEvent) {
            $selectedEventIntegrity = $integrity['integrity_ok']
                || ($integrity['first_invalid_id'] !== null && $selectedEvent->id < $integrity['first_invalid_id'])
                    ? 'verified'
                    : ($selectedEvent->id === $integrity['first_invalid_id'] ? 'failed' : 'unverified');
        }

        return view('admin.audit.index', [
            'logs' => $logs,
            'modules' => (clone $baseQuery)->distinct()->orderBy('module')->pluck('module'),
            'filters' => $filters,
            'totalEvents' => (clone $baseQuery)->count(),
            'severityCounts' => $severityCounts,
            'activeOperators' => (clone $baseQuery)
                ->where('created_at', '>=', now()->subDays(30))
                ->whereNotNull('actor_id')
                ->distinct()
                ->count('actor_id'),
            'integrity' => $integrity,
            'selectedEvent' => $selectedEvent,
            'selectedEventIntegrity' => $selectedEventIntegrity,
            'displayTimezone' => config('app.display_timezone') ?: 'Asia/Manila',
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'module' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:255'],
            'severity' => ['nullable', Rule::in(['success', 'warning', 'critical'])],
        ]);
        $logs = $this->filteredAdminQuery($filters)->orderBy('id')->cursor();
        $timezone = config('app.display_timezone') ?: 'Asia/Manila';

        return new StreamedResponse(function () use ($logs, $timezone): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Timestamp',
                'Actor',
                'Module',
                'Action',
                'Severity',
                'Description',
                'IP address',
                'Record hash',
                'Previous hash',
            ]);
            foreach ($logs as $log) {
                fputcsv($output, array_map($this->csvSafeValue(...), [
                    $log->created_at->copy()->setTimezone($timezone)->format('Y-m-d H:i:s'),
                    $log->actor_name ?? 'Actor unavailable',
                    $log->module,
                    $log->action,
                    AuditLog::severityForAction($log->action),
                    $log->description,
                    $log->ip_address,
                    $log->record_hash,
                    $log->previous_hash,
                ]));
            }
            fclose($output);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="audit-trail-'.now()->format('Ymd-His').'.csv"',
        ]);
    }

    public function superadminIndex(Request $request): View
    {
        return view('superadmin.systemaudit.system', $this->viewData($request));
    }

    private function viewData(Request $request, bool $adminScope = false): array
    {
        $filters = $request->validate([
            'module' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'logs' => AuditLog::with('actor')
                ->when($adminScope, fn ($query) => $query->whereIn('module', self::ADMIN_MODULES))
                ->when($filters['module'] ?? null, fn ($query, string $module) => $query->where('module', $module))
                ->when($filters['search'] ?? null, function ($query, string $search): void {
                    $query->where(function ($query) use ($search): void {
                        $pattern = '%'.$search.'%';
                        $query->where('description', 'like', $pattern)
                            ->orWhere('actor_name', 'like', $pattern)
                            ->orWhere('module', 'like', $pattern)
                            ->orWhere('action', 'like', $pattern)
                            ->orWhere('ip_address', 'like', $pattern)
                            ->orWhereHas('actor', function ($actorQuery) use ($pattern): void {
                                $actorQuery->where('name', 'like', $pattern)
                                    ->orWhere('email', 'like', $pattern);
                            });
                    });
                })
                ->latest()
                ->paginate(30)
                ->withQueryString(),
            'modules' => AuditLog::query()
                ->when($adminScope, fn ($query) => $query->whereIn('module', self::ADMIN_MODULES))
                ->distinct()
                ->orderBy('module')
                ->pluck('module'),
        ];
    }

    private function filteredAdminQuery(array $filters): Builder
    {
        return AuditLog::query()
            ->whereIn('module', self::ADMIN_MODULES)
            ->when($filters['module'] ?? null, fn (Builder $query, string $module) => $query->where('module', $module))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $pattern = '%'.$search.'%';
                $query->where(function (Builder $query) use ($pattern): void {
                    $query->where('description', 'like', $pattern)
                        ->orWhere('actor_name', 'like', $pattern)
                        ->orWhere('module', 'like', $pattern)
                        ->orWhere('action', 'like', $pattern)
                        ->orWhere('ip_address', 'like', $pattern)
                        ->orWhereHas('actor', function (Builder $actorQuery) use ($pattern): void {
                            $actorQuery->where('name', 'like', $pattern)
                                ->orWhere('email', 'like', $pattern);
                        });
                });
            })
            ->when($filters['severity'] ?? null, function (Builder $query, string $severity): void {
                $criticalActions = AuditLog::criticalActions();
                $warningActions = AuditLog::warningActions();
                if ($severity === 'critical') {
                    $query->whereIn('action', $criticalActions);
                } elseif ($severity === 'warning') {
                    $query->whereIn('action', $warningActions);
                } else {
                    $query->whereNotIn('action', array_merge($criticalActions, $warningActions));
                }
            });
    }

    private function csvSafeValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^\s*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }
}
