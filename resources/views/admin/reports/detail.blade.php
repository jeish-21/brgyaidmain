@extends('admin.layouts.app')

@section('title', $title)
@section('pageTitle', $title)
@section('activePage', 'reports')

@section('content')
    @php
        $maxGwaCount = max(1, (int) $gwaDistribution->max('count'));
        $renewalStatuses = \App\Models\ScholarshipRenewal::STATUSES;
        $transitionOptions = [
            'eligible' => ['eligible', 'grades_submitted', 'not_renewed'],
            'grades_submitted' => ['grades_submitted', 'renewed', 'not_renewed'],
            'renewed' => ['renewed'],
            'not_renewed' => ['not_renewed'],
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <a href="{{ route('admin.reports.index', array_filter($filters)) }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">← Reports Workspace</a>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $title }}</h1>
                <p class="mt-1 text-sm text-slate-600">Live records scoped to your barangay. Historical rows without academic-year data remain unassigned.</p>
            </div>
            @if ($report !== 'renewal')
                <a href="{{ route('admin.reports.masterlist', array_filter($filters)) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-print mr-1" aria-hidden="true"></i> Print masterlist
                </a>
            @endif
        </div>

        @include('admin.reports._filters')

        @if (session('success'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($report === 'total-disbursed')
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-200 p-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Confirmed payments</p>
                        <p class="mt-1 text-3xl font-bold text-slate-900">₱{{ number_format($totalDisbursed, 2) }}</p>
                        <p class="mt-1 text-xs text-slate-500">Only transactions marked recorded are counted as paid.</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Fiscal year {{ $filters['fiscal_year'] ?? 'all recorded' }}</span>
                </div>
                @if ($disbursementFiltersAreScoped)
                    <p class="border-b border-amber-200 bg-amber-50 px-5 py-3 text-xs text-amber-900">Academic-year or beneficiary filters exclude unlinked payments, since they cannot be reliably attributed to a matching application.</p>
                @endif
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[48rem] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Date / reference</th><th class="px-4 py-3">Fiscal year</th><th class="px-4 py-3">Program</th><th class="px-4 py-3">Beneficiary / details</th><th class="px-4 py-3 text-right">Paid amount</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td class="px-4 py-3">{{ $transaction->transaction_date?->format('M d, Y') ?? 'Not recorded' }}<div class="text-xs text-slate-500">{{ $transaction->reference }}</div></td>
                                <td class="px-4 py-3">{{ $transaction->fiscal_year }}</td>
                                <td class="px-4 py-3">{{ $transaction->program }}</td>
                                <td class="px-4 py-3">{{ $transaction->beneficiary ?: ($transaction->application?->full_name ?? $transaction->description) }}</td>
                                <td class="px-4 py-3 text-right font-semibold">₱{{ number_format((float) $transaction->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No confirmed disbursements match these filters.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())<div class="border-t border-slate-200 px-4 py-3">{{ $transactions->links() }}</div>@endif
            </section>
        @elseif ($report === 'active-beneficiaries')
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Approved application masterlist</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ number_format($approvedCount) }} approved records · optional year-level information is shown only when recorded.</p>
                    </div>
                    <a href="{{ route('admin.reports.masterlist', array_filter($filters)) }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">Printable version</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[64rem] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">School / course</th><th class="px-4 py-3">Year level</th><th class="px-4 py-3">Academic year</th><th class="px-4 py-3">Aid type</th><th class="px-4 py-3">Renewal tracking</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($approvedApplications as $application)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $application->full_name }}<div class="text-xs font-normal text-slate-500">Application #{{ $application->id }}</div></td>
                                <td class="px-4 py-3 text-slate-700">{{ $application->school }}<div class="text-xs text-slate-500">{{ $application->course }}</div></td>
                                <td class="px-4 py-3 text-slate-600">{{ $application->year_level ?? 'Not recorded' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $application->academic_year ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3 text-indigo-700">{{ $application->scholarship_type }}</td>
                                <td class="px-4 py-3">
                                    @if ($application->next_academic_year)
                                        <form method="POST" action="{{ route('admin.reports.renewals.store', $application) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="academic_year" value="{{ $application->next_academic_year }}">
                                            <button type="submit" class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-800 hover:bg-indigo-100">Track {{ $application->next_academic_year }}</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500">Add source academic year first</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No approved applications match these filters.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($approvedApplications->hasPages())<div class="border-t border-slate-200 px-4 py-3">{{ $approvedApplications->links() }}</div>@endif
                <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">Tracking an upcoming year is explicit and does not change application status or assume historic renewal eligibility.</p>
            </section>
        @elseif ($report === 'average-gwa')
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Average recorded GWA</p>
                        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $averageGwa === null ? 'Not available' : number_format($averageGwa, 2) }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $gwaScale }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-4 py-3 text-right">
                        <p class="text-xs text-slate-500">Approved applications with no GWA</p>
                        <p class="text-xl font-bold text-slate-900">{{ number_format($missingGwaCount) }}</p>
                    </div>
                </div>
                <p class="mt-4 rounded-lg border border-sky-100 bg-sky-50 p-3 text-xs text-sky-900">GWA values are reported on the scale entered in each record. No passing threshold or percentage conversion is inferred.</p>
            </section>

            <div class="grid gap-5 lg:grid-cols-2">
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-900">Recorded GWA distribution</h2>
                    @if ($gwaDistribution->isNotEmpty())
                        <div class="mt-5 space-y-3">
                            @foreach ($gwaDistribution as $bin)
                                <div>
                                    <div class="mb-1 flex justify-between text-xs"><span class="text-slate-600">{{ $bin['label'] }}</span><span class="font-semibold text-slate-800">{{ $bin['count'] }}</span></div>
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ ($bin['count'] / $maxGwaCount) * 100 }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-slate-500">A distribution is unavailable until comparable numeric GWA values are recorded.</p>
                    @endif
                </section>
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-900">Average by beneficiary type</h2>
                    <div class="mt-3 divide-y divide-slate-100">
                        @forelse ($gwaByProgram as $program)
                            <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                                <div><p class="text-sm font-medium text-slate-800">{{ $program['program'] }}</p><p class="text-xs text-slate-500">{{ $program['count'] }} recorded values · {{ $program['scale'] }}</p></div>
                                <p class="font-bold text-slate-900">{{ $program['average'] === null ? 'Not comparable' : number_format($program['average'], 2) }}</p>
                            </div>
                        @empty
                            <p class="py-4 text-sm text-slate-500">No approved applications have a recorded GWA.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-semibold text-slate-900">Approved applications with recorded GWA</h2></div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[52rem] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Academic year</th><th class="px-4 py-3">School / course</th><th class="px-4 py-3">Beneficiary type</th><th class="px-4 py-3 text-right">GWA and scale</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($gwaApplications as $application)
                            <tr><td class="px-4 py-3 font-medium text-slate-900">{{ $application->full_name }}</td><td class="px-4 py-3">{{ $application->academic_year ?? 'Unassigned' }}</td><td class="px-4 py-3">{{ $application->school }}<div class="text-xs text-slate-500">{{ $application->course }}</div></td><td class="px-4 py-3">{{ $application->scholarship_type }}</td><td class="px-4 py-3 text-right font-semibold">{{ $application->gwa }}<div class="text-xs font-normal text-slate-500">{{ \App\Models\Application::GWA_SCALES[$application->gwa_scale] ?? 'Not recorded (manual review)' }}</div></td></tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No GWA records match these filters.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($gwaApplications->hasPages())<div class="border-t border-slate-200 px-4 py-3">{{ $gwaApplications->links() }}</div>@endif
            </section>
        @else
            @php
                $notSubmitted = max(0, $eligibleRenewals - $gradesSubmitted);
                $renewalPercent = $renewalRate ?? 0;
            @endphp
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Annual tracked renewal rate</p>
                        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $renewalRate === null ? 'Not tracked' : number_format($renewalRate, 1).'%'}}
                            <span class="ml-1 text-sm font-normal text-slate-500">{{ number_format($renewedCount) }} of {{ number_format($eligibleRenewals) }} explicitly tracked candidates</span>
                        </p>
                        <p class="mt-1 text-sm text-slate-600">Current target year: {{ $filters['academic_year'] ?? 'all tracked years' }}</p>
                    </div>
                    @if ($renewalGrowth !== null)
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $renewalGrowth >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $renewalGrowth >= 0 ? '+' : '' }}{{ number_format($renewalGrowth, 1) }} percentage points vs previous year</span>
                    @endif
                </div>
                @if ($eligibleRenewals === 0)
                    <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">No renewal records have been entered for this scope. Add candidates from the approved applications masterlist; older records are not automatically classified.</p>
                @endif
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Renewal tracking funnel</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-slate-50 p-4"><p class="text-xs font-semibold uppercase text-slate-500">Tracked eligible</p><p class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($eligibleRenewals) }}</p></div>
                    <div class="rounded-lg bg-amber-50 p-4"><p class="text-xs font-semibold uppercase text-amber-800">Awaiting grade submission</p><p class="mt-1 text-2xl font-bold text-amber-900">{{ number_format($notSubmitted) }}</p></div>
                    <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs font-semibold uppercase text-emerald-800">Renewed</p><p class="mt-1 text-2xl font-bold text-emerald-900">{{ number_format($renewedCount) }}</p></div>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, $renewalPercent) }}%"></div></div>
                <p class="mt-1 text-right text-xs text-slate-500">{{ number_format($gradesSubmitted) }} grade submissions recorded (including decided records)</p>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">Renewal candidates and decisions</h2>
                    <p class="mt-1 text-xs text-slate-500">Grade submission and renewal require an uploaded grades document and a recorded GWA.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($renewals as $renewal)
                        @php($allowedStatuses = $transitionOptions[$renewal->status] ?? [$renewal->status])
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $renewal->applicant_name }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $renewal->school ?? 'School not recorded' }} · {{ $renewal->course ?? 'Course not recorded' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $renewal->beneficiary_type ?? 'Beneficiary type not recorded' }} · AY {{ $renewal->academic_year }}</p>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $renewal->status === 'renewed' ? 'bg-emerald-50 text-emerald-700' : ($renewal->status === 'not_renewed' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">{{ $renewalStatuses[$renewal->status] ?? $renewal->status }}</span>
                            </div>
                            @if ($renewal->grades_document_path)
                                <a href="{{ route('admin.reports.renewals.document', $renewal) }}" class="mt-3 inline-flex text-xs font-semibold text-indigo-700 hover:text-indigo-900">Download submitted grade document</a>
                            @endif
                            <form method="POST" action="{{ route('admin.reports.renewals.update', $renewal) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-5">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
                                    <select name="status" required class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach ($allowedStatuses as $status)
                                            <option value="{{ $status }}" @selected(old('status', $renewal->status) === $status)>{{ $renewalStatuses[$status] ?? $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Renewal GWA</label>
                                    <input type="number" step="0.01" min="0" max="100" name="renewal_gwa" value="{{ old('renewal_gwa', $renewal->renewal_gwa) }}" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div class="sm:col-span-2 xl:col-span-2">
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Grades document (PDF, PNG or JPG, max 10 MB)</label>
                                    <input type="file" name="grades_document" accept=".pdf,.png,.jpg,.jpeg" class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700">
                                </div>
                                <div class="sm:col-span-2 xl:col-span-4">
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Notes{{ $renewal->status === 'not_renewed' ? ' (required for a non-renewal decision)' : '' }}</label>
                                    <textarea name="notes" rows="2" maxlength="1000" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $renewal->notes) }}</textarea>
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Save tracking</button>
                                </div>
                            </form>
                        </article>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-500">No renewal tracking records match these filters. Add a candidate from the approved applications masterlist.</p>
                    @endforelse
                </div>
                @if ($renewals->hasPages())<div class="border-t border-slate-200 px-4 py-3">{{ $renewals->links() }}</div>@endif
            </section>
        @endif
    </div>
@endsection
