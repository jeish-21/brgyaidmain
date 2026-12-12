<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Announcements | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'announcements'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
<main class="mx-auto max-w-4xl space-y-6 p-5 sm:p-8">
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Official announcements</h1>
            <p class="mt-1 text-sm text-slate-600">Updates and notices from the scholarship office.</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="rounded-lg border bg-white px-4 py-2 text-sm font-semibold">Student dashboard</a>
    </header>
    @forelse ($announcements as $announcement)
        <article class="rounded-xl border bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold">{{ $announcement->title }}</h2>
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold capitalize text-indigo-800">{{ $announcement->category }}</span>
            </div>
            <p class="mt-2 text-xs text-slate-500">Published {{ $announcement->published_at->format('M d, Y') }}</p>
            <div class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $announcement->body }}</div>
        </article>
    @empty
        <div class="rounded-xl border bg-white p-10 text-center text-slate-500">There are no current announcements.</div>
    @endforelse
    <div>{{ $announcements->links() }}</div>
</main>
    </div>
</body>
</html>
