<header class="m-4 mb-0 sm:m-6 sm:mb-0 bg-white rounded-2xl p-4 sm:px-6 shadow-sm border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="flex items-center space-x-3 w-full md:w-auto">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Staff Admin</h1>
        <span class="text-slate-300">/</span>
        <span class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">{{ $pageTitle }}</span>
        <span class="ml-2 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full hidden sm:inline-block">
            {{ auth()->user()->barangay?->name ?? 'Barangay assignment required' }}
        </span>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
        @if (request()->routeIs('admin.dashboard'))
            <a href="{{ route('admin.reports.index') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-700 px-3 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-indigo-800 sm:px-4"
                aria-label="Open reports">
                <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                <span>Open reports</span>
            </a>
        @endif
        <div data-admin-notifications-root
            data-feed-url="{{ route('admin.notifications.index') }}"
            data-read-all-url="{{ route('admin.notifications.read-all') }}"
            data-view-all-url="{{ route('admin.audit.index', ['module' => 'budget']) }}">
            <button type="button" data-admin-notifications-trigger
                class="relative rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                aria-label="Open notifications" aria-expanded="false">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span data-admin-notification-count class="absolute -right-1 -top-1 hidden min-w-5 rounded-full bg-rose-600 px-1 text-center text-[10px] font-bold leading-5 text-white"></span>
            </button>
        </div>
        <div class="flex items-center space-x-3 pl-3 border-l border-slate-200">
            <div class="text-right hidden sm:block">
                <div class="text-xs font-bold text-slate-900">{{ auth()->user()->name }}</div>
                <div class="text-[10px] text-slate-500">{{ auth()->user()->email }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-700 text-white font-bold text-xs flex items-center justify-center shadow-sm" aria-hidden="true">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
        </div>
    </div>
</header>
