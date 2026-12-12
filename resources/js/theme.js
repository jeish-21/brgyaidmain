const themeStorageKey = 'brgyaid-theme';
const legacyThemeStorageKey = 'brgyaid-superadmin-theme';
const savedTheme = localStorage.getItem(themeStorageKey);
const theme = (savedTheme === null ? localStorage.getItem(legacyThemeStorageKey) : savedTheme) === 'dark'
    ? 'dark'
    : 'light';

if (!document.querySelector('[data-theme-toggle]')) {
    document.body.insertAdjacentHTML(
        'afterbegin',
        '<button type="button" class="global-theme-toggle" data-theme-toggle aria-pressed="false">' +
            '<span data-theme-label>Dark mode</span>' +
        '</button>',
    );
}

function updateThemeControls(activeTheme) {
    const isDark = activeTheme === 'dark';

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const label = button.querySelector('[data-theme-label]');

        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);

        if (label) {
            label.textContent = `${isDark ? 'Light' : 'Dark'} mode`;
        }
    });
}

document.documentElement.dataset.theme = theme;
updateThemeControls(theme);

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';

        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem(themeStorageKey, nextTheme);
        updateThemeControls(nextTheme);
    });
});

const studentSidebar = document.getElementById('student-sidebar');
const studentSidebarOverlay = document.querySelector('[data-student-sidebar-overlay]');

document.querySelectorAll('[data-student-menu-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!studentSidebar || !studentSidebarOverlay) return;

        const isOpen = studentSidebar.classList.toggle('is-open');
        studentSidebarOverlay.classList.toggle('is-visible', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    });
});

studentSidebarOverlay?.addEventListener('click', () => {
    studentSidebar?.classList.remove('is-open');
    studentSidebarOverlay.classList.remove('is-visible');
    document.querySelectorAll('[data-student-menu-toggle]').forEach((button) => {
        button.setAttribute('aria-expanded', 'false');
    });
});

const adminSidebar = document.getElementById('admin-sidebar');
const adminSidebarOverlay = document.querySelector('[data-admin-sidebar-overlay]');

document.querySelectorAll('[data-admin-menu-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!adminSidebar || !adminSidebarOverlay) return;

        const isOpen = adminSidebar.classList.contains('-translate-x-full');
        adminSidebar.classList.toggle('-translate-x-full', !isOpen);
        adminSidebarOverlay.classList.toggle('hidden', !isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    });
});

adminSidebarOverlay?.addEventListener('click', () => {
    adminSidebar?.classList.add('-translate-x-full');
    adminSidebarOverlay.classList.add('hidden');
    document.querySelectorAll('[data-admin-menu-toggle]').forEach((button) => {
        button.setAttribute('aria-expanded', 'false');
    });
});

if (window.location.pathname.startsWith('/admin')) {
    const notificationRoot = document.querySelector('[data-admin-notifications-root]');
    let notificationTrigger = notificationRoot?.querySelector('[data-admin-notifications-trigger]')
        || document.getElementById('notificationBtn');

    if (!notificationTrigger) {
        notificationTrigger = document.createElement('button');
        notificationTrigger.type = 'button';
        notificationTrigger.className = 'global-admin-notifications-toggle';
        notificationTrigger.setAttribute('aria-label', 'Open notifications');
        notificationTrigger.innerHTML = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        document.body.appendChild(notificationTrigger);
    } else {
        notificationTrigger.removeAttribute('onclick');
        notificationTrigger.setAttribute('aria-label', 'Open notifications');
        notificationTrigger.innerHTML = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><span data-admin-notification-count class="absolute -right-1 -top-1 hidden min-w-5 rounded-full bg-rose-600 px-1 text-center text-[10px] font-bold leading-5 text-white"></span>';
    }

    document.getElementById('notificationMenu')?.remove();

    const notificationPanel = document.createElement('section');
    notificationPanel.className = 'global-admin-notifications-panel hidden';
    notificationPanel.setAttribute('aria-label', 'Notifications');
    notificationPanel.innerHTML = '<div class="global-admin-notifications-heading"><strong>Notifications</strong><div><span data-admin-notification-summary></span><button type="button" data-admin-notifications-read-all>Mark all as read</button></div></div><div data-admin-notification-list class="global-admin-notifications-list"><p>Loading notifications…</p></div><a class="global-admin-notifications-footer" data-admin-notifications-view-all>View budget and audit activity</a>';
    document.body.appendChild(notificationPanel);

    const notificationList = notificationPanel.querySelector('[data-admin-notification-list]');
    const notificationSummary = notificationPanel.querySelector('[data-admin-notification-summary]');
    const markReadButton = notificationPanel.querySelector('[data-admin-notifications-read-all]');
    const viewAllLink = notificationPanel.querySelector('[data-admin-notifications-view-all]');
    const countBadges = document.querySelectorAll('[data-admin-notification-count]');
    let notificationsLoaded = false;
    viewAllLink.href = notificationRoot?.dataset.viewAllUrl || '/admin/audit?module=budget';

    function renderNotifications(notifications) {
        notificationList.replaceChildren();

        if (notifications.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.textContent = 'No application, interview, budget, or audit notifications.';
            notificationList.appendChild(emptyMessage);
            return;
        }

        notifications.forEach((notification) => {
            const link = document.createElement('a');
            link.className = `global-admin-notification${notification.read ? ' is-read' : ''}`;
            link.href = notification.url;

            const title = document.createElement('strong');
            title.textContent = notification.title;
            const message = document.createElement('span');
            message.textContent = notification.message;
            const date = document.createElement('time');
            date.dateTime = notification.date;
            date.textContent = new Date(notification.date).toLocaleString();

            link.append(title, message, date);
            notificationList.appendChild(link);
        });
    }

    async function loadNotifications() {
        notificationList.innerHTML = '<p>Loading notifications…</p>';

        try {
            const response = await fetch(notificationRoot?.dataset.feedUrl || '/admin/notifications', {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error(`Notification request failed with status ${response.status}.`);
            }

            const payload = await response.json();
            const count = Number(payload.count) || 0;
            notificationSummary.textContent = `${count} unread`;
            countBadges.forEach((badge) => {
                badge.textContent = count > 9 ? '9+' : String(count);
                badge.classList.toggle('hidden', count === 0);
            });
            renderNotifications(payload.notifications);
            markReadButton.disabled = count === 0;
            markReadButton.textContent = count === 0 ? 'All caught up' : 'Mark all as read';
            notificationsLoaded = true;
        } catch (error) {
            notificationList.innerHTML = '<p>Notifications could not be loaded. Please try again.</p>';
            notificationsLoaded = false;
            console.error(error);
        }
    }

    markReadButton.addEventListener('click', async () => {
        markReadButton.disabled = true;
        try {
            const response = await fetch(notificationRoot?.dataset.readAllUrl || '/admin/notifications/read-all', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error(`Mark-read request failed with status ${response.status}.`);
            }

            notificationsLoaded = false;
            await loadNotifications();
        } catch (error) {
            notificationList.innerHTML = '<p>Notifications could not be marked as read. Please try again.</p>';
            markReadButton.disabled = false;
            console.error(error);
        }
    });

    notificationTrigger.addEventListener('click', async () => {
        const isOpening = notificationPanel.classList.contains('hidden');
        notificationPanel.classList.toggle('hidden', !isOpening);
        notificationTrigger.setAttribute('aria-expanded', String(isOpening));

        if (isOpening && !notificationsLoaded) {
            await loadNotifications();
        }
    });

    document.addEventListener('click', (event) => {
        if (!notificationPanel.contains(event.target) && !notificationTrigger.contains(event.target)) {
            notificationPanel.classList.add('hidden');
            notificationTrigger.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            notificationPanel.classList.add('hidden');
            notificationTrigger.setAttribute('aria-expanded', 'false');
        }
    });
}
