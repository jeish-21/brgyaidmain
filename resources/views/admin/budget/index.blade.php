@extends('admin.layouts.app')

@section('title', 'Budget Workspace')
@section('pageTitle', 'Budget Workspace')
@section('activePage', 'budget')

@section('content')
    @php($utilizationWidth = min(100, max(0, $utilization)))
    <div class="mx-auto max-w-7xl space-y-5">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <p class="font-semibold">The budget request could not be completed.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="flex flex-col justify-between gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:flex-row lg:items-center">
            <div class="flex min-w-0 items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                    <i class="fa-solid fa-wallet text-lg" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-indigo-700">Financial administration · FY {{ $fiscalYear }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Budget workspace</h2>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">Manage allotments, approved-applicant releases, and auditable ledger entries in one place.</p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2 lg:justify-end">
                <a href="{{ route('admin.budget.allotment.create', ['fiscal_year' => $fiscalYear]) }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white no-underline shadow-sm transition hover:bg-indigo-700">
                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                    Record allotment
                </a>
                <a href="{{ route('admin.budget.milestone.create', ['fiscal_year' => $fiscalYear]) }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white no-underline shadow-sm transition hover:bg-emerald-800">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                    Commit releases
                </a>
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">More budget tools</p>
            <nav aria-label="Budget tools" class="flex flex-wrap gap-2">
                <button type="button" onclick="document.getElementById('ledger-export-dialog').showModal()" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <i class="fa-solid fa-download text-[10px]" aria-hidden="true"></i>Export ledger
                </button>
                <button type="button" onclick="document.getElementById('post-audit-dialog').showModal()" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <i class="fa-solid fa-clipboard-check text-[10px]" aria-hidden="true"></i>Post-audit report
                </button>
                <a href="{{ route('admin.budget.batch3.index', ['fiscal_year' => $fiscalYear]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 no-underline transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <i class="fa-solid fa-graduation-cap text-[10px]" aria-hidden="true"></i>Tertiary releases
                </a>
                <a href="{{ route('admin.budget.skills.index', ['fiscal_year' => $fiscalYear]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 no-underline transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <i class="fa-solid fa-screwdriver-wrench text-[10px]" aria-hidden="true"></i>Skills / TVET
                </a>
            </nav>
        </div>

        <form method="GET" action="{{ route('admin.budget.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="mb-4 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-xs text-indigo-600" aria-hidden="true"></i>
                <h3 class="text-sm font-bold text-slate-800">Filter budget ledger</h3>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
                <label class="text-xs font-semibold text-slate-600">Fiscal year
                    <select name="fiscal_year" class="mt-1.5 w-full rounded-lg border-slate-300 bg-white text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected($fiscalYear === (int) $year)>{{ $year }}{{ (int) $year === (int) now()->year ? ' · current year' : ((int) $year > (int) now()->year ? ' · upcoming' : ' · completed') }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600">Program
                    <select name="program" class="mt-1.5 w-full rounded-lg border-slate-300 bg-white text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All programs</option>
                        @foreach ($programOptions as $option)
                            <option value="{{ $option }}" @selected(($filters['program'] ?? '') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600">Transaction status
                    <select name="status" class="mt-1.5 w-full rounded-lg border-slate-300 bg-white text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All statuses</option>
                        <option value="committed" @selected(($filters['status'] ?? '') === 'committed')>Committed — payment pending</option>
                        <option value="recorded" @selected(($filters['status'] ?? '') === 'recorded')>Recorded</option>
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-1">Search ledger
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference or beneficiary" class="mt-1.5 w-full rounded-lg border-slate-300 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                </label>
                <label class="text-xs font-semibold text-slate-600">From
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-1.5 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </label>
                <label class="text-xs font-semibold text-slate-600">To
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-1.5 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </label>
            </div>
            <div class="mt-4 flex justify-end gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.budget.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 no-underline transition hover:bg-slate-50">Clear filters</a>
                <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                    <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i>Apply filters
                </button>
            </div>
        </form>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Budget summary">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Allocated amount</p><p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">₱{{ number_format($allotted, 2) }}</p></div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><i class="fa-solid fa-landmark" aria-hidden="true"></i></span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Recorded allotments for {{ $fiscalYear }}</p>
            </article>
            <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-wide text-amber-800">Committed for release</p><p class="mt-3 text-2xl font-extrabold tracking-tight text-amber-950">₱{{ number_format($committed, 2) }}</p></div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-800"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
                </div>
                <p class="mt-3 text-xs text-amber-800">Committed, but not yet paid. <a href="{{ route('admin.budget.index', ['fiscal_year' => $fiscalYear, 'program' => $filters['program'] ?? null, 'status' => 'committed']) }}" class="font-bold text-amber-900 underline">View committed releases</a></p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Funds disbursed</p><p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">₱{{ number_format($disbursed, 2) }}</p></div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><i class="fa-solid fa-money-bill-transfer" aria-hidden="true"></i></span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Recorded disbursements, excluding future commitments</p>
            </article>
            <article class="rounded-2xl border {{ $availableBalance < 0 ? 'border-rose-200 bg-rose-50' : 'border-emerald-200 bg-emerald-50' }} p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-wide {{ $availableBalance < 0 ? 'text-rose-800' : 'text-emerald-800' }}">Available to commit</p><p class="mt-3 text-2xl font-extrabold tracking-tight {{ $availableBalance < 0 ? 'text-rose-950' : 'text-emerald-950' }}">₱{{ number_format($availableBalance, 2) }}</p></div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $availableBalance < 0 ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></span>
                </div>
                <p class="mt-3 text-xs {{ $availableBalance < 0 ? 'text-rose-800' : 'text-emerald-800' }}">Uncommitted ledger balance after active program caps; this is not aid already paid.</p>
            </article>
        </section>

        <div class="grid gap-6 xl:grid-cols-3">
            <section class="rounded-xl border border-slate-200 bg-white p-5 xl:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-900">Allocation and utilization</h3>
                        <p class="mt-1 text-sm text-slate-500">Calculated from transactions in the selected fiscal year.</p>
                    </div>
                    <span class="rounded-full {{ $utilization >= 80 ? 'bg-rose-100 text-rose-800' : 'bg-indigo-100 text-indigo-800' }} px-3 py-1 text-xs font-bold">{{ number_format($utilization, 1) }}% obligated</span>
                </div>
                <div class="mt-5 grid gap-6 md:grid-cols-[180px_1fr] md:items-center">
                    <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-full" style="background: conic-gradient(#4f46e5 0 {{ $utilizationWidth }}%, #e2e8f0 {{ $utilizationWidth }}% 100%);">
                        <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white text-center">
                            <span class="text-2xl font-bold text-slate-900">{{ number_format($utilization, 0) }}%</span>
                            <span class="text-[11px] text-slate-500">utilized</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse ($programSummaries as $summary)
                            @php($programPercent = $summary['allotted'] > 0 ? min(100, max(0, $summary['utilization'])) : 0)
                            <div>
                                <div class="mb-1 flex justify-between gap-3 text-sm">
                                    <span class="truncate font-semibold text-slate-800">{{ $summary['program'] }}</span>
                                    <span class="whitespace-nowrap text-slate-600">{{ number_format($summary['utilization'], 1) }}%</span>
                                </div>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $summary['utilization'] >= 80 ? 'bg-rose-500' : 'bg-indigo-600' }}" style="width: {{ $programPercent }}%"></div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">₱{{ number_format($summary['disbursed'] + $summary['committed'], 2) }} obligated of ₱{{ number_format($summary['allotted'], 2) }}</p>
                            </div>
                        @empty
                            <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">No allotments or disbursements are recorded for this cycle and filter.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <article class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-bold text-slate-900">Budget safeguards</h3>
                        <a href="{{ route('admin.audit.index', ['module' => 'budget']) }}" class="text-xs font-semibold text-indigo-700">Audit log</a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @php($highPrograms = $programSummaries->filter(fn ($summary) => $summary['utilization'] >= 80))
                        @forelse ($highPrograms as $summary)
                            <div class="rounded-lg border border-rose-200 bg-rose-50 p-3">
                                <a href="{{ route('admin.budget.limit.limit', ['fiscal_year' => $fiscalYear, 'program' => $summary['program']]) }}" class="text-sm font-bold text-rose-900 no-underline">High utilization: {{ $summary['program'] }}</a>
                                <p class="mt-1 text-xs text-rose-800">{{ number_format($summary['utilization'], 1) }}% of recorded allotment is disbursed or committed.</p>
                            </div>
                        @empty
                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">No program has reached the 80% utilization alert threshold.</div>
                        @endforelse
                        @if ($incompleteDocuments > 0)
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
                                <a href="{{ route('admin.budget.block.block', ['program' => $filters['program'] ?? '']) }}" class="text-sm font-bold text-amber-900 no-underline">Incomplete documents</a>
                                <p class="mt-1 text-xs text-amber-800">{{ $incompleteDocuments }} application(s) are marked incomplete and are not eligible for bulk release.</p>
                            </div>
                        @endif
                        @if ($balance < 0)
                            <div class="rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm font-semibold text-rose-900">The current ledger exceeds recorded allotments. New releases are blocked until corrected.</div>
                        @endif
                    </div>
                </article>
                <article class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-bold text-slate-900">Scheduled and due releases</h3>
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">{{ $upcomingReleases->count() }}</span>
                    </div>
                    <div class="flex flex-wrap gap-3 text-xs font-semibold">
                        <a href="{{ route('admin.budget.batch3.index', ['fiscal_year' => $fiscalYear]) }}" class="text-indigo-700 no-underline">Review tertiary schedules</a>
                        <a href="{{ route('admin.budget.skills.index', ['fiscal_year' => $fiscalYear]) }}" class="text-indigo-700 no-underline">Review skills / TVET schedules</a>
                    </div>
                    <div class="mt-3 divide-y divide-slate-100">
                        @forelse ($upcomingReleases as $release)
                            <a href="{{ route('admin.budget.show', $release) }}" class="flex items-center justify-between gap-3 py-3 text-sm no-underline hover:bg-slate-50">
                                <span class="min-w-0"><span class="block truncate font-semibold text-slate-800">{{ $release->beneficiary ?: $release->application?->full_name ?: $release->program }}</span><span class="block text-xs {{ $release->transaction_date->isBefore(today()) ? 'font-semibold text-rose-700' : 'text-slate-500' }}">{{ $release->transaction_date->isBefore(today()) ? 'Overdue · ' : 'Scheduled · ' }}{{ $release->program }} · {{ $release->transaction_date->format('M d, Y') }}</span></span>
                                <span class="whitespace-nowrap font-bold text-slate-900">₱{{ number_format((float) $release->amount, 2) }}</span>
                            </a>
                        @empty
                            <p class="py-3 text-sm text-slate-500">No scheduled releases are recorded.</p>
                        @endforelse
                    </div>
                </article>
            </section>
        </div>

        <section id="budget-ledger" class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
                <div>
                    <h3 class="font-bold text-slate-900">Budget ledger</h3>
                    <p class="mt-1 text-sm text-slate-500">Each entry links to its transaction record, supporting document, and audit actions.</p>
                </div>
                <span class="text-xs text-slate-500">{{ $transactions->total() }} record(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Reference / date</th><th class="px-4 py-3">Program / type</th><th class="px-4 py-3">Beneficiary / details</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Amount</th><th class="px-4 py-3 text-right">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3"><a href="{{ route('admin.budget.show', $transaction) }}" class="font-semibold text-indigo-700 no-underline">{{ $transaction->reference }}</a><span class="mt-1 block text-xs text-slate-500">{{ $transaction->transaction_date->format('M d, Y') }} · FY {{ $transaction->fiscal_year }}</span></td>
                            <td class="px-4 py-3"><span class="font-semibold text-slate-800">{{ $transaction->program }}</span><span class="mt-1 block text-xs capitalize text-slate-500">{{ $transaction->type }}</span></td>
                            <td class="max-w-sm px-4 py-3"><span class="block truncate text-slate-800">{{ $transaction->beneficiary ?: $transaction->application?->full_name ?: '—' }}</span><span class="mt-1 block truncate text-xs text-slate-500">{{ $transaction->description }}</span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $transaction->status === 'committed' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">{{ $transaction->status === 'committed' ? 'Committed — not paid' : ($transaction->type === 'disbursement' ? 'Disbursed' : 'Recorded') }}</span>@if ($transaction->audit_flagged_at)<span class="ml-1 rounded-full bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-800">Re-audit</span>@endif</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-slate-900">₱{{ number_format((float) $transaction->amount, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right"><a href="{{ route('admin.budget.show', $transaction) }}" class="font-semibold text-indigo-700 no-underline">Details</a><a href="{{ route('admin.budget.edit', $transaction) }}" class="ml-3 font-semibold text-slate-600 no-underline">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">No budget transactions match the selected fiscal year and filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 p-4">{{ $transactions->links() }}</div>
        </section>
    </div>

    <dialog id="ledger-export-dialog" class="w-[min(42rem,calc(100%-2rem))] rounded-2xl p-0 shadow-2xl backdrop:bg-slate-950/50">
        <form method="GET" action="{{ route('admin.budget.export') }}" target="_blank" class="space-y-5 p-6">
            <div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-bold text-slate-900">Export budget ledger</h2><p class="mt-1 text-sm text-slate-500">Choose the output format and the columns to include.</p></div><button type="button" onclick="document.getElementById('ledger-export-dialog').close()" class="rounded-lg border px-3 py-1 text-slate-600" aria-label="Close">Close</button></div>
            <input type="hidden" name="fiscal_year" value="{{ $fiscalYear }}"><input type="hidden" name="program" value="{{ $filters['program'] ?? '' }}"><input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}"><input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}"><input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
            <label class="block text-sm font-semibold text-slate-700">Format
                <select name="format" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="csv">CSV spreadsheet</option><option value="excel">Excel-compatible XML (.xml)</option><option value="pdf">Printable report (Save as PDF)</option>
                </select>
            </label>
            <fieldset><legend class="mb-2 text-sm font-semibold text-slate-700">Columns</legend><div class="grid gap-2 sm:grid-cols-3">
                @foreach (['reference' => 'Reference', 'transaction_date' => 'Date', 'type' => 'Type', 'program' => 'Program', 'beneficiary' => 'Beneficiary', 'amount' => 'Amount', 'fiscal_year' => 'Fiscal year', 'status' => 'Status', 'description' => 'Description'] as $field => $label)
                    <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="columns[]" value="{{ $field }}" checked class="rounded border-slate-300 text-indigo-600"><span>{{ $label }}</span></label>
                @endforeach
            </div></fieldset>
            <div class="flex justify-end gap-2"><button type="button" onclick="document.getElementById('ledger-export-dialog').close()" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</button><button class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Export selected entries</button></div>
        </form>
    </dialog>

    <dialog id="post-audit-dialog" class="w-[min(38rem,calc(100%-2rem))] rounded-2xl p-0 shadow-2xl backdrop:bg-slate-950/50">
        <form method="GET" action="{{ route('admin.budget.post-audit-report') }}" target="_blank" class="space-y-5 p-6">
            <div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-bold text-slate-900">Post-audit report setup</h2><p class="mt-1 text-sm text-slate-500">The printable report is built from recorded transactions and current application statuses.</p></div><button type="button" onclick="document.getElementById('post-audit-dialog').close()" class="rounded-lg border px-3 py-1 text-slate-600" aria-label="Close">Close</button></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold text-slate-700">Fiscal year<input type="number" name="fiscal_year" min="2000" max="2100" value="{{ $fiscalYear }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
                <label class="text-sm font-semibold text-slate-700">Program<select name="program" class="mt-1 w-full rounded-lg border-slate-300"><option value="">All programs</option>@foreach ($programOptions as $option)<option value="{{ $option }}" @selected(($filters['program'] ?? '') === $option)>{{ $option }}</option>@endforeach</select></label>
                <label class="text-sm font-semibold text-slate-700">From<input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
                <label class="text-sm font-semibold text-slate-700">To<input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
            </div>
            <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
            <div class="space-y-2"><label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="include_program_metrics" value="1" checked class="rounded border-slate-300 text-indigo-600">Include program-level totals</label><label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="include_compliance" value="1" checked class="rounded border-slate-300 text-indigo-600">Include current application compliance counts</label></div>
            <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900">Use your browser’s Print dialog and choose “Save as PDF” for a PDF copy.</p>
            <div class="flex justify-end gap-2"><button type="button" onclick="document.getElementById('post-audit-dialog').close()" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</button><button class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Generate printable report</button></div>
        </form>
    </dialog>
@endsection
