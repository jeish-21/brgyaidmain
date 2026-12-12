<style>
    .interview-confirmation-dialog {
        width: min(calc(100% - 2rem), 42rem);
        max-width: none;
        max-height: calc(100dvh - 2rem);
        overflow-y: auto;
        border: 0;
        padding: 0;
        background: transparent;
    }

    .interview-confirmation-dialog::backdrop {
        background: rgb(15 23 42 / 55%);
        backdrop-filter: blur(4px);
    }
</style>

<dialog id="interview-confirmation-dialog" class="interview-confirmation-dialog rounded-2xl shadow-2xl"
    aria-labelledby="interview-confirmation-title" aria-describedby="interview-confirmation-description">
    <form method="POST" action="{{ route('student.interviews.book') }}" class="rounded-2xl bg-white p-5 sm:p-7">
        @csrf
        <input type="hidden" name="interview_id" id="selected-interview-id">
        <input type="hidden" name="return_to" value="{{ $returnTo }}">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 id="interview-confirmation-title" class="text-xl font-bold text-slate-900">
                    {{ $booking ? 'Confirm your reschedule' : 'Confirm your interview' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Application #{{ $application->id }} · {{ $application->scholarship?->name ?? $application->scholarship_type }}
                </p>
            </div>
            <button type="button" data-close-interview-dialog aria-label="Close confirmation"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        @if ($booking)
            <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                <p class="font-semibold text-slate-700">Current booking</p>
                <p class="mt-1 text-slate-600">
                    {{ $booking->interview->starts_at->format('D, M d, Y · g:i A') }}–{{ $booking->interview->ends_at->format('g:i A') }}
                    · {{ $booking->interview->venue }}
                </p>
            </div>
        @endif

        @if ($allowSlotSelection)
            <section class="mt-5" aria-labelledby="interview-calendar-title">
                <div class="flex items-center justify-between gap-3">
                    <h3 id="interview-calendar-title" class="text-base font-bold text-slate-900">Select date &amp; time</h3>
                    <div class="flex items-center gap-2">
                        <button type="button" data-calendar-previous aria-label="Previous month"
                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                            <span aria-hidden="true">‹</span>
                        </button>
                        <p id="interview-calendar-month" class="min-w-32 text-center text-sm font-semibold text-slate-800"></p>
                        <button type="button" data-calendar-next aria-label="Next month"
                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                            <span aria-hidden="true">›</span>
                        </button>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-7 gap-1 text-center text-xs font-medium text-slate-500" aria-hidden="true">
                    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                </div>
                <div id="interview-calendar-days" class="mt-1 grid grid-cols-7 gap-1" role="grid" aria-label="Available interview dates"></div>
            </section>

            <section class="mt-4 border-t border-slate-100 pt-4" aria-labelledby="interview-slot-list-title">
                <h3 id="interview-slot-list-title" class="text-xs font-bold uppercase tracking-wide text-slate-600">Available slots</h3>
                @if ($slots->isEmpty())
                    <p class="mt-2 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
                        No future interview slots with available seats are listed right now.
                        <a href="{{ route('student.applications.editsched') }}" class="mt-1 inline-flex font-semibold text-indigo-700 hover:text-indigo-900">
                            Open interview schedule
                        </a>
                    </p>
                @else
                    <div id="interview-time-slots" class="mt-2 max-h-40 space-y-2 overflow-y-auto" aria-live="polite">
                        <p class="text-sm text-slate-500">Choose a highlighted date to see its available times.</p>
                    </div>
                @endif
            </section>

            <div class="hidden" aria-hidden="true">
                @foreach ($slots as $slot)
                    <button type="button"
                        data-interview-option
                        data-interview-id="{{ $slot->id }}"
                        data-date-key="{{ $slot->starts_at->format('Y-m-d') }}"
                        data-date="{{ $slot->starts_at->format('l, F j, Y') }}"
                        data-time="{{ $slot->starts_at->format('g:i A') }} – {{ $slot->ends_at->format('g:i A') }}"
                        data-venue="{{ $slot->venue }}"
                        data-seats="{{ $slot->capacity - $slot->bookings_count }}"></button>
                @endforeach
            </div>
        @endif

        <div class="mt-4 rounded-xl border border-indigo-100 bg-indigo-50 p-4">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-700 text-white" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div>
                    <p id="confirmation-date" class="font-bold text-indigo-900">
                        {{ $allowSlotSelection ? 'Select a date and time above' : 'Selected interview time' }}
                    </p>
                    <p id="confirmation-time" class="mt-1 text-sm text-slate-600"></p>
                </div>
            </div>
        </div>

        <div class="mt-4 flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/>
                <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/>
            </svg>
            <div>
                <p class="text-sm font-bold text-slate-800">Interview location</p>
                <p id="confirmation-venue" class="mt-1 text-sm text-slate-600">
                    {{ $allowSlotSelection ? 'Choose a slot to see its location.' : '' }}
                </p>
                <p id="confirmation-seats" class="mt-1 text-xs text-slate-500"></p>
            </div>
        </div>

        <p id="interview-confirmation-description" class="mt-4 rounded-lg bg-amber-50 p-3 text-sm leading-5 text-amber-900">
            Review the date, time, and venue before confirming. You can close this window to select a different slot.
        </p>

        <div class="mt-4 space-y-2">
            <button id="confirm-interview-button" type="submit" disabled
                class="w-full rounded-lg bg-indigo-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-50">
                {{ $booking ? 'Confirm reschedule' : 'Confirm booking' }}
            </button>
            <button type="button" data-close-interview-dialog
                class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                {{ $allowSlotSelection ? 'Cancel' : 'Choose another slot' }}
            </button>
        </div>
    </form>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('interview-confirmation-dialog');
        const interviewIdInput = document.getElementById('selected-interview-id');
        const confirmButton = document.getElementById('confirm-interview-button');
        const dateLabel = document.getElementById('confirmation-date');
        const timeLabel = document.getElementById('confirmation-time');
        const venueLabel = document.getElementById('confirmation-venue');
        const seatsLabel = document.getElementById('confirmation-seats');
        const monthLabel = document.getElementById('interview-calendar-month');
        const calendarDays = document.getElementById('interview-calendar-days');
        const timeSlots = document.getElementById('interview-time-slots');
        const slotNodes = Array.from(dialog.querySelectorAll('[data-interview-option]'));
        const slots = slotNodes.map((node) => node.dataset);
        const slotsByDate = new Map();
        let selectedDate = null;
        let selectedSlotId = null;
        let displayedMonth = new Date();

        const pad = (value) => String(value).padStart(2, '0');
        const dateFromKey = (key) => {
            const [year, month, day] = key.split('-').map(Number);
            return new Date(year, month - 1, day);
        };
        const dateKey = (year, month, day) => `${year}-${pad(month + 1)}-${pad(day)}`;

        slots.forEach((slot) => {
            const dateSlots = slotsByDate.get(slot.dateKey) ?? [];
            dateSlots.push(slot);
            slotsByDate.set(slot.dateKey, dateSlots);
        });

        if (slots.length > 0) {
            displayedMonth = dateFromKey(slots[0].dateKey);
            displayedMonth.setDate(1);
        }

        const clearSelectedSlot = () => {
            selectedSlotId = null;
            interviewIdInput.value = '';
            confirmButton.disabled = true;
            dateLabel.textContent = selectedDate
                ? dateFromKey(selectedDate).toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
                : 'Select a date and time above';
            timeLabel.textContent = '';
            venueLabel.textContent = 'Choose a slot to see its location.';
            seatsLabel.textContent = '';
        };

        const selectSlot = (slot) => {
            selectedSlotId = slot.interviewId;
            interviewIdInput.value = slot.interviewId;
            dateLabel.textContent = slot.date;
            timeLabel.textContent = slot.time;
            venueLabel.textContent = slot.venue;
            seatsLabel.textContent = slot.seats ? `${slot.seats} seat(s) available` : '';
            confirmButton.disabled = false;
            renderTimeSlots();
        };

        const renderCalendar = () => {
            if (!calendarDays || !monthLabel) {
                return;
            }

            const year = displayedMonth.getFullYear();
            const month = displayedMonth.getMonth();
            const firstWeekday = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            monthLabel.textContent = displayedMonth.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
            calendarDays.replaceChildren();

            for (let blank = 0; blank < firstWeekday; blank += 1) {
                const spacer = document.createElement('span');
                spacer.setAttribute('aria-hidden', 'true');
                calendarDays.append(spacer);
            }

            for (let day = 1; day <= daysInMonth; day += 1) {
                const key = dateKey(year, month, day);
                const daySlots = slotsByDate.get(key) ?? [];
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = String(day);
                button.setAttribute('role', 'gridcell');
                button.setAttribute('aria-pressed', String(selectedDate === key));
                button.setAttribute(
                    'aria-label',
                    `${dateFromKey(key).toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })}${daySlots.length ? `, ${daySlots.length} available time(s)` : ', no available times'}`
                );
                button.disabled = daySlots.length === 0;
                button.className = daySlots.length
                    ? 'mx-auto flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold text-indigo-800 transition hover:bg-indigo-100'
                    : 'mx-auto flex h-9 w-9 cursor-default items-center justify-center rounded-full text-sm text-slate-400';

                if (selectedDate === key) {
                    button.classList.add('bg-indigo-700', 'text-white', 'hover:bg-indigo-800');
                } else if (daySlots.length) {
                    button.classList.add('bg-indigo-50');
                }

                if (daySlots.length) {
                    button.addEventListener('click', () => {
                        selectedDate = key;
                        clearSelectedSlot();
                        renderCalendar();
                        renderTimeSlots();
                    });
                }

                calendarDays.append(button);
            }
        };

        const renderTimeSlots = () => {
            if (!timeSlots) {
                return;
            }

            timeSlots.replaceChildren();
            const daySlots = slotsByDate.get(selectedDate) ?? [];

            if (!selectedDate) {
                const message = document.createElement('p');
                message.className = 'text-sm text-slate-500';
                message.textContent = slots.length
                    ? 'Choose a highlighted date to see its available times.'
                    : 'No future interview slots with available seats are listed right now.';
                timeSlots.append(message);
                return;
            }

            daySlots.forEach((slot) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'flex w-full items-center justify-between gap-3 rounded-lg border px-3 py-2.5 text-left text-sm transition';
                if (selectedSlotId === slot.interviewId) {
                    button.classList.add('border-indigo-500', 'bg-indigo-50', 'text-indigo-900');
                } else {
                    button.classList.add('border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-indigo-300');
                }

                const time = document.createElement('span');
                time.className = 'font-medium';
                time.textContent = slot.time;
                const availability = document.createElement('span');
                availability.className = 'shrink-0 text-xs font-semibold text-indigo-700';
                availability.textContent = selectedSlotId === slot.interviewId ? 'Selected' : `${slot.seats} available`;
                button.append(time, availability);
                button.addEventListener('click', () => selectSlot(slot));
                timeSlots.append(button);
            });
        };

        document.querySelectorAll('[data-interview-slot]').forEach((button) => {
            button.addEventListener('click', () => {
                selectSlot(button.dataset);
                dialog.showModal();
            });
        });

        document.querySelectorAll('[data-interview-dialog-open]').forEach((button) => {
            button.addEventListener('click', () => {
                selectedDate = null;
                selectedSlotId = null;
                interviewIdInput.value = '';
                confirmButton.disabled = true;
                dateLabel.textContent = 'Select a date and time above';
                timeLabel.textContent = '';
                venueLabel.textContent = 'Choose a slot to see its location.';
                seatsLabel.textContent = '';
                renderCalendar();
                renderTimeSlots();
                dialog.showModal();
            });
        });

        document.querySelectorAll('[data-calendar-previous]').forEach((button) => {
            button.addEventListener('click', () => {
                displayedMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() - 1, 1);
                selectedDate = null;
                clearSelectedSlot();
                renderCalendar();
                renderTimeSlots();
            });
        });

        document.querySelectorAll('[data-calendar-next]').forEach((button) => {
            button.addEventListener('click', () => {
                displayedMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 1);
                selectedDate = null;
                clearSelectedSlot();
                renderCalendar();
                renderTimeSlots();
            });
        });

        document.querySelectorAll('[data-close-interview-dialog]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        renderCalendar();
        renderTimeSlots();
    })();
</script>
