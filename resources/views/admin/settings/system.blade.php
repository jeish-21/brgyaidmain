@extends('admin.layouts.app')

@section('title', 'System Security Logs')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'system'])

    <div class="mx-auto max-w-7xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Audit integrity</h2>
                    <p class="mt-1 text-sm text-slate-600">Live verification of this barangay's append-only audit hash chain.</p>
                </div>
                <a href="{{ route('admin.audit.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Open full audit workspace</a>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg bg-slate-50 p-4">
                    <span class="block text-xs font-medium uppercase tracking-wide text-slate-500">Integrity status</span>
                    <span @class([
                        'mt-1 block font-bold',
                        'text-emerald-700' => $integrity['integrity_ok'],
                        'text-rose-700' => ! $integrity['integrity_ok'],
                    ])>{{ $integrity['integrity_ok'] ? 'Verified' : 'Verification failed' }}</span>
                </div>
                <div class="rounded-lg bg-slate-50 p-4">
                    <span class="block text-xs font-medium uppercase tracking-wide text-slate-500">Verified events</span>
                    <span class="mt-1 block font-bold text-slate-900">{{ number_format($integrity['verified']) }} / {{ number_format($integrity['total']) }}</span>
                </div>
                <div class="rounded-lg bg-slate-50 p-4">
                    <span class="block text-xs font-medium uppercase tracking-wide text-slate-500">Failed sign-ins, 24 hours</span>
                    <span class="mt-1 block font-bold text-slate-900">{{ number_format($failedSignIns) }}</span>
                    <span class="mt-1 block text-xs text-slate-500">Known accounts assigned to this barangay.</span>
                </div>
                <div class="rounded-lg bg-slate-50 p-4">
                    <span class="block text-xs font-medium uppercase tracking-wide text-slate-500">Active Admin accounts</span>
                    <span class="mt-1 block font-bold text-slate-900">{{ number_format($activeStaff) }}</span>
                </div>
            </div>
            @if (! $integrity['integrity_ok'])
                <p class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-900" role="alert">
                    Audit integrity needs investigation. First invalid record: {{ $integrity['first_invalid_id'] ?? 'chain state mismatch' }}.
                </p>
            @endif
            <p class="mt-4 text-xs text-slate-500">Terminal tracking, automated retention enforcement, and MFA status are not available. No retention period is asserted here.</p>
        </section>

        <section class="grid gap-3 sm:grid-cols-3">
            @foreach ([
                'success' => ['Routine events', 'bg-emerald-50 text-emerald-800'],
                'warning' => ['Warning events', 'bg-amber-50 text-amber-900'],
                'critical' => ['Critical events', 'bg-rose-50 text-rose-900'],
            ] as $severity => [$label, $classes])
                <article class="rounded-xl border border-slate-200 p-4 {{ $classes }}">
                    <span class="block text-xs font-semibold uppercase tracking-wide">{{ $label }} · last 24 hours</span>
                    <span class="mt-1 block text-2xl font-bold">{{ number_format($severityCounts[$severity]) }}</span>
                </article>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5">
                <div>
                    <h2 class="font-bold text-slate-900">Recent audit events</h2>
                    <p class="mt-1 text-sm text-slate-600">Events are fetched from the verified audit log; no sample or fabricated records are shown.</p>
                </div>
                <a href="{{ route('admin.audit.export') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Export audit CSV</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Timestamp</th>
                            <th class="px-4 py-3 font-semibold">Severity</th>
                            <th class="px-4 py-3 font-semibold">Event</th>
                            <th class="px-4 py-3 font-semibold">Actor</th>
                            <th class="px-4 py-3 font-semibold">IP address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentEvents as $event)
                            @php($severity = \App\Models\AuditLog::severityForAction($event->action))
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $event->created_at?->format('M j, Y g:i:s A') }}</td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'rounded-full px-2 py-1 text-xs font-semibold',
                                        'bg-emerald-50 text-emerald-700' => $severity === 'success',
                                        'bg-amber-50 text-amber-800' => $severity === 'warning',
                                        'bg-rose-50 text-rose-700' => $severity === 'critical',
                                    ])>{{ ucfirst($severity) }}</span>
                                </td>
                                <td class="min-w-64 px-4 py-3">
                                    <span class="font-medium text-slate-900">{{ $event->module }} · {{ $event->action }}</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">{{ $event->description }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $event->actor_name ?: 'System' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $event->ip_address ?: 'Not recorded' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No audit events have been recorded for this barangay.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 p-4">{{ $recentEvents->links() }}</div>
        </section>
    </div>
@endsection
