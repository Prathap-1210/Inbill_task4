<?php

session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
    header("Location: ../../authentication/login/login.html");
    exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

$user = [];
$profileError = null;

try {
    $stmt = $conn->prepare('SELECT u.user_id, u.username, u.email, u.last_login, e.full_name, e.phone, e.address, e.role, e.status, e.joining_date, e.salary FROM users u LEFT JOIN employees e ON e.employee_id = u.employee_id WHERE u.user_id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $profileError = $e->getMessage();
    $user = [];
}

$relPath = '../../';
$pageTitle = 'Profile';
$pageSubtitle = 'Manage your account details';
$extraCss = ['cashier/profile/profile.css'];
$extraJs = ['cashier/profile/profile.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

    <div class="ib-card ib-profile-card">
        <div class="ib-card-header">
            <h2>Your Profile</h2>
        </div>
        <div class="ib-profile-grid">
            <div class="ib-profile-summary">
                <div class="ib-profile-avatar">
                    <?= htmlspecialchars(strtoupper(substr(($user['full_name'] ?? $_SESSION['username'] ?? 'C'), 0, 1))) ?>
                </div>
                <div>
                    <h3><?= htmlspecialchars($user['full_name'] ?? ($user['username'] ?? ($_SESSION['username'] ?? 'Cashier'))) ?></h3>
                    <p><?= htmlspecialchars($user['email'] ?? '') ?></p>
                    <span class="ib-profile-badge"><?= htmlspecialchars($user['role'] ?? ($_SESSION['role'] ?? 'Cashier')) ?></span>
                </div>
            </div>
            <div class="ib-profile-details">
                <div class="ib-profile-item"><span>Username</span><strong><?= htmlspecialchars($user['username'] ?? ($_SESSION['username'] ?? 'Cashier')) ?></strong></div>
                <div class="ib-profile-item"><span>Phone</span><strong><?= htmlspecialchars($user['phone'] ?? 'Not added') ?></strong></div>
                <div class="ib-profile-item"><span>Address</span><strong><?= htmlspecialchars($user['address'] ?? 'Not added') ?></strong></div>
                <div class="ib-profile-item"><span>Joined</span><strong><?= htmlspecialchars($user['joining_date'] ?? '—') ?></strong></div>
                <div class="ib-profile-item"><span>Last Login</span><strong><?= htmlspecialchars($user['last_login'] ?? '—') ?></strong></div>
            </div>
        </div>
    </div>

    <div class="ib-card ib-profile-card">
        <div class="ib-card-header">
            <h2>Change Password</h2>
        </div>
        <form id="changePasswordForm" class="ib-profile-form">
            <div class="ib-form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="ib-form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="ib-form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="ib-primary-btn">Update Password</button>
            <p id="passwordStatus" class="ib-form-status"></p>
        </form>
    </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
