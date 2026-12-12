<div class="md:hidden flex items-center justify-between bg-brand-sidebar text-white px-5 py-4 border-b border-gray-800 z-30 sticky top-0">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-white no-underline">
        <span class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-sm shadow" aria-hidden="true">
            <i class="fa-solid fa-graduation-cap"></i>
        </span>
        <span class="font-bold text-lg tracking-tight">BrgyAid</span>
    </a>
    <button type="button" data-admin-menu-toggle aria-controls="admin-sidebar" aria-expanded="false"
        class="text-gray-300 hover:text-white focus:outline-none text-xl p-1" aria-label="Open navigation menu">
        <i class="fa-solid fa-bars"></i>
    </button>
</div>

<aside id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-brand-sidebar text-gray-300 flex flex-col justify-between p-5 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 md:h-screen transition-transform duration-300 ease-in-out shadow-xl md:shadow-none shrink-0 overflow-y-auto">
    <div class="space-y-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-2 pt-1 text-white no-underline">
            <span class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-lg shadow-md" aria-hidden="true">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span class="font-bold text-xl tracking-wide">BrgyAid</span>
        </a>

        <div class="bg-slate-800/80 border border-slate-700/60 rounded-2xl p-3 text-center space-y-1">
            <span class="text-[10px] font-bold tracking-wider text-slate-400 uppercase block">Staff Jurisdiction</span>
            <span class="text-xs font-extrabold tracking-wider text-amber-400 block">{{ auth()->user()->barangay?->name ?? 'Barangay assignment required' }}</span>
            @if (auth()->user()->barangay?->address)
                <span class="text-[10px] text-slate-400 block">{{ auth()->user()->barangay->address }}</span>
            @endif
            @if (auth()->user()->barangay?->contact_email || auth()->user()->barangay?->contact_number)
                <span class="text-[10px] text-slate-400 block">
                    {{ auth()->user()->barangay?->contact_email }}
                    @if (auth()->user()->barangay?->contact_email && auth()->user()->barangay?->contact_number) · @endif
                    {{ auth()->user()->barangay?->contact_number }}
                </span>
            @endif
        </div>

        <nav class="space-y-1.5 pt-2" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'dashboard',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'dashboard',
            ])>
                <i class="fa-solid fa-house w-5" aria-hidden="true"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.applications.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'applications',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'applications',
            ])>
                <i class="fa-regular fa-file-lines w-5" aria-hidden="true"></i><span>Applications</span>
            </a>
            <a href="{{ route('admin.scholarships.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'scholarships',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'scholarships',
            ])>
                <i class="fa-solid fa-graduation-cap w-5" aria-hidden="true"></i><span>Scholarships</span>
            </a>
            <a href="{{ route('admin.document-verification.certi') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'verification',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'verification',
            ])>
                <i class="fa-regular fa-folder-open w-5" aria-hidden="true"></i><span>Doc Verification</span>
            </a>
            <a href="{{ route('admin.interviews.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'interviews',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'interviews',
            ])>
                <i class="fa-regular fa-calendar-days w-5" aria-hidden="true"></i><span>Interviews</span>
            </a>
            <a href="{{ route('admin.budget.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'budget',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'budget',
            ])>
                <i class="fa-solid fa-wallet w-5" aria-hidden="true"></i><span>Budget</span>
            </a>
            <a href="{{ route('admin.audit.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'audit',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'audit',
            ])>
                <i class="fa-solid fa-shield-halved w-5" aria-hidden="true"></i><span>Audit Logs</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'reports',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'reports',
            ])>
                <i class="fa-solid fa-chart-pie w-5" aria-hidden="true"></i><span>Reports</span>
            </a>
            <a href="{{ route('admin.announcements.index') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'announcements',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'announcements',
            ])>
                <i class="fa-regular fa-bell w-5" aria-hidden="true"></i><span>Announcements</span>
            </a>
            <a href="{{ route('admin.settings.config') }}" @class([
                'flex items-center space-x-3.5 px-4 py-3 rounded-xl font-medium text-sm transition-all',
                'text-white bg-brand-active border border-slate-700/50 shadow-sm' => $activePage === 'settings',
                'text-slate-400 hover:text-white hover:bg-slate-800/50' => $activePage !== 'settings',
            ])>
                <i class="fa-solid fa-gear w-5" aria-hidden="true"></i><span>Settings</span>
            </a>
        </nav>
    </div>

    <div class="pt-6 border-t border-slate-800/80">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-700/70 hover:border-slate-600 text-xs font-semibold tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all text-center uppercase">
                Logout
            </button>
        </form>
    </div>
</aside>

<div data-admin-sidebar-overlay class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>
