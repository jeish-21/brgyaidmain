@if (session('interviewBookingSuccess') && $booking)
    <style>
        .interview-booking-success-dialog {
            width: min(calc(100% - 2rem), 28rem);
            max-width: none;
            border: 0;
            padding: 0;
            background: transparent;
        }

        .interview-booking-success-dialog::backdrop {
            background: rgb(15 23 42 / 55%);
            backdrop-filter: blur(4px);
        }
    </style>

    <dialog id="interview-booking-success-dialog" class="interview-booking-success-dialog rounded-2xl shadow-2xl"
        aria-labelledby="interview-booking-success-title">
        <div class="rounded-2xl bg-white p-6 text-center sm:p-8">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600" aria-hidden="true">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none">
                    <path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h2 id="interview-booking-success-title" class="mt-4 text-xl font-bold text-slate-900">
                @if (session('interviewBookingAction') === 'rescheduled')
                    Interview Rescheduled!
                @elseif (session('interviewBookingAction') === 'unchanged')
                    Interview Already Scheduled
                @else
                    Interview Scheduled!
                @endif
            </h2>
            <p class="mt-2 text-sm leading-5 text-slate-600">
                @if (session('interviewBookingAction') === 'unchanged')
                    Your existing interview booking is still confirmed.
                @else
                    Your interview booking has been saved successfully.
                @endif
            </p>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-left">
                <p class="text-sm font-bold text-slate-800">Interview details</p>
                <p class="mt-2 text-sm font-semibold text-indigo-800">
                    {{ $booking->interview->starts_at->format('l, F j, Y') }}
                </p>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $booking->interview->starts_at->format('g:i A') }}–{{ $booking->interview->ends_at->format('g:i A') }}
                </p>
                <p class="mt-3 text-sm font-semibold text-slate-800">Location</p>
                <p class="mt-1 text-sm text-slate-600">{{ $booking->interview->venue }}</p>
            </div>

            <p class="mt-4 text-sm leading-5 text-slate-600">
                @if (session('interviewBookingAction') === 'unchanged')
                    Your existing schedule is unchanged. No new notification was created.
                @else
                    An update has been added to your BrgyAid notification bell.
                @endif
            </p>

            <button type="button" data-close-booking-success
                class="mt-5 w-full rounded-lg bg-indigo-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-800">
                Done
            </button>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('interview-booking-success-dialog');
            dialog.showModal();
            dialog.querySelector('[data-close-booking-success]').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
@endif
