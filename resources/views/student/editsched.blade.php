<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview schedule | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'interviews'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        <main class="flex-1 min-h-screen space-y-5 p-4 sm:p-6 lg:p-8">
            <header>
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Interview schedule</h1>
                <p class="mt-1 text-sm text-slate-600">Available times and bookings are loaded from the system schedule.</p>
            </header>

            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">{{ $errors->first() }}</div>
            @endif

            @if (! $application)
                <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">An application is required</h2>
                    <p class="mt-2 text-sm text-slate-600">Submit an application before choosing an interview time.</p>
                    <a href="{{ route('student.applications.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline">Start an application</a>
                </section>
            @else
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900">Application #{{ $application->id }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Current status: <span class="font-semibold">{{ $application->status }}</span></p>
                    @if ($assignedInterview)
                        <div class="mt-4 rounded-lg border border-indigo-200 bg-indigo-50 p-4 text-sm">
                            <p class="font-semibold text-indigo-900">Interview assigned by the program</p>
                            <p class="mt-1 text-indigo-900">{{ $assignedInterview->starts_at->format('M d, Y · g:i A') }}–{{ $assignedInterview->ends_at->format('g:i A') }} · {{ $assignedInterview->venue }}</p>
                        </div>
                    @elseif ($booking)
                        <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm">
                            <p class="font-semibold text-emerald-900">Your saved booking</p>
                            <p class="mt-1 text-emerald-900">{{ $booking->interview->starts_at->format('M d, Y · g:i A') }}–{{ $booking->interview->ends_at->format('g:i A') }} · {{ $booking->interview->venue }}</p>
                            <p class="mt-1 text-emerald-800">Status: {{ ucfirst($booking->interview->status) }}</p>
                            <p class="mt-2 text-emerald-800">Choose a different available time below to reschedule.</p>
                        </div>
                    @endif
                </section>

                @if ($assignedInterview)
                    <section class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                        Your interview was assigned by the program. Contact the admin team if you need to change it.
                    </section>
                @elseif (! $canBook)
                    <section class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                        Interview booking becomes available when the application is marked <strong>Verified</strong> or <strong>Shortlisted</strong>.
                    </section>
                @else
                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 p-5">
                            <h2 class="font-bold text-slate-900">Available interview times</h2>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @forelse ($slots as $slot)
                                <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $slot->starts_at->format('D, M d, Y') }}</p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $slot->starts_at->format('g:i A') }}–{{ $slot->ends_at->format('g:i A') }} · {{ $slot->venue }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $slot->capacity - $slot->bookings_count }} of {{ $slot->capacity }} seats available</p>
                                    </div>
                                    @if ($booking?->interview_id === $slot->id)
                                        <span class="rounded-lg bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700">Current booking</span>
                                    @else
                                        <button type="button"
                                            data-interview-slot
                                            data-interview-id="{{ $slot->id }}"
                                            data-date="{{ $slot->starts_at->format('l, F j, Y') }}"
                                            data-time="{{ $slot->starts_at->format('g:i A') }} – {{ $slot->ends_at->format('g:i A') }}"
                                            data-venue="{{ $slot->venue }}"
                                            data-seats="{{ $slot->capacity - $slot->bookings_count }}"
                                            class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-800">
                                            {{ $booking ? 'Select to reschedule' : 'Choose this time' }}
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <p class="p-6 text-center text-sm text-slate-500">There are no future interview slots with available seats right now.</p>
                            @endforelse
                        </div>
                    </section>

                    @include('student.partials.interview-confirmation-modal', [
                        'application' => $application,
                        'booking' => $booking,
                        'slots' => $slots,
                        'allowSlotSelection' => false,
                        'returnTo' => 'schedule',
                    ])
                @endif
            @endif
            @include('student.partials.interview-booking-success-modal', ['booking' => $booking ?? null])
        </main>
    </div>
</body>
</html>
