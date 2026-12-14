@extends('admin.layouts.app')

@section('title', $transaction ? 'Edit budget transaction' : ($type === 'allotment' ? 'Record allotment' : 'Commit one-off release'))
@section('pageTitle', $transaction ? 'Edit budget transaction' : ($type === 'allotment' ? 'Record allotment' : 'Commit one-off release'))
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <header>
            <a href="{{ route('admin.budget.index') }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a>
            <h2 class="mt-3 text-2xl font-bold text-slate-900">{{ $transaction ? 'Edit' : ($type === 'allotment' ? 'Record' : 'Commit') }} {{ $type === 'allotment' ? 'allotment' : 'one-off release' }}</h2>
            <p class="mt-1 text-sm text-slate-600">Amounts are checked against the selected program’s available allotment before saving.</p>
        </header>
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" enctype="multipart/form-data" action="{{ $transaction ? route('admin.budget.update', $transaction) : route('admin.budget.milestone.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($transaction) @method('PUT') @endif
            <div>
                <label for="program" class="mb-1 block text-sm font-semibold text-slate-700">Program</label>
                <input id="program" name="program" list="budget-programs" required maxlength="100" value="{{ old('program', $transaction->program ?? '') }}" class="w-full rounded-lg border-slate-300" placeholder="Select or enter a program">
                <datalist id="budget-programs">@foreach ($programOptions as $option)<option value="{{ $option }}">@endforeach</datalist>
                @error('program')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="amount" class="mb-1 block text-sm font-semibold text-slate-700">Amount (₱)</label><input id="amount" type="number" name="amount" required min="0.01" step="0.01" max="9999999999.99" value="{{ old('amount', $transaction->amount ?? '') }}" class="w-full rounded-lg border-slate-300">@error('amount')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="fiscal_year" class="mb-1 block text-sm font-semibold text-slate-700">Fiscal year</label><input id="fiscal_year" type="number" name="fiscal_year" required min="2000" max="2100" value="{{ old('fiscal_year', $transaction->fiscal_year ?? $fiscalYear) }}" class="w-full rounded-lg border-slate-300">@error('fiscal_year')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="transaction_date" class="mb-1 block text-sm font-semibold text-slate-700">{{ $type === 'disbursement' ? 'Scheduled payment date' : 'Allotment date' }}</label><input id="transaction_date" type="date" name="transaction_date" required value="{{ old('transaction_date', optional($transaction->transaction_date ?? null)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300">@error('transaction_date')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
                <div><label for="application_id" class="mb-1 block text-sm font-semibold text-slate-700">Related applicant (optional)</label><select id="application_id" name="application_id" class="w-full rounded-lg border-slate-300"><option value="">No applicant selected</option>@foreach ($applications as $application)<option value="{{ $application->id }}" @selected(old('application_id', $transaction->application_id ?? '') == $application->id)>{{ $application->full_name }} — {{ $application->email }}</option>@endforeach</select>@error('application_id')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            </div>
            <div><label for="beneficiary" class="mb-1 block text-sm font-semibold text-slate-700">Beneficiary or reference (optional)</label><input id="beneficiary" name="beneficiary" maxlength="255" value="{{ old('beneficiary', $transaction->beneficiary ?? '') }}" class="w-full rounded-lg border-slate-300">@error('beneficiary')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div><label for="description" class="mb-1 block text-sm font-semibold text-slate-700">{{ $type === 'allotment' ? 'Justification and purpose' : 'Release description' }}</label><textarea id="description" name="description" required rows="4" maxlength="5000" class="w-full rounded-lg border-slate-300">{{ old('description', $transaction->description ?? '') }}</textarea>@error('description')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div>
                <label for="supporting_document" class="mb-1 block text-sm font-semibold text-slate-700">Supporting document (PDF, JPG, or PNG; max 10 MB)</label>
                <input id="supporting_document" type="file" name="supporting_document" accept=".pdf,.jpg,.jpeg,.png" class="block w-full rounded-lg border border-slate-300 p-2 text-sm">
                @if ($transaction?->supporting_document_path)<p class="mt-1 text-xs text-slate-500">A supporting document is already attached. Uploading another file replaces it.</p>@endif
                @error('supporting_document')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>
            @if ($type === 'disbursement')
                <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">Saving commits and reserves this amount; it does not pay the beneficiary. After actual payment outside BrgyAid, open this transaction and confirm it as disbursed.</p>
            @endif
            <div class="flex justify-end gap-3"><a href="{{ route('admin.budget.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 no-underline">Cancel</a><button class="rounded-lg bg-indigo-700 px-5 py-2 text-sm font-semibold text-white">{{ $transaction ? 'Save changes' : ($type === 'disbursement' ? 'Commit one-off release' : 'Record allotment') }}</button></div>
        </form>
    </div>
@endsection
