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

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" aria-label="Audit integrity status">
            <div class="flex flex-wrap items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $integrity['integrity_ok'] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                    <i class="fa-solid {{ $integrity['integrity_ok'] ? 'fa-shield-halved' : 'fa-triangle-exclamation' }}" aria-hidden="true"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold text-slate-900">SHA-256 chain {{ $integrity['integrity_ok'] ? 'verified' : 'check failed' }}</h2>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $integrity['integrity_ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            {{ $integrity['verified'] }} / {{ $integrity['total'] }} events verified
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-600">
                        The application detects changes to recorded events. This is tamper-evident, not protection against a privileged database operator who can rewrite both events and hashes.
                    </p>
                    @if (! $integrity['integrity_ok'])
                        <p class="mt-2 text-sm font-medium text-rose-700">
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
                    @endif
                </div>
            </div>
        </section>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="Audit summary">
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total events</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalEvents) }}</p>
                <p class="mt-1 text-xs text-slate-500">In visible admin modules</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Success</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($severityCounts['success']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Routine recorded actions</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Warnings</p>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($severityCounts['warning']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Deletions, flags, and rejections</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Critical</p>
                <p class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($severityCounts['critical']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Only explicitly critical actions</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Active operators</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($activeOperators) }}</p>
                <p class="mt-1 text-xs text-slate-500">Recorded in the last 30 days</p>
            </article>
        </section>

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

        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(19rem,0.8fr)]">
            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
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
                                <th scope="col" class="px-4 py-3"><span class="sr-only">Details</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                @php($severity = \App\Models\AuditLog::severityForAction($log->action))
                                <tr @class(['bg-indigo-50/60' => $selectedEvent?->id === $log->id, 'hover:bg-slate-50' => $selectedEvent?->id !== $log->id])>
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
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('admin.audit.index', array_merge(request()->except('page', 'event'), ['event' => $log->id])) }}"
                                           class="whitespace-nowrap text-xs font-semibold text-indigo-700 hover:text-indigo-900">
                                            View details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-12 text-center">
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

            <aside class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-label="Selected audit event details">
                <div class="border-b border-slate-200 px-5 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Event details</p>
                    <h2 class="mt-1 font-semibold text-slate-900">{{ $selectedEvent ? 'Event #'.$selectedEvent->id : 'No event selected' }}</h2>
                </div>
                @if ($selectedEvent)
                    @php($selectedSeverity = \App\Models\AuditLog::severityForAction($selectedEvent->action))
                    <dl class="divide-y divide-slate-100 px-5">
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-500">Integrity status</dt>
                            <dd class="mt-1">
                                @if ($selectedEventIntegrity === 'verified')
                                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Hash verified</span>
                                @elseif ($selectedEventIntegrity === 'failed')
                                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-rose-700"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> Hash verification failed</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> Chain not fully verified</span>
                                @endif
                            </dd>
                        </div>
                        <div class="grid grid-cols-2 gap-4 py-3">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Severity</dt>
                                <dd class="mt-1"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $severityStyles[$selectedSeverity] }}">{{ ucfirst($selectedSeverity) }}</span></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Action</dt>
                                <dd class="mt-1 text-sm font-medium capitalize text-slate-800">{{ str_replace('_', ' ', $selectedEvent->action) }}</dd>
                            </div>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-500">Date and time</dt>
                            <dd class="mt-1 text-sm text-slate-800">{{ $selectedEvent->created_at->copy()->setTimezone($displayTimezone)->format('M d, Y \a\t H:i:s') }} <span class="text-slate-500">{{ $displayTimezone }}</span></dd>
                        </div>
                        <div class="grid grid-cols-2 gap-4 py-3">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Actor</dt>
                                <dd class="mt-1 break-words text-sm text-slate-800">{{ $selectedEvent->actor_name ?? $selectedEvent->actor?->name ?? 'Actor unavailable' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Module</dt>
                                <dd class="mt-1 text-sm text-slate-800">{{ \Illuminate\Support\Str::headline($selectedEvent->module) }}</dd>
                            </div>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-500">Description</dt>
                            <dd class="mt-1 break-words text-sm leading-6 text-slate-800">{{ $selectedEvent->description }}</dd>
                        </div>
                        <div class="grid grid-cols-2 gap-4 py-3">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">IP address</dt>
                                <dd class="mt-1 break-all font-mono text-xs text-slate-800">{{ $selectedEvent->ip_address ?? 'Not recorded' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">User agent</dt>
                                <dd class="mt-1 break-all text-xs text-slate-800">{{ $selectedEvent->user_agent ?? 'Not recorded' }}</dd>
                            </div>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-500">SHA-256 record hash</dt>
                            <dd class="mt-1 break-all font-mono text-[11px] leading-5 text-slate-700">{{ $selectedEvent->record_hash }}</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-500">Previous hash</dt>
                            <dd class="mt-1 break-all font-mono text-[11px] leading-5 text-slate-700">{{ $selectedEvent->previous_hash ?? 'First event in this chain' }}</dd>
                        </div>
                    </dl>
                @else
                    <div class="px-5 py-10 text-center">
                        <i class="fa-regular fa-rectangle-list text-2xl text-slate-300" aria-hidden="true"></i>
                        <p class="mt-3 text-sm text-slate-600">There are no events to inspect yet.</p>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
