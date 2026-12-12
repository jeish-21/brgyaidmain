@extends('admin.layouts.app')

@php($isSkills = $category === 'skills')
@section('title', $isSkills ? 'Skills / TVET releases' : 'Tertiary scheduled releases')
@section('pageTitle', 'Scheduled releases')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <p class="font-semibold">The schedule action could not be completed.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <header>
            <a href="{{ route('admin.budget.index', ['fiscal_year' => $fiscalYear]) }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a>
            <p class="mt-4 text-sm font-semibold uppercase tracking-wide text-indigo-700">Committed disbursements · FY {{ $fiscalYear }}</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $isSkills ? 'Skills / TVET scheduled releases' : 'Tertiary scheduled releases' }}</h2>
            <p class="mt-1 max-w-3xl text-sm text-slate-600">Only future-dated or due committed ledger entries whose stored program or scholarship name identifies {{ $isSkills ? 'skills / TVET / technical / vocational' : 'tertiary assistance / TAP' }} are listed. Batch names and training checklists are not stored in BrgyAid, so none are assumed here.</p>
        </header>

        <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <label class="text-sm font-semibold text-slate-700">Fiscal year<input type="number" name="fiscal_year" min="2000" max="2100" value="{{ $fiscalYear }}" class="mt-1 w-full rounded-lg border-slate-300"></label>
            <label class="text-sm font-semibold text-slate-700">Program
                <select name="program" class="mt-1 w-full rounded-lg border-slate-300"><option value="">All matching programs</option>@foreach ($programOptions as $option)<option value="{{ $option }}" @selected(($filters['program'] ?? '') === $option)>{{ $option }}</option>@endforeach</select>
            </label>
            <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Apply</button>
        </form>

        <section class="grid gap-4 sm:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Committed releases</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($releaseCount) }}</p></article>
            <article class="rounded-xl border border-amber-200 bg-amber-50 p-5"><p class="text-sm text-amber-800">Reserved amount</p><p class="mt-2 text-2xl font-bold text-amber-950">₱{{ number_format($totalAmount, 2) }}</p><p class="mt-1 text-xs text-amber-800">This does not indicate funds have been transferred.</p></article>
        </section>

        <section class="space-y-4">
            @forelse ($releases as $release)
                <article class="grid gap-5 rounded-xl border border-slate-200 bg-white p-5 xl:grid-cols-[1fr_auto]">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.budget.show', $release) }}" class="text-lg font-bold text-indigo-800 no-underline">{{ $release->beneficiary ?: $release->application?->full_name ?: $release->reference }}</a>
                                <p class="mt-1 text-sm text-slate-600">{{ $release->program }} · {{ $release->reference }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $release->transaction_date->isBefore(today()) ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-900' }}">{{ $release->transaction_date->isBefore(today()) ? 'Overdue' : 'Scheduled' }} · {{ $release->transaction_date->format('M d, Y') }}</span>
                        </div>
                        <div class="grid gap-3 rounded-lg bg-slate-50 p-3 text-sm sm:grid-cols-3">
                            <div><span class="text-slate-500">Release amount</span><p class="font-bold text-slate-900">₱{{ number_format((float) $release->amount, 2) }}</p></div>
                            <div><span class="text-slate-500">Application status</span><p class="font-semibold text-slate-900">{{ $release->application?->status ?? 'No linked application' }}</p></div>
                            <div><span class="text-slate-500">Linked scholarship</span><p class="font-semibold text-slate-900">{{ $release->application?->scholarship?->name ?? 'Not recorded' }}</p></div>
                        </div>
                        @if ($release->schedule_locked_at)
                            <p class="text-xs font-semibold text-slate-600">Schedule locked by admin on {{ $release->schedule_locked_at->format('M d, Y g:i A') }}. Payment still requires confirmation.</p>
                        @endif
                    </div>
                    <div class="flex min-w-64 flex-col justify-center gap-2 border-t border-slate-100 pt-4 xl:border-l xl:border-t-0 xl:pl-5 xl:pt-0">
                        @if (! $release->schedule_locked_at)
                            <form method="POST" action="{{ route('admin.budget.schedule', $release) }}">
                                @csrf<input type="hidden" name="action" value="bring_forward">
                                <button class="w-full rounded-lg bg-indigo-700 px-3 py-2.5 text-sm font-bold text-white">Schedule for today</button>
                            </form>
                            <form method="POST" action="{{ route('admin.budget.schedule', $release) }}" onsubmit="return confirm('Lock this release to its current scheduled date?')">
                                @csrf<input type="hidden" name="action" value="lock">
                                <button class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700">Lock scheduled date</button>
                            </form>
                            <form method="POST" action="{{ route('admin.budget.schedule', $release) }}" class="space-y-2">
                                @csrf<input type="hidden" name="action" value="postpone">
                                <label class="block text-xs font-semibold text-slate-600">Postpone to
                                    <input type="date" name="scheduled_date" min="{{ now()->addDay()->toDateString() }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                                </label>
                                <button class="w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-900">Save new date</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.budget.show', $release) }}" class="rounded-lg border border-indigo-200 px-3 py-2 text-center text-sm font-semibold text-indigo-800 no-underline">Review transaction</a>
                        <p class="text-xs leading-5 text-slate-500">Scheduling does not transfer funds. Confirm a release only after actual payment.</p>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h3 class="font-bold text-slate-900">No matching scheduled releases</h3>
                    <p class="mt-2 text-sm text-slate-500">Create a real approved-applicant release from the milestone workflow; it will appear here when the program matches this category.</p>
                    <a href="{{ route('admin.budget.milestone.create', ['fiscal_year' => $fiscalYear]) }}" class="mt-4 inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline">Release approved applicants</a>
                </div>
            @endforelse
            <div>{{ $releases->links() }}</div>
        </section>
    </div>
@endsection
