@extends('admin.layouts.app')

@section('title', 'Application Details')
@section('pageTitle', 'Application Details')
@section('activePage', 'applications')

@section('content')
    @php
        $statusClasses = [
            'Document Review' => 'bg-amber-50 text-amber-800 ring-amber-200',
            'Pending Review' => 'bg-amber-50 text-amber-800 ring-amber-200',
            'Under Review' => 'bg-blue-50 text-blue-800 ring-blue-200',
            'Incomplete Docs' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'Verified' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Shortlisted' => 'bg-violet-50 text-violet-700 ring-violet-200',
            'Approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Rejected' => 'bg-rose-50 text-rose-700 ring-rose-200',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.applications.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                Back to applications
            </a>
            <a href="{{ route('admin.applications.edit', $application) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>
                Edit application
            </a>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="application-heading">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700">
                        <i class="fa-solid fa-file-lines text-lg" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Scholarship application #{{ $application->id }}</p>
                        <h1 id="application-heading" class="mt-1 truncate text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                            {{ $application->full_name }}
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">{{ $application->scholarship?->name ?? $application->scholarship_type }}</p>
                    </div>
                </div>
                <span @class(['inline-flex w-fit items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset', $statusClasses[$application->status] ?? 'bg-slate-100 text-slate-700 ring-slate-200'])>
                    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                    {{ $application->status }}
                </span>
            </div>
        </section>

        <div class="grid items-start gap-5 xl:grid-cols-3">
            <div class="space-y-5 xl:col-span-2">
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="applicant-info-heading">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h2 id="applicant-info-heading" class="text-sm font-bold text-slate-900">Applicant information</h2>
                        <p class="mt-1 text-xs text-slate-500">Personal and contact details provided with this application.</p>
                    </div>
                    <dl class="grid gap-x-8 sm:grid-cols-2">
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Email address</dt>
                            <dd class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $application->email ?? '—' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Contact number</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->contact_number ?: '—' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Barangay</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->barangay ?: '—' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Linked user account</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->user?->name ?? 'Not linked' }}</dd>
                        </div>
                        <div class="px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Monthly household income</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">₱{{ number_format((float) $application->monthly_income, 2) }}</dd>
                        </div>
                        <div class="px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Scholarship</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->scholarship?->name ?? $application->scholarship_type }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="education-heading">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h2 id="education-heading" class="text-sm font-bold text-slate-900">Education and academic record</h2>
                        <p class="mt-1 text-xs text-slate-500">School details and academic information for eligibility review.</p>
                    </div>
                    <dl class="grid gap-x-8 sm:grid-cols-2">
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">School</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->school ?: '—' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Course</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->course ?: '—' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Academic year</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->academic_year ?? 'Not recorded (legacy application)' }}</dd>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">Year level</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->year_level ?? 'Not recorded' }}</dd>
                        </div>
                        <div class="px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">GWA</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->gwa ?: '—' }}</dd>
                        </div>
                        <div class="px-5 py-3.5 sm:px-6">
                            <dt class="text-xs font-medium text-slate-500">GWA scale</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ \App\Models\Application::GWA_SCALES[$application->gwa_scale] ?? 'Not recorded (manual review)' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="documents-heading">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h2 id="documents-heading" class="text-sm font-bold text-slate-900">Submitted documents</h2>
                        <p class="mt-1 text-xs text-slate-500">Valid ID and supporting documents attached to the application.</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                                    <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-800">Valid ID</h3>
                                    @if ($application->valid_id_path)
                                        <p class="mt-1 text-xs text-slate-600">{{ \App\Models\Application::VALID_ID_TYPES[$application->valid_id_type] ?? 'Government-issued ID' }}</p>
                                        <dl class="mt-3 grid gap-x-6 gap-y-2 text-xs sm:grid-cols-2">
                                            <div>
                                                <dt class="text-slate-500">ID number</dt>
                                                <dd class="mt-0.5 font-medium text-slate-700">{{ $application->valid_id_number ?: '—' }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-slate-500">Expiration date</dt>
                                                <dd class="mt-0.5 font-medium text-slate-700">{{ $application->valid_id_expiration_date?->format('M d, Y') ?? 'No expiration date provided' }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-slate-500">Submitted</dt>
                                                <dd class="mt-0.5 font-medium text-slate-700">{{ $application->valid_id_submitted_at?->format('M d, Y g:i A') ?? 'Draft only' }}</dd>
                                            </div>
                                        </dl>
                                    @else
                                        <p class="mt-1 text-xs text-slate-500">No valid ID uploaded.</p>
                                    @endif
                                </div>
                            </div>
                            @if ($application->valid_id_path)
                                <a href="{{ route('admin.applications.valid-id.download', $application) }}"
                                    class="inline-flex shrink-0 items-center gap-2 self-start rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                    <i class="fa-solid fa-download text-[10px]" aria-hidden="true"></i>
                                    Download submitted ID
                                </a>
                            @endif
                        </div>

                        <div class="px-5 py-4 sm:px-6">
                            <div class="mb-3 flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                                    <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-800">Supporting documents</h3>
                                    <p class="mt-0.5 text-xs text-slate-500">Uploaded files for manual verification</p>
                                </div>
                            </div>
                            @forelse ($application->documents ?? [] as $index => $document)
                                <a href="{{ route('admin.applications.documents.download', [$application, $index]) }}"
                                    class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-medium text-indigo-700 transition hover:border-indigo-200 hover:bg-indigo-50">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <i class="fa-regular fa-file-lines shrink-0 text-slate-400" aria-hidden="true"></i>
                                        <span class="truncate">{{ basename($document) }}</span>
                                    </span>
                                    <i class="fa-solid fa-download shrink-0 text-xs" aria-hidden="true"></i>
                                </a>
                            @empty
                                <p class="rounded-lg bg-slate-50 px-3 py-3 text-sm text-slate-500">No documents uploaded.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="prescreening-heading">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                            <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 id="prescreening-heading" class="text-sm font-bold text-slate-900">Pre-screening indicators</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">For staff guidance only; do not automatically approve or reject based on these indicators. Final eligibility and documents require manual review.</p>
                        </div>
                    </div>
                    <dl class="mt-5 space-y-4">
                        <div class="border-t border-slate-100 pt-4">
                            <dt class="text-xs font-medium text-slate-500">GWA threshold</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $prescreening['gwa'] }}
                                @if ($prescreening['grade_floor'] !== null)
                                    <span class="font-normal text-slate-500">({{ $prescreening['grade_floor'] }} on {{ \App\Models\Application::GWA_SCALES[$prescreening['grade_floor_scale']] ?? $prescreening['grade_floor_scale'] }})</span>
                                @endif
                            </dd>
                        </div>
                        <div class="border-t border-slate-100 pt-4">
                            <dt class="text-xs font-medium text-slate-500">Monthly income</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $prescreening['income'] }}
                                @if ($prescreening['income_limit'] !== null)
                                    <span class="font-normal text-slate-500">(limit ₱{{ number_format((float) $prescreening['income_limit'], 2) }})</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                <form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" method="POST" action="{{ route('admin.applications.status.update', $application) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <h2 class="text-sm font-bold text-slate-900">Update application status</h2>
                        <p class="mt-1 text-xs text-slate-500">Choose the current review stage.</p>
                    </div>
                    <label class="sr-only" for="status">Application status</label>
                    <select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100" name="status" id="status" required>
                        @foreach (\App\Models\Application::STATUSES as $status)
                            <option value="{{ $status }}" @selected($application->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <button class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700" type="submit">
                        <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                        Save status
                    </button>
                </form>
            </aside>
        </div>
    </div>
@endsection
