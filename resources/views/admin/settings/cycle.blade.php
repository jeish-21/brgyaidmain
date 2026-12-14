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
                <h2 class="text-lg font-bold text-slate-900">Application cycle and dates</h2>
                <p class="mt-1 text-sm text-slate-600">The beneficiary application window is open unless a start date or submission deadline is configured. Staff can still create and process applications.</p>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="cycle_code">Cycle identifier</label>
                        <input id="cycle_code" name="cycle_code" value="{{ old('cycle_code', $settings['cycle_code'] ?: 'AY-'.$activeAcademicYear) }}" maxlength="80"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Informational cycle label. Current application year: {{ $activeAcademicYear }}.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="application_start_date">Beneficiary applications open</label>
                        <input id="application_start_date" name="application_start_date" type="date" value="{{ old('application_start_date', $settings['application_start_date']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="student_submission_deadline">Beneficiary application deadline</label>
                        <input id="student_submission_deadline" name="student_submission_deadline" type="date" value="{{ old('student_submission_deadline', $settings['student_submission_deadline']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Applicants cannot submit after this date. Leave blank for no deadline.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="verification_deadline">Verification target date</label>
                        <input id="verification_deadline" name="verification_deadline" type="date" value="{{ old('verification_deadline', $settings['verification_deadline']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Staff planning target only; no automatic status transition.</p>
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800" type="submit">Save cycle defaults</button>
            </div>
        </form>
    </div>
@endsection
