@extends('admin.layouts.app')

@section('title', 'Interview Schedule')
@section('pageTitle', 'Interviews')
@section('activePage', 'interviews')

@section('content')
    @php
        $selectedApplication = $selectedAppointment['application'] ?? null;
        $selectedInterview = $selectedAppointment['interview'] ?? null;
        $selectedEvaluation = $selectedAppointment['evaluation'] ?? null;
        $reschedulableSlots = $selectedInterview
            ? $availableSlots->filter(fn ($slot) => $slot->id !== $selectedInterview->id)
            : $availableSlots;
        $filterQuery = array_filter([
            'search' => $filters['search'] ?? null,
            'status' => $filters['status'] ?? null,
            'room' => $filters['room'] ?? null,
        ]);
    @endphp

    <div class="space-y-6">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-700">Scholarship program / Interviews</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Interview schedule</h1>
                <p class="mt-1 text-sm text-slate-600">Manage applicant appointments, record outcomes, and reschedule bookings.</p>
            </div>
            <a href="{{ route('admin.interviews.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white no-underline hover:bg-indigo-800">
                Configure availability slots
            </a>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <a aria-label="Previous day" href="{{ route('admin.interviews.index', array_merge($filterQuery, ['date' => $date->copy()->subDay()->toDateString()])) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-slate-700 no-underline hover:bg-slate-50">←</a>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Daily schedule</p>
                    <p class="font-semibold text-slate-900">{{ $date->format('l, F j, Y') }}</p>
                </div>
                <a aria-label="Next day" href="{{ route('admin.interviews.index', array_merge($filterQuery, ['date' => $date->copy()->addDay()->toDateString()])) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-slate-700 no-underline hover:bg-slate-50">→</a>
            </div>
            <a href="{{ route('admin.interviews.index', array_merge($filterQuery, ['date' => today()->toDateString()])) }}" class="mt-3 inline-block text-sm font-semibold text-indigo-700 no-underline sm:mt-0">Today</a>
        </section>

        <form method="GET" action="{{ route('admin.interviews.index') }}" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="schedule-date" class="mb-1 block text-xs font-semibold text-slate-600">Date</label>
                <input id="schedule-date" type="date" name="date" value="{{ $date->toDateString() }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label for="applicant-search" class="mb-1 block text-xs font-semibold text-slate-600">Applicant or ID</label>
                <input id="applicant-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, or interview ID" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label for="status-filter" class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
                <select id="status-filter" name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Interview::STATUSES as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="room-filter" class="mb-1 block text-xs font-semibold text-slate-600">Room</label>
                <select id="room-filter" name="room" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">All rooms</option>
                    @foreach ($roomOptions as $room)
                        <option value="{{ $room }}" @selected(($filters['room'] ?? '') === $room)>{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="flex-1 rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Apply filters</button>
                <a href="{{ route('admin.interviews.index', ['date' => $date->toDateString()]) }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 no-underline">Clear</a>
            </div>
        </form>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="Interview summary">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Scheduled applicants</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $scheduledCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Appointments on this date</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Completed today</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700">{{ $completedCount }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $completedCount }} / {{ $scheduledCount }} completed · {{ $awaitingCount }} awaiting evaluation</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">No-shows logged</p>
                <p class="mt-2 text-3xl font-bold text-rose-700">{{ $noShowCount }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $noShowCount > 0 ? 'Review applicant follow-up' : 'No missed appointments recorded' }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Rescheduled logs</p>
                <p class="mt-2 text-3xl font-bold text-blue-700">{{ $rescheduledCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Changes recorded for this date</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Active rooms</p>
                <p class="mt-2 text-3xl font-bold text-indigo-700">{{ $activePanelCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Rooms with a scheduled slot</p>
            </article>
        </section>

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(360px,0.9fr)]">
            <section id="applicant-queue" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Applicant queue</h2>
                        <p class="text-sm text-slate-500">{{ $appointments->count() }} matching appointment{{ $appointments->count() === 1 ? '' : 's' }}</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $date->format('M j') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Time / Applicant</th>
                            <th class="px-4 py-3">Room</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Score</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($appointments as $appointment)
                            @php
                                $interview = $appointment['interview'];
                                $application = $appointment['application'];
                                $evaluation = $appointment['evaluation'];
                                $booking = $appointment['booking'];
                                $isSelected = $selectedAppointment
                                    && $selectedAppointment['interview']->id === $interview->id
                                    && ($application === null
                                        ? ($selectedAppointment['application'] ?? null) === null
                                        : ($selectedAppointment['application']->id ?? null) === $application->id);
                            @endphp
                            <tr class="{{ $isSelected ? 'bg-indigo-50/70' : 'hover:bg-slate-50' }}">
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.interviews.index', array_merge($filters, ['date' => $date->toDateString(), 'interview_id' => $interview->id] + ($application ? ['application_id' => $application->id] : []))) }}" class="block text-slate-900 no-underline">
                                        <span class="font-semibold">{{ $interview->starts_at->format('g:i A') }} – {{ $interview->ends_at->format('g:i A') }}</span>
                                        @if ($application)
                                            <span class="mt-1 block font-medium text-indigo-700">{{ $application->full_name }}</span>
                                            <span class="block text-xs text-slate-500">Application #{{ $application->id }} · {{ $application->course }}</span>
                                            <a href="{{ route('admin.interviews.edit', $interview) }}" class="mt-2 inline-block text-xs font-semibold text-indigo-700 no-underline">Edit slot</a>
                                        @else
                                            <span class="mt-1 block font-medium text-slate-500">Available slot</span>
                                            <span class="block text-xs text-slate-500">No applicant assigned · capacity {{ $interview->capacity }}</span>
                                            <a href="{{ route('admin.interviews.edit', $interview) }}" class="mt-2 inline-block text-xs font-semibold text-indigo-700 no-underline">Edit slot</a>
                                        @endif
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $interview->venue }}</td>
                                <td class="px-4 py-3">
                                    @if ($evaluation)
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $evaluation->attendance_status === 'no_show' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $evaluation->attendance_status === 'no_show' ? 'No-show' : 'Evaluated' }}
                                        </span>
                                    @elseif ($interview->status === 'scheduled' && $booking?->rescheduled_at)
                                        <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Rescheduled</span>
                                    @else
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $interview->status === 'scheduled' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">{{ ucfirst($interview->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">
                                    {{ $evaluation && $evaluation->score !== null ? number_format((float) $evaluation->score, 2).' / 100' : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">No applicant appointments match these filters.</p>
                                <p class="mt-1 text-sm text-slate-500">Try another date or adjust the search and room filters.</p>
                            </td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="space-y-6">
                @if ($selectedApplication && $selectedInterview)
                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Selected applicant</p>
                                <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $selectedApplication->full_name }}</h2>
                                <p class="text-sm text-slate-500">Application #{{ $selectedApplication->id }} · {{ $selectedApplication->status }}</p>
                            </div>
                            @if ($selectedEvaluation && $selectedEvaluation->score !== null)
                                <div class="rounded-lg bg-indigo-50 px-3 py-2 text-right">
                                    <p class="text-xs text-indigo-700">Evaluation score</p>
                                    <p class="font-bold text-indigo-900">{{ number_format((float) $selectedEvaluation->score, 2) }}<span class="text-xs font-medium"> / 100</span></p>
                                </div>
                            @endif
                        </div>
                        <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                            <div><dt class="text-xs text-slate-500">Interview time</dt><dd class="mt-1 font-medium">{{ $selectedInterview->starts_at->format('g:i A') }} – {{ $selectedInterview->ends_at->format('g:i A') }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Room</dt><dd class="mt-1 font-medium">{{ $selectedInterview->venue }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Course</dt><dd class="mt-1 font-medium">{{ $selectedApplication->course }}</dd></div>
                            <div><dt class="text-xs text-slate-500">GWA</dt><dd class="mt-1 font-medium">{{ $selectedApplication->gwa }}</dd></div>
                            <div><dt class="text-xs text-slate-500">School</dt><dd class="mt-1 font-medium">{{ $selectedApplication->school }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Monthly household income</dt><dd class="mt-1 font-medium">₱{{ number_format((float) $selectedApplication->monthly_income, 2) }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Email</dt><dd class="mt-1 break-all font-medium">{{ $selectedApplication->email ?: 'Not provided' }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Contact</dt><dd class="mt-1 font-medium">{{ $selectedApplication->contact_number }}</dd></div>
                        </dl>
                    </section>

                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div>
                            <h2 class="font-bold text-slate-900">Interview evaluation</h2>
                            <p class="mt-1 text-xs text-slate-500">Enter the evaluator’s score and outcome. Scores are not generated automatically.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.interviews.evaluation', [$selectedInterview, $selectedApplication]) }}" class="mt-4 space-y-4">
                            @csrf
                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="evaluation-score" class="mb-1 block text-sm font-semibold text-slate-700">Score (0–100)</label>
                                    <input id="evaluation-score" name="score" type="number" min="0" max="100" step="0.01" value="{{ old('score', $selectedEvaluation->score ?? '') }}" class="w-full rounded-lg border-slate-300 text-sm">
                                </div>
                                <div>
                                    <label for="evaluation-outcome" class="mb-1 block text-sm font-semibold text-slate-700">Outcome</label>
                                    <select id="evaluation-outcome" name="outcome" class="w-full rounded-lg border-slate-300 text-sm">
                                        <option value="">Select outcome</option>
                                        <option value="recommended" @selected(old('outcome', $selectedEvaluation->outcome ?? '') === 'recommended')>Recommended</option>
                                        <option value="not_recommended" @selected(old('outcome', $selectedEvaluation->outcome ?? '') === 'not_recommended')>Not recommended</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="evaluation-notes" class="mb-1 block text-sm font-semibold text-slate-700">Evaluator notes</label>
                                <textarea id="evaluation-notes" name="notes" rows="3" maxlength="3000" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Record relevant interview observations">{{ old('notes', $selectedEvaluation->notes ?? '') }}</textarea>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button name="action" value="evaluate" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Save evaluation</button>
                                <button name="action" value="no_show" class="rounded-lg border border-rose-300 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50">Mark no-show</button>
                            </div>
                        </form>
                    </section>

                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-slate-900">Reschedule applicant</h2>
                        <p class="mt-1 text-sm text-slate-500">Move this applicant into an available future slot.</p>
                        @if ($reschedulableSlots->isNotEmpty())
                            <form method="POST" action="{{ route('admin.interviews.reschedule', [$selectedInterview, $selectedApplication]) }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                                @csrf
                                <label for="new-interview-slot" class="sr-only">Available slot</label>
                                <select id="new-interview-slot" name="new_interview_id" required class="min-w-0 flex-1 rounded-lg border-slate-300 text-sm">
                                    @foreach ($reschedulableSlots as $slot)
                                        <option value="{{ $slot->id }}">{{ $slot->starts_at->format('M j, Y · g:i A') }} · {{ $slot->venue }} · {{ $slot->bookings_count }}/{{ $slot->capacity }} booked</option>
                                    @endforeach
                                </select>
                                <button class="rounded-lg border border-indigo-300 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Reschedule</button>
                            </form>
                        @else
                            <p class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">There are no available future slots right now. Configure an availability slot to enable rescheduling.</p>
                        @endif
                    </section>

                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-slate-900">Applicant activity</h2>
                        <ol class="mt-4 space-y-4 border-l border-slate-200 pl-4">
                            @forelse ($auditLogs as $auditLog)
                                <li class="relative">
                                    <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full bg-indigo-500"></span>
                                    <p class="text-sm font-medium text-slate-800">{{ $auditLog->description }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $auditLog->created_at->format('M j, Y · g:i A') }} · {{ $auditLog->actor_name }}</p>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">No interview activity has been recorded for this applicant yet.</li>
                            @endforelse
                        </ol>
                    </section>
                @else
                    <section class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
                        <h2 class="font-bold text-slate-800">Applicant details</h2>
                        <p class="mt-2 text-sm text-slate-500">Select an appointment from the queue to review the applicant and record an outcome.</p>
                    </section>
                @endif
            </div>
        </div>
    </div>

    @if (session('noShowConfirmation') && $selectedApplication && $selectedInterview)
        <div id="no-show-confirmation" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/45 p-4" role="presentation">
            <section role="dialog" aria-modal="true" aria-labelledby="no-show-title" aria-describedby="no-show-description" tabindex="-1" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 1.8 18.1A2 2 0 0 0 3.5 21h17a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                        </svg>
                    </div>
                    <div>
                        <h2 id="no-show-title" class="text-lg font-bold text-slate-900">Applicant marked as no-show</h2>
                        <p id="no-show-description" class="mt-1 text-sm text-slate-600">{{ $selectedApplication->full_name }} has been flagged as a no-show for this appointment.</p>
                    </div>
                </div>
                <div class="mt-5 rounded-xl bg-slate-50 p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-100 text-sm font-bold text-rose-700">{{ strtoupper(substr($selectedApplication->full_name, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $selectedApplication->full_name }}</p>
                            <p class="text-xs text-slate-500">Application #{{ $selectedApplication->id }} · {{ $selectedApplication->course }}</p>
                        </div>
                        <span class="ml-auto rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-700">No-show</span>
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                        <div><dt class="font-medium text-slate-500">Time slot</dt><dd class="mt-1 font-semibold text-slate-800">{{ $selectedInterview->starts_at->format('g:i A') }} – {{ $selectedInterview->ends_at->format('g:i A') }}</dd></div>
                        <div><dt class="font-medium text-slate-500">Room</dt><dd class="mt-1 font-semibold text-slate-800">{{ $selectedInterview->venue }}</dd></div>
                    </dl>
                    <p class="mt-4 text-xs font-semibold {{ session('noShowStudentNotified') ? 'text-emerald-800' : 'text-amber-800' }}">
                        {{ session('noShowStudentNotified') ? 'A follow-up notice was added to the student’s BrgyAid notification inbox.' : 'No linked student account was available for an in-app notice.' }}
                    </p>
                </div>
                <button id="no-show-done" type="button" class="mt-5 w-full rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Done</button>
            </section>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('no-show-confirmation');
                const done = document.getElementById('no-show-done');
                if (!modal || !done) return;

                const closeModal = function () {
                    modal.remove();
                };
                done.addEventListener('click', closeModal);
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) closeModal();
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') closeModal();
                }, { once: true });
                done.focus();
            });
        </script>
    @endif

    @if (session('rescheduleConfirmation') && $selectedApplication && $selectedInterview)
        <div id="reschedule-confirmation" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/45 p-4" role="presentation">
            <section role="dialog" aria-modal="true" aria-labelledby="reschedule-title" aria-describedby="reschedule-description" tabindex="-1" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-700" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0-4-4m4 4-4 4M16 17H4m0 0 4 4m-4-4 4-4" />
                    </svg>
                </div>
                <h2 id="reschedule-title" class="mt-3 text-center text-xl font-bold text-slate-900">Interview successfully rescheduled!</h2>
                <p id="reschedule-description" class="mt-2 text-center text-sm text-slate-600">
                    {{ $selectedApplication->full_name }} is now scheduled for {{ $selectedInterview->starts_at->format('F j, Y') }} at {{ $selectedInterview->starts_at->format('g:i A') }}.
                </p>
                <div class="mt-5 space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                    <div class="flex justify-between gap-4 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <span>Updated schedule</span>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 normal-case text-blue-700">Confirmed</span>
                    </div>
                    <dl class="space-y-3">
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Applicant</dt><dd class="text-right font-semibold text-slate-900">{{ $selectedApplication->full_name }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">New slot</dt><dd class="text-right font-semibold text-slate-900">{{ $selectedInterview->starts_at->format('M j, Y · g:i A') }} – {{ $selectedInterview->ends_at->format('g:i A') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Room</dt><dd class="text-right font-semibold text-slate-900">{{ $selectedInterview->venue }}</dd></div>
                    </dl>
                    <p class="text-xs font-semibold {{ session('rescheduleStudentNotified') ? 'text-emerald-800' : 'text-amber-800' }}">
                        {{ session('rescheduleStudentNotified') ? 'A schedule update was added to the student’s BrgyAid notification inbox.' : 'No linked student account was available for an in-app notice.' }}
                    </p>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('admin.interviews.index', ['date' => $date->toDateString(), 'interview_id' => $selectedInterview->id, 'application_id' => $selectedApplication->id]) }}#applicant-queue" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 no-underline hover:bg-slate-50">View schedule</a>
                    <button id="reschedule-done" type="button" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Done</button>
                </div>
            </section>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('reschedule-confirmation');
                const done = document.getElementById('reschedule-done');
                if (!modal || !done) return;

                const closeModal = function () {
                    modal.remove();
                };
                done.addEventListener('click', closeModal);
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) closeModal();
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') closeModal();
                }, { once: true });
                done.focus();
            });
        </script>
    @endif
@endsection
