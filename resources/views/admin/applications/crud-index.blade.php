@extends($isSuperadmin ? 'superadmin.layouts.app' : 'admin.layouts.app')

@section('title', 'Applications')
@section('pageTitle', 'Applications')
@section('activePage', 'applications')
@section('breadcrumb', 'Superadmin / Applications')

@php
    $activeSidebar = $isSuperadmin ? 'applications' : null;
@endphp

@if ($isSuperadmin)
    @push('styles')
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endpush
@endif

@section('content')
    @php
        $statusClasses = [
            'Document Review' => 'bg-amber-50 text-amber-800',
            'Pending Review' => 'bg-amber-50 text-amber-800',
            'Under Review' => 'bg-blue-50 text-blue-800',
            'Incomplete Docs' => 'bg-rose-50 text-rose-700',
            'Verified' => 'bg-emerald-50 text-emerald-700',
            'Shortlisted' => 'bg-violet-50 text-violet-700',
            'Approved' => 'bg-emerald-50 text-emerald-700',
            'Rejected' => 'bg-rose-50 text-rose-700',
        ];
    @endphp

    <div class="space-y-5">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Portal <span class="mx-1 text-slate-300">›</span> Applications</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Applications Management</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $isSuperadmin ? 'Review applications across all Surigao City barangays.' : 'Review applications for '.(auth()->user()->barangay?->name ?? 'your assigned barangay').'.' }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route($applicationRoutePrefix.'.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <i class="fa-solid fa-download text-xs" aria-hidden="true"></i>
                    Export report
                </a>
                @unless ($isSuperadmin)
                    <a href="{{ route('admin.applications.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-sky-700">
                        <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                        New application
                    </a>
                @endunless
            </div>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Application summary">
            <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Total applications</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $isSuperadmin ? 'All Surigao City barangays' : 'Your assigned barangay' }}</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></span>
                </div>
                <p class="mt-4 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($totalApplications) }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Pending review</p>
                        <p class="mt-1 text-xs text-slate-500">Awaiting staff evaluation</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
                </div>
                <p class="mt-4 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($pendingCount) }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Verified</p>
                        <p class="mt-1 text-xs text-slate-500">Passed preliminary screening</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                </div>
                <p class="mt-4 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($verifiedCount) }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Shortlisted</p>
                        <p class="mt-1 text-xs text-slate-500">Marked for the next stage</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></span>
                </div>
                <p class="mt-4 text-2xl font-extrabold leading-none text-slate-900">{{ number_format($shortlistedCount) }}</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            @if ($errors->any())
                <div role="alert" class="border-b border-rose-100 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="GET" action="{{ route($applicationRoutePrefix.'.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 xl:grid-cols-5">
                <input type="hidden" name="scope" value="{{ $filters['scope'] ?? 'all' }}">
                <label class="relative block sm:col-span-2 xl:col-span-2">
                    <span class="sr-only">Search applicant or application ID</span>
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400" aria-hidden="true"></i>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search applicant or ID..."
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-9 pr-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </label>

                <label>
                    <span class="sr-only">Filter by application status</span>
                    <select name="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        <option value="">All statuses</option>
                        @foreach (\App\Models\Application::STATUSES as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    <span class="sr-only">Filter by beneficiary type</span>
                    <select name="beneficiary_type" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        <option value="">All beneficiary types</option>
                        @foreach ($beneficiaryTypes as $type)
                            <option value="{{ $type }}" @selected(($filters['beneficiary_type'] ?? '') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    <span class="sr-only">Quick date filter</span>
                    <select name="date_period" onchange="this.form.submitted_date.value=''; this.form.submit()" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        <option value="all" @selected(($filters['date_period'] ?? 'all') === 'all')>All dates</option>
                        <option value="today" @selected(($filters['date_period'] ?? '') === 'today')>Today</option>
                        <option value="yesterday" @selected(($filters['date_period'] ?? '') === 'yesterday')>Yesterday</option>
                        <option value="this_week" @selected(($filters['date_period'] ?? '') === 'this_week')>This week</option>
                        <option value="this_month" @selected(($filters['date_period'] ?? '') === 'this_month')>This month</option>
                        <option value="this_year" @selected(($filters['date_period'] ?? '') === 'this_year')>This year</option>
                    </select>
                </label>

                <label>
                    <span class="sr-only">Filter by submission date</span>
                    <input type="date" name="submitted_date" value="{{ $filters['submitted_date'] ?? '' }}" aria-label="Filter by submission date"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </label>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-indigo-600 px-3 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700">Apply</button>
                    <a href="{{ route($applicationRoutePrefix.'.index') }}" class="rounded-lg border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] table-fixed border-collapse text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                        <tr class="border-b border-slate-100">
                            <th class="w-44 px-4 py-3">Applicant name</th>
                            <th class="w-20 px-3 py-3">App ID</th>
                            <th class="w-36 px-3 py-3">Beneficiary type</th>
                            <th class="w-28 px-3 py-3">Date submitted</th>
                            <th class="w-16 px-3 py-3">GWA</th>
                            <th class="w-36 px-3 py-3">Documents</th>
                            <th class="w-36 px-3 py-3">Status</th>
                            @unless ($isSuperadmin)
                                <th class="w-36 px-4 py-3 text-right">Actions</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($applications as $application)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $application->full_name }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $application->barangay }}</p>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 font-medium text-slate-600">#{{ $application->id }}</td>
                                <td class="px-3 py-3 text-slate-600">{{ $application->scholarship_type }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-slate-600">{{ $application->created_at?->copy()->setTimezone(config('app.display_timezone') ?: config('app.timezone', 'UTC'))->format('M d, Y') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-3 py-3 font-semibold text-slate-700">{{ $application->gwa ?: '—' }}</td>
                                <td class="px-3 py-3">
                                    <p class="font-medium text-slate-700">{{ count($application->documents ?? []) }} supporting</p>
                                    @if ($application->valid_id_submitted_at)
                                        <p class="mt-0.5 text-[10px] font-semibold text-emerald-700">Valid ID submitted</p>
                                    @elseif ($application->valid_id_saved_at)
                                        <p class="mt-0.5 text-[10px] font-semibold text-amber-700">ID draft saved</p>
                                    @else
                                        <p class="mt-0.5 text-[10px] text-slate-500">No ID submitted</p>
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    <span @class(['inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-bold', $statusClasses[$application->status] ?? 'bg-slate-100 text-slate-700'])>
                                        {{ $application->status }}
                                    </span>
                                </td>
                                @unless ($isSuperadmin)
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.applications.show', $application) }}" title="View application" aria-label="View application #{{ $application->id }}"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">
                                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                        </a>
                                        @if ($application->valid_id_path)
                                            <a href="{{ route('admin.applications.valid-id.download', $application) }}" title="Download valid ID" aria-label="Download valid ID for application #{{ $application->id }}"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-emerald-600 transition hover:border-emerald-300 hover:bg-emerald-50">
                                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                            </a>
                                        @elseif (! empty($application->documents))
                                            <a href="{{ route('admin.applications.documents.download', [$application, 0]) }}" title="Download first supporting document" aria-label="Download a document for application #{{ $application->id }}"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-emerald-600 transition hover:border-emerald-300 hover:bg-emerald-50">
                                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <span title="No document uploaded" aria-label="No document uploaded for application #{{ $application->id }}"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-100 text-slate-300">
                                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                            </span>
                                        @endif
                                        <a href="{{ route('admin.applications.edit', $application) }}" title="Edit application" aria-label="Edit application #{{ $application->id }}"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-sky-700 transition hover:border-sky-300 hover:bg-sky-50">
                                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </td>
                                @endunless
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isSuperadmin ? 7 : 8 }}" class="px-4 py-12 text-center">
                                    <p class="font-semibold text-slate-700">No applications match these filters.</p>
                                    <a href="{{ route($applicationRoutePrefix.'.index') }}" class="mt-2 inline-flex font-semibold text-indigo-700 hover:text-indigo-900">Clear filters</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="flex flex-col gap-3 border-t border-slate-100 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">
                    Showing {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }} of {{ number_format($applications->total()) }} applications
                </p>
                <div>{{ $applications->links() }}</div>
            </footer>
        </section>
    </div>
@endsection
