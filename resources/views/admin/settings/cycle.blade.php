@extends('admin.layouts.app')

@section('title', 'Cycle & Budget Defaults')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'cycle'])
    @include('admin.settings._feedback')

    <div class="mx-auto max-w-6xl space-y-6">
        <form method="POST" action="{{ route('admin.settings.section.update', 'cycle') }}" class="space-y-6">
            @csrf
            @method('PUT')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold text-slate-900">Academic cycle & application dates</h2>
                <p class="mt-1 text-sm text-slate-600">The student application window is open unless a start date or submission deadline is configured. Staff can still create and process applications.</p>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="cycle_code">Cycle identifier</label>
                        <input id="cycle_code" name="cycle_code" value="{{ old('cycle_code', $settings['cycle_code'] ?: 'AY-'.$activeAcademicYear) }}" maxlength="80"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Informational label. Active academic year: {{ $activeAcademicYear }}.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="application_start_date">Student applications open</label>
                        <input id="application_start_date" name="application_start_date" type="date" value="{{ old('application_start_date', $settings['application_start_date']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="student_submission_deadline">Student submission deadline</label>
                        <input id="student_submission_deadline" name="student_submission_deadline" type="date" value="{{ old('student_submission_deadline', $settings['student_submission_deadline']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Students cannot submit after this date. Leave blank for no deadline.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="verification_deadline">Verification target date</label>
                        <input id="verification_deadline" name="verification_deadline" type="date" value="{{ old('verification_deadline', $settings['verification_deadline']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Staff planning target only; no automatic status transition.</p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold text-slate-900">Planning-only funding splits</h2>
                <p class="mt-1 text-sm text-slate-600">These figures are planning defaults only. Saving them never creates or changes a budget ledger transaction, allotment, or release.</p>
                <div class="mt-5 max-w-md">
                    <label class="mb-1 block text-sm font-medium" for="planned_funding_total">Planned funding total (₱)</label>
                    <input id="planned_funding_total" name="planned_funding_total" type="number" min="0" max="999999999.99" step="0.01"
                        value="{{ old('planned_funding_total', $settings['planned_funding_total']) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'allocation_tertiary_percent' => ['Tertiary', 'College and university planning share'],
                        'allocation_shs_percent' => ['Senior High School', 'Grades 11 and 12 planning share'],
                        'allocation_tvet_percent' => ['Technical-vocational', 'TVET planning share'],
                        'allocation_reserve_percent' => ['Reserve', 'Planning reserve share'],
                    ] as $key => [$label, $help])
                        <div>
                            <label class="mb-1 block text-sm font-medium" for="{{ $key }}">{{ $label }} (%)</label>
                            <input id="{{ $key }}" name="{{ $key }}" type="number" min="0" max="100" step="0.01"
                                value="{{ old($key, $settings[$key]) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
                            @if ($plannedAmounts[$key] !== null)
                                <p class="mt-1 text-xs font-semibold text-slate-700">Planning amount: ₱{{ number_format($plannedAmounts[$key], 2) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if ($allocationTotal > 100)
                    <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900" role="status">
                        The configured planning shares total {{ number_format($allocationTotal, 2) }}%. Review this plan; no ledger changes will be made.
                    </p>
                @elseif ($allocationTotal > 0 && $allocationTotal < 100)
                    <p class="mt-4 rounded-lg border border-sky-200 bg-sky-50 p-3 text-sm text-sky-900">
                        The configured planning shares total {{ number_format($allocationTotal, 2) }}%. The remaining share is unassigned in this plan.
                    </p>
                @endif
            </section>

            <div class="flex justify-end">
                <button class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800" type="submit">Save cycle defaults</button>
            </div>
        </form>

        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-950">
            <h2 class="font-bold">Safeguards not available as settings</h2>
            <p class="mt-1">Automatic fund rollover and bank disbursement integrations are not connected. Existing budget caps and ledger approvals remain governed by the Budget workspace.</p>
        </section>
    </div>
@endsection
