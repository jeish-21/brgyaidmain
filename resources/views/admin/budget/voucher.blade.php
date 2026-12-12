@extends('admin.layouts.app')

@section('title', 'Disbursement voucher')
@section('pageTitle', 'Disbursement voucher')
@section('activePage', 'budget')
@section('bodyClass', 'print-budget-document')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex flex-wrap justify-between gap-3 print:hidden">
            <a href="{{ route('admin.budget.show', $transaction) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Transaction details</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Print / Save as PDF</button>
        </div>
        <article class="rounded-xl border border-slate-300 bg-white p-8 shadow-sm print:border-0 print:p-0 print:shadow-none">
            <div class="border-b-2 border-slate-900 pb-5 text-center"><p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500">{{ auth()->user()->barangay?->name ?? 'Barangay' }}</p><h1 class="mt-2 text-2xl font-bold text-slate-900">Disbursement voucher</h1><p class="mt-1 text-sm text-slate-600">Internal transaction record · Reference {{ $transaction->reference }}</p></div>
            <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Program</dt><dd class="mt-1 font-semibold">{{ $transaction->program }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Fiscal year</dt><dd class="mt-1 font-semibold">{{ $transaction->fiscal_year }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Beneficiary</dt><dd class="mt-1 font-semibold">{{ $transaction->beneficiary ?: $transaction->application?->full_name ?: 'Not specified' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Transaction date</dt><dd class="mt-1 font-semibold">{{ $transaction->transaction_date->format('F d, Y') }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Transaction status</dt><dd class="mt-1 font-semibold">{{ $transaction->status === 'committed' ? 'Committed / scheduled' : 'Recorded' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-slate-500">Amount</dt><dd class="mt-1 text-xl font-bold">₱{{ number_format((float) $transaction->amount, 2) }}</dd></div>
            </dl>
            <div class="mt-6 rounded-lg border border-slate-200 p-4"><p class="text-xs font-semibold uppercase text-slate-500">Description</p><p class="mt-2 whitespace-pre-wrap text-sm">{{ $transaction->description }}</p></div>
            @if ($transaction->application?->scholarship)
                <p class="mt-4 text-sm text-slate-600">Linked scholarship amount: ₱{{ number_format((float) $transaction->application->scholarship->amount, 2) }}</p>
            @endif
            <div class="mt-12 grid gap-8 sm:grid-cols-2">
                <div class="border-t border-slate-400 pt-2"><p class="text-sm font-semibold">{{ $transaction->creator?->name ?? 'Unknown admin' }}</p><p class="text-xs text-slate-500">Recorded by</p></div>
                <div class="border-t border-slate-400 pt-2"><p class="text-sm font-semibold">{{ $transaction->reference }}</p><p class="text-xs text-slate-500">Transaction reference</p></div>
            </div>
            <p class="mt-8 border-t border-slate-200 pt-4 text-xs text-slate-500">This document records a BrgyAid budget transaction. It is not proof of an external bank transfer or an electronic signature.</p>
        </article>
    </div>
@endsection
