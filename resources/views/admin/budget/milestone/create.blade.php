@extends('admin.layouts.app')

@section('title', 'Release approved applicants')
@section('pageTitle', 'Release scholarship funds')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <header><a href="{{ route('admin.budget.index', ['fiscal_year' => $fiscalYear]) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a><h2 class="mt-3 text-2xl font-bold text-slate-900">Release approved scholarship funds</h2><p class="mt-1 text-sm text-slate-600">Select approved applicants. Each release amount is taken from that applicant’s linked scholarship record.</p></header>
        @if ($errors->any())<div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><p class="font-semibold">Release blocked.</p><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form method="GET" action="{{ route('admin.budget.milestone.create') }}" class="grid gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <label class="text-sm font-semibold text-slate-700">Program<select name="program" required class="mt-1 w-full rounded-lg border-slate-300"><option value="">Select an allotted program</option>@foreach ($programs as $option)<option value="{{ $option }}" @selected($program === $option)>{{ $option }}</option>@endforeach</select></label>
            <label class="text-sm font-semibold text-slate-700">Fiscal year<input type="number" name="fiscal_year" min="2000" max="2100" value="{{ $fiscalYear }}" required class="mt-1 w-full rounded-lg border-slate-300"></label>
            <button class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">Load eligible applicants</button>
        </form>

        @if ($program)
            <form method="POST" action="{{ route('admin.budget.milestone.release') }}" class="grid items-start gap-6 lg:grid-cols-3">
                @csrf
                <input type="hidden" name="program" value="{{ $program }}"><input type="hidden" name="fiscal_year" value="{{ $fiscalYear }}">
                <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-2">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="font-bold text-slate-900">Eligible applicants · {{ $program }}</h3><p class="mt-1 text-sm text-slate-500">Applicants already linked to a disbursement in FY {{ $fiscalYear }} are excluded.</p></div><span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">{{ $eligibleApplications->count() }} eligible</span></div>
                    <label class="flex items-center gap-2 text-sm font-semibold text-indigo-800"><input id="select-all-applicants" type="checkbox" class="rounded border-slate-300 text-indigo-600">Select all eligible applicants</label>
                    <div class="divide-y divide-slate-100 rounded-lg border border-slate-200">
                        @forelse ($eligibleApplications as $application)
                            <label class="flex cursor-pointer items-start justify-between gap-4 p-4 hover:bg-slate-50">
                                <span class="flex min-w-0 items-start gap-3">
                                    <input type="checkbox" name="application_ids[]" value="{{ $application->id }}" data-applicant-amount="{{ $application->scholarship->amount }}" class="applicant-selection mt-1 rounded border-slate-300 text-indigo-600">
                                    <span class="min-w-0"><span class="block font-semibold text-slate-900">{{ $application->full_name }}</span><span class="mt-1 block text-xs text-slate-500">{{ $application->school ?: 'School not recorded' }} · {{ $application->course ?: 'Course not recorded' }}</span><span class="mt-1 block text-xs text-slate-500">Application #{{ $application->id }} · Approved</span></span>
                                </span>
                                <span class="whitespace-nowrap text-right"><span class="block font-bold text-slate-900">₱{{ number_format((float) $application->scholarship->amount, 2) }}</span><span class="text-xs text-slate-500">linked scholarship amount</span></span>
                            </label>
                        @empty
                            <p class="p-6 text-center text-sm text-slate-500">No approved, unreleased applicants with a linked scholarship amount were found for this program and fiscal year.</p>
                        @endforelse
                    </div>
                    @error('application_ids')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                    @if ($blockedApplications > 0)
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">{{ $blockedApplications }} application(s) for this program are marked Incomplete Docs and cannot be selected for release.</div>
                    @endif
                </section>

                <aside class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
                    <h3 class="border-b border-slate-100 pb-3 font-bold text-slate-900">Release review</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Selected applicants</dt><dd id="selected-applicant-count" class="font-bold text-slate-900">0</dd></div>
                        <div class="flex justify-between gap-3 border-b border-slate-100 pb-3"><dt class="text-slate-600">Total release amount</dt><dd id="selected-release-total" class="font-bold text-indigo-800">₱0.00</dd></div>
                    </dl>
                    <div class="space-y-3 rounded-lg bg-emerald-50 p-4 text-xs text-emerald-900">
                        <p class="font-bold">Pre-disbursement checks</p>
                        <ul class="list-inside list-disc space-y-1"><li>Only Approved applications with linked scholarship amounts are listed.</li><li>Duplicate applicant releases for this fiscal year are excluded and checked again on submit.</li><li>Available allotment is rechecked atomically before entries are saved.</li></ul>
                    </div>
                    <div><label for="release_date" class="mb-1 block text-sm font-semibold text-slate-700">Release / scheduled date</label><input id="release_date" type="date" name="release_date" min="{{ now()->format('Y-m-d') }}" value="{{ old('release_date', now()->format('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300">@error('release_date')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror<p class="mt-1 text-xs text-slate-500">All dates create committed entries that reserve funds. Confirm actual payment from each transaction page before it is counted as disbursed.</p></div>
                    <div><label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Release note (optional)</label><textarea id="description" name="description" rows="3" maxlength="5000" class="w-full rounded-lg border-slate-300" placeholder="Optional batch or payment note">{{ old('description') }}</textarea>@error('description')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                    <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-xs leading-5 text-slate-700"><input type="checkbox" name="authorization_confirmed" value="1" required class="mt-1 rounded border-slate-300 text-indigo-600"><span>I confirm these selected applicants are authorized for the listed scholarship amounts. This records the admin action; it does not claim a chairman signature or initiate a bank transfer.</span></label>
                    @error('authorization_confirmed')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                    <button type="submit" @disabled($eligibleApplications->isEmpty()) class="w-full rounded-lg bg-indigo-700 px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:opacity-50">Authorize and reserve selected releases</button>
                    <a href="{{ route('admin.budget.milestone.create') }}" class="block text-center text-sm font-semibold text-slate-600 no-underline">Change program</a>
                    <a href="{{ route('admin.budget.disbursement.create') }}" class="block text-center text-xs font-semibold text-indigo-700 no-underline">Record one-off disbursement instead</a>
                </aside>
            </form>
        @else
            <section class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <h3 class="font-bold text-slate-900">Choose an allotted program</h3>
                <p class="mt-2 text-sm text-slate-500">Available options come from real allotment records for the selected fiscal year.</p>
                @if ($programs->isEmpty())<p class="mt-3 text-sm font-semibold text-amber-800">No allotments are recorded for FY {{ $fiscalYear }}. Record an allotment before releasing funds.</p>@endif
            </section>
        @endif
    </div>
    <script>
        (() => {
            const boxes = Array.from(document.querySelectorAll('.applicant-selection'));
            const selectAll = document.getElementById('select-all-applicants');
            const amount = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
            const updateTotals = () => {
                const selected = boxes.filter((box) => box.checked);
                const total = selected.reduce((sum, box) => sum + Number(box.dataset.applicantAmount || 0), 0);
                const countElement = document.getElementById('selected-applicant-count');
                const totalElement = document.getElementById('selected-release-total');
                if (countElement) countElement.textContent = String(selected.length);
                if (totalElement) totalElement.textContent = amount.format(total);
                if (selectAll) selectAll.checked = boxes.length > 0 && selected.length === boxes.length;
            };
            boxes.forEach((box) => box.addEventListener('change', updateTotals));
            selectAll?.addEventListener('change', () => {
                boxes.forEach((box) => { box.checked = selectAll.checked; });
                updateTotals();
            });
            updateTotals();
        })();
    </script>
@endsection
