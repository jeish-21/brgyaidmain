<link rel="stylesheet" href="{{ asset('css/student-notifications.css') }}">
<header class="student-topbar">
    <div class="student-topbar-title">Student Portal</div>
    <div class="student-topbar-actions">
        <details class="student-notifications">
            <summary class="student-notification-trigger" aria-label="Notifications, {{ $unreadStudentNotificationCount }} unread">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @if ($unreadStudentNotificationCount > 0)
                    <span class="student-notification-count">{{ $unreadStudentNotificationCount > 99 ? '99+' : $unreadStudentNotificationCount }}</span>
                @endif
            </summary>
            <div class="student-notification-panel">
                <div class="student-notification-heading">
                    <strong>Notifications</strong>
                    @if ($unreadStudentNotificationCount > 0)
                        <form method="POST" action="{{ route('student.notifications.read-all') }}">
                            @csrf
                            <button type="submit">Mark all read</button>
                        </form>
                    @endif
                </div>
                @forelse ($studentNotifications as $notification)
                    <div class="student-notification-entry {{ $notification->read_at ? '' : 'is-unread' }}">
                        <strong>{{ data_get($notification->data, 'title', 'Update') }}</strong>
                        <p>{{ data_get($notification->data, 'message') }}</p>
                        <div class="student-notification-meta">
                            <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                            <form method="POST" action="{{ route('student.notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit">{{ data_get($notification->data, 'action_label', 'View details') }}</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="student-notification-empty">You’re all caught up. Application, document, and interview updates will appear here.</p>
                @endforelse
                <a class="student-notification-all" href="{{ route('student.notifications.index') }}">View all notifications</a>
            </div>
        </details>
        <div class="student-account">
            <span class="student-account-label">Logged in as: <strong>{{ auth()->user()->name }}</strong></span>
            <span class="student-account-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
        </div>
    </div>
</header>
