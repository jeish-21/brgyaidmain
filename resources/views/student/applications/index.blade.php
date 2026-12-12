<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'applications'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        <main class="min-h-screen space-y-5 p-4 sm:p-6 lg:p-8">
            <header class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Applicant <span class="mx-1 text-slate-300">/</span> My Applications</p>
                    <h1 class="mt-1 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">My Applications</h1>
                    <p class="mt-1 text-sm text-slate-600">View your submitted applications and continue their real document-verification steps.</p>
                </div>
                <a href="{{ route('student.applications.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-800">
                    New application
                </a>
            </header>

            @if (session('success'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-900">{{ session('error') }}</div>
            @endif

            @forelse ($applications as $application)
                <article class="space-y-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Application #{{ $application->id }}</p>
                            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $application->scholarship?->name ?? $application->scholarship_type }}</h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $application->full_name }} <span class="mx-1 text-slate-300">·</span> Saved {{ $application->created_at?->format('M d, Y') }}</p>
                        </div>
                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">{{ $application->status }}</span>
                    </div>

                    <div class="grid gap-3 border-y border-slate-100 py-4 sm:grid-cols-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Application status</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $application->status }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Valid ID</p>
                            @if ($application->valid_id_submitted_at)
                                <p class="mt-1 text-sm font-semibold text-emerald-700">Submitted {{ $application->valid_id_submitted_at->format('M d, Y') }}</p>
                            @elseif ($application->valid_id_saved_at)
                                <p class="mt-1 text-sm font-semibold text-amber-700">Draft saved</p>
                            @else
                                <p class="mt-1 text-sm font-medium text-slate-600">Not submitted</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Application documents</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ count($application->documents ?? []) }} uploaded</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('student.applications.valid-id.edit', $application) }}" class="inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-800">
                            {{ $application->valid_id_submitted_at ? 'View or update valid ID' : ($application->valid_id_saved_at ? 'Continue ID draft' : 'Upload valid ID') }}
                        </a>
                        <div class="flex flex-wrap gap-4 text-sm font-semibold">
                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('student.applications.show', $application) }}">View application</a>
                            <a class="text-slate-600 hover:text-slate-900" href="{{ route('student.applications.edit', $application) }}">Edit application</a>
                        </div>
                    </div>
                </article>
            @empty
                <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-indigo-700" aria-hidden="true">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none">
                            <path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M14 4v4h4M8.5 12h7M8.5 15.5h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="mt-4 text-lg font-bold text-slate-900">No applications yet</h2>
                    <p class="mt-2 text-sm text-slate-600">Start an application to see its status and submit the required ID document here.</p>
                    <a href="{{ route('student.applications.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline hover:bg-indigo-800">Start an application</a>
                </section>
            @endforelse

            @if ($applications->hasPages())
                <div class="rounded-xl border border-slate-200 bg-white p-3">{{ $applications->links() }}</div>
            @endif
        </main>
    </div>
</body>
</html>
