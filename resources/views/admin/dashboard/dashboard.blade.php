@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('activePage', 'dashboard')
@section('pageTitle', 'Dashboard')

@section('content')
<div class="space-y-6">
        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5" aria-label="Dashboard summary">
            <a href="{{ route('admin.dashboard.total') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Total applicants</p>
                <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">All records</span>
                <p class="mt-3 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($totalApplicants) }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">All submitted applications</p>
            </a>

            <a href="{{ route('admin.dashboard.pending') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Pending verification</p>
                <span class="mt-1 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">Action required</span>
                <p class="mt-3 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($pendingCount) }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Awaiting staff review</p>
            </a>

            <a href="{{ route('admin.dashboard.interview') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Interviews scheduled</p>
                <span class="mt-1 inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">Confirmed</span>
                <p class="mt-3 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($scheduledInterviewCount) }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Future appointments</p>
            </a>

            <a href="{{ route('admin.dashboard.qualified') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Qualified candidates</p>
                <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">Verified</span>
                <p class="mt-3 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($qualifiedCount) }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Verified, shortlisted, or approved</p>
            </a>

            <a href="{{ route('admin.dashboard.allocated') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:col-span-2 xl:col-span-1">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Allocated budget</p>
                <span class="mt-1 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">₱{{ number_format($balance, 0) }} left</span>
                <p class="mt-3 whitespace-nowrap text-lg font-extrabold leading-tight text-slate-900">₱{{ number_format($disbursed, 0) }} / ₱{{ number_format($allotted, 0) }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">{{ number_format($utilization, 1) }}% utilized</p>
            </a>
        </section>

        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-center gap-2.5">
                    <i class="fa-regular fa-file-lines text-slate-700"></i>
                    <h2 class="text-sm font-bold text-slate-900 sm:text-base">Document verification queue ({{ auth()->user()->barangay?->name ?? 'Assigned barangay' }})</h2>
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:justify-end">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ number_format($pendingCount) }} need review</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Applicant</th>
                            <th class="px-5 py-3.5">Supporting documents</th>
                            <th class="px-5 py-3.5">Application status</th>
                            <th class="px-5 py-3.5">Valid ID</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($verificationQueue as $application)
                            <tr class="hover:bg-slate-50/60 transition-all">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $application->full_name }}</div>
                                    <div class="mt-0.5 text-xs text-slate-500">{{ $application->email ?: 'No email provided' }}</div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ count($application->documents ?? []) }} {{ \Illuminate\Support\Str::plural('document', count($application->documents ?? [])) }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">{{ $application->status }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($application->valid_id_submitted_at)
                                        <span class="font-semibold text-emerald-700">{{ \App\Models\Application::VALID_ID_TYPES[$application->valid_id_type] ?? 'Submitted' }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-500">{{ $application->valid_id_submitted_at->format('M d, Y') }}</span>
                                    @elseif ($application->valid_id_saved_at)
                                        <span class="font-medium text-amber-700">Draft saved</span>
                                    @else
                                        <span class="text-slate-500">Not submitted</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.applications.show', $application) }}" class="inline-flex items-center rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-indigo-800">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">No applications need review.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Section 2: Upcoming Panel Interviews -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <i class="fa-regular fa-calendar text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Upcoming Panel Interviews</h2>
                </div>
                <a href="{{ route('admin.interviews.index') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-1.5 rounded-xl transition-all inline-block">
                    Manage Schedule
                </a>
            </div>

            <div class="p-5 sm:p-6 space-y-4">
                @forelse ($upcomingInterviews as $interview)
                    <div class="flex flex-col gap-3 rounded-xl border border-slate-100 bg-slate-50/50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $interview->application?->full_name ?? 'Availability slot' }}</div>
                            <div class="mt-0.5 text-xs text-slate-500">
                                {{ $interview->starts_at->format('g:i A') }}–{{ $interview->ends_at->format('g:i A') }}
                                <span class="mx-1.5 text-slate-300">|</span>
                                <span class="font-semibold text-indigo-600">{{ $interview->venue }}</span>
                            </div>
                        </div>
                        <div class="self-start rounded-lg border border-amber-200/50 bg-amber-50 px-3 py-1 text-xs font-extrabold text-amber-600 sm:self-auto">{{ $interview->starts_at->format('M d, Y') }}</div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">No upcoming interviews are scheduled.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                        <i class="fa-solid fa-award"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 sm:text-base">Qualified candidates</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Verified, shortlisted, or approved applications · newest first</p>
                    </div>
                </div>
                <a href="{{ route('admin.dashboard.qualified') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                    View qualified applications
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Applicant</th>
                            <th class="px-5 py-3.5">Scholarship</th>
                            <th class="px-5 py-3.5">GWA</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($qualifiedApplications as $application)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $application->full_name }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $application->scholarship?->name ?? $application->scholarship_type }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $application->gwa ?: '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $application->status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.applications.show', $application) }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-9 text-center text-sm text-slate-500">No verified, shortlisted, or approved applications yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Section 3: Recent applications -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-center space-x-2.5">
                    <i class="fa-regular fa-file-lines text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Recent Applications</h2>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-1.5 rounded-xl transition-all">View all applications</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/50">
                            <th class="py-3.5 px-6">Applicant</th>
                            <th class="py-3.5 px-6">Scholarship</th>
                            <th class="py-3.5 px-6">Submitted</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($recentApplications as $application)
                            <tr class="hover:bg-slate-50/60 transition-all">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $application->full_name }}</div>
                                    <div class="text-xs text-slate-400">{{ $application->email ?? 'No email provided' }}</div>
                                </td>
                                <td class="py-4 px-6">{{ $application->scholarship?->name ?? $application->scholarship_type }}</td>
                                <td class="py-4 px-6 whitespace-nowrap">{{ $application->created_at->format('M d, Y') }}</td>
                                <td class="py-4 px-6">{{ $application->status }}</td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.applications.show', $application) }}" class="inline-block rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-bold text-white">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No applications have been submitted.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Section 4: Jurisdiction Budget Utilization & Immutable Audit Log -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pb-8">
            
            <!-- Card: Jurisdiction Budget Utilization -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-200/80 space-y-5 flex flex-col justify-between">
                <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-wallet text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Jurisdiction Budget Utilization</h2>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500 font-medium">Total Allocated Funds</span>
                        <span class="font-extrabold text-slate-900">₱{{ number_format($allotted, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500 font-medium">Total disbursed</span>
                        <span class="font-extrabold text-emerald-600">₱{{ number_format($disbursed, 2) }}</span>
                    </div>

                    <div class="space-y-2 pt-2">
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                            <div class="bg-indigo-600 h-3 rounded-full" style="width: {{ min($utilization, 100) }}%;"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-400">{{ number_format($utilization, 1) }}% utilized</span>
                            <span class="text-amber-600">₱{{ number_format($balance, 2) }} available</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Card: Immutable Audit Log -->
            <section class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-200/80 space-y-4 flex flex-col justify-between">
                <div class="flex items-center space-x-2.5 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-shield-halved text-slate-700"></i>
                    <h2 class="font-bold text-slate-900 text-sm sm:text-base">Immutable Audit Log</h2>
                </div>

                <div class="space-y-3.5 text-xs">
                    @forelse ($recentAuditLogs as $log)
                        <div class="flex items-start space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 mt-1 shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-900">{{ $log->actor?->name ?? 'System' }}</span>
                                {{ $log->description }}
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $log->created_at->format('M d, Y · g:i A') }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No audit activity has been recorded.</p>
                    @endforelse
                </div>
            </section>
        </div>
</div>
@endsection
