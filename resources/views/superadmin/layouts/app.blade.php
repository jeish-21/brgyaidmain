<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin') | BrgyAid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #111523;
            --sidebar-text: #8e9bba;
            --sidebar-active: #1d2640;
            --main-bg: #f4f6fa;
            --surface-bg: #fff;
            --border-color: #e2e8f0;
            --text-dark: #121826;
            --text-muted: #64748b;
            --accent-purple: #6c5ce7;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
            background: var(--main-bg);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .superadmin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            width: 260px;
            min-height: 100vh;
            flex-direction: column;
            padding: 24px 16px;
            background: var(--sidebar-bg);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 24px;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            display: flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #6c5ce7, #4834d4);
            color: #fff;
            font-size: 1.1rem;
        }

        .system-access-card {
            margin-bottom: 24px;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 12px;
            background: rgba(255, 255, 255, .05);
        }

        .system-access-card .label {
            color: #64748b;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .system-access-card .location {
            margin-top: 2px;
            color: #ff8a65;
            font-size: .82rem;
            font-weight: 700;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: var(--sidebar-text);
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: var(--sidebar-active);
            color: #fff;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .theme-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            color: var(--sidebar-text);
            font-size: .85rem;
            font-weight: 600;
        }

        .btn-logout {
            width: 100%;
            margin-top: 12px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 10px;
            background: rgba(255, 255, 255, .05);
            color: #fff;
            font-size: .88rem;
            font-weight: 600;
        }

        .btn-logout:hover {
            border-color: rgba(239, 68, 68, .4);
            background: rgba(239, 68, 68, .2);
            color: #ef4444;
        }

        .superadmin-main {
            display: flex;
            min-height: 100vh;
            margin-left: 260px;
            flex-direction: column;
        }

        .superadmin-navbar {
            display: flex;
            min-height: 70px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 32px;
            border-bottom: 1px solid var(--border-color);
            background: var(--surface-bg);
        }

        .breadcrumb-text {
            color: #1e293b;
            font-size: .95rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .system-search {
            position: relative;
            width: min(320px, 30vw);
        }

        .system-search input {
            width: 100%;
            padding: 8px 16px 8px 38px;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            background: var(--input-bg, #f8fafc);
            color: var(--text-dark);
            font-size: .85rem;
        }

        .system-search i {
            position: absolute;
            top: 50%;
            left: 14px;
            color: #94a3b8;
            font-size: .9rem;
            transform: translateY(-50%);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .avatar-circle {
            display: flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--avatar-bg, #e0e7ff);
            color: var(--avatar-text, #4338ca);
            font-size: .85rem;
            font-weight: 700;
        }

        .superadmin-content {
            flex: 1;
            padding: 28px 32px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin-bottom: 4px;
            color: #0f172a;
            font-size: 1.4rem;
            font-weight: 800;
        }

        .stat-card {
            height: 100%;
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            background: var(--surface-bg);
            box-shadow: var(--surface-shadow, 0 2px 4px rgba(0, 0, 0, .02));
        }

        .stat-card .stat-label {
            color: var(--text-muted);
            font-size: .8rem;
        }

        .stat-card .stat-value {
            margin-top: 8px;
            color: var(--text-dark);
            font-size: 1.6rem;
            font-weight: 800;
        }

        .content-card {
            overflow: hidden;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            background: var(--surface-bg);
        }

        .content-card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        @media (max-width: 800px) {
            .superadmin-sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .superadmin-sidebar > div:first-child {
                width: 100%;
            }

            .superadmin-main {
                margin-left: 0;
            }

            .superadmin-navbar {
                flex-wrap: wrap;
                padding: 12px 18px;
            }

            .system-search {
                width: min(320px, 52vw);
            }

            .superadmin-content {
                padding: 20px 16px;
            }
        }

        @media (max-width: 520px) {
            body {
                display: block;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .superadmin-navbar {
                align-items: flex-start;
            }

            .breadcrumb-text {
                width: 100%;
            }

            .system-search {
                width: 100%;
            }

            .user-profile {
                margin-left: auto;
            }
        }
    </style>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
    <script>
        (function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();
    </script>
    @stack('styles')
</head>
<body>
    <aside class="superadmin-sidebar">
        <div>
            <a href="{{ route('superadmin.dashboard') }}" class="brand-logo">
                <span class="brand-icon"><i class="bi bi-layers-fill"></i></span>
                <span>BrgyAid</span>
            </a>
            <div class="system-access-card">
                <div class="label">System-Wide Access</div>
                <div class="location">ALL BARANGAYS</div>
            </div>
            <ul class="nav-menu">
                <li><a href="{{ route('superadmin.dashboard') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'dashboard' ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.applications.index') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'applications' ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i> Applications</a></li>
                <li><a href="{{ route('superadmin.adminverification.verification') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'verification' ? 'active' : '' }}"><i class="bi bi-person-check"></i> Admin Verification</a></li>
                <li>
                    <a href="{{ route('superadmin.password-reset-requests.index') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'password-resets' ? 'active' : '' }}">
                        <i class="bi bi-key"></i> Password Reset Requests
                        @if (($pendingPasswordResetApprovals ?? 0) > 0)
                            <span class="badge rounded-pill text-bg-danger ms-auto">{{ $pendingPasswordResetApprovals }}</span>
                        @endif
                    </a>
                </li>
                <li><a href="{{ route('superadmin.user.user') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'users' ? 'active' : '' }}"><i class="bi bi-people"></i> User Management</a></li>
                <li><a href="{{ route('superadmin.systemaudit.system') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'audit' ? 'active' : '' }}"><i class="bi bi-shield-check"></i> System Audit Logs</a></li>
                <li><a href="{{ route('superadmin.settings.sys-set') }}" class="nav-link-custom {{ ($activeSidebar ?? '') === 'barangays' ? 'active' : '' }}"><i class="bi bi-building"></i> Barangay Management</a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">
                <span data-theme-label>Dark mode</span>
            </button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>
    <div class="superadmin-main">
        <header class="superadmin-navbar">
            <div class="breadcrumb-text">@yield('breadcrumb', 'Superadmin')</div>
            <form class="system-search" method="GET" action="{{ route('superadmin.search') }}">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search the system..." aria-label="Search the system" required maxlength="100">
            </form>
            <div class="user-profile">
                <div class="text-end">
                    <div class="fw-bold text-dark" style="font-size: .85rem;">{{ auth()->user()->name }}</div>
                    <div class="text-primary fw-semibold" style="font-size: .75rem;">Superadmin</div>
                </div>
                <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>
        <main class="superadmin-content">
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
