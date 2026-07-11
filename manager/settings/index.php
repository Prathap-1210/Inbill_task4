<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - InBill</title>
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link rel="stylesheet" href="../../assets/css/variables.css">
    <link rel="stylesheet" href="../dashboard/dashboard.css">
    <link rel="stylesheet" href="settings.css">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="ib-dashboard">
        <!-- Sidebar (from dashboard) -->
        <aside class="ib-sidebar">
            <div class="ib-sidebar-logo">
                <img src="../../assets/logo/logo-white.png" alt="InBill Logo">
            </div>
            <nav class="ib-sidebar-menu">
                <a href="../dashboard/dashboard.php">
                    <span class="material-icons">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="../employees/index.php">
                    <span class="material-icons">people</span>
                    <span>Employees</span>
                </a>
                <a href="../attendance/index.php">
                    <span class="material-icons">event_note</span>
                    <span>Attendance</span>
                </a>
                <a href="../billing/index.php">
                    <span class="material-icons">receipt</span>
                    <span>Billing</span>
                </a>
                <a href="../inventory/index.php">
                    <span class="material-icons">inventory_2</span>
                    <span>Inventory</span>
                </a>
                <a href="../categories/index.php">
                    <span class="material-icons">category</span>
                    <span>Categories</span>
                </a>
                <a href="../reports/index.php">
                    <span class="material-icons">analytics</span>
                    <span>Reports</span>
                </a>
                <a href="../settings/index.php" class="active">
                    <span class="material-icons">settings</span>
                    <span>Settings</span>
                </a>
            </nav>
            <div class="ib-sidebar-user">
                <div class="ib-user-avatar">
                    <img src="../../assets/images/employees/default.jpg" alt="User Avatar">
                </div>
                <div class="ib-user-info">
                    <p class="ib-user-name">Manager</p>
                    <p class="ib-user-role">Administrator</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ib-main">
            <!-- Top Bar -->
            <div class="ib-topbar">
                <h1>Settings</h1>
                <div class="ib-topbar-actions">
                    <button class="ib-theme-toggle" id="themeToggle" title="Toggle Dark Mode">
                        <span class="material-icons">light_mode</span>
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="ib-dashboard-content">
                <div class="ib-settings-container">
                    <!-- Settings Navigation -->
                    <div class="ib-settings-nav">
                        <button class="ib-settings-nav-btn active" data-section="account">
                            <span class="material-icons">person</span>
                            <span>Account</span>
                        </button>
                        <button class="ib-settings-nav-btn" data-section="billing">
                            <span class="material-icons">credit_card</span>
                            <span>Billing</span>
                        </button>
                        <button class="ib-settings-nav-btn" data-section="system">
                            <span class="material-icons">settings_applications</span>
                            <span>System</span>
                        </button>
                        <button class="ib-settings-nav-btn" data-section="notifications">
                            <span class="material-icons">notifications</span>
                            <span>Notifications</span>
                        </button>
                        <button class="ib-settings-nav-btn" data-section="security">
                            <span class="material-icons">security</span>
                            <span>Security</span>
                        </button>
                    </div>

                    <!-- Settings Content -->
                    <div class="ib-settings-content">
                        <!-- Account Settings -->
                        <div class="ib-settings-section active" id="account-section">
                            <div class="ib-section-header">
                                <h2>Account Settings</h2>
                                <p>Manage your profile information and email preferences</p>
                            </div>

                            <div class="ib-settings-form">
                                <!-- Profile Information -->
                                <div class="ib-form-section">
                                    <h3>Profile Information</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="fullName">Full Name</label>
                                            <input type="text" id="fullName" placeholder="Enter your full name">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="email">Email Address</label>
                                            <input type="email" id="email" placeholder="Enter your email">
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="phone">Phone Number</label>
                                            <input type="tel" id="phone" placeholder="Enter your phone number">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="designation">Designation</label>
                                            <input type="text" id="designation" placeholder="Enter your designation" disabled>
                                        </div>
                                    </div>
                                </div>

                                <!-- Change Password -->
                                <div class="ib-form-section">
                                    <h3>Change Password</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="currentPassword">Current Password</label>
                                            <input type="password" id="currentPassword" placeholder="Enter current password">
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="newPassword">New Password</label>
                                            <input type="password" id="newPassword" placeholder="Enter new password">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="confirmPassword">Confirm Password</label>
                                            <input type="password" id="confirmPassword" placeholder="Confirm new password">
                                        </div>
                                    </div>
                                    <button class="ib-btn ib-btn-secondary" id="changePasswordBtn">Update Password</button>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Settings -->
                        <div class="ib-settings-section" id="billing-section">
                            <div class="ib-section-header">
                                <h2>Billing Settings</h2>
                                <p>Configure your billing and company information</p>
                            </div>

                            <div class="ib-settings-form">
                                <!-- Company Information -->
                                <div class="ib-form-section">
                                    <h3>Company Information</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="companyName">Company Name</label>
                                            <input type="text" id="companyName" placeholder="Enter company name">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="registrationNumber">Registration Number</label>
                                            <input type="text" id="registrationNumber" placeholder="Enter registration number">
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="taxId">Tax ID (GST/VAT)</label>
                                            <input type="text" id="taxId" placeholder="Enter tax ID">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="businessType">Business Type</label>
                                            <select id="businessType">
                                                <option value="">Select business type</option>
                                                <option value="retail">Retail</option>
                                                <option value="wholesale">Wholesale</option>
                                                <option value="services">Services</option>
                                                <option value="manufacturing">Manufacturing</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address Information -->
                                <div class="ib-form-section">
                                    <h3>Address</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="street">Street Address</label>
                                            <input type="text" id="street" placeholder="Enter street address">
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="city">City</label>
                                            <input type="text" id="city" placeholder="Enter city">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="state">State/Province</label>
                                            <input type="text" id="state" placeholder="Enter state">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="postalCode">Postal Code</label>
                                            <input type="text" id="postalCode" placeholder="Enter postal code">
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="country">Country</label>
                                            <input type="text" id="country" placeholder="Enter country">
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div class="ib-form-section">
                                    <h3>Contact Information</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="billingEmail">Billing Email</label>
                                            <input type="email" id="billingEmail" placeholder="Enter billing email">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="billingPhone">Billing Phone</label>
                                            <input type="tel" id="billingPhone" placeholder="Enter billing phone">
                                        </div>
                                    </div>
                                </div>

                                <button class="ib-btn ib-btn-primary" id="saveBillingBtn">Save Billing Settings</button>
                            </div>
                        </div>

                        <!-- System Settings -->
                        <div class="ib-settings-section" id="system-section">
                            <div class="ib-section-header">
                                <h2>System Settings</h2>
                                <p>Configure system preferences and operational settings</p>
                            </div>

                            <div class="ib-settings-form">
                                <!-- Business Hours -->
                                <div class="ib-form-section">
                                    <h3>Business Hours</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="openingTime">Opening Time</label>
                                            <input type="time" id="openingTime">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="closingTime">Closing Time</label>
                                            <input type="time" id="closingTime">
                                        </div>
                                    </div>
                                </div>

                                <!-- Currency & Localization -->
                                <div class="ib-form-section">
                                    <h3>Localization</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="currency">Currency</label>
                                            <select id="currency">
                                                <option value="USD">US Dollar (USD)</option>
                                                <option value="EUR">Euro (EUR)</option>
                                                <option value="GBP">British Pound (GBP)</option>
                                                <option value="INR" selected>Indian Rupee (INR)</option>
                                                <option value="JPY">Japanese Yen (JPY)</option>
                                                <option value="AUD">Australian Dollar (AUD)</option>
                                            </select>
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="language">Language</label>
                                            <select id="language">
                                                <option value="en" selected>English</option>
                                                <option value="es">Spanish</option>
                                                <option value="fr">French</option>
                                                <option value="de">German</option>
                                                <option value="hi">Hindi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="dateFormat">Date Format</label>
                                            <select id="dateFormat">
                                                <option value="DD/MM/YYYY" selected>DD/MM/YYYY</option>
                                                <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                                <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                            </select>
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="timeZone">Time Zone</label>
                                            <select id="timeZone">
                                                <option value="UTC">UTC</option>
                                                <option value="IST" selected>IST (UTC+5:30)</option>
                                                <option value="EST">EST (UTC-5)</option>
                                                <option value="PST">PST (UTC-8)</option>
                                                <option value="GMT">GMT (UTC)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tax Settings -->
                                <div class="ib-form-section">
                                    <h3>Tax Settings</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="taxRate">Default Tax Rate (%)</label>
                                            <input type="number" id="taxRate" placeholder="Enter tax rate" min="0" max="100" step="0.01">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="discountAllowed">Allow Discounts</label>
                                            <select id="discountAllowed">
                                                <option value="yes" selected>Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Inventory Settings -->
                                <div class="ib-form-section">
                                    <h3>Inventory Settings</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="lowStockThreshold">Low Stock Alert Threshold</label>
                                            <input type="number" id="lowStockThreshold" placeholder="Minimum stock level" min="0">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="autoReorder">Auto Reorder Enabled</label>
                                            <select id="autoReorder">
                                                <option value="yes">Yes</option>
                                                <option value="no" selected>No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <button class="ib-btn ib-btn-primary" id="saveSystemBtn">Save System Settings</button>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="ib-settings-section" id="notifications-section">
                            <div class="ib-section-header">
                                <h2>Notification Settings</h2>
                                <p>Control how and when you receive notifications</p>
                            </div>

                            <div class="ib-settings-form">
                                <!-- Email Notifications -->
                                <div class="ib-form-section">
                                    <h3>Email Notifications</h3>
                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>Daily Reports</h4>
                                            <p>Receive daily sales and inventory reports</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="emailDailyReports" checked>
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>

                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>Low Stock Alerts</h4>
                                            <p>Get notified when inventory runs low</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="emailLowStock" checked>
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>

                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>New Transactions</h4>
                                            <p>Notify about new billing transactions</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="emailTransactions">
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>

                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>Employee Attendance</h4>
                                            <p>Get notified about attendance updates</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="emailAttendance" checked>
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <!-- In-App Notifications -->
                                <div class="ib-form-section">
                                    <h3>In-App Notifications</h3>
                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>Desktop Alerts</h4>
                                            <p>Show desktop notifications for important events</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="desktopAlerts" checked>
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>

                                    <div class="ib-notification-item">
                                        <div class="ib-notification-content">
                                            <h4>Sound Alerts</h4>
                                            <p>Play sound for important notifications</p>
                                        </div>
                                        <label class="ib-toggle-switch">
                                            <input type="checkbox" id="soundAlerts">
                                            <span class="ib-slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Notification Schedule -->
                                <div class="ib-form-section">
                                    <h3>Notification Schedule</h3>
                                    <div class="ib-form-row">
                                        <div class="ib-form-group">
                                            <label for="quietHoursStart">Quiet Hours Start</label>
                                            <input type="time" id="quietHoursStart">
                                        </div>
                                        <div class="ib-form-group">
                                            <label for="quietHoursEnd">Quiet Hours End</label>
                                            <input type="time" id="quietHoursEnd">
                                        </div>
                                    </div>
                                </div>

                                <button class="ib-btn ib-btn-primary" id="saveNotificationsBtn">Save Notification Settings</button>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="ib-settings-section" id="security-section">
                            <div class="ib-section-header">
                                <h2>Security Settings</h2>
                                <p>Manage your account security and access permissions</p>
                            </div>

                            <div class="ib-settings-form">
                                <!-- Two-Factor Authentication -->
                                <div class="ib-form-section">
                                    <h3>Two-Factor Authentication</h3>
                                    <div class="ib-security-item">
                                        <div class="ib-security-content">
                                            <h4>Two-Factor Authentication (2FA)</h4>
                                            <p>Add an extra layer of security to your account</p>
                                            <span class="ib-security-status disabled">Not Enabled</span>
                                        </div>
                                        <button class="ib-btn ib-btn-secondary" id="enable2faBtn">Enable 2FA</button>
                                    </div>
                                </div>

                                <!-- Active Sessions -->
                                <div class="ib-form-section">
                                    <h3>Active Sessions</h3>
                                    <div class="ib-session-item">
                                        <div class="ib-session-info">
                                            <div class="ib-session-device">
                                                <span class="material-icons">laptop</span>
                                                <div>
                                                    <h4>Current Session</h4>
                                                    <p>Windows - Chrome Browser</p>
                                                    <p class="ib-session-time">Last active: Just now</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="ib-btn ib-btn-secondary" id="logoutAllBtn">Logout from All Other Devices</button>
                                </div>

                                <!-- Login History -->
                                <div class="ib-form-section">
                                    <h3>Recent Login Activity</h3>
                                    <div class="ib-login-history">
                                        <div class="ib-login-item">
                                            <div class="ib-login-info">
                                                <span class="material-icons">check_circle</span>
                                                <div>
                                                    <p><strong>Successful Login</strong></p>
                                                    <p>Windows - Chrome - 192.168.1.100</p>
                                                    <p class="ib-login-time">Today, 2:30 PM</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ib-login-item">
                                            <div class="ib-login-info">
                                                <span class="material-icons">check_circle</span>
                                                <div>
                                                    <p><strong>Successful Login</strong></p>
                                                    <p>Windows - Firefox - 192.168.1.100</p>
                                                    <p class="ib-login-time">Yesterday, 10:15 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Password & Access -->
                                <div class="ib-form-section">
                                    <h3>Password & Access Control</h3>
                                    <div class="ib-security-item">
                                        <div class="ib-security-content">
                                            <h4>Last Password Change</h4>
                                            <p>Changed 30 days ago</p>
                                        </div>
                                    </div>
                                    <div class="ib-security-item">
                                        <div class="ib-security-content">
                                            <h4>Security Recommendation</h4>
                                            <p>Consider changing your password every 90 days</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="ib-toast-container"></div>

    <script src="settings.js"></script>
</body>
</html>
