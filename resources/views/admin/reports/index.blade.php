@extends('admin.layouts.app')

@section('title', 'Reports Workspace')
@section('pageTitle', 'Reports Workspace')
@section('activePage', 'reports')

@section('content')
    @php
        $maxTrend = max(1, (int) $applicationTrend->max('submitted'));
        $outcomeStyles = [
            'Approved' => 'bg-emerald-500',
            'Rejected' => 'bg-rose-500',
            'Incomplete Docs' => 'bg-amber-500',
            'Under Review' => 'bg-sky-500',
            'Document Review' => 'bg-indigo-500',
            'Pending Review' => 'bg-indigo-400',
            'Verified' => 'bg-teal-500',
            'Shortlisted' => 'bg-violet-500',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reports Workspace</h1>
                <p class="mt-1 text-sm text-slate-600">Live application and confirmed budget data for your barangay.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.reports.post-audit') }}">
                    @csrf
                    @foreach (['academic_year', 'beneficiary_type', 'fiscal_year'] as $filterKey)
                        @if (! empty($filters[$filterKey]))
                            <input type="hidden" name="{{ $filterKey }}" value="{{ $filters[$filterKey] }}">
                        @endif
                    @endforeach
                    <button class="inline-flex items-center gap-2 rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800">
                        <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
                        Generate Post-Audit Report
                    </button>
                </form>
                <a href="{{ route('admin.reports.masterlist', array_filter($filters)) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-print" aria-hidden="true"></i>
                    Print Masterlist
                </a>
                <button type="button" onclick="document.getElementById('report-export-dialog').showModal()"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                    Export CSV
                </button>
            </div>
        </div>

        @include('admin.reports._filters')

        @if (session('success'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Report summary">
            <a href="{{ route('admin.reports.total', array_filter($filters)) }}" class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-[1.25rem] shadow-sm transition hover:border-indigo-300">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Confirmed disbursed</p>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Paid</span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">₱{{ number_format($totalDisbursed, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500">Payment-confirmed ledger entries</p>
            </a>
            <a href="{{ route('admin.reports.active', array_filter($filters)) }}" class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-[1.25rem] shadow-sm transition hover:border-indigo-300">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Approved applications</p>
                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-semibold text-indigo-700">{{ number_format($totalApplications) }} total</span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($approvedCount) }} records</p>
                <p class="mt-1 text-xs text-slate-500">Approval is not treated as a confirmed payment</p>
            </a>
            <a href="{{ route('admin.reports.gwa', array_filter($filters)) }}" class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-[1.25rem] shadow-sm transition hover:border-indigo-300">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Average recorded GWA</p>
                    <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-700">{{ $gwaScale }}</span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $averageGwa === null ? 'Not available' : number_format($averageGwa, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500">Numeric values on a consistent recorded scale</p>
            </a>
            <a href="{{ route('admin.reports.renew', array_filter($filters)) }}" class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-[1.25rem] shadow-sm transition hover:border-indigo-300">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tracked renewal rate</p>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800">{{ number_format($renewedCount) }} renewed</span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $renewalRate === null ? 'Not tracked' : number_format($renewalRate, 1).'%' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ number_format($eligibleRenewals) }} explicitly tracked candidates</p>
            </a>
        </section>

        <div class="grid gap-5 xl:grid-cols-[minmax(0,1.4fr)_minmax(20rem,1fr)]">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Application activity</h2>
                        <p class="mt-1 text-xs text-slate-500">Applications grouped by their actual submission month; approved is current status, not award date.</p>
                    </div>
                    <div class="flex gap-3 text-xs text-slate-600">
                        <span><i class="mr-1 inline-block h-2.5 w-2.5 rounded-sm bg-indigo-600" aria-hidden="true"></i>Submitted</span>
                        <span><i class="mr-1 inline-block h-2.5 w-2.5 rounded-sm bg-emerald-500" aria-hidden="true"></i>Currently approved</span>
                    </div>
                </div>
                @if ($applicationTrend->sum('submitted') > 0)
                    <div class="mt-6 grid grid-cols-3 gap-3 sm:grid-cols-6">
                        @foreach ($applicationTrend as $month)
                            @php($height = $month['submitted'] > 0 ? max(8, ($month['submitted'] / $maxTrend) * 100) : 0)
                            <div class="flex min-w-0 flex-col items-center">
                                <div class="flex h-36 w-full items-end justify-center gap-1 border-b border-slate-100 px-1">
                                    <div class="relative w-5 rounded-t bg-indigo-600" style="height: {{ $height }}%" title="{{ $month['submitted'] }} submitted">
                                        @if ($month['approved'] > 0)
                                            <div class="absolute inset-x-0 bottom-0 rounded-t bg-emerald-500" style="height: {{ min(100, ($month['approved'] / max(1, $month['submitted'])) * 100) }}%" title="{{ $month['approved'] }} currently approved"></div>
                                        @endif
                                    </div>
                                </div>
                                <span class="mt-2 text-center text-[11px] font-medium text-slate-500">{{ $month['label'] }}</span>
                                <span class="text-[11px] text-slate-400">{{ $month['submitted'] }} submitted</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 rounded-lg bg-slate-50 p-8 text-center text-sm text-slate-500">No applications were submitted in the last six months for this filter scope.</p>
                @endif
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h2 class="font-semibold text-slate-900">Budget allocation status</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ ($filters['fiscal_year'] ?? null) ? 'Fiscal year '.$filters['fiscal_year'] : 'All recorded fiscal years' }} · obligations include committed releases; payments include recorded releases.
                    </p>
                </div>
                @if ($budgetByProgram->isNotEmpty())
                    <div class="mt-5 space-y-4">
                        @foreach ($budgetByProgram as $program)
                            @php($usedPercent = $program['allotment'] > 0 ? min(100, max(0, $program['utilization'])) : 0)
                            <div>
                                <div class="flex items-start justify-between gap-3 text-xs">
                                    <span class="font-semibold text-slate-800">{{ $program['program'] }}</span>
                                    <span class="whitespace-nowrap text-slate-500">₱{{ number_format($program['paid'] + $program['committed'], 2) }} / ₱{{ number_format($program['allotment'], 2) }}</span>
                                </div>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-indigo-600" style="width: {{ $usedPercent }}%"></div>
                                </div>
                                <p class="mt-1 text-right text-[11px] text-slate-500">
                                    {{ $disbursementFiltersAreScoped ? 'Utilization unavailable for filtered subset' : ($program['utilization'] === null ? 'No allotment' : number_format($program['utilization'], 1).'% obligated') }}
                                    · ₱{{ number_format($program['paid'], 2) }} paid
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 rounded-lg bg-slate-50 p-8 text-center text-sm text-slate-500">No budget ledger rows match this fiscal year.</p>
                @endif
            </section>
        </div>

        @if ($disbursementFiltersAreScoped)
            <p class="-mt-3 text-xs text-amber-800">Because budget entries can be unlinked, disbursed amounts only include payments linked to matching applications. Allotments are program-wide, so utilization percentages are withheld for this filtered subset.</p>
        @endif

        <div class="grid gap-5 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Application outcomes</h2>
                        <p class="mt-1 text-xs text-slate-500">Current status counts from filtered applications</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ number_format($totalApplications) }} total</span>
                </div>
                @if ($outcomes->isNotEmpty())
                    <div class="mt-5 space-y-3">
                        @foreach ($outcomes as $status => $count)
                            @php($barWidth = $totalApplications > 0 ? ($count / $totalApplications) * 100 : 0)
                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="font-medium text-slate-700">{{ $status }}</span>
                                    <span class="text-slate-500">{{ number_format($count) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $outcomeStyles[$status] ?? 'bg-slate-500' }}" style="width: {{ $barWidth }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-5 text-sm text-slate-500">No application outcome data yet.</p>
                @endif
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h2 class="font-semibold text-slate-900">Application distribution</h2>
                    <p class="mt-1 text-xs text-slate-500">Real beneficiary types and schools in this reporting scope</p>
                </div>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">By beneficiary type</h3>
                        <div class="mt-2 divide-y divide-slate-100">
                            @forelse ($beneficiaryCounts as $row)
                                <div class="flex justify-between gap-3 py-2 text-xs">
                                    <span class="text-slate-700">{{ $row->scholarship_type }}</span>
                                    <span class="font-semibold text-slate-900">{{ number_format($row->total) }}</span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-500">No beneficiary types recorded.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Top schools</h3>
                        <div class="mt-2 divide-y divide-slate-100">
                            @forelse ($schoolCounts as $row)
                                <div class="flex justify-between gap-3 py-2 text-xs">
                                    <span class="truncate text-slate-700" title="{{ $row->school }}">{{ $row->school }}</span>
                                    <span class="font-semibold text-slate-900">{{ number_format($row->total) }}</span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-500">School information is not available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">Gender and indigency status are not stored in application records, so they are not estimated or displayed.</p>
            </section>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Approved beneficiary application masterlist</h2>
                    <p class="mt-1 text-xs text-slate-500">Year level is optional and may be absent on older records.</p>
                </div>
                <a href="{{ route('admin.reports.active', array_filter($filters)) }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Open masterlist →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[52rem] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">School / course</th><th class="px-4 py-3">Year level</th><th class="px-4 py-3">Academic year</th><th class="px-4 py-3">Beneficiary type</th><th class="px-4 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($approvedApplications as $application)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $application->full_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $application->school }}<div class="text-xs text-slate-500">{{ $application->course }}</div></td>
                                <td class="px-4 py-3 text-slate-600">{{ $application->year_level ?? 'Not recorded' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $application->academic_year ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3 font-medium text-indigo-700">{{ $application->scholarship_type }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Approved</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No approved applications match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($approvedApplications->hasPages())
                <div class="border-t border-slate-200 px-4 py-3">{{ $approvedApplications->links() }}</div>
            @endif
        </section>

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Generated program audits & exports</h2>
                        <p class="mt-1 text-xs text-slate-500">Private files with stored SHA-256 checksums</p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $auditIntegrity['integrity_ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        Audit chain {{ $auditIntegrity['integrity_ok'] ? 'verified' : 'check failed' }}
                    </span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($exports as $export)
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $export->file_name }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ strtoupper($export->format) }} · {{ number_format($export->file_size) }} bytes · {{ $export->generator?->name ?? 'Former admin' }}
                                    · {{ $export->created_at->copy()->setTimezone($displayTimezone)->format('M d, Y H:i') }}
                                </p>
                                <p class="mt-1 break-all font-mono text-[10px] text-slate-400">SHA-256 {{ $export->sha256 }}</p>
                            </div>
                            <a href="{{ route('admin.reports.exports.download', $export) }}" class="shrink-0 rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Download</a>
                        </div>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-500">No report exports have been generated yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Renewal tracking</h2>
                        <p class="mt-1 text-xs text-slate-500">Only records explicitly entered for a target academic year are counted.</p>
                    </div>
                    <a href="{{ route('admin.reports.renew', array_filter($filters)) }}" class="text-sm font-semibold text-indigo-700">Open report →</a>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-[11px] font-semibold uppercase text-slate-500">Eligible</p><p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($eligibleRenewals) }}</p></div>
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-[11px] font-semibold uppercase text-slate-500">Grades in</p><p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($gradesSubmitted) }}</p></div>
                    <div class="rounded-lg bg-emerald-50 p-3"><p class="text-[11px] font-semibold uppercase text-emerald-700">Renewed</p><p class="mt-1 text-xl font-bold text-emerald-800">{{ number_format($renewedCount) }}</p></div>
                </div>
                @if ($eligibleRenewals === 0)
                    <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">No renewal records exist for this scope. Add a tracking record from an approved application's masterlist; historical applications are not assumed to be eligible.</p>
                @endif
            </section>
        </div>
    </div>

    <dialog id="report-export-dialog" class="w-[min(42rem,calc(100%-2rem))] rounded-2xl border-0 p-0 shadow-2xl backdrop:bg-slate-950/50">
        <form method="POST" action="{{ route('admin.reports.export') }}" class="p-6">
            @csrf
            @foreach (['academic_year', 'beneficiary_type', 'fiscal_year'] as $filterKey)
                @if (! empty($filters[$filterKey]))
                    <input type="hidden" name="{{ $filterKey }}" value="{{ $filters[$filterKey] }}">
                @endif
            @endforeach
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><i class="fa-solid fa-download" aria-hidden="true"></i></span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Export reporting ledger</h2>
                    <p class="mt-1 text-sm text-slate-500">Choose the real data sections to include in a private CSV export.</p>
                </div>
            </div>
            <fieldset class="mt-5 space-y-3 rounded-xl border border-slate-200 p-4">
                <legend class="px-1 text-xs font-semibold uppercase tracking-wide text-slate-500">Included data sections</legend>
                @foreach ([
                    'disbursements' => 'Confirmed disbursement ledger',
                    'beneficiaries' => 'Beneficiary application masterlist',
                    'gwa' => 'Recorded GWA values',
                    'renewals' => 'Explicit renewal tracking records',
                    'audit' => 'Barangay-scoped cryptographic audit trail',
                ] as $key => $label)
                    <label class="flex items-center gap-3 text-sm text-slate-700">
                        <input type="checkbox" name="sections[]" value="{{ $key }}" @checked($key !== 'audit') class="rounded border-slate-300 text-indigo-700 focus:ring-indigo-600">
                        {{ $label }}
                    </label>
                @endforeach
            </fieldset>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('report-export-dialog').close()" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Cancel</button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Generate and download CSV</button>
            </div>
        </form>
    </dialog>
@endsection


