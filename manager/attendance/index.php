<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../authentication/login/login.html');
    exit();
}

require_once '../../backend/config/database.php';

$db = new Database();
$conn = $db->connect();

// Get statistics
$totalAttendance = $conn->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
$presentToday = $conn->query("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Present'")->fetchColumn();
$absentToday = $conn->query("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Absent'")->fetchColumn();
$leaveToday = $conn->query("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Leave'")->fetchColumn();

// Get attendance records with employee details
$attendanceRecords = $conn->query("
    SELECT 
        a.attendance_id,
        a.employee_id,
        e.full_name,
        e.role,
        a.attendance_date,
        a.check_in,
        a.check_out,
        a.status,
        a.created_at
    FROM attendance a
    INNER JOIN employees e ON a.employee_id = e.employee_id
    ORDER BY a.attendance_date DESC, a.attendance_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InBill | Attendance Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6xVqN1a..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../assets/css/variables.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link rel="stylesheet" href="../dashboard/dashboard.css">
    <link rel="stylesheet" href="attendance.css">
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
                <a href="../employees/index.php"><span class="material-icons">badge</span><span>Employees</span></a>
                <a href="index.php" class="active"><span class="material-icons">fact_check</span><span>Attendance</span></a>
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
                    <h1>Attendance Management</h1>
                    <p class="ib-subtitle">Track employee attendance records, check-in/out times, and leaves</p>
                </div>
            </div>
            <div class="ib-top-actions">
                <button id="refreshAttendance" class="ib-secondary-btn"><i class="fa fa-sync-alt"></i></button>
                <button id="exportAttendance" class="ib-secondary-btn"><i class="fa fa-file-export"></i></button>
                <button id="openMarkAttendanceModal" class="ib-primary-btn"><i class="fa fa-plus"></i> Mark Attendance</button>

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

        <div id="attendanceNotificationPanel" class="ib-notification-panel" aria-live="polite">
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
                    <div class="ib-stat-icon blue"><i class="fa fa-list-check"></i></div>
                    <div>
                        <h3><?= (int)$totalAttendance ?></h3>
                        <p>Total Records</p>
                        <small class="ib-trend">All time entries</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
                    <div>
                        <h3><?= (int)$presentToday ?></h3>
                        <p>Present Today</p>
                        <small class="ib-trend">Employees checked in</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon red"><i class="fa fa-times-circle"></i></div>
                    <div>
                        <h3><?= (int)$absentToday ?></h3>
                        <p>Absent Today</p>
                        <small class="ib-trend">Not present</small>
                    </div>
                </div>
                <div class="ib-stat-card glass">
                    <div class="ib-stat-icon amber"><i class="fa fa-calendar-times"></i></div>
                    <div>
                        <h3><?= (int)$leaveToday ?></h3>
                        <p>On Leave Today</p>
                        <small class="ib-trend">Approved absences</small>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="ib-filter-bar glass">
                <div class="filter-row">
                    <label class="ib-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="attendanceSearch" placeholder="Search by employee name or ID">
                    </label>
                    <input type="date" id="dateFilter" value="<?= date('Y-m-d') ?>">
                    <select id="statusFilter">
                        <option value="">All Status</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                        <option value="Half Day">Half Day</option>
                    </select>
                    <button id="resetFilters" class="ib-secondary-btn">Reset Filters</button>
                </div>
            </div>

            <!-- Attendance Table Card -->
            <div class="ib-card ib-table-card glass">
                <div class="ib-card-header">
                    <div>
                        <h2>Attendance Records</h2>
                        <p>View and manage employee attendance history.</p>
                    </div>
                </div>

                <div class="ib-table-responsive">
                    <table class="ib-data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceTableBody">
                            <?php if (empty($attendanceRecords)): ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="ib-empty-state">
                                            <i class="fa fa-clipboard fa-3x"></i>
                                            <h3>No attendance records yet</h3>
                                            <p>Mark the first attendance record to get started.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($attendanceRecords as $record): ?>
                                    <tr>
                                        <td><?= (int)$record['attendance_id'] ?></td>
                                        <td><?= (int)$record['employee_id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($record['full_name'] ?? 'Employee') ?></strong>
                                            <div class="muted"><?= htmlspecialchars($record['role'] ?? '-') ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($record['attendance_date'] ?? '-') ?></td>
                                        <td><?= !empty($record['check_in']) ? htmlspecialchars($record['check_in']) : '<span class="muted">-</span>' ?></td>
                                        <td><?= !empty($record['check_out']) ? htmlspecialchars($record['check_out']) : '<span class="muted">-</span>' ?></td>
                                        <td><span class="ib-status-badge <?= strtolower(htmlspecialchars($record['status'] ?? 'Present')) ?>"><?= htmlspecialchars($record['status'] ?? 'Present') ?></span></td>
                                        <td id="duration-<?= (int)$record['attendance_id'] ?>"><span class="muted">-</span></td>
                                        <td>
                                            <div class="ib-action-group">
                                                <button type="button" class="ib-icon-btn edit-attendance" data-id="<?= (int)$record['attendance_id'] ?>" title="Edit"><i class="fa fa-edit"></i></button>
                                                <button type="button" class="ib-icon-btn delete-attendance" data-id="<?= (int)$record['attendance_id'] ?>" title="Delete"><i class="fa fa-trash"></i></button>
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
                    <div class="records-count">Showing <strong><?= count($attendanceRecords) ?></strong> records</div>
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

<!-- Toast Notifications -->
<div id="toastContainer" class="toast-container"></div>

<!-- Attendance Modal -->
<div id="attendanceModal" class="ib-modal">
    <div class="ib-modal-content">
        <div class="ib-modal-header">
            <h2 id="attendanceModalTitle">Mark Attendance</h2>
            <button type="button" id="closeAttendanceModal" class="ib-modal-close">&times;</button>
        </div>
        <form id="attendanceForm">
            <div class="ib-form-row">
                <div class="ib-form-group">
                    <label for="employeeSelect">Employee <span class="required">*</span></label>
                    <select id="employeeSelect" name="employee_id" required>
                        <option value="">Select Employee</option>
                    </select>
                </div>
                <div class="ib-form-group">
                    <label for="attendanceDate">Date <span class="required">*</span></label>
                    <input type="date" id="attendanceDate" name="attendance_date" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="ib-form-row">
                <div class="ib-form-group">
                    <label for="checkIn">Check In Time</label>
                    <input type="time" id="checkIn" name="check_in">
                </div>
                <div class="ib-form-group">
                    <label for="checkOut">Check Out Time</label>
                    <input type="time" id="checkOut" name="check_out">
                </div>
            </div>
            <div class="ib-form-group">
                <label for="attendanceStatus">Status <span class="required">*</span></label>
                <select id="attendanceStatus" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                    <option value="Leave">Leave</option>
                    <option value="Half Day">Half Day</option>
                </select>
            </div>
            <div class="ib-modal-actions">
                <button type="button" id="cancelAttendanceModal" class="ib-secondary-btn">Cancel</button>
                <button type="submit" class="ib-primary-btn">Save Attendance</button>
            </div>
        </form>
    </div>
</div>

<script src="attendance.js"></script>
</body>
</html>
