@extends('superadmin.layouts.app')

@section('title', 'System audit logs')
@section('breadcrumb', 'Superadmin / System Audit Logs')

@php($activeSidebar = 'audit')

@section('content')
    @php($displayTimezone = config('app.display_timezone') ?: 'Asia/Manila')
    <div class="page-heading">
        <h1>System audit logs</h1>
        <p class="mb-0 text-secondary">Review recorded account and module activity.</p>
    </div>

    <form method="GET" class="content-card mb-4 p-3 d-flex flex-wrap align-items-center gap-2">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control flex-grow-1" placeholder="Search activity, user, IP address..." aria-label="Search audit logs" style="min-width: 220px; max-width: 440px;">
        <select name="module" class="form-select" aria-label="Filter by module" style="width: auto; min-width: 170px;">
            <option value="">All modules</option>
            @foreach ($modules as $module)
                <option value="{{ $module }}" @selected(request('module') === $module)>{{ ucfirst($module) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary px-4" style="background: #4834d4; border-color: #4834d4;">Filter</button>
    </form>

    <section class="content-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">Activity</th>
                        <th class="py-3">Module</th>
                        <th class="py-3">Action</th>
                        <th class="py-3">User</th>
                        <th class="py-3">IP address</th>
                        <th class="px-4 py-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4"><div class="fw-semibold">{{ $log->description }}</div></td>
                            <td>{{ ucfirst($log->module) }}</td>
                            <td><span class="badge text-bg-light text-dark">{{ ucfirst($log->action) }}</span></td>
                            <td>{{ $log->actor_name ?? $log->actor?->name ?? 'Actor unavailable' }}</td>
                            <td class="text-nowrap">{{ $log->ip_address ?? '—' }}</td>
                            <td class="px-4 text-nowrap">{{ $log->created_at->copy()->setTimezone($displayTimezone)->format('M d, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-secondary">No audit activity matches this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-top p-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
