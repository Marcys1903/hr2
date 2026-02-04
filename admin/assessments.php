<?php
// assessment.php - Admin Assessment Management Page
// Start session for authentication
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../auth/login.php');
    exit;
}

// Set session timeout (30 minutes)
$inactive_timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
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

// Determine active tab
$active_tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Management | HR2 Talent Platform</title>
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
            --success-green: #4CAF50;
            --warning-orange: #FF9800;
            --danger-red: #F44336;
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
            margin-bottom: 20px;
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

        .header-left p {
            color: #666;
            font-size: 0.9rem;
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

        /* Tabs Navigation */
        .tabs-navigation {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .tabs-list {
            display: flex;
            list-style: none;
            border-bottom: 2px solid var(--light-gray);
        }

        .tab-item {
            flex: 1;
            text-align: center;
        }

        .tab-link {
            display: block;
            padding: 20px;
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .tab-link:hover {
            background-color: var(--light-blue);
            color: var(--primary-blue);
        }

        .tab-link.active {
            color: var(--primary-blue);
            background-color: var(--light-blue);
        }

        .tab-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--primary-blue);
        }

        .tab-icon {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        /* Tab Content */
        .tab-content {
            display: none;
            background-color: var(--white);
            padding: 30px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-gray);
        }

        .section-header h2 {
            color: var(--primary-blue);
            margin-bottom: 0;
        }

        .section-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 75, 140, 0.2);
        }

        .btn-secondary {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            border: 1px solid var(--medium-gray);
        }

        .btn-secondary:hover {
            background-color: var(--medium-gray);
        }

        .btn-success {
            background-color: var(--success-green);
            color: white;
        }

        .btn-warning {
            background-color: var(--warning-orange);
            color: white;
        }

        .btn-danger {
            background-color: var(--danger-red);
            color: white;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary-blue);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .stat-trend.positive {
            color: var(--success-green);
        }

        .stat-trend.negative {
            color: var(--danger-red);
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .data-table th {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid var(--medium-gray);
        }

        .data-table td {
            padding: 15px;
            border-bottom: 1px solid var(--medium-gray);
        }

        .data-table tr:hover {
            background-color: var(--light-gray);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-completed {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-inprogress {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-pending {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .status-overdue {
            background-color: #ffebee;
            color: #c62828;
        }

        .level-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .level-beginner {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .level-intermediate {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .level-advanced {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .level-expert {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        /* Progress Bars */
        .progress-container {
            margin: 20px 0;
        }

        .progress-item {
            margin-bottom: 15px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .progress-name {
            font-weight: 500;
        }

        .progress-percentage {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .progress-bar {
            height: 8px;
            background-color: var(--medium-gray);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 1s ease;
        }

        .progress-excellent {
            background-color: var(--success-green);
        }

        .progress-good {
            background-color: var(--accent-teal);
        }

        .progress-average {
            background-color: var(--warning-orange);
        }

        .progress-poor {
            background-color: var(--danger-red);
        }

        /* Filter Section */
        .filter-section {
            background-color: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: inherit;
            background-color: white;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(26, 75, 140, 0.1);
        }

        /* Assessment Cards */
        .assessment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .assessment-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary-blue);
            transition: var(--transition);
        }

        .assessment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .assessment-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .assessment-title {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 1.1rem;
        }

        .assessment-type {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }

        .assessment-meta {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #666;
        }

        .assessment-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .assessment-progress {
            margin: 15px 0;
        }

        .assessment-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Gap Analysis */
        .gap-analysis {
            background-color: #fff8e1;
            border-left: 4px solid #ff9800;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .gap-analysis h4 {
            color: #ef6c00;
            margin-bottom: 15px;
        }

        .gap-item {
            padding: 10px;
            background-color: white;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .gap-severity {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .gap-high {
            background-color: #ffebee;
            color: #c62828;
        }

        .gap-medium {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .gap-low {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        /* Decision Support Cards */
        .decision-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .decision-card {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .decision-card:hover {
            transform: translateY(-3px);
        }

        .decision-icon {
            width: 60px;
            height: 60px;
            background-color: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .tabs-list {
                flex-wrap: wrap;
            }

            .tab-item {
                flex: 1 0 33.333%;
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

            .tab-item {
                flex: 1 0 50%;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .section-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .filter-section {
                flex-direction: column;
            }

            .filter-group {
                width: 100%;
            }

            .assessment-grid {
                grid-template-columns: 1fr;
            }

            .decision-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .data-table {
                display: block;
                overflow-x: auto;
            }

            .btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }

            .tab-item {
                flex: 1 0 100%;
            }

            .assessment-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Include Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Dashboard Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Assessment Management</h1>
                <p>Evaluate skills, measure competencies, and support HR decisions</p>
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

        <!-- Tabs Navigation -->
        <nav class="tabs-navigation">
            <ul class="tabs-list">
                <li class="tab-item">
                    <a href="?tab=dashboard" class="tab-link <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line tab-icon"></i>
                        Assessment Dashboard
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=create" class="tab-link <?php echo $active_tab == 'create' ? 'active' : ''; ?>">
                        <i class="fas fa-plus-circle tab-icon"></i>
                        Create Assessment
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=skills" class="tab-link <?php echo $active_tab == 'skills' ? 'active' : ''; ?>">
                        <i class="fas fa-tasks tab-icon"></i>
                        Evaluate Skills
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=levels" class="tab-link <?php echo $active_tab == 'levels' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar tab-icon"></i>
                        Measure Competency Levels
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=gaps" class="tab-link <?php echo $active_tab == 'gaps' ? 'active' : ''; ?>">
                        <i class="fas fa-exclamation-triangle tab-icon"></i>
                        Identify Gaps
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=decisions" class="tab-link <?php echo $active_tab == 'decisions' ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-check tab-icon"></i>
                        Decision Support
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=progress" class="tab-link <?php echo $active_tab == 'progress' ? 'active' : ''; ?>">
                        <i class="fas fa-history tab-icon"></i>
                        Track Progress
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Assessment Dashboard -->
        <div id="tab-dashboard" class="tab-content <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-line"></i> Assessment Dashboard</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-clipboard-check"></i> Total Assessments</h3>
                    <p>Assessments completed this quarter</p>
                    <div class="card-stats">
                        <div class="stat-number">1,248</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-graduate"></i> Average Score</h3>
                    <p>Overall average assessment score</p>
                    <div class="card-stats">
                        <div class="stat-number">78.5%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 3.2%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-clock"></i> Pending Evaluations</h3>
                    <p>Assessments awaiting completion</p>
                    <div class="card-stats">
                        <div class="stat-number">142</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 12%
                            </div>
                            <div class="stat-label">vs last month</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-circle"></i> Critical Gaps</h3>
                    <p>High-priority skill gaps identified</p>
                    <div class="card-stats">
                        <div class="stat-number">56</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 8%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Assessments -->
            <h3><i class="fas fa-history"></i> Recent Assessments</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Assessment Type</th>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Product Knowledge Quiz</td>
                        <td>2024-03-15</td>
                        <td>92%</td>
                        <td><span class="level-badge level-expert">Expert</span></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Digital Tools Assessment</td>
                        <td>2024-03-14</td>
                        <td>65%</td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Merchandising Strategy Test</td>
                        <td>2024-03-13</td>
                        <td>78%</td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Sales Techniques Assessment</td>
                        <td>2024-03-12</td>
                        <td>85%</td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="status-badge status-inprogress">In Progress</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Review
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Create Assessment -->
        <div id="tab-create" class="tab-content <?php echo $active_tab == 'create' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-plus-circle"></i> Create New Assessment</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-save"></i> Save Draft
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-check"></i> Publish Assessment
                    </button>
                </div>
            </div>

            <div class="assessment-card">
                <h3>Assessment Details</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div class="filter-group">
                        <label>Assessment Title</label>
                        <input type="text" placeholder="e.g., Product Knowledge Quiz for Merchandisers" value="Product Knowledge Quiz">
                    </div>
                    <div class="filter-group">
                        <label>Assessment Type</label>
                        <select>
                            <option>Knowledge Test</option>
                            <option>Practical Skills Test</option>
                            <option>Behavioral Assessment</option>
                            <option>360° Feedback</option>
                            <option>Case Study</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                    <textarea style="width: 100%; padding: 15px; border: 1px solid var(--medium-gray); border-radius: 4px; min-height: 100px;" placeholder="Describe the assessment purpose and objectives...">Evaluate merchandisers' knowledge of product features, benefits, and competitive positioning.</textarea>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
                    <div class="filter-group">
                        <label>Target Role</label>
                        <select>
                            <option>Merchandiser</option>
                            <option>Senior Merchandiser</option>
                            <option>Merchandising Manager</option>
                            <option>Buyer</option>
                            <option>All Roles</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Due Date</label>
                        <input type="date" value="2024-04-15">
                    </div>
                    <div class="filter-group">
                        <label>Duration (minutes)</label>
                        <input type="number" value="60" min="5" max="240">
                    </div>
                </div>

                <h3 style="margin-top: 30px;">Assessment Questions</h3>
                <div class="assessment-grid">
                    <div class="assessment-card">
                        <div class="assessment-card-header">
                            <div>
                                <div class="assessment-title">Question 1</div>
                                <div class="assessment-type">Multiple Choice</div>
                            </div>
                            <span class="level-badge level-beginner">Beginner</span>
                        </div>
                        <p><strong>What is the primary purpose of a product's Unique Selling Proposition (USP)?</strong></p>
                        <div style="margin-top: 15px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <input type="radio" name="q1" id="q1a">
                                <label for="q1a" style="cursor: pointer;">To identify production costs</label>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <input type="radio" name="q1" id="q1b" checked>
                                <label for="q1b" style="cursor: pointer;">To differentiate from competitors</label>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <input type="radio" name="q1" id="q1c">
                                <label for="q1c" style="cursor: pointer;">To determine shipping methods</label>
                            </div>
                        </div>
                    </div>

                    <div class="assessment-card">
                        <div class="assessment-card-header">
                            <div>
                                <div class="assessment-title">Question 2</div>
                                <div class="assessment-type">Practical Task</div>
                            </div>
                            <span class="level-badge level-intermediate">Intermediate</span>
                        </div>
                        <p><strong>Calculate the optimal retail price for a product with:</strong></p>
                        <ul style="margin: 10px 0 10px 20px;">
                            <li>Cost: $50</li>
                            <li>Desired margin: 40%</li>
                            <li>Market positioning: Premium</li>
                        </ul>
                        <div class="filter-group" style="margin-top: 15px;">
                            <input type="text" placeholder="Enter your calculation...">
                        </div>
                    </div>

                    <div class="assessment-card">
                        <div class="assessment-card-header">
                            <div>
                                <div class="assessment-title">Question 3</div>
                                <div class="assessment-type">Scenario-based</div>
                            </div>
                            <span class="level-badge level-advanced">Advanced</span>
                        </div>
                        <p><strong>A competitor launches a similar product at 20% lower price. What strategic adjustments would you recommend?</strong></p>
                        <div class="filter-group" style="margin-top: 15px;">
                            <textarea placeholder="Enter your response..." style="min-height: 80px;"></textarea>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 30px;">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Question
                    </button>
                </div>
            </div>
        </div>

        <!-- Tab 3: Evaluate Skills -->
        <div id="tab-skills" class="tab-content <?php echo $active_tab == 'skills' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-tasks"></i> Evaluate Skills and Knowledge</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter Results
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-chart-bar"></i> Generate Skill Report
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Department</label>
                    <select>
                        <option>Merchandising</option>
                        <option>Marketing</option>
                        <option>Sales</option>
                        <option>All Departments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Skill Category</label>
                    <select>
                        <option>Product Knowledge</option>
                        <option>Technical Skills</option>
                        <option>Analytical Skills</option>
                        <option>Communication</option>
                        <option>All Categories</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Date Range</label>
                    <select>
                        <option>Last 30 days</option>
                        <option>Last quarter</option>
                        <option>Last 6 months</option>
                        <option>Custom range</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Skill Evaluation Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-box"></i> Product Knowledge</h3>
                    <p>Average score on product knowledge assessments</p>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Product Features</span>
                                <span class="progress-percentage">88%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-excellent" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Competitive Analysis</span>
                                <span class="progress-percentage">72%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 72%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Market Trends</span>
                                <span class="progress-percentage">65%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-average" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-laptop"></i> Technical Skills</h3>
                    <p>Proficiency with merchandising tools and software</p>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">ERP Systems</span>
                                <span class="progress-percentage">82%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 82%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Data Analytics Tools</span>
                                <span class="progress-percentage">58%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-average" style="width: 58%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Digital Merchandising</span>
                                <span class="progress-percentage">45%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-poor" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> Analytical Skills</h3>
                    <p>Ability to analyze data and make decisions</p>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Sales Analysis</span>
                                <span class="progress-percentage">78%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 78%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Inventory Forecasting</span>
                                <span class="progress-percentage">68%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-average" style="width: 68%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">ROI Calculation</span>
                                <span class="progress-percentage">55%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-average" style="width: 55%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h3>Recent Skill Assessments</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Skill Area</th>
                        <th>Assessment Type</th>
                        <th>Score</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Product Knowledge</td>
                        <td>Quiz</td>
                        <td>92%</td>
                        <td>2024-03-15</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-chart-bar"></i> Details
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Digital Tools</td>
                        <td>Practical Test</td>
                        <td>65%</td>
                        <td>2024-03-14</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-exclamation-triangle"></i> Review
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Analytical Skills</td>
                        <td>Case Study</td>
                        <td>85%</td>
                        <td>2024-03-13</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-chart-bar"></i> Details
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Sales Techniques</td>
                        <td>Role Play</td>
                        <td>78%</td>
                        <td>2024-03-12</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-chart-bar"></i> Details
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Measure Competency Levels -->
        <div id="tab-levels" class="tab-content <?php echo $active_tab == 'levels' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Measure Competency Levels</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Levels
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-users"></i> Bulk Update Levels
                    </button>
                </div>
            </div>

            <!-- Competency Distribution -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <h3>Competency Level Distribution</h3>
                    <canvas id="levelChart" height="250"></canvas>
                </div>
                <div>
                    <h3>Level Summary</h3>
                    <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px; margin-top: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span>Beginner</span>
                            <strong>156</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span>Intermediate</span>
                            <strong>342</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span>Advanced</span>
                            <strong>215</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Expert</span>
                            <strong>89</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level Assessment Table -->
            <h3>Employee Competency Levels</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Role</th>
                        <th>Product Knowledge</th>
                        <th>Technical Skills</th>
                        <th>Analytical Skills</th>
                        <th>Communication</th>
                        <th>Overall Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td><span class="level-badge level-expert">Expert</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Adjust
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="level-badge level-beginner">Beginner</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Adjust
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Merchandising Manager</td>
                        <td><span class="level-badge level-expert">Expert</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="level-badge level-expert">Expert</span></td>
                        <td><span class="level-badge level-advanced">Advanced</span></td>
                        <td><span class="level-badge level-expert">Expert</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Adjust
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td><span class="level-badge level-beginner">Beginner</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="level-badge level-beginner">Beginner</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate</span></td>
                        <td><span class="level-badge level-beginner">Beginner</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Adjust
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Level Definition -->
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin-top: 30px;">
                <h3><i class="fas fa-info-circle"></i> Competency Level Definitions</h3>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 20px;">
                    <div>
                        <h4>Beginner</h4>
                        <p style="font-size: 0.9rem; color: #666;">Basic understanding, needs supervision, follows instructions</p>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 10px;">
                            <strong>Score Range:</strong> 0-60%
                        </div>
                    </div>
                    <div>
                        <h4>Intermediate</h4>
                        <p style="font-size: 0.9rem; color: #666;">Working knowledge, works independently, solves routine problems</p>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 10px;">
                            <strong>Score Range:</strong> 61-75%
                        </div>
                    </div>
                    <div>
                        <h4>Advanced</h4>
                        <p style="font-size: 0.9rem; color: #666;">Deep expertise, leads projects, mentors others</p>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 10px;">
                            <strong>Score Range:</strong> 76-90%
                        </div>
                    </div>
                    <div>
                        <h4>Expert</h4>
                        <p style="font-size: 0.9rem; color: #666;">Subject matter expert, innovates, sets standards</p>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 10px;">
                            <strong>Score Range:</strong> 91-100%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 5: Identify Gaps -->
        <div id="tab-gaps" class="tab-content <?php echo $active_tab == 'gaps' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Identify Skill Gaps</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Gap Analysis
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-graduation-cap"></i> Create Training Plan
                    </button>
                </div>
            </div>

            <!-- Gap Analysis Summary -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-fire"></i> Critical Gaps</h3>
                    <p>High-priority areas needing immediate attention</p>
                    <div class="card-stats">
                        <div class="stat-number">24</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Employees Affected</h3>
                    <p>Number of employees with significant skill gaps</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 8%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Training Impact</h3>
                    <p>Average improvement after training</p>
                    <div class="card-stats">
                        <div class="stat-number">32%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 5%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gap Analysis -->
            <div class="gap-analysis">
                <h4><i class="fas fa-exclamation-circle"></i> Priority Gap Analysis</h4>
                <div class="gap-item">
                    <div>
                        <strong>Digital Tools Proficiency</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            45 employees affected | Average score: 58%
                        </div>
                    </div>
                    <span class="gap-severity gap-high">High Priority</span>
                </div>
                <div class="gap-item">
                    <div>
                        <strong>Advanced Data Analysis</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            28 employees affected | Average score: 62%
                        </div>
                    </div>
                    <span class="gap-severity gap-medium">Medium Priority</span>
                </div>
                <div class="gap-item">
                    <div>
                        <strong>Strategic Planning</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            35 employees affected | Average score: 65%
                        </div>
                    </div>
                    <span class="gap-severity gap-medium">Medium Priority</span>
                </div>
                <div class="gap-item">
                    <div>
                        <strong>Presentation Skills</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            25 employees affected | Average score: 68%
                        </div>
                    </div>
                    <span class="gap-severity gap-low">Low Priority</span>
                </div>
            </div>

            <!-- Employee Gap Analysis -->
            <h3>Employee Skill Gap Details</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Role</th>
                        <th>Strong Areas</th>
                        <th>Weak Areas</th>
                        <th>Gap Severity</th>
                        <th>Recommended Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>
                            <span class="level-badge level-advanced" style="background-color: #e8f5e9; color: #2e7d32;">Communication</span>
                            <span class="level-badge level-advanced" style="background-color: #e8f5e9; color: #2e7d32;">Product Knowledge</span>
                        </td>
                        <td>
                            <span class="level-badge level-beginner" style="background-color: #ffebee; color: #c62828;">Digital Tools</span>
                            <span class="level-badge level-beginner" style="background-color: #ffebee; color: #c62828;">Data Analysis</span>
                        </td>
                        <td><span class="gap-severity gap-high">High</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-graduation-cap"></i> Training
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>
                            <span class="level-badge level-expert" style="background-color: #e8f5e9; color: #2e7d32;">Product Knowledge</span>
                            <span class="level-badge level-advanced" style="background-color: #e8f5e9; color: #2e7d32;">Analytical Skills</span>
                        </td>
                        <td>
                            <span class="level-badge level-intermediate" style="background-color: #fff3e0; color: #ef6c00;">Presentation</span>
                        </td>
                        <td><span class="gap-severity gap-medium">Medium</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-chalkboard-teacher"></i> Coaching
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>
                            <span class="level-badge level-intermediate" style="background-color: #e8f5e9; color: #2e7d32;">Teamwork</span>
                        </td>
                        <td>
                            <span class="level-badge level-beginner" style="background-color: #ffebee; color: #c62828;">Product Knowledge</span>
                            <span class="level-badge level-beginner" style="background-color: #ffebee; color: #c62828;">Analytical Skills</span>
                        </td>
                        <td><span class="gap-severity gap-high">High</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-graduation-cap"></i> Training
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 6: Decision Support -->
        <div id="tab-decisions" class="tab-content <?php echo $active_tab == 'decisions' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-clipboard-check"></i> Decision Support</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-file-export"></i> Export Recommendations
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-check-double"></i> Review All
                    </button>
                </div>
            </div>

            <!-- Decision Support Cards -->
            <div class="decision-cards">
                <div class="decision-card">
                    <div class="decision-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <h3>Promotion Readiness</h3>
                    <div class="stat-number" style="color: var(--success-green);">28</div>
                    <p>Employees ready for promotion</p>
                    <button class="btn btn-success" style="margin-top: 15px;">
                        View Candidates
                    </button>
                </div>

                <div class="decision-card">
                    <div class="decision-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3>Role Assignment</h3>
                    <div class="stat-number">15</div>
                    <p>Optimal role matches identified</p>
                    <button class="btn btn-primary" style="margin-top: 15px;">
                        View Matches
                    </button>
                </div>

                <div class="decision-card">
                    <div class="decision-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Training Needs</h3>
                    <div class="stat-number" style="color: var(--warning-orange);">156</div>
                    <p>Employees needing training</p>
                    <button class="btn btn-warning" style="margin-top: 15px;">
                        View Needs
                    </button>
                </div>

                <div class="decision-card">
                    <div class="decision-icon">
                        <i class="fas fa-chess-king"></i>
                    </div>
                    <h3>Succession Planning</h3>
                    <div class="stat-number" style="color: var(--primary-blue);">12</div>
                    <p>Critical roles covered</p>
                    <button class="btn btn-primary" style="margin-top: 15px;">
                        View Plan
                    </button>
                </div>
            </div>

            <!-- Promotion Recommendations -->
            <h3><i class="fas fa-arrow-up"></i> Promotion Recommendations</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Current Role</th>
                        <th>Recommended Role</th>
                        <th>Readiness Score</th>
                        <th>Key Strengths</th>
                        <th>Development Areas</th>
                        <th>Decision</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>Merchandising Manager</td>
                        <td>92%</td>
                        <td>Product Expertise, Analytical Skills</td>
                        <td>Presentation Skills</td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-clock"></i> Delay
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>Senior Merchandiser</td>
                        <td>78%</td>
                        <td>Communication, Customer Focus</td>
                        <td>Digital Tools, Data Analysis</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Train First
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Merchandising Manager</td>
                        <td>Director of Merchandising</td>
                        <td>85%</td>
                        <td>Strategic Planning, Leadership</td>
                        <td>Budget Management</td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-clock"></i> Delay
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Training Needs Analysis -->
            <h3 style="margin-top: 30px;"><i class="fas fa-graduation-cap"></i> Training Needs Analysis</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Training Program</th>
                        <th>Employees Needed</th>
                        <th>Priority</th>
                        <th>Estimated Impact</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Advanced Excel for Merchandisers</td>
                        <td>42</td>
                        <td><span class="gap-severity gap-high">High</span></td>
                        <td>25% productivity increase</td>
                        <td>2 days</td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-calendar-plus"></i> Schedule
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Digital Merchandising Tools</td>
                        <td>45</td>
                        <td><span class="gap-severity gap-high">High</span></td>
                        <td>30% efficiency gain</td>
                        <td>3 days</td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-calendar-plus"></i> Schedule
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Strategic Planning Workshop</td>
                        <td>35</td>
                        <td><span class="gap-severity gap-medium">Medium</span></td>
                        <td>Improved decision making</td>
                        <td>1 day</td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-calendar-plus"></i> Schedule
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 7: Track Progress -->
        <div id="tab-progress" class="tab-content <?php echo $active_tab == 'progress' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Track Progress Over Time</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-calendar"></i> Select Timeframe
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-chart-line"></i> Generate Progress Report
                    </button>
                </div>
            </div>

            <!-- Progress Charts -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <h3>Competency Growth Over Time</h3>
                    <canvas id="progressChart" height="250"></canvas>
                </div>
                <div>
                    <h3>Training Impact Analysis</h3>
                    <canvas id="impactChart" height="250"></canvas>
                </div>
            </div>

            <!-- Employee Progress Tracking -->
            <h3>Individual Progress Tracking</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Competency</th>
                        <th>Initial Assessment</th>
                        <th>Current Assessment</th>
                        <th>Improvement</th>
                        <th>Time Period</th>
                        <th>Training Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Digital Tools</td>
                        <td><span class="level-badge level-beginner">Beginner (45%)</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate (68%)</span></td>
                        <td>
                            <span class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> +23%
                            </span>
                        </td>
                        <td>3 months</td>
                        <td>Digital Merchandising Course</td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Presentation Skills</td>
                        <td><span class="level-badge level-intermediate">Intermediate (65%)</span></td>
                        <td><span class="level-badge level-advanced">Advanced (78%)</span></td>
                        <td>
                            <span class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> +13%
                            </span>
                        </td>
                        <td>6 months</td>
                        <td>Executive Presentation Workshop</td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Product Knowledge</td>
                        <td><span class="level-badge level-beginner">Beginner (55%)</span></td>
                        <td><span class="level-badge level-intermediate">Intermediate (72%)</span></td>
                        <td>
                            <span class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> +17%
                            </span>
                        </td>
                        <td>4 months</td>
                        <td>Product Training Program</td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Strategic Planning</td>
                        <td><span class="level-badge level-advanced">Advanced (75%)</span></td>
                        <td><span class="level-badge level-expert">Expert (88%)</span></td>
                        <td>
                            <span class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> +13%
                            </span>
                        </td>
                        <td>8 months</td>
                        <td>Leadership Strategy Course</td>
                    </tr>
                </tbody>
            </table>

            <!-- Department Progress -->
            <h3 style="margin-top: 30px;">Department Progress Summary</h3>
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-store"></i> Merchandising</h3>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q1 Average</span>
                                <span class="progress-percentage">68%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-average" style="width: 68%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q2 Current</span>
                                <span class="progress-percentage">78%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 78%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-trend positive" style="margin-top: 15px;">
                        <i class="fas fa-arrow-up"></i> 10% improvement
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> Marketing</h3>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q1 Average</span>
                                <span class="progress-percentage">72%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 72%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q2 Current</span>
                                <span class="progress-percentage">81%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-excellent" style="width: 81%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-trend positive" style="margin-top: 15px;">
                        <i class="fas fa-arrow-up"></i> 9% improvement
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-shopping-cart"></i> Sales</h3>
                    <div class="progress-container">
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q1 Average</span>
                                <span class="progress-percentage">75%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-good" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-header">
                                <span class="progress-name">Q2 Current</span>
                                <span class="progress-percentage">83%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill progress-excellent" style="width: 83%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-trend positive" style="margin-top: 15px;">
                        <i class="fas fa-arrow-up"></i> 8% improvement
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Level Distribution Chart
            const levelCtx = document.getElementById('levelChart').getContext('2d');
            new Chart(levelCtx, {
                type: 'bar',
                data: {
                    labels: ['Product Knowledge', 'Technical Skills', 'Analytical Skills', 'Communication', 'Leadership'],
                    datasets: [{
                        label: 'Beginner',
                        data: [20, 45, 30, 25, 40],
                        backgroundColor: '#1565c0'
                    }, {
                        label: 'Intermediate',
                        data: [35, 30, 40, 45, 35],
                        backgroundColor: '#2e7d32'
                    }, {
                        label: 'Advanced',
                        data: [30, 20, 25, 20, 15],
                        backgroundColor: '#ef6c00'
                    }, {
                        label: 'Expert',
                        data: [15, 5, 5, 10, 10],
                        backgroundColor: '#7b1fa2'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        x: {
                            stacked: true
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // Progress Chart
            const progressCtx = document.getElementById('progressChart').getContext('2d');
            new Chart(progressCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Product Knowledge',
                        data: [65, 68, 72, 75, 78, 82],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }, {
                        label: 'Technical Skills',
                        data: [55, 58, 62, 65, 68, 72],
                        borderColor: '#00a8a8',
                        backgroundColor: 'rgba(0, 168, 168, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }, {
                        label: 'Analytical Skills',
                        data: [60, 63, 67, 70, 73, 76],
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // Impact Chart
            const impactCtx = document.getElementById('impactChart').getContext('2d');
            new Chart(impactCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Significant Improvement', 'Moderate Improvement', 'Minimal Improvement', 'No Improvement'],
                    datasets: [{
                        data: [45, 35, 15, 5],
                        backgroundColor: ['#1a4b8c', '#00a8a8', '#FF9800', '#F44336']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });

        // Tab switching functionality
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab links
            document.querySelectorAll('.tab-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById('tab-' + tabName).classList.add('active');
            
            // Add active class to clicked tab link
            event.currentTarget.classList.add('active');
        }

        // Assessment creation functionality
        function addQuestion() {
            alert('Question creation form would open. This is a demo.');
        }

        function publishAssessment() {
            alert('Assessment would be published and assigned to employees.');
        }

        // Auto-refresh session timer
        let sessionTimer;
        function startSessionTimer() {
            clearTimeout(sessionTimer);
            sessionTimer = setTimeout(() => {
                window.location.href = '../auth/logout.php?timeout=1';
            }, 30 * 60 * 1000); // 30 minutes
        }

        // Reset timer on user activity
        ['click', 'mousemove', 'keypress'].forEach(event => {
            document.addEventListener(event, startSessionTimer);
        });

        // Start timer on page load
        startSessionTimer();

        // Demo data refresh
        setInterval(() => {
            console.log('Assessment data refreshed');
        }, 30000);
    </script>
</body>
</html>