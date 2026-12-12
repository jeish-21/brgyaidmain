@extends('admin.layouts.app')

@section('title', 'Budget utilization warning')
@section('pageTitle', 'Budget safeguards')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <p class="font-semibold">The safeguard action could not be completed.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <header>
            <a href="{{ route('admin.budget.index', ['fiscal_year' => $fiscalYear]) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a>
            <p class="mt-4 text-sm font-semibold uppercase tracking-wide text-rose-700">Budget safeguard</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-900">Utilization and spending controls</h2>
            <p class="mt-1 max-w-3xl text-sm text-slate-600">Totals are calculated from the selected fiscal year’s ledger. Reallocation and addendum actions are follow-up requests; they do not move funds or submit to an external office.</p>
        </header>

        <form method="GET" action="{{ route('admin.budget.limit.limit') }}" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <label class="text-sm font-semibold text-slate-700">Fiscal year
                <input type="number" name="fiscal_year" min="2000" max="2100" value="{{ $fiscalYear }}" class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            <label class="text-sm font-semibold text-slate-700">Program
                <select name="program" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="">Select a program</option>
                    @foreach ($programSummaries as $summary)
                        <option value="{{ $summary['program'] }}" @selected($program === $summary['program'])>{{ $summary['program'] }} · {{ number_format($summary['utilization'], 1) }}%</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Load utilization</button>
        </form>

        @if ($selectedSummary)
            @php($obligated = $selectedSummary['committed'] + $selectedSummary['disbursed'])
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Program</p><p class="mt-2 font-bold text-slate-900">{{ $selectedSummary['program'] }}</p></article>
                <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Allotted</p><p class="mt-2 text-xl font-bold text-slate-900">₱{{ number_format($selectedSummary['allotted'], 2) }}</p></article>
                <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Committed + disbursed</p><p class="mt-2 text-xl font-bold {{ $selectedSummary['utilization'] >= 80 ? 'text-rose-700' : 'text-slate-900' }}">₱{{ number_format($obligated, 2) }}</p></article>
                <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Available ledger balance</p><p class="mt-2 text-xl font-bold text-emerald-800">₱{{ number_format($selectedSummary['balance'], 2) }}</p></article>
            </section>

            <div class="grid gap-6 xl:grid-cols-3">
                <section class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 xl:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div><h3 class="font-bold text-slate-900">Utilization evidence</h3><p class="mt-1 text-sm text-slate-500">FY {{ $fiscalYear }} · {{ $selectedSummary['program'] }}</p></div>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $selectedSummary['utilization'] >= 80 ? 'bg-rose-100 text-rose-800' : 'bg-indigo-100 text-indigo-800' }}">{{ number_format($selectedSummary['utilization'], 1) }}% obligated</span>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $selectedSummary['utilization'] >= 80 ? 'bg-rose-500' : 'bg-indigo-600' }}" style="width: {{ min(100, max(0, $selectedSummary['utilization'])) }}%"></div></div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-lg bg-slate-50 p-4"><p class="text-xs text-slate-500">Future commitments</p><p class="mt-1 font-bold text-slate-900">₱{{ number_format($selectedSummary['committed'], 2) }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-4"><p class="text-xs text-slate-500">Recorded disbursements</p><p class="mt-1 font-bold text-slate-900">₱{{ number_format($selectedSummary['disbursed'], 2) }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-4"><p class="text-xs text-slate-500">Active cap</p><p class="mt-1 font-bold text-slate-900">{{ $selectedSummary['cap'] ? '₱'.number_format((float) $selectedSummary['cap']->cap_amount, 2) : 'Not set' }}</p><p class="mt-1 text-xs text-slate-500">Remaining under cap: ₱{{ number_format($selectedSummary['available_under_cap'], 2) }}</p></div>
                    </div>
                    @if ($selectedSummary['utilization'] >= 80)
                        <p class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">This program has reached the 80% utilization alert threshold based on committed and recorded transactions.</p>
                    @else
                        <p class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">This program is below the 80% utilization alert threshold.</p>
                    @endif
                </section>

                <aside class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
                    <h3 class="font-bold text-slate-900">Set a spending cap</h3>
                    <p class="text-sm text-slate-600">A cap blocks future disbursements above this amount. It cannot be lower than existing commitments or higher than the recorded allotment.</p>
                    <form method="POST" action="{{ route('admin.budget.cap.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="program" value="{{ $selectedSummary['program'] }}">
                        <input type="hidden" name="fiscal_year" value="{{ $fiscalYear }}">
                        <label class="block text-sm font-semibold text-slate-700">Maximum committed + disbursed (₱)
                            <input type="number" name="cap_amount" min="{{ $obligated }}" max="{{ $selectedSummary['allotted'] }}" step="0.01" value="{{ old('cap_amount', $selectedSummary['cap']?->cap_amount) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Reason
                            <textarea name="reason" rows="3" maxlength="2000" required class="mt-1 w-full rounded-lg border-slate-300">{{ old('reason', $selectedSummary['cap']?->reason) }}</textarea>
                        </label>
                        <button class="w-full rounded-lg bg-rose-700 px-4 py-2.5 text-sm font-bold text-white">Save cap</button>
                    </form>
                </aside>
            </div>

            <section class="grid gap-6 lg:grid-cols-2">
                <form method="POST" action="{{ route('admin.budget.safeguards.store') }}" class="space-y-3 rounded-xl border border-slate-200 bg-white p-5">
                    @csrf
                    <input type="hidden" name="request_type" value="reallocation">
                    <input type="hidden" name="program" value="{{ $selectedSummary['program'] }}">
                    <input type="hidden" name="fiscal_year" value="{{ $fiscalYear }}">
                    <h3 class="font-bold text-slate-900">Request budget reallocation</h3>
                    <p class="text-xs text-slate-500">Records a request only; the ledger changes only after the actual source and destination allotment entries are recorded.</p>
                    <label class="block text-sm font-semibold text-slate-700">Destination program
                        <select name="related_program" required class="mt-1 w-full rounded-lg border-slate-300">
                            <option value="">Choose destination</option>
                            @foreach ($programOptions as $option)
                                @if ($option !== $selectedSummary['program'])<option value="{{ $option }}">{{ $option }}</option>@endif
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Amount requested (₱)<input type="number" name="amount" min="0.01" max="{{ max(0, $selectedSummary['balance']) }}" step="0.01" required class="mt-1 w-full rounded-lg border-slate-300"></label>
                    <label class="block text-sm font-semibold text-slate-700">Reason<textarea name="reason" rows="3" maxlength="2000" required class="mt-1 w-full rounded-lg border-slate-300"></textarea></label>
                    <button class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-sm font-bold text-indigo-800">Record reallocation request</button>
                </form>

                <form method="POST" action="{{ route('admin.budget.safeguards.store') }}" class="space-y-3 rounded-xl border border-slate-200 bg-white p-5">
                    @csrf
                    <input type="hidden" name="request_type" value="addendum">
                    <input type="hidden" name="program" value="{{ $selectedSummary['program'] }}">
                    <input type="hidden" name="fiscal_year" value="{{ $fiscalYear }}">
                    <h3 class="font-bold text-slate-900">Record allotment addendum request</h3>
                    <p class="text-xs text-slate-500">This creates a tracked internal request; it is not submitted to a municipal or external office.</p>
                    <label class="block text-sm font-semibold text-slate-700">Additional amount requested (₱)<input type="number" name="amount" min="0.01" step="0.01" required class="mt-1 w-full rounded-lg border-slate-300"></label>
                    <label class="block text-sm font-semibold text-slate-700">Reason<textarea name="reason" rows="3" maxlength="2000" required class="mt-1 w-full rounded-lg border-slate-300"></textarea></label>
                    <button class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-800">Record addendum request</button>
                </form>
            </section>
        @else
            <section class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <h3 class="font-bold text-slate-900">No program utilization data for FY {{ $fiscalYear }}</h3>
                <p class="mt-2 text-sm text-slate-500">Record allotments before setting a cap or creating program-level requests.</p>
            </section>
        @endif

        <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between gap-3"><h3 class="font-bold text-slate-900">Safeguard requests</h3><span class="text-xs text-slate-500">Internal tracking · FY {{ $fiscalYear }}</span></div>
            @forelse ($requests as $safeguardRequest)
                <article class="grid gap-3 rounded-lg border border-slate-100 p-4 lg:grid-cols-[1fr_auto]">
                    <div>
                        <div class="flex flex-wrap items-center gap-2"><span class="font-semibold text-slate-900">{{ str_replace('_', ' ', ucfirst($safeguardRequest->request_type)) }}</span><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $safeguardRequest->status === 'open' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700' }}">{{ ucfirst($safeguardRequest->status) }}</span></div>
                        <p class="mt-1 text-sm text-slate-700">{{ $safeguardRequest->program }}@if ($safeguardRequest->related_program) → {{ $safeguardRequest->related_program }}@endif @if ($safeguardRequest->amount) · ₱{{ number_format((float) $safeguardRequest->amount, 2) }}@endif</p>
                        @if ($safeguardRequest->application)<p class="mt-1 text-xs text-slate-500">Application #{{ $safeguardRequest->application_id }} · {{ $safeguardRequest->application->full_name }}</p>@endif
                        <p class="mt-1 whitespace-pre-wrap text-sm text-slate-600">{{ $safeguardRequest->reason }}</p>
                        @if ($safeguardRequest->resolution_note)<p class="mt-2 text-xs text-slate-500">Handled by {{ $safeguardRequest->resolver?->name ?? 'Unknown admin' }}: {{ $safeguardRequest->resolution_note }}</p>@endif
                    </div>
                    @if ($safeguardRequest->status === 'open')
                        <form method="POST" action="{{ route('admin.budget.safeguards.resolve', $safeguardRequest) }}" class="flex min-w-56 flex-col gap-2">
                            @csrf
                            <label class="text-xs font-semibold text-slate-600">Handling note<textarea name="resolution_note" required maxlength="2000" rows="2" class="mt-1 w-full rounded-lg border-slate-300"></textarea></label>
                            <button class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700">Mark handled with note</button>
                        </form>
                    @endif
                </article>
            @empty
                <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">No safeguard requests have been recorded for this filter.</p>
            @endforelse
        </section>
    </div>
@endsection
