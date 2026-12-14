@extends('admin.layouts.app')

@section('title', 'Audit Trail')
@section('pageTitle', 'Audit Trail')
@section('activePage', 'audit')

@section('content')
    @php
        $exportFilters = request()->query();
        unset($exportFilters['event'], $exportFilters['page']);
        $severityStyles = [
            'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'warning' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'critical' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Audit Trail</h1>
                <p class="mt-1 text-sm text-slate-600">Review recorded activity for your barangay's admin workspace.</p>
            </div>
            <a href="{{ route('admin.audit.export', $exportFilters) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                Export CSV
            </a>
        </div>

        @if (! $integrity['integrity_ok'])
            <section class="rounded-xl border border-rose-200 bg-rose-50 p-4" role="alert">
                <h2 class="font-semibold text-rose-900">SHA-256 chain check failed</h2>
                <p class="mt-1 text-sm text-rose-800">
                    @if ($integrity['first_invalid_id'])
                        Verification first failed at event #{{ $integrity['first_invalid_id'] }}.
                    @elseif (! $integrity['scope_matches'])
                        Some visible events are not linked to this barangay's verified chain.
                    @elseif (! $integrity['state_matches'])
                        The stored chain checkpoint does not match the recorded events.
                    @else
                        The audit chain could not be fully verified.
                    @endif
                    Contact your system administrator.
                </p>
            </section>
        @endif

        <form method="GET" action="{{ route('admin.audit.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[minmax(12rem,1fr)_12rem_12rem_auto]">
                <label class="sr-only" for="audit-search">Search audit events</label>
                <input id="audit-search" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Search actor, action, IP, or description"
                       class="min-w-0 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <label class="sr-only" for="audit-module">Filter by module</label>
                <select id="audit-module" name="module" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All modules</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" @selected(($filters['module'] ?? '') === $module)>
                            {{ \Illuminate\Support\Str::headline($module) }}
                        </option>
                    @endforeach
                </select>
                <label class="sr-only" for="audit-severity">Filter by severity</label>
                <select id="audit-severity" name="severity" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All severities</option>
                    @foreach (['success' => 'Success', 'warning' => 'Warning', 'critical' => 'Critical'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['severity'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Apply filters
                </button>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                <span class="mr-1 text-xs font-semibold uppercase tracking-wide text-slate-500">Severity</span>
                @foreach (['' => 'All', 'success' => 'Success', 'warning' => 'Warning', 'critical' => 'Critical'] as $value => $label)
                    @php($chipFilters = array_merge(request()->except('page', 'event'), ['severity' => $value]))
                    <a href="{{ route('admin.audit.index', $chipFilters) }}"
                       @class([
                           'rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset',
                           'bg-indigo-50 text-indigo-700 ring-indigo-200' => ($filters['severity'] ?? '') === $value,
                           'bg-white text-slate-600 ring-slate-200 hover:bg-slate-50' => ($filters['severity'] ?? '') !== $value,
                       ])>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Recent activity</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Times shown in {{ $displayTimezone }}</p>
                    </div>
                    <span class="text-xs text-slate-500">{{ $logs->total() }} matching events</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[46rem] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="px-4 py-3">Date / time</th>
                                <th scope="col" class="px-4 py-3">Actor</th>
                                <th scope="col" class="px-4 py-3">Module</th>
                                <th scope="col" class="px-4 py-3">Action</th>
                                <th scope="col" class="px-4 py-3">Severity</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                @php($severity = \App\Models\AuditLog::severityForAction($log->action))
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                        {{ $log->created_at->copy()->setTimezone($displayTimezone)->format('M d, Y H:i:s') }}
                                    </td>
                                    <td class="max-w-40 truncate px-4 py-3 font-medium text-slate-800" title="{{ $log->actor_name ?? $log->actor?->name ?? 'Actor unavailable' }}">
                                        {{ $log->actor_name ?? $log->actor?->name ?? 'Actor unavailable' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ \Illuminate\Support\Str::headline($log->module) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 font-medium capitalize text-slate-800">{{ str_replace('_', ' ', $log->action) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $severityStyles[$severity] }}">{{ ucfirst($severity) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">
                                        <p class="font-medium text-slate-700">No audit events match this filter.</p>
                                        <p class="mt-1 text-sm text-slate-500">Try another search term or clear a filter.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($logs->hasPages())
                    <div class="border-t border-slate-200 px-4 py-3">{{ $logs->links() }}</div>
                @endif
            </section>
    </div>
@endsection
