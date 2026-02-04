<?php
// reports.php - Reports & Analytics Page
// Start session for authentication
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect directly to login.php in auth folder
    header('Location: ../auth/login.php');
    exit;
}

// Set session timeout (30 minutes)
$inactive_timeout = 1800; // 30 minutes in seconds

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Session expired, redirect to login
    session_unset();
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Admin data
$admin_name = $_SESSION['admin_name'] ?? 'Admin User';
$admin_role = $_SESSION['admin_role'] ?? 'Administrator';

// Page info
$main_menu = 'Reporting & Analytics';
$submenu = 'Reports';
$page_title = "Reports & Analytics | Talent Competency Platform";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR2 | <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a4b8c;
            --secondary-blue: #2c6cb0;
            --accent-teal: #00a8a8;
            --light-blue: #e8f1f9;
            --light-gray: #f5f7fa;
            --medium-gray: #e6e9ef;
            --dark-gray: #333;
            --white: #ffffff;
            --sidebar-width: 250px;
            --header-height: 70px;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: var(--dark-gray);
            background-color: var(--light-gray);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: var(--transition);
            min-height: 100vh;
        }

        .main-content.full-width {
            margin-left: 0;
        }

        /* Header */
        .dashboard-header {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            color: var(--primary-blue);
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .page-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }

        .page-breadcrumb .separator {
            color: #999;
        }

        .page-breadcrumb .current-page {
            color: var(--primary-blue);
            font-weight: 500;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .user-info h4 {
            margin-bottom: 2px;
            font-size: 1rem;
        }

        .user-info p {
            color: #666;
            font-size: 0.8rem;
        }

        .logout-btn {
            background-color: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 8px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 75, 140, 0.2);
        }

        /* Page Content */
        .page-intro {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .page-intro h2 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .page-intro p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Report Filters */
        .report-filters {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .report-filters h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.9rem;
        }

        .filter-group select,
        .filter-group input {
            padding: 10px 12px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(26, 75, 140, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-blue);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--white);
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-secondary:hover {
            background-color: var(--light-blue);
            transform: translateY(-2px);
        }

        .btn-export {
            background-color: var(--accent-teal);
            color: white;
        }

        .btn-export:hover {
            background-color: #008c8c;
            transform: translateY(-2px);
        }

        /* Reports Grid */
        .reports-section {
            margin-bottom: 30px;
        }

        .reports-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .report-card {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            border-top: 4px solid var(--primary-blue);
        }

        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .report-card:nth-child(2) {
            border-top-color: var(--accent-teal);
        }

        .report-card:nth-child(3) {
            border-top-color: #4CAF50;
        }

        .report-card:nth-child(4) {
            border-top-color: #FF9800;
        }

        .report-card:nth-child(5) {
            border-top-color: #9C27B0;
        }

        .report-card:nth-child(6) {
            border-top-color: #2196F3;
        }

        .report-header {
            padding: 20px;
            border-bottom: 1px solid var(--medium-gray);
        }

        .report-header h4 {
            color: var(--primary-blue);
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .report-category {
            font-size: 0.8rem;
            color: #666;
            background-color: var(--light-blue);
            padding: 3px 8px;
            border-radius: 12px;
            display: inline-block;
        }

        .report-body {
            padding: 20px;
        }

        .report-description {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .report-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-blue);
        }

        .stat-label {
            font-size: 0.8rem;
            color: #666;
        }

        .report-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .report-actions .btn {
            flex: 1;
            padding: 8px 12px;
            font-size: 0.85rem;
            justify-content: center;
        }

        /* Benefits Cards */
        .benefits-section {
            margin-bottom: 30px;
        }

        .benefits-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .benefit-card {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .benefit-icon {
            width: 50px;
            height: 50px;
            background-color: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .benefit-card h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .benefit-card p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .chart-container h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        /* Recent Reports */
        .recent-reports {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .recent-reports h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .reports-list {
            list-style: none;
        }

        .report-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--medium-gray);
        }

        .report-item:last-child {
            border-bottom: none;
        }

        .report-icon {
            width: 40px;
            height: 40px;
            background-color: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .report-content h4 {
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .report-content p {
            color: #666;
            font-size: 0.9rem;
        }

        .report-meta {
            margin-left: auto;
            text-align: right;
        }

        .report-date {
            color: #999;
            font-size: 0.8rem;
            margin-bottom: 5px;
        }

        .report-size {
            color: #666;
            font-size: 0.8rem;
        }

        /* Session Warning */
        .session-warning {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #ff9800;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
            max-width: 300px;
            animation: slideIn 0.3s ease;
        }

        .session-warning.show {
            display: block;
        }

        .session-warning-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .session-warning i {
            font-size: 1.5rem;
        }

        .session-warning button {
            background-color: white;
            color: #ff9800;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .reports-grid {
                grid-template-columns: 1fr;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .logout-btn {
                padding: 6px 15px;
                font-size: 0.85rem;
            }

            .filter-actions {
                flex-direction: column;
                width: 100%;
            }

            .filter-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .report-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Include Sidebar -->
    <?php 
    // Check if sidebar exists before including
    if (file_exists('sidebar.php')) {
        include 'sidebar.php'; 
    }
    ?>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Dashboard Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Reports & Analytics</h1>
                <div class="page-breadcrumb">
                    <span>Reporting & Analytics</span>
                    <span class="separator">/</span>
                    <span class="current-page">Reports</span>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($admin_name); ?></h4>
                        <p><?php echo htmlspecialchars($admin_role); ?></p>
                    </div>
                </div>
                <a href="../auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Page Intro -->
        <section class="page-intro">
            <h2>Comprehensive Reporting & Analytics</h2>
            <p>Generate detailed reports and analytics to gain insights into your organization's talent development, performance metrics, and competency progression. Make data-driven decisions with comprehensive visualizations and export capabilities.</p>
            <p>All reports can be filtered by department, time period, employee level, or specific competencies to get the exact information you need.</p>
        </section>

        <!-- Report Filters -->
        <section class="report-filters">
            <h3>Generate Custom Reports</h3>
            <form class="filter-form" id="reportFilterForm">
                <div class="filter-group">
                    <label for="reportType"><i class="fas fa-chart-bar"></i> Report Type</label>
                    <select id="reportType" name="reportType">
                        <option value="performance">Performance Analytics</option>
                        <option value="competency">Competency Assessment</option>
                        <option value="career">Career Progression</option>
                        <option value="training">Training Completion</option>
                        <option value="retention">Employee Retention</option>
                        <option value="skillgap">Skill Gap Analysis</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="department"><i class="fas fa-building"></i> Department</label>
                    <select id="department" name="department">
                        <option value="all">All Departments</option>
                        <option value="engineering">Engineering</option>
                        <option value="marketing">Marketing</option>
                        <option value="sales">Sales</option>
                        <option value="hr">Human Resources</option>
                        <option value="operations">Operations</option>
                        <option value="finance">Finance</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="timePeriod"><i class="fas fa-calendar"></i> Time Period</label>
                    <select id="timePeriod" name="timePeriod">
                        <option value="last_month">Last Month</option>
                        <option value="last_quarter">Last Quarter</option>
                        <option value="last_6months">Last 6 Months</option>
                        <option value="last_year">Last Year</option>
                        <option value="ytd">Year to Date</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="format"><i class="fas fa-file-export"></i> Format</label>
                    <select id="format" name="format">
                        <option value="web">Web View</option>
                        <option value="pdf">PDF Document</option>
                        <option value="excel">Excel Spreadsheet</option>
                        <option value="csv">CSV File</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="button" class="btn btn-primary" onclick="generateReport()">
                        <i class="fas fa-chart-line"></i> Generate Report
                    </button>
                    <button type="button" class="btn btn-export" onclick="exportReport()">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </form>
        </section>

        <!-- Charts Section -->
        <section class="charts-section">
            <div class="chart-container">
                <h3>Performance Trends</h3>
                <canvas id="performanceChart" height="250"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Competency Distribution</h3>
                <canvas id="competencyChart" height="250"></canvas>
            </div>
        </section>

        <!-- Reports Grid -->
        <section class="reports-section">
            <h3>Available Reports</h3>
            <div class="reports-grid">
                <!-- Report 1 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Performance Analytics Report</h4>
                        <span class="report-category">Performance</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Comprehensive analysis of employee performance metrics, ratings, and progress over time.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">92%</div>
                                <div class="stat-label">Completion</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">248</div>
                                <div class="stat-label">Employees</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">Q3</div>
                                <div class="stat-label">Period</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('performance')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('performance')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report 2 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Competency Assessment Report</h4>
                        <span class="report-category">Competency</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Detailed assessment of organizational competency levels and skill gap analysis.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">87%</div>
                                <div class="stat-label">Avg. Score</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">15</div>
                                <div class="stat-label">Competencies</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">8</div>
                                <div class="stat-label">Departments</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('competency')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('competency')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report 3 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Career Progression Report</h4>
                        <span class="report-category">Career Pathing</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Analysis of career path progression, promotion rates, and succession planning.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">342</div>
                                <div class="stat-label">Paths</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">78%</div>
                                <div class="stat-label">On Track</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">45</div>
                                <div class="stat-label">Promotions</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('career')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('career')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report 4 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Training & Development Report</h4>
                        <span class="report-category">Training</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Overview of training completion rates, effectiveness, and ROI analysis.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">564</div>
                                <div class="stat-label">Plans</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">94%</div>
                                <div class="stat-label">Completion</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">28</div>
                                <div class="stat-label">Programs</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('training')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('training')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report 5 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Employee Retention Analysis</h4>
                        <span class="report-category">Retention</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Analysis of retention rates, turnover costs, and engagement metrics.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">92%</div>
                                <div class="stat-label">Retention</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">8.2</div>
                                <div class="stat-label">Avg. Tenure</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">4.5</div>
                                <div class="stat-label">Engagement</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('retention')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('retention')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report 6 -->
                <div class="report-card">
                    <div class="report-header">
                        <h4>Skill Gap Analysis Report</h4>
                        <span class="report-category">Analysis</span>
                    </div>
                    <div class="report-body">
                        <p class="report-description">Identifies skill gaps across departments and recommends development plans.</p>
                        <div class="report-stats">
                            <div class="stat-item">
                                <div class="stat-value">23%</div>
                                <div class="stat-label">Avg. Gap</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">127</div>
                                <div class="stat-label">Gaps Found</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">89</div>
                                <div class="stat-label">Solutions</div>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn btn-primary" onclick="viewReport('skillgap')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-export" onclick="exportReport('skillgap')">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="benefits-section">
            <h3>Why Reports & Analytics Matter</h3>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h4>Provide Information and Insights</h4>
                    <p>Summarize data about processes, performance, or outcomes. Help managers and leaders understand what's happening in the organization.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4>Support Decision-Making</h4>
                    <p>Highlight trends, problems, or opportunities. Give the evidence needed to make informed business decisions.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Track Performance and Progress</h4>
                    <p>Measure whether goals, targets, or KPIs (Key Performance Indicators) are being met. Allow monitoring of projects, teams, or individual employee performance.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h4>Ensure Accountability</h4>
                    <p>Show who is responsible for what and the results achieved. Useful in audits, evaluations, and compliance.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Communicate Across Teams</h4>
                    <p>Share important information in a clear and organized way. Makes it easier for everyone to stay aligned with organizational objectives.</p>
                </div>
            </div>
        </section>

        <!-- Recent Reports -->
        <section class="recent-reports">
            <h3>Recently Generated Reports</h3>
            <ul class="reports-list">
                <li class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="report-content">
                        <h4>Q3 Performance Summary</h4>
                        <p>Department-wide performance analysis for Q3 2024</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-date">Today, 10:30 AM</div>
                        <div class="report-size">2.4 MB • PDF</div>
                    </div>
                </li>
                <li class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="report-content">
                        <h4>Training Completion Report</h4>
                        <p>Annual training program completion rates and effectiveness</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-date">Yesterday, 3:45 PM</div>
                        <div class="report-size">1.8 MB • Excel</div>
                    </div>
                </li>
                <li class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <div class="report-content">
                        <h4>Career Path Progression</h4>
                        <p>Analysis of employee progression along defined career paths</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-date">Oct 15, 2024</div>
                        <div class="report-size">3.1 MB • PDF</div>
                    </div>
                </li>
                <li class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="report-content">
                        <h4>Skill Gap Analysis</h4>
                        <p>Comprehensive skill gap analysis for Engineering department</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-date">Oct 10, 2024</div>
                        <div class="report-size">4.2 MB • PDF</div>
                    </div>
                </li>
                <li class="report-item">
                    <div class="report-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="report-content">
                        <h4>Employee Retention Dashboard</h4>
                        <p>Monthly retention metrics and turnover analysis</p>
                    </div>
                    <div class="report-meta">
                        <div class="report-date">Oct 5, 2024</div>
                        <div class="report-size">1.5 MB • Web</div>
                    </div>
                </li>
            </ul>
        </section>
    </div>

    <!-- Session Warning -->
    <div class="session-warning" id="sessionWarning">
        <div class="session-warning-content">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <p>Your session will expire in <span id="countdown">5:00</span> minutes</p>
                <button onclick="extendSession()">Stay Signed In</button>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Performance Chart
        const performanceCtx = document.getElementById('performanceChart').getContext('2d');
        const performanceChart = new Chart(performanceCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
                datasets: [
                    {
                        label: 'Avg. Performance',
                        data: [78, 82, 85, 80, 88, 90, 87, 92, 94],
                        backgroundColor: 'rgba(26, 75, 140, 0.7)',
                        borderColor: '#1a4b8c',
                        borderWidth: 1
                    },
                    {
                        label: 'Target',
                        data: [80, 80, 80, 85, 85, 85, 90, 90, 90],
                        backgroundColor: 'rgba(0, 168, 168, 0.3)',
                        borderColor: '#00a8a8',
                        borderWidth: 1,
                        type: 'line',
                        fill: false,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 70,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Performance Score'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });

        // Competency Chart
        const competencyCtx = document.getElementById('competencyChart').getContext('2d');
        const competencyChart = new Chart(competencyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Advanced', 'Proficient', 'Intermediate', 'Basic', 'Novice'],
                datasets: [{
                    data: [25, 35, 20, 15, 5],
                    backgroundColor: [
                        '#1a4b8c',
                        '#00a8a8',
                        '#2c6cb0',
                        '#4CAF50',
                        '#FF9800'
                    ],
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.parsed}%`;
                            }
                        }
                    }
                }
            }
        });

        // Report Functions
        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const department = document.getElementById('department').value;
            const timePeriod = document.getElementById('timePeriod').value;
            const format = document.getElementById('format').value;
            
            // Show loading/processing message
            alert(`Generating ${reportType} report for ${department} (${timePeriod}) in ${format} format...\n\nIn a real application, this would fetch data from the server and display the report.`);
            
            // In a real app, you would:
            // 1. Show loading spinner
            // 2. Make AJAX request to server
            // 3. Process response
            // 4. Display report or download file
        }

        function exportReport(type = null) {
            if (!type) {
                type = document.getElementById('reportType').value;
            }
            
            const format = document.getElementById('format').value;
            
            alert(`Exporting ${type} report in ${format} format...\n\nIn a real application, this would generate and download the file.`);
            
            // In a real app:
            // window.location.href = `export_report.php?type=${type}&format=${format}`;
        }

        function viewReport(type) {
            alert(`Opening ${type} report in detailed view...\n\nIn a real application, this would open a detailed report page or modal.`);
            
            // In a real app:
            // window.location.href = `view_report.php?type=${type}`;
            // or
            // openReportModal(type);
        }

        // Session timeout management
        let warningTimeout, logoutTimeout;
        const warningTime = 5 * 60; // 5 minutes warning
        const totalTimeout = 30 * 60; // 30 minutes total timeout

        function startSessionTimer() {
            // Clear existing timers
            clearTimeout(warningTimeout);
            clearTimeout(logoutTimeout);
            
            // Set warning timer (25 minutes)
            warningTimeout = setTimeout(showSessionWarning, (totalTimeout - warningTime) * 1000);
            
            // Logout redirect
            logoutTimeout = setTimeout(() => {
                window.location.href = '../auth/logout.php?timeout=1';
            }, totalTimeout * 1000);
        }

        function showSessionWarning() {
            const warningElement = document.getElementById('sessionWarning');
            const countdownElement = document.getElementById('countdown');
            
            warningElement.classList.add('show');
            
            // Start countdown from 5 minutes
            let minutes = 5;
            let seconds = 0;
            
            const countdownInterval = setInterval(() => {
                if (seconds === 0) {
                    minutes--;
                    seconds = 59;
                } else {
                    seconds--;
                }
                
                countdownElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                if (minutes === 0 && seconds === 0) {
                    clearInterval(countdownInterval);
                    warningElement.classList.remove('show');
                }
            }, 1000);
        }

        function extendSession() {
            fetch('../extend_session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('sessionWarning').classList.remove('show');
                        startSessionTimer();
                    }
                })
                .catch(error => {
                    console.error('Error extending session:', error);
                });
        }

        // Start session timer on page load
        startSessionTimer();

        // Reset timer on user activity
        ['click', 'mousemove', 'keypress', 'scroll'].forEach(event => {
            document.addEventListener(event, startSessionTimer);
        });

        // Auto-refresh charts every 2 minutes
        setInterval(() => {
            console.log('Refreshing report data...');
            // In a real application, you would fetch updated data here
        }, 120000);

        // Handle page visibility change
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                // Page is visible again, check session
                fetch('../check_session.php')
                    .then(response => response.json())
                    .then(data => {
                        if (!data.valid) {
                            window.location.href = '../auth/logout.php?expired=1';
                        }
                    });
            }
        });

        // Custom date range handling
        const timePeriodSelect = document.getElementById('timePeriod');
        timePeriodSelect.addEventListener('change', function() {
            if (this.value === 'custom') {
                alert('Custom date range selector would appear here.');
                // In a real app, show date pickers
            }
        });
    </script>
</body>
</html>