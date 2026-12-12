<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valid ID | My Applications</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'applications'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        @php
            $verificationFinished = in_array($application->status, ['Verified', 'Shortlisted', 'Approved', 'Rejected'], true);
            $isApproved = $application->status === 'Approved';
            $idSubmitted = (bool) $application->valid_id_submitted_at;
        @endphp
        <main class="min-h-screen space-y-5 p-4 sm:p-6 lg:p-8">
            <header class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Applicant <span class="mx-1 text-slate-300">/</span> My Applications</p>
                    <h1 class="mt-1 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Application #{{ $application->id }}</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $application->scholarship?->name ?? $application->scholarship_type }}</p>
                </div>
                <a href="{{ route('student.applications.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Back to my applications</a>
            </header>

            @if (session('success') && ! session('validIdSubmitted'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="application-progress-title">
                <h2 id="application-progress-title" class="mb-5 text-xs font-bold uppercase tracking-wider text-slate-500">Application progress</h2>
                <ol class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-sm font-bold text-white" aria-label="Complete">✓</span>
                        <span class="text-sm font-semibold text-slate-800">Application saved</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                            'bg-emerald-500 text-white' => $idSubmitted,
                            'bg-indigo-700 text-white ring-4 ring-indigo-100' => ! $idSubmitted,
                        ])>{{ $idSubmitted ? '✓' : '2' }}</span>
                        <span @class(['text-sm font-semibold', 'text-emerald-700' => $idSubmitted, 'text-indigo-700' => ! $idSubmitted])>Upload valid ID</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                            'bg-emerald-500 text-white' => $verificationFinished,
                            'bg-indigo-700 text-white ring-4 ring-indigo-100' => ! $verificationFinished && $idSubmitted,
                            'border-2 border-slate-300 bg-slate-50 text-slate-500' => ! $verificationFinished && ! $idSubmitted,
                        ])>{{ $verificationFinished ? '✓' : '3' }}</span>
                        <span @class(['text-sm', 'font-semibold text-indigo-700' => ! $verificationFinished && $idSubmitted, 'text-slate-500' => ! $verificationFinished && ! $idSubmitted, 'font-semibold text-emerald-700' => $verificationFinished])>Verification</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                            'bg-emerald-500 text-white' => $isApproved,
                            'border-2 border-slate-300 bg-slate-50 text-slate-500' => ! $isApproved,
                        ])>{{ $isApproved ? '✓' : '4' }}</span>
                        <span @class(['text-sm', 'font-semibold text-emerald-700' => $isApproved, 'text-slate-500' => ! $isApproved])>Active scholar</span>
                    </li>
                </ol>
                <p class="mt-4 text-xs text-slate-500">Current application status: <span class="font-semibold text-slate-700">{{ $application->status }}</span></p>
            </section>

            <form method="POST" action="{{ route('student.applications.valid-id.update', $application) }}" enctype="multipart/form-data">
                @csrf
                <section class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Requirement upload: Valid ID</h2>
                        <p class="mt-1 max-w-4xl text-sm leading-5 text-slate-600">
                            Upload a clear scan or photo of an official government-issued ID. Your file is stored privately and is available only to you and authorized application reviewers.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 pt-1 lg:grid-cols-12 lg:gap-7">
                        <div class="lg:col-span-7">
                            <label for="valid-id-file" class="relative flex min-h-56 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-indigo-300 bg-slate-50/80 p-6 text-center transition hover:bg-indigo-50/50 sm:min-h-60">
                                <input id="valid-id-file" name="valid_id_file" type="file" accept=".pdf,.png,.jpg,.jpeg,application/pdf,image/png,image/jpeg"
                                    class="absolute inset-0 h-full w-full cursor-pointer opacity-0">
                                <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-xl text-indigo-700" aria-hidden="true">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M5 14v5h14v-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span id="valid-id-file-label" class="text-sm font-bold text-slate-800">
                                    <span class="text-indigo-700">Click to browse files</span> or drag and drop
                                </span>
                                <span class="mt-2 text-xs leading-5 text-slate-500">Supported: PDF, PNG, JPG, JPEG<br>Maximum file size: 10 MB</span>
                            </label>
                            @if ($application->valid_id_path)
                                <p class="mt-2 text-xs font-semibold text-emerald-700">
                                    Current file:
                                    <a class="underline" href="{{ route('student.applications.valid-id.download', $application) }}">{{ basename($application->valid_id_path) }}</a>
                                    <span class="ml-1 font-normal text-slate-500">Choose another file above to replace it.</span>
                                </p>
                            @endif
                            @error('valid_id_file')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                        </div>

                        <div class="space-y-4 lg:col-span-5">
                            <div>
                                <label for="valid-id-type" class="mb-1.5 block text-xs font-bold text-slate-700">ID type</label>
                                <select id="valid-id-type" name="valid_id_type" class="w-full rounded-xl border border-slate-200 bg-white p-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                    <option value="">Select type of identification</option>
                                    @foreach ($idTypes as $value => $label)
                                        <option value="{{ $value }}" @selected(old('valid_id_type', $application->valid_id_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('valid_id_type')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="valid-id-number" class="mb-1.5 block text-xs font-bold text-slate-700">ID number</label>
                                <input id="valid-id-number" name="valid_id_number" type="text" maxlength="100" autocomplete="off"
                                    value="{{ old('valid_id_number', $application->valid_id_number) }}"
                                    placeholder="Enter card or identification number"
                                    class="w-full rounded-xl border border-slate-200 bg-white p-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                @error('valid_id_number')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="valid-id-expiration" class="mb-1.5 block text-xs font-bold text-slate-700">Expiration date <span class="font-normal text-slate-500">(optional)</span></label>
                                <input id="valid-id-expiration" name="valid_id_expiration_date" type="date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('valid_id_expiration_date', $application->valid_id_expiration_date?->format('Y-m-d')) }}"
                                    class="w-full rounded-xl border border-slate-200 bg-white p-3 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                <p class="mt-1 text-xs text-slate-500">Leave blank if your ID does not expire.</p>
                                @error('valid_id_expiration_date')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    @if ($application->valid_id_submitted_at)
                        <p class="rounded-xl border border-indigo-100 bg-indigo-50 p-3 text-sm text-indigo-900">
                            ID submitted for verification on {{ $application->valid_id_submitted_at->format('M d, Y g:i A') }}. Saving this form as a draft will return the ID details to draft status.
                        </p>
                    @elseif ($application->valid_id_saved_at)
                        <p class="rounded-xl border border-amber-100 bg-amber-50 p-3 text-sm text-amber-900">Draft saved {{ $application->valid_id_saved_at->format('M d, Y g:i A') }}. Submit it when all required ID details are complete.</p>
                    @endif
                </section>

                <div class="flex flex-col items-center justify-between gap-4 pt-2 sm:flex-row">
                    <a href="{{ route('student.applications.index') }}" class="text-sm font-semibold text-slate-600 transition hover:text-slate-900">Cancel process</a>
                    <div class="flex w-full flex-col-reverse gap-3 sm:w-auto sm:flex-row">
                        <button type="submit" name="intent" value="draft"
                            class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Save draft
                        </button>
                        <button type="submit" name="intent" value="submit"
                            class="rounded-xl bg-indigo-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-800">
                            Submit for verification
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
    @include('student.applications.valid-id-success-modal', ['application' => $application])
    <script>
        document.getElementById('valid-id-file').addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (file) {
                document.getElementById('valid-id-file-label').textContent = `Selected: ${file.name}`;
            }
        });
    </script>
</body>
</html>
