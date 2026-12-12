@extends('admin.layouts.app')

@section('title', 'Document Verification')
@section('pageTitle', 'Doc Verification Workspace')
@section('activePage', 'verification')

@section('content')
    @php
        $statusClasses = [
            'Document Review' => 'bg-amber-50 text-amber-700',
            'Pending Review' => 'bg-amber-50 text-amber-700',
            'Under Review' => 'bg-blue-50 text-blue-700',
            'Incomplete Docs' => 'bg-rose-50 text-rose-700',
            'Verified' => 'bg-emerald-50 text-emerald-700',
        ];
    @endphp

    <div class="space-y-5">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <span class="font-semibold text-slate-500">Staff Admin</span>
                <span class="text-slate-300">/</span>
                <h1 class="text-xl font-extrabold text-slate-900">Doc Verification Workspace</h1>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    {{ auth()->user()->barangay?->name ?? 'Assigned barangay' }}
                </span>
            </div>
            @if ($selectedApplication)
                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                    {{ $selectedApplication->status }}
                </span>
            @endif
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid items-start gap-4 xl:grid-cols-12">
            <aside class="space-y-3 xl:col-span-3">
                <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-slate-900">Verification Queue</h2>
                            <p class="mt-1 text-xs text-slate-500">{{ auth()->user()->barangay?->name }} jurisdiction</p>
                        </div>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">{{ $applications->total() }} awaiting</span>
                    </div>

                    <form method="GET" action="{{ route('admin.document-verification.certi') }}" class="mt-4">
                        <label class="relative block">
                            <span class="sr-only">Search applicants</span>
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400" aria-hidden="true"></i>
                            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search applicant..."
                                class="w-full rounded-lg border border-slate-200 py-2.5 pl-9 pr-3 text-xs focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        </label>
                    </form>

                    <div class="mt-3 flex items-center justify-between border-b border-slate-100 pb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                        <span>Applicants ({{ $applications->total() }} awaiting)</span>
                        <span class="text-rose-600">Urgent action</span>
                    </div>

                    <div class="mt-2 space-y-2">
                        @forelse ($applications as $application)
                            <a href="{{ route('admin.document-verification.certi', array_filter([
                                    'search' => $filters['search'] ?? null,
                                    'application_id' => $application->id,
                                ])) }}"
                                @class([
                                    'block rounded-xl border p-3 no-underline transition',
                                    'border-indigo-500 bg-indigo-50' => $selectedApplication?->id === $application->id,
                                    'border-slate-200 bg-white hover:border-indigo-300 hover:bg-slate-50' => $selectedApplication?->id !== $application->id,
                                ])>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-900">{{ $application->full_name }}</span>
                                    <span @class(['shrink-0 rounded-full px-2 py-0.5 text-[9px] font-bold', $statusClasses[$application->status] ?? 'bg-slate-100 text-slate-600'])>
                                        {{ $application->status }}
                                    </span>
                                </div>
                                <p class="mt-1 text-[10px] text-slate-500">Ref: #{{ $application->id }}</p>
                                <p class="mt-1 text-[10px] text-slate-600">
                                    {{ count($application->documents ?? []) + ($application->valid_id_submitted_at ? 1 : 0) }} submitted file(s)
                                </p>
                            </a>
                        @empty
                            <p class="rounded-lg bg-slate-50 p-4 text-center text-xs text-slate-500">
                                {{ ($filters['search'] ?? null) ? 'No applicants match this search.' : 'No applications are awaiting document review.' }}
                            </p>
                        @endforelse
                    </div>

                    @if ($applications->hasPages())
                        <div class="mt-3 border-t border-slate-100 pt-3">{{ $applications->links() }}</div>
                    @endif
                </section>
            </aside>

            <main class="space-y-4 xl:col-span-5">
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3">
                        <div>
                            <h2 class="font-bold text-slate-900"><i class="fa-regular fa-file-lines mr-1 text-slate-500" aria-hidden="true"></i> Submitted Credential Verification</h2>
                            <p class="mt-1 text-xs text-slate-500">
                                @if ($selectedDocument)
                                    Active file {{ $reviewDocuments->search(fn ($document) => $document['key'] === $selectedDocument['key']) + 1 }} of {{ $reviewDocuments->count() }}
                                @else
                                    No submitted files available
                                @endif
                            </p>
                        </div>
                        @if ($selectedDocument)
                            <a href="{{ $selectedDocument['download_url'] }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-download mr-1" aria-hidden="true"></i> Download
                            </a>
                        @endif
                    </div>

                    @if ($reviewDocuments->isNotEmpty())
                        <nav class="flex flex-wrap gap-2 border-b border-slate-100 px-4 py-3" aria-label="Submitted documents">
                            @foreach ($reviewDocuments as $document)
                                <a href="{{ route('admin.document-verification.certi', array_filter([
                                        'search' => $filters['search'] ?? null,
                                        'application_id' => $selectedApplication->id,
                                        'document' => $document['key'],
                                    ])) }}"
                                    @class([
                                        'max-w-full truncate rounded-lg px-3 py-2 text-[11px] font-semibold no-underline',
                                        'bg-indigo-700 text-white' => $selectedDocument['key'] === $document['key'],
                                        'bg-slate-100 text-slate-600 hover:bg-slate-200' => $selectedDocument['key'] !== $document['key'],
                                    ])>
                                    {{ $document['label'] }}
                                </a>
                            @endforeach
                        </nav>
                        <div class="border-b border-slate-100 px-4 py-2 text-xs text-slate-500">{{ $selectedDocument['file_name'] }}</div>
                        <iframe src="{{ $selectedDocument['preview_url'] }}" title="Preview of {{ $selectedDocument['label'] }}"
                            class="h-[440px] w-full bg-slate-100" loading="lazy"></iframe>
                    @else
                        <div class="flex min-h-[440px] flex-col items-center justify-center px-6 text-center">
                            <i class="fa-regular fa-file-lines text-3xl text-slate-300" aria-hidden="true"></i>
                            <h3 class="mt-3 font-semibold text-slate-700">No uploaded documents</h3>
                            <p class="mt-1 max-w-sm text-xs text-slate-500">This application has no supporting files or submitted Valid ID to preview.</p>
                        </div>
                    @endif
                </section>

                @if ($selectedApplication)
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-4">
                            <h2 class="font-bold text-slate-900">Compliance Determination</h2>
                            <p class="mt-1 text-xs text-slate-500">Save a review action and internal notes for this application.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.document-verification.review', $selectedApplication) }}">
                            @csrf
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="block">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Deficiency flag</span>
                                    <select name="deficiency" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                        <option value="">No deficiency selected</option>
                                        @foreach ($deficiencyReasons as $key => $reason)
                                            <option value="{{ $key }}" @selected(old('deficiency', $selectedApplication->document_deficiency) === $key)>{{ $reason }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Auditor internal notes</span>
                                    <textarea name="review_notes" rows="2" maxlength="2000" placeholder="Notes visible only to staff..."
                                        class="w-full resize-y rounded-lg border border-slate-200 px-3 py-2 text-xs focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('review_notes', $selectedApplication->document_review_notes) }}</textarea>
                                </label>
                            </div>
                            <div class="mt-3 flex flex-wrap justify-end gap-2">
                                <button type="submit" name="action" value="flag_deficiency" class="rounded-lg border border-rose-300 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50">Flag Deficiency</button>
                                <button type="submit" name="action" value="request_upload" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Request Re-upload</button>
                                <button type="submit" name="action" value="verify" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">Verify &amp; Approve Document</button>
                            </div>
                        </form>
                    </section>
                @endif
            </main>

            <aside class="space-y-4 xl:col-span-4">
                @if ($selectedApplication)
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 font-bold text-indigo-700">{{ strtoupper(substr($selectedApplication->full_name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <h2 class="truncate font-bold text-slate-900">{{ $selectedApplication->full_name }}</h2>
                                <p class="text-xs text-slate-500">Application ID: #{{ $selectedApplication->id }}</p>
                            </div>
                        </div>
                        <dl class="mt-4 space-y-2 border-t border-slate-100 pt-3 text-xs">
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Beneficiary type</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->scholarship_type }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">School</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->school }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Course</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->course }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">GWA</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->gwa ?: '—' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Monthly household income</dt><dd class="text-right font-semibold text-slate-800">₱{{ number_format((float) $selectedApplication->monthly_income, 2) }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Submitted</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->created_at?->format('M d, Y') ?? '—' }}</dd></div>
                        </dl>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-bold text-slate-900">Review Snapshot</h2>
                        <dl class="mt-3 space-y-2 text-xs">
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Supporting documents</dt><dd class="font-semibold text-slate-800">{{ count($selectedApplication->documents ?? []) }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Valid ID</dt><dd class="font-semibold {{ $selectedApplication->valid_id_submitted_at ? 'text-emerald-700' : 'text-amber-700' }}">{{ $selectedApplication->valid_id_submitted_at ? 'Submitted' : 'Not submitted' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Current status</dt><dd class="font-semibold text-slate-800">{{ $selectedApplication->status }}</dd></div>
                            @if ($selectedApplication->document_reviewed_at)
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Last reviewed</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedApplication->document_reviewed_at->format('M d, Y g:i A') }}</dd></div>
                            @endif
                        </dl>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-bold text-slate-900">Panel Interview Schedule</h2>
                            <a href="{{ route('admin.interviews.index') }}" class="text-xs font-semibold text-indigo-700 hover:text-indigo-900">Manage</a>
                        </div>
                        @if ($interview)
                            <div class="mt-3 rounded-xl bg-slate-50 p-3 text-xs">
                                <p class="font-bold text-slate-800">{{ $interview->starts_at->format('M d, Y') }}</p>
                                <p class="mt-1 text-amber-700">{{ $interview->starts_at->format('g:i A') }}–{{ $interview->ends_at->format('g:i A') }}</p>
                                <p class="mt-2 text-indigo-700">Location: {{ $interview->venue }}</p>
                            </div>
                        @else
                            <p class="mt-3 rounded-xl bg-slate-50 p-3 text-xs text-slate-500">No interview is scheduled for this applicant.</p>
                        @endif
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-bold text-slate-900">Document Review Audit Log</h2>
                        <div class="mt-3 space-y-3">
                            @forelse ($auditLogs as $log)
                                <div class="border-l-2 border-indigo-300 pl-3">
                                    <p class="text-xs text-slate-700"><span class="font-semibold">{{ $log->actor_name }}</span> {{ $log->description }}</p>
                                    <time class="mt-1 block text-[10px] text-slate-400">{{ $log->created_at->format('M d, Y · g:i A') }}</time>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">No document review actions have been recorded yet.</p>
                            @endforelse
                        </div>
                    </section>
                @else
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                        <h2 class="font-bold text-slate-800">Select an applicant</h2>
                        <p class="mt-2 text-xs text-slate-500">Choose an application from the verification queue to inspect its real submitted files and details.</p>
                    </section>
                @endif
            </aside>
        </div>
    </div>
@endsection
