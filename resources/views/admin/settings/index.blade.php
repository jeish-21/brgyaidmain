@extends('admin.layouts.app')

@section('title', 'General Settings')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'general'])
    @include('admin.settings._feedback')

    <div class="mx-auto max-w-6xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-900">General Configuration</h2>
                <p class="mt-1 text-sm text-slate-600">These settings apply only to {{ $barangay?->name ?? 'your assigned barangay' }}.</p>
            </div>

            <form method="POST" action="{{ route('admin.settings.section.update', 'general') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="max-w-xl">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="active_academic_year">Active application year</label>
                    <input id="active_academic_year" name="active_academic_year" list="academic-years"
                        value="{{ old('active_academic_year', $activeAcademicYear) }}" pattern="\d{4}-\d{4}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                        required aria-describedby="academic-year-help">
                    <datalist id="academic-years">
                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear }}">
                        @endforeach
                    </datalist>
                    <p id="academic-year-help" class="mt-1.5 text-xs text-slate-500">Used as the default application year for new applications. Existing saved values are not changed.</p>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800" type="submit">Save general settings</button>
                </div>
            </form>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-900">Barangay jurisdiction</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Barangay</dt>
                        <dd class="text-right font-semibold text-slate-800">{{ $barangay?->name ?? 'Not assigned' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Address on file</dt>
                        <dd class="text-right font-semibold text-slate-800">{{ $barangay?->address ?: 'Not recorded' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">District</dt>
                        <dd class="text-right text-slate-600">Not separately tracked in this system</dd>
                    </div>
                </dl>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-900">Live budget ledger</h2>
                <p class="mt-1 text-sm text-slate-500">Recorded allotments; this is not a planning estimate.</p>
                <p class="mt-4 text-2xl font-bold text-slate-900">₱{{ number_format($actualAllotments, 2) }}</p>
                <a class="mt-3 inline-flex text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.budget.index') }}">Open budget ledger</a>
            </article>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Review guidance status</h2>
                    <p class="mt-1 text-sm text-slate-600">Configured thresholds are advisory and never auto-reject applicants.</p>
                </div>
                <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.settings.review') }}">Configure review rules</a>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg bg-slate-50 p-3">
                    <span class="block text-xs font-medium text-slate-500">GWA floor</span>
                    <span class="mt-1 block font-semibold text-slate-800">
                        @if ($reviewGwaFloor !== '' && $reviewGwaScale)
                            {{ $reviewGwaFloor }} · {{ \App\Models\Application::GWA_SCALES[$reviewGwaScale] ?? $reviewGwaScale }}
                        @else
                            Not configured
                        @endif
                    </span>
                </div>
                <div class="rounded-lg bg-slate-50 p-3">
                    <span class="block text-xs font-medium text-slate-500">Monthly household income limit</span>
                    <span class="mt-1 block font-semibold text-slate-800">{{ is_numeric($reviewIncomeLimit) ? '₱'.number_format((float) $reviewIncomeLimit, 2) : 'Not configured' }}</span>
                </div>
                <div class="rounded-lg bg-slate-50 p-3">
                    <span class="block text-xs font-medium text-slate-500">Document verification</span>
                    <span class="mt-1 block font-semibold text-slate-800">Manual staff review</span>
                </div>
            </div>
        </section>
    </div>
@endsection
