@extends('admin.layouts.app')

@section('title', 'Record allotment')
@section('pageTitle', 'Record allotment')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <header><a href="{{ route('admin.budget.index', ['fiscal_year' => $fiscalYear]) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a><h2 class="mt-3 text-2xl font-bold text-slate-900">Record allotment update</h2><p class="mt-1 text-sm text-slate-600">Add a real allocation to the ledger. Funds are available to release only after the allotment is saved.</p></header>
        @if ($errors->any())<div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('admin.budget.allotment.store') }}" method="POST" enctype="multipart/form-data" class="grid items-start gap-6 lg:grid-cols-3">
            @csrf
            <section class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <div>
                    <label for="program" class="mb-1 block text-sm font-semibold text-slate-700">Target cash assistance program</label>
                    <input id="program" name="program" list="program-options" required maxlength="100" value="{{ old('program') }}" placeholder="Choose a program or enter its exact name" class="w-full rounded-lg border-slate-300">
                    <datalist id="program-options">@foreach ($programOptions as $option)<option value="{{ $option }}">@endforeach</datalist>
                    @error('program')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-500">Use the same program name as the scholarship when releasing approved applicants.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="amount" class="mb-1 block text-sm font-semibold text-slate-700">Allotment amount (₱)</label><input id="amount" type="number" name="amount" required min="0.01" step="0.01" max="9999999999.99" value="{{ old('amount') }}" class="w-full rounded-lg border-slate-300">@error('amount')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                    <div><label for="fiscal_year" class="mb-1 block text-sm font-semibold text-slate-700">Fiscal year</label><input id="fiscal_year" type="number" name="fiscal_year" required min="2000" max="2100" value="{{ old('fiscal_year', $fiscalYear) }}" class="w-full rounded-lg border-slate-300">@error('fiscal_year')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                </div>
                <div><label for="transaction_date" class="mb-1 block text-sm font-semibold text-slate-700">Allotment date</label><input id="transaction_date" type="date" name="transaction_date" required value="{{ old('transaction_date', now()->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300">@error('transaction_date')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Justification and purpose</label><textarea id="description" name="description" required rows="5" maxlength="5000" class="w-full rounded-lg border-slate-300" placeholder="Describe the source and purpose of this allocation.">{{ old('description') }}</textarea>@error('description')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="supporting_document" class="mb-1 block text-sm font-semibold text-slate-700">Supporting administrative order or document</label><input id="supporting_document" type="file" name="supporting_document" accept=".pdf,.jpg,.jpeg,.png" class="block w-full rounded-lg border border-slate-300 p-2 text-sm"><p class="mt-1 text-xs text-slate-500">Optional; PDF, JPG, or PNG, up to 10 MB. Stored privately and accessible to authorized admins.</p>@error('supporting_document')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            </section>
            <aside class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="border-b border-slate-100 pb-3 font-bold text-slate-900">Allotment summary</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3 text-slate-600"><dt>Current allocation</dt><dd id="current-allocation" class="font-semibold text-slate-900">₱0.00</dd></div>
                    <div class="flex justify-between gap-3 border-b border-slate-100 pb-3 text-slate-600"><dt>Proposed increase</dt><dd id="proposed-increase" class="font-semibold text-amber-700">+ ₱0.00</dd></div>
                    <div class="flex justify-between gap-3 text-slate-900"><dt class="font-bold">New total allocation</dt><dd id="new-allocation" class="font-extrabold text-indigo-700">₱0.00</dd></div>
                    <div class="flex justify-between gap-3 text-slate-600"><dt>Current obligations</dt><dd id="current-obligations" class="font-semibold">₱0.00</dd></div>
                    <div class="flex justify-between gap-3 text-slate-900"><dt class="font-bold">Available after update</dt><dd id="available-after" class="font-bold text-emerald-700">₱0.00</dd></div>
                </dl>
                <p class="rounded-lg bg-slate-50 p-3 text-xs leading-5 text-slate-600">The summary uses recorded totals for the selected program and fiscal year. Saving creates an auditable ledger entry; it does not represent an external bank transfer.</p>
                <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-800">Save allotment</button>
                <a href="{{ route('admin.budget.index') }}" class="block rounded-lg border border-slate-300 px-4 py-3 text-center text-sm font-semibold text-slate-700 no-underline">Cancel</a>
            </aside>
        </form>
    </div>
    <script>
        (() => {
            const summaries = @json($programSummaries->keyBy('program'));
            const programInput = document.getElementById('program');
            const amountInput = document.getElementById('amount');
            const yearInput = document.getElementById('fiscal_year');
            const format = (amount) => `₱${Number(amount || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            const updateSummary = () => {
                const summary = summaries[programInput.value] || {};
                const current = Number(summary.allotted || 0);
                const obligations = Number(summary.committed || 0) + Number(summary.disbursed || 0);
                const proposed = Number(amountInput.value || 0);
                document.getElementById('current-allocation').textContent = format(current);
                document.getElementById('proposed-increase').textContent = `+ ${format(proposed)}`;
                document.getElementById('new-allocation').textContent = format(current + proposed);
                document.getElementById('current-obligations').textContent = format(obligations);
                document.getElementById('available-after').textContent = format(current + proposed - obligations);
            };
            programInput.addEventListener('input', updateSummary);
            amountInput.addEventListener('input', updateSummary);
            yearInput.addEventListener('change', () => {
                const url = new URL(window.location.href);
                url.searchParams.set('fiscal_year', yearInput.value);
                window.location.assign(url);
            });
            updateSummary();
        })();
    </script>
@endsection
