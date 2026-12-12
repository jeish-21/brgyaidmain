<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | BrgyAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => ''])
    <div class="student-main-panel">
        @include('student.partials.topbar')
        <main class="mx-auto w-full max-w-5xl flex-1 space-y-5 p-4 sm:p-6 lg:p-8">
            <header class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Notifications</h1>
                    <p class="mt-1 text-sm text-slate-600">Updates about your application and the next steps you may need to take.</p>
                </div>
                @if ($hasUnread)
                    <form method="POST" action="{{ route('student.notifications.read-all') }}">
                        @csrf
                        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700" type="submit">
                            Mark all as read
                        </button>
                    </form>
                @endif
            </header>

            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <section class="space-y-3">
                @forelse ($notifications as $notification)
                    <article class="rounded-xl border {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-indigo-200 bg-indigo-50' }} p-4 shadow-sm">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div>
                                <h2 class="font-bold text-slate-900">{{ data_get($notification->data, 'title', 'Update') }}</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-700">{{ data_get($notification->data, 'message') }}</p>
                                <time class="mt-2 block text-xs text-slate-500" datetime="{{ $notification->created_at->toIso8601String() }}">
                                    {{ $notification->created_at->format('M d, Y g:i A') }}
                                </time>
                            </div>
                            <form method="POST" action="{{ route('student.notifications.read', $notification->id) }}">
                                @csrf
                                <button class="whitespace-nowrap rounded-lg bg-indigo-700 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-800" type="submit">
                                    {{ data_get($notification->data, 'action_label', 'View details') }}
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-600">
                        You’re all caught up. Application, document, interview, and account updates will appear here.
                    </div>
                @endforelse
            </section>

            <div>{{ $notifications->links('pagination::tailwind') }}</div>
        </main>
    </div>
</body>
</html>
