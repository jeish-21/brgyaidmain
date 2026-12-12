@extends('admin.layouts.app')

@section('title', 'Review Rules')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'review'])
    @include('admin.settings._feedback')

    <div class="mx-auto max-w-6xl space-y-6">
        <form method="POST" action="{{ route('admin.settings.section.update', 'review') }}" class="space-y-6">
            @csrf
            @method('PUT')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold text-slate-900">Pre-screening guidance</h2>
                <p class="mt-1 text-sm text-slate-600">Configured thresholds appear as review indicators on application details. They do not automatically accept, reject, or rank applicants.</p>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="review_gwa_scale">GWA grading scale</label>
                        <select id="review_gwa_scale" name="review_gwa_scale" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Not configured</option>
                            <option value="percentage" @selected(old('review_gwa_scale', $settings['review_gwa_scale']) === 'percentage')>Percentage (higher is better)</option>
                            <option value="point_lower_better" @selected(old('review_gwa_scale', $settings['review_gwa_scale']) === 'point_lower_better')>Point scale (lower is better)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="review_gwa_floor">GWA floor</label>
                        <input id="review_gwa_floor" name="review_gwa_floor" type="number" min="0" max="100" step="0.01"
                            value="{{ old('review_gwa_floor', $settings['review_gwa_floor']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Use the same scale selected above. Point-scale values must be 1.00–5.00.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium" for="review_monthly_income_limit">Maximum monthly household income (₱)</label>
                        <input id="review_monthly_income_limit" name="review_monthly_income_limit" type="number" min="0" max="999999999.99" step="0.01"
                            value="{{ old('review_monthly_income_limit', $settings['review_monthly_income_limit']) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Scoring weight guidance</h2>
                        <p class="mt-1 text-sm text-slate-600">Weights are saved as program guidance and must total 1.00. This system does not currently collect a community score or calculate an automated ranking.</p>
                    </div>
                    <span @class([
                        'rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-emerald-50 text-emerald-700' => $weightsConfigured,
                        'bg-slate-100 text-slate-600' => ! $weightsConfigured,
                    ])>
                        {{ $weightsConfigured ? 'Saved weights total 100%' : 'Weights not configured' }}
                    </span>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        'review_weight_academic' => ['Academic performance', '0.60'],
                        'review_weight_income' => ['Financial need', '0.30'],
                        'review_weight_community' => ['Community involvement', '0.10'],
                    ] as $key => [$label, $draft])
                        <div>
                            <label class="mb-1 block text-sm font-medium" for="{{ $key }}">{{ $label }} (0–1)</label>
                            <input id="{{ $key }}" name="{{ $key }}" type="number" min="0" max="1" step="0.01"
                                value="{{ old($key, $settings[$key] !== '' ? $settings[$key] : $draft) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-slate-500">The example values shown before first save are drafts only and do not affect decisions.</p>
            </section>

            <section class="rounded-2xl border border-sky-200 bg-sky-50 p-5 text-sm text-sky-950">
                <h2 class="font-bold">Manual checks remain required</h2>
                <p class="mt-1">Residency and enrollment documents are not classified automatically. Staff must verify submitted documents; no missing document is silently rejected by these thresholds. Blind review, conflict detection, and automated shortlist ranking are unavailable.</p>
            </section>

            <div class="flex justify-end">
                <button class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800" type="submit">Save review guidance</button>
            </div>
        </form>
    </div>
@endsection
