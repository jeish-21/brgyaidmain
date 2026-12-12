@extends('admin.layouts.app')

@section('title', $title)
@section('pageTitle', $title)
@section('activePage', 'budget')
@section('bodyClass', 'print-budget-document')

@section('content')
    <div class="mx-auto max-w-6xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden"><div><a href="{{ route('admin.budget.index') }}" class="text-sm font-semibold text-indigo-700 no-underline">← Budget workspace</a><p class="mt-2 text-sm text-slate-600">Printable output based on the selected ledger entries.</p></div><button type="button" onclick="window.print()" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Print / Save as PDF</button></div>
        <article class="rounded-xl border border-slate-300 bg-white p-6 print:border-0 print:p-0">
            <header class="border-b border-slate-300 pb-4"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ auth()->user()->barangay?->name ?? 'Barangay' }} · Fiscal year {{ $filters['fiscal_year'] ?? 'all' }}</p><h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $title }}</h1><p class="mt-1 text-sm text-slate-600">Generated {{ now()->format('F d, Y g:i A') }}</p></header>
            <div class="mt-4 grid gap-3 sm:grid-cols-4">
                <div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Allotted</p><p class="font-bold">₱{{ number_format($summary['allotted'], 2) }}</p></div>
                <div class="rounded-lg bg-amber-50 p-3"><p class="text-xs text-amber-800">Committed</p><p class="font-bold">₱{{ number_format($summary['committed'], 2) }}</p></div>
                <div class="rounded-lg bg-indigo-50 p-3"><p class="text-xs text-indigo-800">Disbursed</p><p class="font-bold">₱{{ number_format($summary['disbursed'], 2) }}</p></div>
                <div class="rounded-lg bg-emerald-50 p-3"><p class="text-xs text-emerald-800">Net balance impact</p><p class="font-bold">₱{{ number_format($summary['balance'], 2) }}</p></div>
            </div>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left text-xs">
                    <thead><tr>@foreach ($fields as $label)<th class="border-b border-slate-300 px-2 py-2 font-bold">{{ $label }}</th>@endforeach</tr></thead>
                    <tbody>@forelse ($transactions as $transaction)<tr>@foreach ($fields as $field => $label)<td class="border-b border-slate-200 px-2 py-2">{{ $field === 'transaction_date' ? $transaction->transaction_date->format('Y-m-d') : ($field === 'amount' ? '₱'.number_format((float) $transaction->amount, 2) : ($transaction->{$field} ?? '')) }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($fields) }}" class="px-2 py-8 text-center text-slate-500">No matching ledger entries.</td></tr>@endforelse</tbody>
                </table>
            </div>
            <p class="mt-5 text-xs text-slate-500">This report reflects recorded application data and transaction records; verify source documents during audit.</p>
        </article>
    </div>
@endsection
