<?php

/* ==========================================================
   INBILL
   CASHIER SETTINGS
========================================================== */

session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
    header("Location: ../../authentication/login/login.html");
    exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

$userId = $_SESSION['user_id'];

?>

<?php
// Settings page - refactor to shared includes
$relPath = '../../';
$pageTitle = 'Settings';
$pageSubtitle = 'Manage your account and preferences';
$extraCss = ['cashier/settings/settings.css'];
$extraJs = ['cashier/settings/settings.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<!-- PAGE CONTENT -->
<div class="ib-content">

    <div class="ib-settings-container">

        <!-- SETTINGS SIDEBAR -->
        <aside class="ib-settings-sidebar glass">
            <nav class="ib-settings-menu">
                <a href="#account" class="ib-settings-link active" data-tab="account">
                    <i class="fa fa-user-circle"></i>
                    <span>Account</span>
                </a>
                <a href="#password" class="ib-settings-link" data-tab="password">
                    <i class="fa fa-lock"></i>
                    <span>Change Password</span>
                </a>
                <a href="#preferences" class="ib-settings-link" data-tab="preferences">
                    <i class="fa fa-cog"></i>
                    <span>Preferences</span>
                </a>
                <a href="#security" class="ib-settings-link" data-tab="security">
                    <i class="fa fa-shield-alt"></i>
                    <span>Security</span>
                </a>
                <a href="#about" class="ib-settings-link" data-tab="about">
                    <i class="fa fa-info-circle"></i>
                    <span>About</span>
                </a>
            </nav>
        </aside>

        <!-- SETTINGS CONTENT -->
        <main class="ib-settings-content">

            <!-- ACCOUNT SETTINGS -->
            <div id="account" class="ib-settings-panel active">
                <div class="ib-card glass">
                    <div class="ib-card-header">
                        <h2>Account Information</h2>
                        <p>Manage your account details</p>
                    </div>
                    <form id="accountForm" class="ib-form">
                        <div class="ib-form-group">
                            <label>Username</label>
                            <input type="text" value="<?= htmlspecialchars($userProfile['username'] ?? '') ?>" readonly>
                        </div>
                        <div class="ib-form-group">
                            <label>Email</label>
                            <input type="email" id="email" value="<?= htmlspecialchars($userProfile['email'] ?? '') ?>" placeholder="Enter email">
                        </div>
                        <div class="ib-form-group">
                            <label>Full Name</label>
                            <input type="text" id="fullName" value="<?= htmlspecialchars($userProfile['full_name'] ?? '') ?>" placeholder="Enter full name">
                        </div>
                        <div class="ib-form-group">
                            <label>Role</label>
                            <input type="text" value="<?= htmlspecialchars($_SESSION['role'] ?? '') ?>" readonly>
                        </div>
                        <button type="submit" class="ib-primary-btn"><i class="fa fa-save"></i> Save Changes</button>
                    </form>
                </div>
            </div>

            <div id="password" class="ib-settings-panel">
                <div class="ib-card glass">
                    <div class="ib-card-header">
                        <h2>Change Password</h2>
                        <p>Update your password regularly to keep your account secure</p>
                    </div>
                    <form id="passwordForm" class="ib-form">
                        <div class="ib-form-group">
                            <label>Current Password</label>
                            <input type="password" id="currentPassword" placeholder="Enter current password" required>
                        </div>
                        <div class="ib-form-group">
                            <label>New Password</label>
                            <input type="password" id="newPassword" placeholder="Enter new password" required>
                        </div>
                        <div class="ib-form-group">
                            <label>Confirm Password</label>
                            <input type="password" id="confirmPassword" placeholder="Confirm new password" required>
                        </div>
                        <button type="submit" class="ib-primary-btn"><i class="fa fa-lock"></i> Update Password</button>
                    </form>
                </div>
            </div>

            <!-- PREFERENCES -->
            <div id="preferences" class="ib-settings-panel">
                <div class="ib-card glass">
                    <div class="ib-card-header">
                        <h2>Preferences</h2>
                        <p>Customize your application experience</p>
                    </div>
                    <div class="ib-form">
                        <div class="ib-form-group">
                            <label>Theme</label>
                            <select id="themeSelect">
                                <option value="light">Light</option>
                                <option value="dark">Dark</option>
                                <option value="auto">Auto (System)</option>
                            </select>
                        </div>
                        <div class="ib-form-group">
                            <label>Language</label>
                            <select>
                                <option value="en">English</option>
                                <option value="hi">Hindi</option>
                            </select>
                        </div>
                        <div class="ib-form-group">
                            <label>
                                <input type="checkbox" id="emailNotifications" checked>
                                <span>Email Notifications</span>
                            </label>
                        </div>
                        <div class="ib-form-group">
                            <label>
                                <input type="checkbox" id="itemsPerPage" checked>
                                <span>Remember items per page</span>
                            </label>
                        </div>
                        <button type="button" class="ib-primary-btn" id="savePreferences"><i class="fa fa-save"></i> Save Preferences</button>
                    </div>
                </div>
            </div>

            <!-- SECURITY -->
            <div id="security" class="ib-settings-panel">
                <div class="ib-card glass">
                    <div class="ib-card-header">
                        <h2>Security</h2>
                        <p>Manage your account security settings</p>
                    </div>
                    <div class="ib-security-info">
                        <div class="ib-security-item">
                            <div class="ib-security-icon"><i class="fa fa-check-circle"></i></div>
                            <div>
                                <h4>Password</h4>
                                <p>Your password was last changed 3 months ago</p>
                            </div>
                        </div>
                        <div class="ib-security-item">
                            <div class="ib-security-icon"><i class="fa fa-check-circle"></i></div>
                            <div>
                                <h4>Account Status</h4>
                                <p>Your account is active and secure</p>
                            </div>
                        </div>
                        <div class="ib-security-item">
                            <div class="ib-security-icon warning"><i class="fa fa-exclamation-circle"></i></div>
                            <div>
                                <h4>Login Sessions</h4>
                                <p>You have 1 active session</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ABOUT -->
            <div id="about" class="ib-settings-panel">
                <div class="ib-card glass">
                    <div class="ib-card-header">
                        <h2>About InBill</h2>
                        <p>Application information and version details</p>
                    </div>
                    <div class="ib-about-content">
                        <div class="ib-about-item">
                            <h4>Application Name</h4>
                            <p>InBill - Intelligent Billing System</p>
                        </div>
                        <div class="ib-about-item">
                            <h4>Version</h4>
                            <p>v1.0.0</p>
                        </div>
                        <div class="ib-about-item">
                            <h4>Built With</h4>
                            <p>PHP, MySQL, JavaScript, HTML5, CSS3</p>
                        </div>
                        <div class="ib-about-item">
                            <h4>Support</h4>
                            <p>For support, contact: support@inbill.local</p>
                        </div>
                    </div>
                </div>
            </div>

        </main>

    </div>

</div>

</main>

</div>

<!-- TOAST NOTIFICATIONS -->
<div id="toastContainer" class="toast-container"></div>

<script src="settings.js"></script>

</body>
</html>
