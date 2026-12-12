<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My application status | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'status'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        <main class="flex-1 min-h-screen space-y-5 p-4 sm:p-6 lg:p-8">
            <header>
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">My application status</h1>
                <p class="mt-1 text-sm text-slate-600">Statuses and submitted documents from your saved applications.</p>
            </header>

            @if ($applications->isEmpty())
                <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">No application submitted yet</h2>
                    <p class="mt-2 text-sm text-slate-600">Your status will appear here after you submit an application.</p>
                    <a href="{{ route('student.applications.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline">Start an application</a>
                </section>
            @else
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr><th class="px-4 py-3">Application</th><th class="px-4 py-3">Program</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Valid ID</th><th class="px-4 py-3">Documents</th><th class="px-4 py-3">Submitted</th><th class="px-4 py-3"></th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($applications as $application)
                                    <tr>
                                        <td class="px-4 py-3 font-semibold">#{{ $application->id }}</td>
                                        <td class="px-4 py-3">{{ $application->scholarship?->name ?? $application->scholarship_type ?? '—' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $application->status }}</span>
                                            @if ($application->status === 'Incomplete Docs' && $application->document_deficiency)
                                                <span class="mt-1 block max-w-xs text-xs text-rose-700">
                                                    {{ \App\Models\Application::DOCUMENT_DEFICIENCIES[$application->document_deficiency] ?? 'Please update your documents.' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($application->valid_id_submitted_at)
                                                <span class="font-semibold text-emerald-700">Submitted</span>
                                                <span class="mt-1 block text-xs text-slate-500">{{ $application->valid_id_submitted_at->format('M d, Y') }}</span>
                                            @elseif ($application->valid_id_saved_at)
                                                <span class="font-semibold text-amber-700">Draft saved</span>
                                            @else
                                                <span class="text-slate-500">Not submitted</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ count($application->documents ?? []) }}</td>
                                        <td class="px-4 py-3">{{ $application->created_at?->format('M d, Y') ?? '—' }}</td>
                                        <td class="px-4 py-3 text-right"><a class="font-semibold text-indigo-700" href="{{ route('student.applications.show', $application) }}">View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </main>
    </div>
</body>
</html>
