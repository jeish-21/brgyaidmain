<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'max:100'],
        ]);
        $query = trim($validated['q']);
        $pattern = '%'.$query.'%';

        $pages = collect([
            [
                'title' => 'Dashboard',
                'description' => 'System overview and pending activity.',
                'keywords' => 'dashboard overview system',
                'url' => route('superadmin.dashboard'),
            ],
            [
                'title' => 'Admin Verification',
                'description' => 'Review requests for administrator access.',
                'keywords' => 'admin verification approval staff',
                'url' => route('superadmin.adminverification.verification'),
            ],
            [
                'title' => 'User Management',
                'description' => 'Manage account roles and sign-in access.',
                'keywords' => 'user account role management',
                'url' => route('superadmin.user.user'),
            ],
            [
                'title' => 'System Audit Logs',
                'description' => 'Search recorded account and module activity.',
                'keywords' => 'audit logs activity history',
                'url' => route('superadmin.systemaudit.system'),
            ],
            [
                'title' => 'System Settings',
                'description' => 'View system configuration.',
                'keywords' => 'system settings configuration',
                'url' => route('superadmin.settings.sys-set'),
            ],
        ])->filter(fn (array $page): bool => Str::contains(
            Str::lower($page['title'].' '.$page['description'].' '.$page['keywords']),
            Str::lower($query)
        ))->values();

        $users = User::query()
            ->where(function ($builder) use ($pattern): void {
                $builder->where('name', 'like', $pattern)
                    ->orWhere('email', 'like', $pattern)
                    ->orWhere('role', 'like', $pattern);
            })
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name', 'email', 'role', 'is_active']);

        $auditLogs = AuditLog::with('actor')
            ->where(function ($builder) use ($pattern): void {
                $builder->where('module', 'like', $pattern)
                    ->orWhere('action', 'like', $pattern)
                    ->orWhere('description', 'like', $pattern)
                    ->orWhere('ip_address', 'like', $pattern)
                    ->orWhereHas('actor', function ($actorQuery) use ($pattern): void {
                        $actorQuery->where('name', 'like', $pattern)
                            ->orWhere('email', 'like', $pattern);
                    });
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('superadmin.search.index', [
            'query' => $query,
            'pages' => $pages,
            'users' => $users,
            'auditLogs' => $auditLogs,
            'hasResults' => $pages->isNotEmpty() || $users->isNotEmpty() || $auditLogs->isNotEmpty(),
        ]);
    }
}
