<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <style>
        @media print {
            body.student-app { display: block; background: #fff; color: #111827; }
            .student-sidebar, .student-topbar, .student-mobile-header, .student-dashboard-action { display: none !important; }
            .student-dashboard-content { max-width: none !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'dashboard'])
    <div class="student-main-panel">
        @include('student.partials.topbar')

        <main class="student-dashboard-content mx-auto w-full max-w-7xl flex-1 space-y-5 p-4 sm:p-6 lg:p-8">
            <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold text-slate-500">User <span class="px-1 text-slate-300">/</span> Dashboard</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">Your scholarship application</h1>
                    <p class="mt-1 text-sm text-slate-600">Track your latest application and take the next available step.</p>
                </div>
                @if ($latestApplication)
                    <button type="button" onclick="window.print()"
                        class="student-dashboard-action inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        </svg>
                        Print / Save as PDF
                    </button>
                @endif
            </header>

            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (! $latestApplication)
                <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:p-12">
                    <div class="mx-auto max-w-xl text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-indigo-600" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none">
                                <path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7"/>
                                <path d="M14 4v4h4M8.5 12h7M8.5 15.5h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-slate-900">No application submitted yet</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Submit an application to see its real status, uploaded documents, and any available next steps here.
                        </p>
                        @if ($activeScholarshipsCount > 0)
                            <a href="{{ route('student.applications.create') }}"
                                class="mt-6 inline-flex items-center justify-center rounded-lg bg-indigo-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-800">
                                Start an application
                            </a>
                            <p class="mt-3 text-xs text-slate-500">
                                {{ $activeScholarshipsCount }} active {{ \Illuminate\Support\Str::plural('scholarship', $activeScholarshipsCount) }} in the system
                            </p>
                        @else
                            <p class="mt-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">
                                There are no active scholarships right now. Check again later or view the announcements.
                            </p>
                            <a href="{{ route('student.announcements') }}" class="mt-4 inline-flex text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                                View announcements
                            </a>
                        @endif
                    </div>
                </section>
            @else
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-start">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Application #{{ $latestApplication->id }} · Latest application</p>
                            <h2 class="mt-2 text-xl font-bold text-slate-900">
                                {{ $latestApplication->scholarship?->name ?? $latestApplication->scholarship_type }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $latestApplication->barangay }} <span aria-hidden="true">·</span>
                                Submitted {{ $latestApplication->created_at?->format('M d, Y') }}
                            </p>
                        </div>
                        <span @class([
                            'inline-flex w-fit items-center rounded-full px-3 py-1.5 text-sm font-semibold',
                            'bg-emerald-50 text-emerald-700' => $latestApplication->status === 'Approved',
                            'bg-rose-50 text-rose-700' => $latestApplication->status === 'Rejected',
                            'bg-indigo-50 text-indigo-700' => in_array($latestApplication->status, ['Verified', 'Shortlisted'], true),
                            'bg-amber-50 text-amber-800' => in_array($latestApplication->status, ['Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'], true),
                            'bg-slate-100 text-slate-700' => ! in_array($latestApplication->status, ['Approved', 'Rejected', 'Verified', 'Shortlisted', 'Document Review', 'Pending Review', 'Under Review', 'Incomplete Docs'], true),
                        ])>
                            {{ $latestApplication->status }}
                        </span>
                    </div>

                    <div class="pt-5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Application progress</h3>
                        <ol class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($progress as $step)
                                <li class="flex min-w-0 items-start gap-3">
                                    <span @class([
                                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-bold',
                                        'bg-emerald-500 text-white' => $step['state'] === 'complete',
                                        'bg-indigo-700 text-white' => $step['state'] === 'current',
                                        'bg-slate-100 text-slate-500' => $step['state'] === 'pending',
                                    ])>
                                        @if ($step['state'] === 'complete')
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="m6 12 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </span>
                                    <div class="min-w-0 pt-0.5">
                                        <p @class([
                                            'text-sm font-bold',
                                            'text-indigo-800' => $step['state'] === 'current',
                                            'text-slate-800' => $step['state'] !== 'current',
                                        ])>{{ $step['label'] }}</p>
                                        <p class="mt-1 break-words text-xs text-slate-500">{{ $step['detail'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="student-dashboard-action mt-5 flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                        <a href="{{ route('student.applications.show', $latestApplication) }}"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-800">
                            View application
                        </a>
                        <a href="{{ route('student.applications.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            My applications ({{ $applicationsCount }})
                        </a>
                    </div>
                </section>

                <div class="grid gap-5 lg:grid-cols-5">
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-3">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <h2 class="text-base font-bold text-slate-900">Submitted attachments</h2>
                            <span class="text-xs font-medium text-slate-500">{{ count($attachments) }} uploaded</span>
                        </div>

                        @forelse ($attachments as $attachment)
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-4 last:border-b-0">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700" aria-hidden="true">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                            <path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7"/>
                                            <path d="M14 4v4h4M8.5 13h7M8.5 16h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ $attachment['label'] }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            {{ $attachment['available'] ? 'Uploaded with this application' : 'File is currently unavailable' }}
                                        </p>
                                    </div>
                                </div>
                                @if ($attachment['available'])
                                    <a href="{{ route('student.applications.documents.download', [$latestApplication, $attachment['index']]) }}"
                                        class="student-dashboard-action shrink-0 text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                                        View PDF
                                    </a>
                                @else
                                    <span class="shrink-0 text-xs font-semibold text-amber-700">Unavailable</span>
                                @endif
                            </div>
                        @empty
                            <div class="py-6">
                                <p class="text-sm text-slate-600">No PDF attachments were submitted with this application.</p>
                                <a href="{{ route('student.applications.edit', $latestApplication) }}"
                                    class="student-dashboard-action mt-3 inline-flex text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                                    Update application
                                </a>
                            </div>
                        @endforelse
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
                        <h2 class="text-base font-bold text-slate-900">Next step</h2>
                        <div class="mt-4 rounded-xl border p-4
                            @if ($latestApplication->status === 'Incomplete Docs') border-amber-200 bg-amber-50
                            @elseif ($activeInterview) border-indigo-200 bg-indigo-50
                            @elseif ($canScheduleInterview) border-amber-200 bg-amber-50
                            @elseif ($latestApplication->status === 'Approved') border-emerald-200 bg-emerald-50
                            @elseif ($latestApplication->status === 'Rejected') border-rose-200 bg-rose-50
                            @else border-slate-200 bg-slate-50 @endif">
                            @if ($latestApplication->status === 'Incomplete Docs')
                                <p class="font-bold text-amber-900">Application update needed</p>
                                <p class="mt-2 text-sm leading-6 text-amber-900">Your application is marked Incomplete Docs. Review the application and add any requested information or PDF files.</p>
                                <a href="{{ route('student.applications.edit', $latestApplication) }}"
                                    class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                    Update application
                                </a>
                            @elseif ($activeInterview)
                                <p class="font-bold text-indigo-900">Interview scheduled</p>
                                <p class="mt-2 text-sm leading-6 text-indigo-900">
                                    {{ $activeInterview->starts_at->format('l, M d, Y') }} at {{ $activeInterview->starts_at->format('g:i A') }}
                                </p>
                                <p class="mt-1 text-sm text-indigo-800">{{ $activeInterview->venue }}</p>
                                @if ($canScheduleInterview)
                                    <button type="button" data-interview-dialog-open
                                        class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                        Reschedule interview
                                    </button>
                                @else
                                    <a href="{{ route('student.applications.editsched') }}"
                                        class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                        View interview schedule
                                    </a>
                                @endif
                            @elseif ($canScheduleInterview)
                                <p class="font-bold text-amber-900">Interview scheduling</p>
                                <p class="mt-2 text-sm leading-6 text-amber-900">Your application is eligible to schedule an interview. Open the schedule to check current slots.</p>
                                <button type="button" data-interview-dialog-open
                                    class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                    Schedule interview
                                </button>
                            @elseif ($latestApplication->status === 'Approved')
                                <p class="font-bold text-emerald-900">Application approved</p>
                                <p class="mt-2 text-sm leading-6 text-emerald-900">Your application has been approved. Open the application details for the latest recorded information.</p>
                                <a href="{{ route('student.applications.show', $latestApplication) }}"
                                    class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                    View application details
                                </a>
                            @elseif ($latestApplication->status === 'Rejected')
                                <p class="font-bold text-rose-900">Decision recorded</p>
                                <p class="mt-2 text-sm leading-6 text-rose-900">Your application status is Rejected. View the application for its recorded details or check announcements for program updates.</p>
                                <a href="{{ route('student.applications.show', $latestApplication) }}"
                                    class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                    View application details
                                </a>
                            @elseif (in_array($latestApplication->status, ['Document Review', 'Pending Review', 'Under Review'], true))
                                <p class="font-bold text-slate-900">Interview calendar is not available yet</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Your application is {{ strtolower($latestApplication->status) }}. Interview scheduling unlocks after the status changes to Verified or Shortlisted.
                                </p>
                                <a href="{{ route('student.applications.show', $latestApplication) }}"
                                    class="student-dashboard-action mt-4 inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    View application status
                                </a>
                            @else
                                <p class="font-bold text-slate-900">No action needed right now</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Your application is currently {{ strtolower($latestApplication->status) }}. Check back here for status updates.
                                </p>
                            @endif
                        </div>
                        @if ($interviewCompleted)
                            <p class="mt-4 text-xs leading-5 text-slate-500">Your interview is marked completed in the system. The decision status above reflects the latest application record.</p>
                        @endif
                    </section>
                </div>
                @if ($canScheduleInterview)
                    @include('student.partials.interview-confirmation-modal', [
                        'application' => $latestApplication,
                        'booking' => $booking,
                        'slots' => $slots,
                        'allowSlotSelection' => true,
                        'returnTo' => 'dashboard',
                    ])
                @endif
            @endif
            @include('student.partials.interview-booking-success-modal', ['booking' => $booking])
        </main>
    </div>
</body>
</html>
