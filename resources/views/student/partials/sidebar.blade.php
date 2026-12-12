<div class="student-mobile-header">
    <a class="student-brand" href="{{ route('student.dashboard') }}">
        <span class="student-brand-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" fill="currentColor"/>
                <path d="M6.5 11.5v4.2c3.4 2.4 7.6 2.4 11 0v-4.2L12 14.2l-5.5-2.7Z" fill="currentColor"/>
            </svg>
        </span>
        <span>BrgyAid</span>
    </a>
    <button type="button" class="student-menu-button" data-student-menu-toggle aria-controls="student-sidebar" aria-expanded="false" aria-label="Open navigation menu">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </button>
</div>

<aside id="student-sidebar" class="student-sidebar" aria-label="Student navigation">
    <div>
        <a class="student-brand student-sidebar-brand" href="{{ route('student.dashboard') }}">
            <span class="student-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" fill="currentColor"/>
                    <path d="M6.5 11.5v4.2c3.4 2.4 7.6 2.4 11 0v-4.2L12 14.2l-5.5-2.7Z" fill="currentColor"/>
                </svg>
            </span>
            <span>BrgyAid</span>
        </a>

        <div class="student-jurisdiction">
            {{ strtoupper(auth()->user()->barangay?->name ?? 'Barangay not assigned') }}
            @if (auth()->user()->barangay?->address)
                <small class="block normal-case font-normal">{{ auth()->user()->barangay->address }}</small>
            @endif
            @if (auth()->user()->barangay?->contact_email || auth()->user()->barangay?->contact_number)
                <small class="block normal-case font-normal">
                    {{ auth()->user()->barangay?->contact_email }}
                    @if (auth()->user()->barangay?->contact_email && auth()->user()->barangay?->contact_number) · @endif
                    {{ auth()->user()->barangay?->contact_number }}
                </small>
            @endif
        </div>

        <nav class="student-nav" aria-label="Student pages">
            <a href="{{ route('student.dashboard') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'dashboard'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 10.8 12 3l9 7.8v9.7a.5.5 0 0 1-.5.5H14v-6h-4v6H3.5a.5.5 0 0 1-.5-.5v-9.7Z" fill="currentColor"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('student.applications.index') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'applications'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7"/><path d="M14 4v4h4M8.5 12h7M8.5 15.5h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <span>My Applications</span>
            </a>
            <a href="{{ route('student.announcements') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'announcements'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Announcements</span>
            </a>
            <a href="{{ route('student.applications.status') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'status'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Application Status</span>
            </a>
            <a href="{{ route('student.applications.editsched') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'interviews'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4v3M19 4v3M4 8h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 12h3M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <span>Interview Schedule</span>
            </a>
            <a href="{{ route('student.profile') }}" @class(['student-nav-link', 'is-active' => ($activePage ?? '') === 'profile'])>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4Z" stroke="currentColor" stroke-width="1.7"/><path d="m19.4 13.5 1.1.9-1.6 2.8-1.4-.5a7.7 7.7 0 0 1-1.6.9l-.2 1.5h-3.3l-.2-1.5a7.7 7.7 0 0 1-1.6-.9l-1.4.5-1.6-2.8 1.1-.9a7.5 7.5 0 0 1 0-1.8l-1.1-.9 1.6-2.8 1.4.5a7.7 7.7 0 0 1 1.6-.9l.2-1.5h3.3l.2 1.5a7.7 7.7 0 0 1 1.6.9l1.4-.5 1.6 2.8-1.1.9a7.5 7.5 0 0 1 0 1.8Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                <span>Profile Settings</span>
            </a>
        </nav>
    </div>

    <div class="student-sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="student-logout-button">Logout</button>
        </form>
    </div>
</aside>

<div class="student-sidebar-overlay" data-student-sidebar-overlay></div>
