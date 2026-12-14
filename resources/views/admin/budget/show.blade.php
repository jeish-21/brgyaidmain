@extends('admin.layouts.app')

@section('title', 'Budget transaction '.$transaction->reference)
@section('pageTitle', 'Budget transaction')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        @if (session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div><a href="{{ route('admin.budget.index', ['fiscal_year' => $transaction->fiscal_year]) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget ledger</a><p class="mt-4 text-xs font-bold uppercase tracking-wide text-slate-500">{{ ucfirst($transaction->type) }} · FY {{ $transaction->fiscal_year }}</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $transaction->reference }}</h2><p class="mt-1 text-sm text-slate-600">Recorded {{ $transaction->transaction_date->format('F d, Y') }} by {{ $transaction->creator?->name ?? 'Unknown admin' }}</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('admin.budget.edit', $transaction) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 no-underline">Edit transaction</a>@if ($transaction->type === 'disbursement')<a href="{{ route('admin.budget.voucher', $transaction) }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white no-underline">Print voucher</a>@endif</div>
        </header>

        @if ($transaction->audit_flagged_at)
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4"><p class="font-bold text-rose-900">Flagged for re-audit on {{ $transaction->audit_flagged_at->format('M d, Y g:i A') }}</p><p class="mt-1 text-sm text-rose-800">{{ $transaction->audit_flag_note }}</p></div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-2">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Program</p><p class="mt-1 font-semibold text-slate-900">{{ $transaction->program }}</p></div>
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Amount</p><p class="mt-1 text-xl font-bold text-slate-900">₱{{ number_format((float) $transaction->amount, 2) }}</p></div>
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</p><p class="mt-1 font-semibold text-slate-900">{{ $transaction->status === 'committed' ? 'Committed — payment not yet confirmed' : ($transaction->type === 'disbursement' ? 'Disbursed' : 'Recorded') }}</p></div>
                    @if ($transaction->schedule_locked_at)<div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Schedule</p><p class="mt-1 font-semibold text-slate-900">Locked {{ $transaction->schedule_locked_at->format('M d, Y g:i A') }}</p></div>@endif
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Beneficiary</p><p class="mt-1 font-semibold text-slate-900">{{ $transaction->beneficiary ?: $transaction->application?->full_name ?: 'Not linked to an applicant' }}</p></div>
                </div>
                <div class="border-t border-slate-100 pt-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description / justification</p><p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-700">{{ $transaction->description }}</p></div>
                @if ($transaction->supporting_document_path)
                    <div class="border-t border-slate-100 pt-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Supporting document</p><a href="{{ route('admin.budget.document', $transaction) }}" class="mt-2 inline-flex items-center gap-2 font-semibold text-indigo-700 no-underline">Download attached document <span aria-hidden="true">↓</span></a></div>
                @endif
                @if ($transaction->application)
                    <div class="border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between gap-3"><h3 class="font-bold text-slate-900">Linked application</h3><a href="{{ route('admin.applications.show', $transaction->application) }}" class="text-sm font-semibold text-indigo-700 no-underline">View application</a></div>
                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                            <div><dt class="text-slate-500">Applicant</dt><dd class="font-semibold">{{ $transaction->application->full_name }}</dd></div>
                            <div><dt class="text-slate-500">Application status</dt><dd class="font-semibold">{{ $transaction->application->status }}</dd></div>
                            <div><dt class="text-slate-500">Linked scholarship</dt><dd class="font-semibold">{{ $transaction->application->scholarship?->name ?? 'Not linked' }}</dd></div>
                            <div><dt class="text-slate-500">Scholarship amount</dt><dd class="font-semibold">{{ $transaction->application->scholarship ? '₱'.number_format((float) $transaction->application->scholarship->amount, 2) : 'Not available' }}</dd></div>
                        </dl>
                    </div>
                @endif
            </section>
            <aside class="space-y-5">
                <section class="rounded-xl border border-rose-200 bg-white p-5">
                    <h3 class="font-bold text-slate-900">Flag for re-audit</h3>
                    <p class="mt-1 text-sm text-slate-600">Record a reason so the transaction appears in the audit trail and admin alerts.</p>
                    <form method="POST" action="{{ route('admin.budget.re-audit', $transaction) }}" class="mt-4 space-y-3">
                        @csrf
                        <label for="audit_flag_note" class="block text-sm font-semibold text-slate-700">Reason</label>
                        <textarea id="audit_flag_note" name="audit_flag_note" rows="4" required maxlength="2000" class="w-full rounded-lg border-slate-300" placeholder="Describe what should be checked.">{{ old('audit_flag_note', $transaction->audit_flag_note) }}</textarea>
                        @error('audit_flag_note')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                        <button class="w-full rounded-lg border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-800 hover:bg-rose-100">{{ $transaction->audit_flagged_at ? 'Update audit flag' : 'Flag for re-audit' }}</button>
                    </form>
                </section>
                <section class="rounded-xl border border-slate-200 bg-white p-5">
                    <h3 class="font-bold text-slate-900">Audit trail</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($auditLogs as $log)
                            <article class="border-l-2 border-indigo-200 pl-3"><p class="text-sm font-semibold text-slate-800">{{ str_replace('_', ' ', ucfirst($log->action)) }}</p><p class="mt-1 text-xs text-slate-600">{{ $log->description }}</p><p class="mt-1 text-xs text-slate-400">{{ $log->actor_name }} · {{ $log->created_at->format('M d, Y g:i A') }}</p></article>
                        @empty
                            <p class="text-sm text-slate-500">No audit entries are recorded for this transaction yet.</p>
                        @endforelse
                    </div>
                </section>
                @if ($transaction->type === 'disbursement' && $transaction->status === 'committed')
                    <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                        <h3 class="font-bold text-emerald-950">Confirm disbursement</h3>
                        @if ($transaction->transaction_date->isFuture())
                            <p class="mt-1 text-sm text-emerald-900">This release is committed, not paid, and is scheduled for {{ $transaction->transaction_date->format('M d, Y') }}. Payment cannot be confirmed before that date.</p>
                        @else
                            <p class="mt-1 text-sm text-emerald-900">Make the payment outside BrgyAid first. Then confirm it here; this updates the ledger but does not transfer funds.</p>
                            <form method="POST" action="{{ route('admin.budget.complete', $transaction) }}" class="mt-3 space-y-3">
                                @csrf
                                <label class="flex items-start gap-2 text-xs leading-5 text-emerald-950"><input type="checkbox" name="payment_confirmed" value="1" required class="mt-1 rounded border-emerald-400 text-emerald-700"><span>I confirm the beneficiary has actually been paid. This changes the ledger status only; it does not transmit funds.</span></label>
                                @error('payment_confirmed')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                                <button class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white">Confirm payment and mark as disbursed</button>
                            </form>
                        @endif
                    </section>
                @endif
                @if ($transaction->schedule_locked_at)
                    <p class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs leading-5 text-slate-600">This release is schedule-locked and cannot be deleted. Its disbursement must still be confirmed after actual payment.</p>
                @else
                    <form method="POST" action="{{ route('admin.budget.destroy', $transaction) }}" onsubmit="return confirm('Delete this transaction? The audit log will retain the deletion record.')" class="rounded-xl border border-slate-200 bg-white p-4">
                        @csrf @method('DELETE')
                        <button class="text-sm font-semibold text-rose-700">Delete transaction</button>
                    </form>
                @endif
            </aside>
        </div>
    </div>
@endsection
