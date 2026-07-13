/* ============================================================
   CASHIER SETTINGS PAGE JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const settingsLinks = document.querySelectorAll('.ib-settings-link');
    const settingsPanels = document.querySelectorAll('.ib-settings-panel');
    const accountForm = document.getElementById('accountForm');
    const passwordForm = document.getElementById('passwordForm');
    const themeSelect = document.getElementById('themeSelect');
    const savePreferences = document.getElementById('savePreferences');
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const toastContainer = document.getElementById('toastContainer');
    const notificationPanel = document.getElementById('notificationPanel');

    // ============================================================
    // Initialize
    // ============================================================

    initializeEventListeners();
    loadSavedPreferences();

    // ============================================================
    // Event Listeners
    // ============================================================

    function initializeEventListeners() {
        // Tab navigation
        settingsLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const tabName = link.getAttribute('data-tab');
                switchTab(tabName);
            });
        });

        // Form submissions
        accountForm?.addEventListener('submit', handleAccountSubmit);
        passwordForm?.addEventListener('submit', handlePasswordSubmit);
        savePreferences?.addEventListener('click', savePreferencesHandler);

        // Theme selector
        themeSelect?.addEventListener('change', handleThemeChange);

        // Top bar buttons
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        themeBtn?.addEventListener('click', toggleTheme);
    }

    // ============================================================
    // Switch Tab
    // ============================================================

    function switchTab(tabName) {
        // Hide all panels
        settingsPanels.forEach(panel => {
            panel.classList.remove('active');
        });

        // Deactivate all links
        settingsLinks.forEach(link => {
            link.classList.remove('active');
        });

        // Show selected panel
        const selectedPanel = document.getElementById(tabName);
        if (selectedPanel) {
            selectedPanel.classList.add('active');
        }

        // Activate selected link
        const selectedLink = document.querySelector(`[data-tab="${tabName}"]`);
        if (selectedLink) {
            selectedLink.classList.add('active');
        }

        // Scroll to top
        window.scrollTo(0, 0);
    }

    // ============================================================
    // Handle Account Form Submit
    // ============================================================

    function handleAccountSubmit(e) {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const fullName = document.getElementById('fullName').value;

        if (!email || !fullName) {
            showToast('Please fill in all fields', 'warning');
            return;
        }

        // In a real application, this would send data to the server
        console.log('Updating account:', { email, fullName });

        showToast('Account information updated successfully', 'success');
        accountForm.reset();
    }

    // ============================================================
    // Handle Password Form Submit
    // ============================================================

    function handlePasswordSubmit(e) {
        e.preventDefault();

        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (!currentPassword || !newPassword || !confirmPassword) {
            showToast('Please fill in all password fields', 'warning');
            return;
        }

        if (newPassword.length < 8) {
            showToast('New password must be at least 8 characters long', 'warning');
            return;
        }

        if (newPassword !== confirmPassword) {
            showToast('Passwords do not match', 'warning');
            return;
        }

        // In a real application, this would send data to the server
        console.log('Updating password');

        showToast('Password updated successfully', 'success');
        passwordForm.reset();
    }

    // ============================================================
    // Save Preferences
    // ============================================================

    function savePreferencesHandler() {
        const theme = themeSelect.value;
        const emailNotifications = document.getElementById('emailNotifications').checked;
        const itemsPerPage = document.getElementById('itemsPerPage').checked;

        // Save preferences to localStorage
        if (theme === 'auto') {
            localStorage.removeItem('inbill-theme');
        } else {
            localStorage.setItem('inbill-theme', theme);
        }
        localStorage.setItem('emailNotifications', emailNotifications);
        localStorage.setItem('itemsPerPage', itemsPerPage);

        // Apply theme if selected
        if (theme === 'auto') {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
        } else {
            document.documentElement.setAttribute('data-theme', theme);
        }

        showToast('Preferences saved successfully', 'success');
    }

    // ============================================================
    // Handle Theme Change
    // ============================================================

    function handleThemeChange(e) {
        const theme = e.target.value;
        
        if (theme === 'auto') {
            localStorage.removeItem('inbill-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
        } else {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('inbill-theme', theme);
        }
    }

    // ============================================================
    // Load Saved Preferences
    // ============================================================

    function loadSavedPreferences() {
        const savedTheme = localStorage.getItem('inbill-theme') || 'auto';
        const emailNotifications = localStorage.getItem('emailNotifications') !== 'false';
        const itemsPerPage = localStorage.getItem('itemsPerPage') !== 'false';

        if (themeSelect) {
            themeSelect.value = savedTheme;
        }

        const emailNotificationsCheck = document.getElementById('emailNotifications');
        const itemsPerPageCheck = document.getElementById('itemsPerPage');

        if (emailNotificationsCheck) {
            emailNotificationsCheck.checked = emailNotifications;
        }

        if (itemsPerPageCheck) {
            itemsPerPageCheck.checked = itemsPerPage;
        }

        // Apply saved theme
        if (savedTheme !== 'auto') {
            document.documentElement.setAttribute('data-theme', savedTheme);
            if (savedTheme === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
        }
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
        
        if (themeSelect) {
            themeSelect.value = newTheme;
        }
    }

    // ============================================================
    // Toggle Notification Panel
    // ============================================================

    function toggleNotificationPanel() {
        notificationPanel.style.display = 
            notificationPanel.style.display === 'block' ? 'none' : 'block';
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

    // Load saved theme on page load
    const savedTheme = localStorage.getItem('inbill-theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        if (savedTheme === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
    }
});
