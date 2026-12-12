@extends('admin.layouts.app')

@section('title', 'Post-audit budget report')
@section('pageTitle', 'Post-audit report')
@section('activePage', 'budget')
@section('bodyClass', 'print-budget-document')

@section('content')
    <div class="mx-auto max-w-6xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden"><a href="{{ route('admin.budget.index') }}" class="text-sm font-semibold text-indigo-700 no-underline">← Budget workspace</a><button type="button" onclick="window.print()" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Print / Save as PDF</button></div>
        <article class="rounded-xl border border-slate-300 bg-white p-6 print:border-0 print:p-0">
            <header class="border-b border-slate-300 pb-4"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ auth()->user()->barangay?->name ?? 'Barangay' }} · {{ isset($filters['fiscal_year']) ? 'FY '.$filters['fiscal_year'] : 'All fiscal years' }}</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Post-audit budget report</h1><p class="mt-1 text-sm text-slate-600">Generated {{ now()->format('F d, Y g:i A') }} · Entries: {{ $transactions->count() }}</p>@if (!empty($filters['date_from']) || !empty($filters['date_to']))<p class="mt-1 text-sm text-slate-600">Date range: {{ $filters['date_from'] ?? 'earliest' }} to {{ $filters['date_to'] ?? 'latest' }}</p>@endif</header>
            <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg bg-slate-50 p-4"><p class="text-xs text-slate-500">Allotted</p><p class="mt-1 text-lg font-bold">₱{{ number_format($summary['allotted'], 2) }}</p></div>
                <div class="rounded-lg bg-amber-50 p-4"><p class="text-xs text-amber-800">Committed</p><p class="mt-1 text-lg font-bold">₱{{ number_format($summary['committed'], 2) }}</p></div>
                <div class="rounded-lg bg-indigo-50 p-4"><p class="text-xs text-indigo-800">Disbursed</p><p class="mt-1 text-lg font-bold">₱{{ number_format($summary['disbursed'], 2) }}</p></div>
                <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-emerald-800">{{ empty($filters['date_from'] ?? null) && empty($filters['date_to'] ?? null) ? 'Available cycle balance' : 'Net balance impact' }}</p><p class="mt-1 text-lg font-bold">₱{{ number_format($summary['balance'], 2) }}</p></div>
            </section>
            @if ($includeProgramMetrics)
                <section class="mt-6"><h2 class="font-bold text-slate-900">Program totals</h2><div class="mt-2 overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr class="border-b text-xs uppercase text-slate-500"><th class="py-2">Program</th><th class="py-2 text-right">Allotted</th><th class="py-2 text-right">Committed</th><th class="py-2 text-right">Disbursed</th><th class="py-2 text-right">Balance</th></tr></thead><tbody>@forelse ($programSummaries as $programSummary)<tr class="border-b border-slate-100"><td class="py-2">{{ $programSummary['program'] }}</td><td class="py-2 text-right">₱{{ number_format($programSummary['allotted'], 2) }}</td><td class="py-2 text-right">₱{{ number_format($programSummary['committed'], 2) }}</td><td class="py-2 text-right">₱{{ number_format($programSummary['disbursed'], 2) }}</td><td class="py-2 text-right">₱{{ number_format($programSummary['balance'], 2) }}</td></tr>@empty<tr><td colspan="5" class="py-4 text-center text-slate-500">No program data in this report.</td></tr>@endforelse</tbody></table></div></section>
            @endif
            @if ($includeCompliance)
                <section class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4"><h2 class="font-bold text-amber-950">Current application compliance snapshot</h2><p class="mt-1 text-sm text-amber-900">{{ $approvedApplications }} approved application(s); {{ $incompleteDocuments }} application(s) currently marked Incomplete Docs.</p><p class="mt-1 text-xs text-amber-800">These are current status counts, not counts limited to the report date range.</p></section>
            @endif
            <section class="mt-6"><h2 class="font-bold text-slate-900">Transaction detail</h2><div class="mt-2 overflow-x-auto"><table class="w-full min-w-[800px] text-left text-xs"><thead><tr class="border-b text-slate-500"><th class="py-2">Reference / date</th><th class="py-2">Program</th><th class="py-2">Type / status</th><th class="py-2">Beneficiary</th><th class="py-2 text-right">Amount</th><th class="py-2">Recorded by</th></tr></thead><tbody>@forelse ($transactions as $transaction)<tr class="border-b border-slate-100"><td class="py-2">{{ $transaction->reference }}<br>{{ $transaction->transaction_date->format('Y-m-d') }}</td><td class="py-2">{{ $transaction->program }}</td><td class="py-2">{{ ucfirst($transaction->type) }} / {{ $transaction->status }}</td><td class="py-2">{{ $transaction->beneficiary ?: $transaction->application?->full_name ?: '—' }}</td><td class="py-2 text-right">₱{{ number_format((float) $transaction->amount, 2) }}</td><td class="py-2">{{ $transaction->creator?->name ?? '—' }}</td></tr>@empty<tr><td colspan="6" class="py-8 text-center text-slate-500">No matching transactions.</td></tr>@endforelse</tbody></table></div></section>
            <p class="mt-6 border-t border-slate-200 pt-4 text-xs text-slate-500">This report is generated from barangay-scoped BrgyAid records. It is not an external bank reconciliation or a substitute for source-document review.</p>
        </article>
    </div>
@endsection
