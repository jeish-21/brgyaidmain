<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview schedule | BrgyAid</title>
    @vite(['resources/css/theme.css', 'resources/css/app.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'interviews'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        <main class="flex-1 min-h-screen space-y-5 p-4 sm:p-6 lg:p-8">
            <header>
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Interview schedule</h1>
                <p class="mt-1 text-sm text-slate-600">Interview assignments are managed by the admin team. Your schedule will appear here when assigned.</p>
            </header>

            @if (! $application)
                <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">An application is required</h2>
                    <p class="mt-2 text-sm text-slate-600">Submit an application to be considered for an interview.</p>
                    <a href="{{ route('student.applications.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline">Start an application</a>
                </section>
            @else
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900">Application #{{ $application->id }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Current status: <span class="font-semibold">{{ $application->status }}</span></p>
                    @if ($assignedInterview)
                        <div class="mt-4 rounded-lg border {{ $assignedInterview->status === 'cancelled' ? 'border-rose-200 bg-rose-50' : 'border-indigo-200 bg-indigo-50' }} p-4 text-sm">
                            <p class="font-semibold {{ $assignedInterview->status === 'cancelled' ? 'text-rose-900' : 'text-indigo-900' }}">Interview scheduled by the admin team</p>
                            <p class="mt-1 text-indigo-900">{{ $assignedInterview->starts_at->format('M d, Y · g:i A') }}–{{ $assignedInterview->ends_at->format('g:i A') }} · {{ $assignedInterview->venue }}</p>
                            @if ($assignedInterview->notes)
                                <p class="mt-1 text-indigo-900">Notes: {{ $assignedInterview->notes }}</p>
                            @endif
                        </div>
                    @elseif ($booking)
                        <div class="mt-4 rounded-lg border {{ $booking->interview->status === 'cancelled' ? 'border-rose-200 bg-rose-50' : 'border-emerald-200 bg-emerald-50' }} p-4 text-sm">
                            <p class="font-semibold {{ $booking->interview->status === 'cancelled' ? 'text-rose-900' : 'text-emerald-900' }}">Current interview schedule</p>
                            <p class="mt-1 {{ $booking->interview->status === 'cancelled' ? 'text-rose-900' : 'text-emerald-900' }}">{{ $booking->interview->starts_at->format('M d, Y · g:i A') }}–{{ $booking->interview->ends_at->format('g:i A') }} · {{ $booking->interview->venue }}</p>
                            <p class="mt-1 {{ $booking->interview->status === 'cancelled' ? 'text-rose-800' : 'text-emerald-800' }}">Status: {{ ucfirst($booking->interview->status) }}</p>
                            @if ($booking->interview->notes)
                                <p class="mt-1 text-emerald-800">Notes: {{ $booking->interview->notes }}</p>
                            @endif
                            <p class="mt-2 text-emerald-800">Contact the admin team if you have questions about this schedule.</p>
                        </div>
                    @else
                        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                            No interview has been scheduled yet. The admin team will update your schedule here if an interview is needed.
                        </div>
                    @endif
                </section>
            @endif
        </main>
    </div>
</body>
</html>
