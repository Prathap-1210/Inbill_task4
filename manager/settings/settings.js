/* ========================================================
   SETTINGS PAGE JAVASCRIPT
======================================================== */

// State Management
const settingsState = {
    currentSection: 'account',
    theme: localStorage.getItem('inbill-theme') || 'light',
    accountSettings: {
        fullName: '',
        email: '',
        phone: '',
        designation: ''
    },
    billingSettings: {
        companyName: '',
        registrationNumber: '',
        taxId: '',
        businessType: '',
        street: '',
        city: '',
        state: '',
        postalCode: '',
        country: '',
        billingEmail: '',
        billingPhone: ''
    },
    systemSettings: {
        openingTime: '09:00',
        closingTime: '18:00',
        currency: 'INR',
        language: 'en',
        dateFormat: 'DD/MM/YYYY',
        timeZone: 'IST',
        taxRate: 18,
        discountAllowed: 'yes',
        lowStockThreshold: 10,
        autoReorder: 'no'
    },
    notificationSettings: {
        emailDailyReports: true,
        emailLowStock: true,
        emailTransactions: false,
        emailAttendance: true,
        desktopAlerts: true,
        soundAlerts: false,
        quietHoursStart: '22:00',
        quietHoursEnd: '08:00'
    }
};

// Initialize Settings Page
function init() {
    applyTheme();
    bindEvents();
    loadSettings();
}

// Bind Events
function bindEvents() {
    // Navigation buttons
    document.querySelectorAll('.ib-settings-nav-btn').forEach(btn => {
        btn.addEventListener('click', () => switchSection(btn.dataset.section));
    });

    // Account settings
    document.getElementById('changePasswordBtn')?.addEventListener('click', handleChangePassword);

    // Billing settings
    document.getElementById('saveBillingBtn')?.addEventListener('click', saveBillingSettings);

    // System settings
    document.getElementById('saveSystemBtn')?.addEventListener('click', saveSystemSettings);

    // Notification settings
    document.getElementById('saveNotificationsBtn')?.addEventListener('click', saveNotificationSettings);

    // Security settings
    document.getElementById('enable2faBtn')?.addEventListener('click', handleEnable2FA);
    document.getElementById('logoutAllBtn')?.addEventListener('click', handleLogoutAll);

    // Theme toggle
    document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
}

// Switch Settings Section
function switchSection(sectionName) {
    // Update navigation active state
    document.querySelectorAll('.ib-settings-nav-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.section === sectionName);
    });

    // Update content section visibility
    document.querySelectorAll('.ib-settings-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(`${sectionName}-section`)?.classList.add('active');

    settingsState.currentSection = sectionName;
}

// Load Settings from API/LocalStorage
async function loadSettings() {
    try {
        // Load account settings
        const accountData = {
            fullName: 'John Manager',
            email: 'manager@company.com',
            phone: '+91 9876543210',
            designation: 'Store Manager'
        };
        populateAccountSettings(accountData);

        // Load billing settings
        const billingData = {
            companyName: 'InBill Store',
            registrationNumber: 'REG123456',
            taxId: '18AACCT1234K1Z0',
            businessType: 'retail',
            street: '123 Business Street',
            city: 'New Delhi',
            state: 'Delhi',
            postalCode: '110001',
            country: 'India',
            billingEmail: 'billing@company.com',
            billingPhone: '+91 9876543210'
        };
        populateBillingSettings(billingData);

        // Load system settings from state
        populateSystemSettings(settingsState.systemSettings);

        // Load notification settings
        populateNotificationSettings(settingsState.notificationSettings);

        showToastMessage('Settings loaded successfully', 'info');
    } catch (error) {
        console.error('Error loading settings:', error);
        showToastMessage('Failed to load settings', 'error');
    }
}

// Populate Account Settings
function populateAccountSettings(data) {
    document.getElementById('fullName').value = data.fullName || '';
    document.getElementById('email').value = data.email || '';
    document.getElementById('phone').value = data.phone || '';
    document.getElementById('designation').value = data.designation || '';
    settingsState.accountSettings = { ...data };
}

// Handle Change Password
async function handleChangePassword() {
    const currentPassword = document.getElementById('currentPassword').value.trim();
    const newPassword = document.getElementById('newPassword').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();

    // Validation
    if (!currentPassword || !newPassword || !confirmPassword) {
        showToastMessage('Please fill in all password fields', 'warning');
        return;
    }

    if (newPassword.length < 8) {
        showToastMessage('New password must be at least 8 characters long', 'warning');
        return;
    }

    if (newPassword !== confirmPassword) {
        showToastMessage('Passwords do not match', 'error');
        return;
    }

    if (currentPassword === newPassword) {
        showToastMessage('New password must be different from current password', 'warning');
        return;
    }

    try {
        // In real implementation, send to backend
        // const response = await fetch('../../backend/auth/change_password.php', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ currentPassword, newPassword })
        // });
        // const result = await response.json();

        // Simulate success
        document.getElementById('currentPassword').value = '';
        document.getElementById('newPassword').value = '';
        document.getElementById('confirmPassword').value = '';

        showToastMessage('Password changed successfully', 'success');
    } catch (error) {
        console.error('Error changing password:', error);
        showToastMessage('Failed to change password', 'error');
    }
}

// Populate Billing Settings
function populateBillingSettings(data) {
    Object.keys(data).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            element.value = data[key] || '';
        }
    });
    settingsState.billingSettings = { ...data };
}

// Save Billing Settings
async function saveBillingSettings() {
    const billingData = {
        companyName: document.getElementById('companyName').value,
        registrationNumber: document.getElementById('registrationNumber').value,
        taxId: document.getElementById('taxId').value,
        businessType: document.getElementById('businessType').value,
        street: document.getElementById('street').value,
        city: document.getElementById('city').value,
        state: document.getElementById('state').value,
        postalCode: document.getElementById('postalCode').value,
        country: document.getElementById('country').value,
        billingEmail: document.getElementById('billingEmail').value,
        billingPhone: document.getElementById('billingPhone').value
    };

    // Validation
    if (!billingData.companyName || !billingData.street || !billingData.city) {
        showToastMessage('Please fill in all required fields', 'warning');
        return;
    }

    try {
        // In real implementation, send to backend
        // const response = await fetch('../../backend/manager/settings.php', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ section: 'billing', data: billingData })
        // });
        // const result = await response.json();

        settingsState.billingSettings = { ...billingData };
        showToastMessage('Billing settings saved successfully', 'success');
    } catch (error) {
        console.error('Error saving billing settings:', error);
        showToastMessage('Failed to save billing settings', 'error');
    }
}

// Populate System Settings
function populateSystemSettings(data) {
    document.getElementById('openingTime').value = data.openingTime || '09:00';
    document.getElementById('closingTime').value = data.closingTime || '18:00';
    document.getElementById('currency').value = data.currency || 'INR';
    document.getElementById('language').value = data.language || 'en';
    document.getElementById('dateFormat').value = data.dateFormat || 'DD/MM/YYYY';
    document.getElementById('timeZone').value = data.timeZone || 'IST';
    document.getElementById('taxRate').value = data.taxRate || 18;
    document.getElementById('discountAllowed').value = data.discountAllowed || 'yes';
    document.getElementById('lowStockThreshold').value = data.lowStockThreshold || 10;
    document.getElementById('autoReorder').value = data.autoReorder || 'no';
}

// Save System Settings
async function saveSystemSettings() {
    const systemData = {
        openingTime: document.getElementById('openingTime').value,
        closingTime: document.getElementById('closingTime').value,
        currency: document.getElementById('currency').value,
        language: document.getElementById('language').value,
        dateFormat: document.getElementById('dateFormat').value,
        timeZone: document.getElementById('timeZone').value,
        taxRate: parseFloat(document.getElementById('taxRate').value),
        discountAllowed: document.getElementById('discountAllowed').value,
        lowStockThreshold: parseInt(document.getElementById('lowStockThreshold').value),
        autoReorder: document.getElementById('autoReorder').value
    };

    // Validation
    if (systemData.taxRate < 0 || systemData.taxRate > 100) {
        showToastMessage('Tax rate must be between 0 and 100', 'warning');
        return;
    }

    if (systemData.lowStockThreshold < 0) {
        showToastMessage('Low stock threshold cannot be negative', 'warning');
        return;
    }

    try {
        // In real implementation, send to backend
        // const response = await fetch('../../backend/manager/settings.php', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ section: 'system', data: systemData })
        // });
        // const result = await response.json();

        settingsState.systemSettings = { ...systemData };
        showToastMessage('System settings saved successfully', 'success');
    } catch (error) {
        console.error('Error saving system settings:', error);
        showToastMessage('Failed to save system settings', 'error');
    }
}

// Populate Notification Settings
function populateNotificationSettings(data) {
    Object.keys(data).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            if (element.type === 'checkbox') {
                element.checked = data[key];
            } else {
                element.value = data[key] || '';
            }
        }
    });
}

// Save Notification Settings
async function saveNotificationSettings() {
    const notificationData = {
        emailDailyReports: document.getElementById('emailDailyReports').checked,
        emailLowStock: document.getElementById('emailLowStock').checked,
        emailTransactions: document.getElementById('emailTransactions').checked,
        emailAttendance: document.getElementById('emailAttendance').checked,
        desktopAlerts: document.getElementById('desktopAlerts').checked,
        soundAlerts: document.getElementById('soundAlerts').checked,
        quietHoursStart: document.getElementById('quietHoursStart').value,
        quietHoursEnd: document.getElementById('quietHoursEnd').value
    };

    try {
        // In real implementation, send to backend
        // const response = await fetch('../../backend/manager/settings.php', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ section: 'notifications', data: notificationData })
        // });
        // const result = await response.json();

        settingsState.notificationSettings = { ...notificationData };
        showToastMessage('Notification settings saved successfully', 'success');
    } catch (error) {
        console.error('Error saving notification settings:', error);
        showToastMessage('Failed to save notification settings', 'error');
    }
}

// Handle Enable 2FA
function handleEnable2FA() {
    showToastMessage('Two-Factor Authentication setup will be implemented soon', 'info');
    // In real implementation, show 2FA setup modal
}

// Handle Logout All Devices
function handleLogoutAll() {
    if (confirm('Are you sure you want to logout from all other devices? You will remain logged in on this device.')) {
        showToastMessage('Successfully logged out from all other devices', 'success');
    }
}

// Theme Toggle
function toggleTheme() {
    const currentTheme = localStorage.getItem('inbill-theme') || 'light';
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';

    document.body.classList.remove(currentTheme + '-mode');
    document.body.classList.add(newTheme + '-mode');

    localStorage.setItem('inbill-theme', newTheme);
    settingsState.theme = newTheme;

    updateThemeToggleIcon(newTheme);
}

// Apply Theme on Load
function applyTheme() {
    const theme = localStorage.getItem('inbill-theme') || 'light';
    if (theme === 'dark') {
        document.body.classList.add('dark-mode');
    }
    updateThemeToggleIcon(theme);
}

// Update Theme Toggle Icon
function updateThemeToggleIcon(theme) {
    const toggle = document.getElementById('themeToggle');
    if (toggle) {
        const icon = toggle.querySelector('.material-icons');
        icon.textContent = theme === 'light' ? 'dark_mode' : 'light_mode';
    }
}

// Show Toast Message
function showToastMessage(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `ib-toast ${type}`;

    const icon = document.createElement('span');
    icon.className = 'material-icons';
    icon.textContent = getToastIcon(type);

    const messageSpan = document.createElement('span');
    messageSpan.textContent = message;

    toast.appendChild(icon);
    toast.appendChild(messageSpan);

    container.appendChild(toast);

    // Auto remove after 4 seconds
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-in forwards';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// Get Toast Icon
function getToastIcon(type) {
    const icons = {
        success: 'check_circle',
        error: 'error',
        warning: 'warning',
        info: 'info'
    };
    return icons[type] || 'info';
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', init);
