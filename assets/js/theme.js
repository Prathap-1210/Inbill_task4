/* ============================================================
   GLOBAL THEME AND NOTIFICATION HANDLER
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {
    const THEME_KEY = 'inbill-theme';
    const themeButtons = document.querySelectorAll('#themeBtn, .ib-theme-btn');
    const notificationButtons = document.querySelectorAll('#notificationBtn, .ib-notification-btn');
    const notificationPanel = document.getElementById('notificationPanel');

    function applyTheme(theme) {
        const isDark = theme === 'dark';
        document.documentElement.setAttribute('data-theme', theme);
        document.body.classList.toggle('dark-mode', isDark);

        themeButtons.forEach(btn => {
            if (!btn) return;
            btn.textContent = isDark ? 'light_mode' : 'dark_mode';
            btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            btn.setAttribute('aria-pressed', String(isDark));
        });
    }

    function loadTheme() {
        const savedTheme = localStorage.getItem(THEME_KEY);
        if (savedTheme === 'dark' || savedTheme === 'light') {
            applyTheme(savedTheme);
            return;
        }

        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(prefersDark ? 'dark' : 'light');
    }

    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, nextTheme);
        applyTheme(nextTheme);
    }

    function toggleNotificationPanel(force) {
        if (!notificationPanel) return;
        const shouldShow = typeof force === 'boolean' ? force : notificationPanel.style.display !== 'block';
        notificationPanel.style.display = shouldShow ? 'block' : 'none';
        notificationPanel.setAttribute('aria-hidden', shouldShow ? 'false' : 'true');
        notificationButtons.forEach(btn => {
            if (btn) btn.setAttribute('aria-expanded', String(shouldShow));
        });
    }

    document.addEventListener('click', function(event) {
        const target = event.target;
        if (!target) return;

        if (target.closest('#themeBtn, .ib-theme-btn')) {
            event.stopPropagation();
            toggleTheme();
            return;
        }

        if (target.closest('#notificationBtn, .ib-notification-btn')) {
            event.stopPropagation();
            toggleNotificationPanel();
            return;
        }

        if (notificationPanel && !target.closest('.ib-notification-panel') && !target.closest('#notificationBtn, .ib-notification-btn')) {
            toggleNotificationPanel(false);
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            toggleNotificationPanel(false);
        }
    });

    loadTheme();
    toggleNotificationPanel(false);
});
