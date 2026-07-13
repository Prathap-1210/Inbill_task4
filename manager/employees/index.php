<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../authentication/login/login.html');
    exit();
}

require_once '../../backend/config/database.php';

$db = new Database();
$conn = $db->connect();

$totalEmployees = $conn->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$activeEmployees = $conn->query("SELECT COUNT(*) FROM employees WHERE status = 'Active'")->fetchColumn();
$inactiveEmployees = $conn->query("SELECT COUNT(*) FROM employees WHERE status != 'Active'")->fetchColumn();
$joinedThisMonth = $conn->query("SELECT COUNT(*) FROM employees WHERE MONTH(joining_date) = MONTH(CURDATE()) AND YEAR(joining_date) = YEAR(CURDATE())")->fetchColumn();

$employees = $conn->query("SELECT employee_id, full_name, phone, email, address, joining_date, salary, role, status, photo FROM employees ORDER BY employee_id DESC")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InBill | Employee Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6xVqN1a..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../assets/css/variables.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link rel="stylesheet" href="../dashboard/dashboard.css">
    <link rel="stylesheet" href="employees.css">
</head>
<body>
<div class="ib-dashboard">
    <aside class="ib-sidebar">
        <div class="ib-sidebar-header">
            <img src="../../assets/logo/logo.png" alt="InBill Logo" class="ib-sidebar-logo">
        </div>
        <div class="ib-sidebar-scroll">
            <nav class="ib-sidebar-menu">
                <a href="../dashboard/dashboard.php"><span class="material-icons">dashboard</span><span>Dashboard</span></a>
                <a href="../inventory/index.php"><span class="material-icons">inventory_2</span><span>Products</span></a>
                <a href="../categories/index.php"><span class="material-icons">category</span><span>Categories</span></a>
                <a href="../billing/index.php"><span class="material-icons">receipt_long</span><span>Billing</span></a>
                <a href="index.php" class="active"><span class="material-icons">badge</span><span>Employees</span></a>
                <a href="../attendance/index.php"><span class="material-icons">fact_check</span><span>Attendance</span></a>
                <a href="../reports/index.php"><span class="material-icons">bar_chart</span><span>Reports</span></a>
                <a href="../settings/index.php"><span class="material-icons">settings</span><span>Settings</span></a>
            </nav>
        </div>
        <div class="ib-sidebar-user">
            <img src="../../assets/images/avatar-placeholder.png" alt="<?= htmlspecialchars($_SESSION['username'] ?? 'Administrator') ?>">
            <div class="ib-user-info">
                <h4><?= htmlspecialchars($_SESSION['username'] ?? 'Administrator') ?></h4>
                <p><?= htmlspecialchars($_SESSION['role'] ?? 'Admin') ?></p>
                <span class="ib-online-status"><span class="ib-status-dot"></span> Online</span>
            </div>
        </div>
    </aside>

    <main class="ib-main">
        <header class="ib-topbar sticky-top">
            <div class="ib-top-left">
                <div>
                    <h1>Employee Management</h1>
                    <p class="ib-subtitle">Manage employee records, roles, attendance, and account status</p>
                </div>
            </div>
            <div class="ib-top-actions">
                <button id="refreshEmployees" class="ib-secondary-btn"><i class="fa fa-sync-alt"></i></button>
                <button id="exportEmployees" class="ib-secondary-btn"><i class="fa fa-file-export"></i></button>
                <button id="openAddEmployeeModal" class="ib-primary-btn"><i class="fa fa-user-plus"></i> Add Employee</button>

                <span id="notificationBtn" class="material-icons ib-notification-btn" title="Notifications">notifications</span>
                <span id="themeBtn" class="material-icons ib-theme-btn" title="Toggle theme">dark_mode</span>

                <div class="ib-top-user" style="display:flex;align-items:center;gap:10px;margin-left:12px">
                    <img src="../../assets/images/avatar-placeholder.png" alt="<?= htmlspecialchars($_SESSION['username'] ?? 'Administrator') ?>" style="width:40px;height:40px;border-radius:50%">
                    <div style="text-align:left">
                        <h4 style="margin:0;font-size:14px"><?= htmlspecialchars($_SESSION['username'] ?? 'Administrator') ?></h4>
                        <p style="margin:0;font-size:12px;color:var(--ib-muted)"><?= htmlspecialchars($_SESSION['role'] ?? 'Admin') ?></p>
                    </div>
                </div>
            </div>
        </header>

        <div id="employeeNotificationPanel" class="ib-notification-panel" aria-live="polite">
            <div class="ib-notification-panel-header">
                <h3>Notifications</h3>
            </div>
            <div class="ib-notification-panel-body">
                <p class="ib-empty-notification">No new notifications available.</p>
            </div>
        </div>

        <div class="ib-content">

            <!-- Statistics Cards -->
            <div class="ib-stats-grid ib-stats-glass">
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon blue"><i class="fa fa-users"></i></div>
                    <div>
                        <h3><?= (int)$totalEmployees ?></h3>
                        <p>Total Employees</p>
                        <small class="ib-trend">+3% since last month</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
                    <div>
                        <h3><?= (int)$activeEmployees ?></h3>
                        <p>Active Employees</p>
                        <small class="ib-trend">Stable</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon amber"><i class="fa fa-pause-circle"></i></div>
                    <div>
                        <h3><?= (int)$inactiveEmployees ?></h3>
                        <p>On Leave</p>
                        <small class="ib-trend">-1%</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon purple"><i class="fa fa-user-plus"></i></div>
                    <div>
                        <h3><?= (int)$joinedThisMonth ?></h3>
                        <p>New Employees</p>
                        <small class="ib-trend">+1 this month</small>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="ib-filter-bar glass">
                <div class="filter-row">
                    <label class="ib-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="employeeSearch" placeholder="Search employee by name, email or phone">
                    </label>
                    <select id="roleFilter">
                        <option value="">All Roles</option>
                    </select>
                    <select id="departmentFilter">
                        <option value="">All Departments</option>
                    </select>
                    <select id="statusFilter">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="On Leave">On Leave</option>
                    </select>
                    <button id="resetFilters" class="ib-secondary-btn">Reset Filters</button>
                </div>
            </div>

            <!-- Employee Table Card -->
            <div class="ib-card ib-table-card glass">
                <div class="ib-card-header">
                    <div>
                        <h2>Employee Directory</h2>
                        <p>Search staff records and update details quickly.</p>
                    </div>
                </div>

                <div class="ib-table-responsive">
                    <table class="ib-data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Role</th>
                                <th>Joining Date</th>
                                <th>Salary</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="employeesTableBody">
                            <?php if (empty($employees)): ?>
                                <tr>
                                    <td colspan="11">
                                        <div class="ib-empty-state">
                                            <i class="fa fa-users fa-3x"></i>
                                            <h3>No employees yet</h3>
                                            <p>Add the first employee to start managing staff records.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($employees as $employee): ?>
                                    <tr>
                                        <td><?= (int)$employee['employee_id'] ?></td>
                                        <td>
                                            <div class="ib-employee-cell">
                                                <div class="ib-avatar"><?= htmlspecialchars(substr($employee['full_name'] ?? 'E', 0, 1)) ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($employee['full_name'] ?? 'Employee') ?></strong>
                                            <div class="muted">#<?= (int)$employee['employee_id'] ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($employee['email'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($employee['phone'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($employee['department'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($employee['role'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($employee['joining_date'] ?? '-') ?></td>
                                        <td>₹<?= number_format((float)($employee['salary'] ?? 0), 2) ?></td>
                                        <td><span class="ib-status-badge <?= strtolower(htmlspecialchars($employee['status'] ?? 'Active')) ?>"><?= htmlspecialchars($employee['status'] ?? 'Active') ?></span></td>
                                        <td>
                                            <div class="ib-action-group">
                                                <button type="button" class="ib-icon-btn view-employee" data-id="<?= (int)$employee['employee_id'] ?>" title="View"><i class="fa fa-eye"></i></button>
                                                <button type="button" class="ib-icon-btn edit-employee" data-id="<?= (int)$employee['employee_id'] ?>" title="Edit"><i class="fa fa-edit"></i></button>
                                                <button type="button" class="ib-icon-btn attendance-employee" data-id="<?= (int)$employee['employee_id'] ?>" title="Attendance"><i class="fa fa-calendar-check"></i></button>
                                                <button type="button" class="ib-icon-btn resetpass-employee" data-id="<?= (int)$employee['employee_id'] ?>" title="Reset Password"><i class="fa fa-key"></i></button>
                                                <button type="button" class="ib-icon-btn delete-employee" data-id="<?= (int)$employee['employee_id'] ?>" title="Delete"><i class="fa fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="ib-card-footer pagination-row">
                    <div class="records-count">Showing <strong><?= count($employees) ?></strong> records</div>
                    <div class="pagination-controls">
                        <div class="pagination-left">
                            <button class="page-btn" id="prevPage">Prev</button>
                        </div>
                        <div class="pagination-center" id="pageButtons"></div>
                        <div class="pagination-right">
                            <button class="page-btn" id="nextPage">Next</button>
                            <select id="rowsPerPage" style="margin-left:12px;padding:6px;border-radius:8px;border:1px solid var(--ib-border)">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>
</div>

<!-- Add/Edit Employee Modal -->
<div id="employeeModal" class="ib-modal">
    <div class="ib-modal-content glass-modal">
        <div class="ib-modal-header">
            <h2 id="employeeModalTitle">Add Employee</h2>
            <button type="button" id="closeEmployeeModal" class="ib-modal-close"><i class="fa fa-times"></i></button>
        </div>
        <form id="employeeForm" class="ib-modal-form">
            <input type="hidden" id="employeeId" name="employee_id">
            <div class="ib-form-grid">
                <div class="ib-form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter full name" required>
                </div>
                <div class="ib-form-group">
                    <label for="employee_code">Employee ID</label>
                    <input type="text" id="employee_code" name="employee_code" placeholder="E-0001">
                </div>
                <div class="ib-form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email address">
                </div>
                <div class="ib-form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" placeholder="Phone number">
                </div>
                <div class="ib-form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department">
                </div>
                <div class="ib-form-group">
                    <label for="role">Role</label>
                    <input type="text" id="role" name="role">
                </div>
                <div class="ib-form-group">
                    <label for="salary">Salary</label>
                    <input type="number" id="salary" name="salary" step="0.01" placeholder="0.00">
                </div>
                <div class="ib-form-group">
                    <label for="joining_date">Joining Date</label>
                    <input type="date" id="joining_date" name="joining_date">
                </div>
                <div class="ib-form-group ib-full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter address"></textarea>
                </div>
                <div class="ib-form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username">
                </div>
                <div class="ib-form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
                <div class="ib-form-group">
                    <label for="profile_image">Profile Image</label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/*">
                </div>
                <div class="ib-form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="On Leave">On Leave</option>
                        <option value="Probation">Probation</option>
                    </select>
                </div>
            </div>
            <div class="ib-modal-footer">
                <button type="button" id="cancelEmployeeModal" class="ib-secondary-btn">Cancel</button>
                <button type="submit" class="ib-primary-btn">Save Employee</button>
            </div>
        </form>
    </div>
</div>

<div id="toastContainer" class="ib-toast-container"></div>

<script src="employees.js"></script>
</body>
</html>
