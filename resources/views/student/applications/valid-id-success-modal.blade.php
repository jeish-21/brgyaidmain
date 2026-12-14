@if (session('validIdSubmitted') && $application->valid_id_submitted_at)
    <style>
        .valid-id-success-dialog {
            position: fixed;
            inset: 0;
            width: min(calc(100vw - 2rem), 28rem);
            height: fit-content;
            max-height: calc(100dvh - 2rem);
            max-width: none;
            border: 0;
            margin: auto;
            padding: 0;
            overflow: auto;
            background: transparent;
            color: inherit;
        }

        .valid-id-success-dialog::backdrop {
            background: rgb(15 20 34 / 58%);
            backdrop-filter: blur(4px);
        }

        @media (max-width: 639px) {
            .valid-id-success-dialog {
                width: calc(100vw - 1.5rem);
                max-height: calc(100dvh - 1.5rem);
            }
        }
    </style>

    <dialog id="valid-id-success-dialog" class="valid-id-success-dialog rounded-3xl shadow-2xl"
        aria-labelledby="valid-id-success-title" aria-describedby="valid-id-success-description">
        <div class="space-y-5 rounded-3xl bg-white p-7 text-center sm:p-8">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-500 ring-8 ring-emerald-50/60" aria-hidden="true">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none">
                    <path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <div>
                <h2 id="valid-id-success-title" class="text-xl font-extrabold tracking-tight text-slate-900">ID Submitted Successfully</h2>
                <p id="valid-id-success-description" class="mt-2 text-sm leading-5 text-slate-600">
                    Your identification document has been uploaded and submitted for verification.
                </p>
            </div>
            <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-4 text-left">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Submitted</p>
                    <p class="text-sm font-bold text-indigo-700">{{ $application->valid_id_submitted_at->format('M d, Y · g:i A') }}</p>
                </div>
            </div>
            <a href="{{ route('student.applications.status') }}"
                class="block w-full rounded-2xl bg-indigo-700 px-4 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-indigo-800">
                View Application Status
            </a>
            <button type="button" data-close-valid-id-success
                class="text-sm font-semibold text-slate-500 transition hover:text-slate-800">
                Stay on this page
            </button>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('valid-id-success-dialog');
            dialog.showModal();
            dialog.querySelector('[data-close-valid-id-success]').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
@endif
