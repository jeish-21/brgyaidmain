@extends('admin.layouts.app')

@section('title', 'Incomplete document applications')
@section('pageTitle', 'Compliance follow-up')
@section('activePage', 'budget')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="status">{{ session('warning') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <p class="font-semibold">The request could not be completed.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <header>
            <a href="{{ route('admin.budget.index') }}" class="text-sm font-semibold text-indigo-700 no-underline">← Back to budget workspace</a>
            <p class="mt-4 text-sm font-semibold uppercase tracking-wide text-amber-700">Application follow-up</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-900">Incomplete document applications</h2>
            <p class="mt-1 max-w-3xl text-sm text-slate-600">This list comes from applications currently marked Incomplete Docs. The system does not assume a particular ordinance or mandatory document. Uploads remain unverified until reviewed in Document Verification.</p>
        </header>

        <form method="GET" action="{{ route('admin.budget.block.block') }}" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <label class="text-sm font-semibold text-slate-700">Program
                <select name="program" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="">All programs</option>
                    @foreach ($programOptions as $option)
                        <option value="{{ $option }}" @selected(($filters['program'] ?? '') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-semibold text-slate-700">Search applicant
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, or application ID" class="mt-1 w-full rounded-lg border-slate-300">
            </label>
            <div class="flex gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                <a href="{{ route('admin.budget.block.block') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 no-underline">Clear</a>
            </div>
        </form>

        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="font-bold text-slate-900">Applications needing document review</h3>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900">{{ $applications->total() }} record(s)</span>
            </div>
            @forelse ($applications as $application)
                <article class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h4 class="font-bold text-slate-900">{{ $application->full_name }}</h4>
                            <p class="mt-1 text-sm text-slate-600">Application #{{ $application->id }} · {{ $application->scholarship?->name ?? $application->scholarship_type ?? 'Program not recorded' }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $application->email ?: 'No email recorded' }} · {{ count($application->documents ?? []) }} supporting file(s)</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900">Incomplete Docs</span>
                    </div>
                    <div class="grid gap-3 rounded-lg bg-slate-50 p-3 text-sm sm:grid-cols-2">
                        <div><span class="font-semibold text-slate-700">Recorded issue:</span> {{ $deficiencies[$application->document_deficiency] ?? 'Not specified' }}</div>
                        <div><span class="font-semibold text-slate-700">Review notes:</span> {{ $application->document_review_notes ?: 'No review note recorded.' }}</div>
                    </div>
                    <div class="grid gap-4 border-t border-slate-100 pt-4 lg:grid-cols-3">
                        <form method="POST" action="{{ route('admin.budget.compliance.reminder', $application) }}" class="space-y-2">
                            @csrf
                            <p class="text-sm font-bold text-slate-800">In-app reminder</p>
                            <p class="text-xs text-slate-500">Adds a follow-up notice to the applicant’s BrgyAid notification inbox.</p>
                            <button @disabled($application->user?->role !== 'student') class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-800 disabled:cursor-not-allowed disabled:opacity-50">Add in-app reminder</button>
                        </form>
                        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.budget.compliance.document', $application) }}" class="space-y-2">
                            @csrf
                            <label class="block text-sm font-bold text-slate-800" for="document-{{ $application->id }}">Upload document for applicant</label>
                            <input id="document-{{ $application->id }}" type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs text-slate-600">
                            <input name="notes" maxlength="1000" placeholder="Optional upload note" class="w-full rounded-lg border-slate-300 text-xs">
                            <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700">Upload for review</button>
                        </form>
                        <form method="POST" action="{{ route('admin.budget.safeguards.store') }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="request_type" value="compliance_exception">
                            <input type="hidden" name="fiscal_year" value="{{ now()->year }}">
                            <input type="hidden" name="program" value="{{ \Illuminate\Support\Str::limit($application->scholarship?->name ?? $application->scholarship_type ?? 'Unassigned', 100, '') }}">
                            <input type="hidden" name="application_id" value="{{ $application->id }}">
                            <label class="block text-sm font-bold text-slate-800" for="exception-{{ $application->id }}">Record an exception request</label>
                            <textarea id="exception-{{ $application->id }}" name="reason" required maxlength="2000" rows="2" placeholder="Reason and follow-up required" class="w-full rounded-lg border-slate-300 text-xs"></textarea>
                            <button class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-900">Record request</button>
                            <p class="text-xs text-slate-500">This records a request only; it does not waive documents or change eligibility.</p>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h3 class="font-bold text-slate-900">No incomplete applications found</h3>
                    <p class="mt-2 text-sm text-slate-500">Try clearing the filters or check the Document Verification queue.</p>
                </div>
            @endforelse
            <div>{{ $applications->links() }}</div>
        </section>
    </div>
@endsection
