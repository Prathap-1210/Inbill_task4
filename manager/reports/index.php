<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../authentication/login/login.html');
    exit();
}

require_once '../../backend/config/database.php';

$db = new Database();
$conn = $db->connect();

// Get date range from query parameters
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-d');
$reportType = $_GET['type'] ?? 'sales';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InBill | Reports & Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6xVqN1a..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../assets/css/variables.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link rel="stylesheet" href="../dashboard/dashboard.css">
    <link rel="stylesheet" href="reports.css">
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
                <a href="../attendance/index.php"><span class="material-icons">fact_check</span><span>Attendance</span></a>
                <a href="index.php" class="active"><span class="material-icons">bar_chart</span><span>Reports</span></a>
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
                    <h1>Reports & Analytics</h1>
                    <p class="ib-subtitle">View comprehensive business analytics, sales, inventory, and attendance reports</p>
                </div>
            </div>
            <div class="ib-top-actions">
                <button id="printReport" class="ib-secondary-btn"><i class="fa fa-print"></i></button>
                <button id="exportReport" class="ib-secondary-btn"><i class="fa fa-file-export"></i></button>
                <button id="refreshReport" class="ib-secondary-btn"><i class="fa fa-sync-alt"></i></button>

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

        <div id="notificationPanel" class="ib-notification-panel" aria-live="polite">
            <div class="ib-notification-panel-header">
                <h3>Notifications</h3>
            </div>
            <div class="ib-notification-panel-body">
                <p class="ib-empty-notification">No new notifications available.</p>
            </div>
        </div>

        <div class="ib-content">

            <!-- Report Controls -->
            <div class="ib-report-controls glass">
                <div class="controls-left">
                    <div class="control-group">
                        <label>Report Type</label>
                        <select id="reportTypeSelect">
                            <option value="sales">Sales Report</option>
                            <option value="inventory">Inventory Report</option>
                            <option value="attendance">Attendance Report</option>
                            <option value="employees">Employee Report</option>
                        </select>
                    </div>
                    <div class="control-group">
                        <label>Start Date</label>
                        <input type="date" id="startDate" value="<?= htmlspecialchars($startDate) ?>">
                    </div>
                    <div class="control-group">
                        <label>End Date</label>
                        <input type="date" id="endDate" value="<?= htmlspecialchars($endDate) ?>">
                    </div>
                    <button id="applyFilters" class="ib-primary-btn"><i class="fa fa-filter"></i> Apply Filters</button>
                </div>
            </div>

            <!-- Sales Report Section -->
            <div id="salesReport" class="ib-report-section active">
                <div class="ib-stats-grid ib-stats-glass">
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon blue"><i class="fa fa-shopping-cart"></i></div>
                        <div>
                            <h3 id="totalBills">0</h3>
                            <p>Total Bills</p>
                            <small class="ib-trend">In period</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon green"><i class="fa fa-money-bill"></i></div>
                        <div>
                            <h3 id="totalRevenue">₹0</h3>
                            <p>Total Revenue</p>
                            <small class="ib-trend">Sales income</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon purple"><i class="fa fa-calculator"></i></div>
                        <div>
                            <h3 id="averageBill">₹0</h3>
                            <p>Average Bill Value</p>
                            <small class="ib-trend">Per transaction</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon amber"><i class="fa fa-percent"></i></div>
                        <div>
                            <h3 id="dailyAverage">₹0</h3>
                            <p>Daily Average</p>
                            <small class="ib-trend">Revenue per day</small>
                        </div>
                    </div>
                </div>

                <div class="ib-chart-container glass">
                    <div class="ib-chart-header">
                        <h2>Sales Trend</h2>
                        <p>Daily sales performance over the selected period</p>
                    </div>
                    <canvas id="salesChart"></canvas>
                </div>

                <div class="ib-chart-container glass">
                    <div class="ib-chart-header">
                        <h2>Payment Method Distribution</h2>
                        <p>Sales by payment method</p>
                    </div>
                    <canvas id="paymentChart"></canvas>
                </div>

                <div class="ib-card ib-table-card glass">
                    <div class="ib-card-header">
                        <h2>Sales Details</h2>
                        <p>Daily sales breakdown</p>
                    </div>
                    <div class="ib-table-responsive">
                        <table class="ib-data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Bills</th>
                                    <th>Revenue</th>
                                    <th>Average</th>
                                </tr>
                            </thead>
                            <tbody id="salesTableBody">
                                <tr><td colspan="4" style="text-align: center; padding: 20px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Inventory Report Section -->
            <div id="inventoryReport" class="ib-report-section">
                <div class="ib-stats-grid ib-stats-glass">
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon blue"><i class="fa fa-boxes"></i></div>
                        <div>
                            <h3 id="totalProducts">0</h3>
                            <p>Total Products</p>
                            <small class="ib-trend">In inventory</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon red"><i class="fa fa-triangle-exclamation"></i></div>
                        <div>
                            <h3 id="lowStockProducts">0</h3>
                            <p>Low Stock Items</p>
                            <small class="ib-trend">Need reorder</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon amber"><i class="fa fa-exclamation-triangle"></i></div>
                        <div>
                            <h3 id="outOfStockProducts">0</h3>
                            <p>Out of Stock</p>
                            <small class="ib-trend">Zero quantity</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <h3 id="healthyStock">0</h3>
                            <p>Healthy Stock</p>
                            <small class="ib-trend">Above minimum</small>
                        </div>
                    </div>
                </div>

                <div class="ib-card ib-table-card glass">
                    <div class="ib-card-header">
                        <h2>Low Stock Products</h2>
                        <p>Products that need reordering</p>
                    </div>
                    <div class="ib-table-responsive">
                        <table class="ib-data-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Current Stock</th>
                                    <th>Minimum Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody">
                                <tr><td colspan="4" style="text-align: center; padding: 20px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Attendance Report Section -->
            <div id="attendanceReport" class="ib-report-section">
                <div class="ib-stats-grid ib-stats-glass">
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <h3 id="presentCount">0</h3>
                            <p>Present</p>
                            <small class="ib-trend">Employees</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon red"><i class="fa fa-times-circle"></i></div>
                        <div>
                            <h3 id="absentCount">0</h3>
                            <p>Absent</p>
                            <small class="ib-trend">Employees</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon amber"><i class="fa fa-calendar-times"></i></div>
                        <div>
                            <h3 id="leaveCount">0</h3>
                            <p>On Leave</p>
                            <small class="ib-trend">Approved</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon blue"><i class="fa fa-percent"></i></div>
                        <div>
                            <h3 id="attendanceRate">0%</h3>
                            <p>Attendance Rate</p>
                            <small class="ib-trend">Overall</small>
                        </div>
                    </div>
                </div>

                <div class="ib-chart-container glass">
                    <div class="ib-chart-header">
                        <h2>Attendance Distribution</h2>
                        <p>Employee attendance breakdown</p>
                    </div>
                    <canvas id="attendanceChart"></canvas>
                </div>

                <div class="ib-card ib-table-card glass">
                    <div class="ib-card-header">
                        <h2>Daily Attendance Summary</h2>
                        <p>Attendance by date</p>
                    </div>
                    <div class="ib-table-responsive">
                        <table class="ib-data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Leave</th>
                                    <th>Rate</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceTableBody">
                                <tr><td colspan="5" style="text-align: center; padding: 20px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Employee Report Section -->
            <div id="employeeReport" class="ib-report-section">
                <div class="ib-stats-grid ib-stats-glass">
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon blue"><i class="fa fa-users"></i></div>
                        <div>
                            <h3 id="totalEmployees">0</h3>
                            <p>Total Employees</p>
                            <small class="ib-trend">In system</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <h3 id="activeEmployees">0</h3>
                            <p>Active Employees</p>
                            <small class="ib-trend">Currently working</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon amber"><i class="fa fa-pause-circle"></i></div>
                        <div>
                            <h3 id="inactiveEmployees">0</h3>
                            <p>Inactive/On Leave</p>
                            <small class="ib-trend">Not working</small>
                        </div>
                    </div>
                    <div class="ib-stat-card glass">
                        <div class="ib-stat-icon purple"><i class="fa fa-user-plus"></i></div>
                        <div>
                            <h3 id="newEmployees">0</h3>
                            <p>New This Month</p>
                            <small class="ib-trend">Recent hires</small>
                        </div>
                    </div>
                </div>

                <div class="ib-chart-container glass">
                    <div class="ib-chart-header">
                        <h2>Employee Status Distribution</h2>
                        <p>Active vs inactive employees</p>
                    </div>
                    <canvas id="employeeChart"></canvas>
                </div>

                <div class="ib-card ib-table-card glass">
                    <div class="ib-card-header">
                        <h2>Employee Directory</h2>
                        <p>List of all employees by department</p>
                    </div>
                    <div class="ib-table-responsive">
                        <table class="ib-data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                    <th>Joining Date</th>
                                </tr>
                            </thead>
                            <tbody id="employeeTableBody">
                                <tr><td colspan="5" style="text-align: center; padding: 20px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Toast Notifications -->
<div id="toastContainer" class="toast-container"></div>

<!-- Chart.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script src="reports.js"></script>
</body>
</html>
