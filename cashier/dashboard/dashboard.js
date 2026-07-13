/* ============================================================
   CASHIER DASHBOARD JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const notificationPanel = document.getElementById('notificationPanel');
    const toastContainer = document.getElementById('toastContainer');

    // ============================================================
    // Initialize
    // ============================================================

    initializeEventListeners();
    loadSavedTheme();

    // ============================================================
    // Event Listeners
    // ============================================================

    function initializeEventListeners() {
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        // theme toggling is handled by global theme.js to keep behavior consistent

        // Close notification panel when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.ib-top-actions') && 
                !e.target.closest('.ib-notification-panel')) {
                notificationPanel.style.display = 'none';
            }
        });
    }

    // ============================================================
    // Toggle Notification Panel
    // ============================================================

    function toggleNotificationPanel() {
        const display = notificationPanel.style.display;
        notificationPanel.style.display = display === 'block' ? 'none' : 'block';
    }

    // ============================================================
    // Toggle Theme
    // ============================================================

    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('inbill-theme', newTheme);
        if(newTheme === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
        
        showToast(`Switched to ${newTheme} mode`, 'info');
    }

    // ============================================================
    // Load Saved Theme
    // ============================================================

    function loadSavedTheme() {
        const savedTheme = localStorage.getItem('inbill-theme');
        if (savedTheme) {
            document.documentElement.setAttribute('data-theme', savedTheme);
            if(savedTheme === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
        }
    }

    // ============================================================
    // Toast Notifications
    // ============================================================

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 10);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ============================================================
    // Page Refresh on Interval
    // ============================================================

    // Optionally refresh dashboard data every 30 seconds
    setInterval(() => {
        // You can add auto-refresh logic here
        // location.reload();
    }, 30000);
});