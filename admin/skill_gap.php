<?php
// skill_gap_analysis.php - Admin Skill Gap Analysis Page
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
$active_tab = $_GET['tab'] ?? 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Gap Analysis | HR2 Talent Platform</title>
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
            --info-blue: #2196F3;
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

        .btn-info {
            background-color: var(--info-blue);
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

        .stat-trend.neutral {
            color: var(--warning-orange);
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

        /* Status Badges */
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-high {
            background-color: #ffebee;
            color: #c62828;
        }

        .status-medium {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-low {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-excellent {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-good {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-needs-improvement {
            background-color: #ffebee;
            color: #c62828;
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

        .progress-strength {
            background-color: var(--success-green);
        }

        .progress-gap {
            background-color: var(--danger-red);
        }

        .progress-partial {
            background-color: var(--warning-orange);
        }

        /* Skill Cards */
        .skill-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .skill-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
            border-left: 4px solid;
            transition: var(--transition);
        }

        .skill-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .skill-card.strength {
            border-left-color: var(--success-green);
        }

        .skill-card.gap {
            border-left-color: var(--danger-red);
        }

        .skill-card.partial {
            border-left-color: var(--warning-orange);
        }

        .skill-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .skill-title {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 1.1rem;
        }

        .skill-category {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }

        .skill-employees {
            display: flex;
            gap: 10px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #666;
        }

        .skill-employees span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .skill-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Gap Analysis Sections */
        .gap-analysis-section {
            background-color: #fff8e1;
            border-left: 4px solid #ff9800;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .strength-analysis-section {
            background-color: #e8f5e9;
            border-left: 4px solid #4CAF50;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .gap-analysis-section h3,
        .strength-analysis-section h3 {
            color: #333;
            margin-bottom: 20px;
        }

        /* Training Recommendations */
        .training-recommendations {
            background-color: #e3f2fd;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .training-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .training-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .training-title {
            font-weight: 600;
            color: var(--primary-blue);
        }

        .training-impact {
            font-size: 0.85rem;
            color: #666;
            margin-top: 10px;
        }

        /* Career Planning */
        .career-planning {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .career-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 25px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .career-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .career-icon {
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

        /* Charts Container */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin: 30px 0;
        }

        .chart-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .chart-card h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        /* Employee Profile */
        .employee-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .employee-avatar {
            width: 50px;
            height: 50px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .employee-info h4 {
            margin-bottom: 5px;
            color: var(--primary-blue);
        }

        .employee-info p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-container {
                grid-template-columns: 1fr;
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

            .skill-cards {
                grid-template-columns: 1fr;
            }

            .career-planning {
                grid-template-columns: 1fr;
            }

            .charts-container {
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

            .skill-actions {
                flex-direction: column;
            }

            .section-actions {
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
                <h1>Skill Gap Analysis</h1>
                <p>Identify strengths, uncover gaps, and guide development planning</p>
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
                    <a href="?tab=overview" class="tab-link <?php echo $active_tab == 'overview' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-pie tab-icon"></i>
                        Overview
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=strengths" class="tab-link <?php echo $active_tab == 'strengths' ? 'active' : ''; ?>">
                        <i class="fas fa-star tab-icon"></i>
                        Identify Strengths
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=gaps" class="tab-link <?php echo $active_tab == 'gaps' ? 'active' : ''; ?>">
                        <i class="fas fa-exclamation-triangle tab-icon"></i>
                        Identify Gaps
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=training" class="tab-link <?php echo $active_tab == 'training' ? 'active' : ''; ?>">
                        <i class="fas fa-graduation-cap tab-icon"></i>
                        Guide Training
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=career" class="tab-link <?php echo $active_tab == 'career' ? 'active' : ''; ?>">
                        <i class="fas fa-road tab-icon"></i>
                        Career Planning
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=reports" class="tab-link <?php echo $active_tab == 'reports' ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt tab-icon"></i>
                        Reports
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Overview -->
        <div id="tab-overview" class="tab-content <?php echo $active_tab == 'overview' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-pie"></i> Skill Gap Analysis Overview</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Summary
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Refresh Analysis
                    </button>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-star"></i> Organizational Strengths</h3>
                    <p>Top skills where employees excel</p>
                    <div class="card-stats">
                        <div class="stat-number">87%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 5%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Product Knowledge, Customer Service, Inventory Management</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-triangle"></i> Critical Gaps</h3>
                    <p>High-priority skill gaps identified</p>
                    <div class="card-stats">
                        <div class="stat-number">24</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Data Analysis, Digital Tools, Advanced Excel</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Employees Affected</h3>
                    <p>Employees with significant skill gaps</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 8%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">45% of merchandising staff</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Training Impact</h3>
                    <p>Average skill improvement after training</p>
                    <div class="card-stats">
                        <div class="stat-number">32%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 5%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">ROI: $45K per training program</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Skill Distribution by Category</h3>
                    <canvas id="skillDistributionChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Gap Severity Analysis</h3>
                    <canvas id="gapSeverityChart" height="250"></canvas>
                </div>
            </div>

            <!-- Quick Analysis -->
            <div class="gap-analysis-section">
                <h3><i class="fas fa-lightbulb"></i> Key Insight</h3>
                <p><strong>Merchandising staff show excellent product knowledge (average 87%) but significant gaps in data analysis skills (average 58%).</strong></p>
                <p style="margin-top: 10px;">This gap affects modern reporting requirements and data-driven decision making. Recommended action: Implement targeted data analysis training program.</p>
            </div>

            <!-- Recent Gap Analysis -->
            <h3><i class="fas fa-history"></i> Recent Gap Analyses</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Analysis Date</th>
                        <th>Strengths Identified</th>
                        <th>Gaps Identified</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Merchandising</td>
                        <td>2024-03-15</td>
                        <td>Product Knowledge, Inventory Management</td>
                        <td>Data Analysis, Digital Tools</td>
                        <td><span class="status-badge status-high">Critical</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Marketing</td>
                        <td>2024-03-14</td>
                        <td>Creativity, Communication</td>
                        <td>Data Analytics, ROI Measurement</td>
                        <td><span class="status-badge status-medium">Medium</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sales</td>
                        <td>2024-03-13</td>
                        <td>Negotiation, Relationship Building</td>
                        <td>CRM Tools, Sales Analytics</td>
                        <td><span class="status-badge status-medium">Medium</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Operations</td>
                        <td>2024-03-12</td>
                        <td>Process Management, Efficiency</td>
                        <td>Automation Tools, Data Visualization</td>
                        <td><span class="status-badge status-low">Low</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Identify Strengths -->
        <div id="tab-strengths" class="tab-content <?php echo $active_tab == 'strengths' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-star"></i> Identify Organizational Strengths</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter Strengths
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-chart-bar"></i> Generate Strength Report
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Department</label>
                    <select>
                        <option>All Departments</option>
                        <option selected>Merchandising</option>
                        <option>Marketing</option>
                        <option>Sales</option>
                        <option>Operations</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Strength Level</label>
                    <select>
                        <option>All Strengths</option>
                        <option>Core Strengths (80%+)</option>
                        <option>Developing Strengths (60-79%)</option>
                        <option>Potential Strengths</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Skill Category</label>
                    <select>
                        <option>All Categories</option>
                        <option>Product Knowledge</option>
                        <option>Technical Skills</option>
                        <option>Soft Skills</option>
                        <option>Leadership</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Strength Analysis -->
            <div class="strength-analysis-section">
                <h3><i class="fas fa-chart-line"></i> Top Organizational Strengths</h3>
                <p>Skills where 80% or more of employees demonstrate proficiency</p>
                
                <div class="progress-container">
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Product Knowledge</span>
                            <span class="progress-percentage">87%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-strength" style="width: 87%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-users"></i> 248 employees</span>
                            <span><i class="fas fa-building"></i> Merchandising, Sales</span>
                        </div>
                    </div>
                    
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Inventory Management</span>
                            <span class="progress-percentage">82%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-strength" style="width: 82%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-users"></i> 156 employees</span>
                            <span><i class="fas fa-building"></i> Merchandising, Operations</span>
                        </div>
                    </div>
                    
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Customer Service</span>
                            <span class="progress-percentage">85%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-strength" style="width: 85%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-users"></i> 312 employees</span>
                            <span><i class="fas fa-building"></i> All Departments</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Strength Cards -->
            <h3><i class="fas fa-award"></i> Detailed Strength Analysis</h3>
            <div class="skill-cards">
                <div class="skill-card strength">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Product Knowledge</div>
                            <div class="skill-category">Core Merchandising Skill</div>
                        </div>
                        <span class="status-badge status-excellent">Excellent</span>
                    </div>
                    <p>Employees demonstrate deep understanding of product features, benefits, and competitive positioning.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 87%</span>
                        <span><i class="fas fa-users"></i> 248 employees</span>
                        <span><i class="fas fa-building"></i> Merchandising</span>
                    </div>
                    <div class="skill-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-user-check"></i> View Experts
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Details
                        </button>
                    </div>
                </div>

                <div class="skill-card strength">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Inventory Management</div>
                            <div class="skill-category">Operational Excellence</div>
                        </div>
                        <span class="status-badge status-excellent">Excellent</span>
                    </div>
                    <p>Strong capabilities in stock management, forecasting, and optimization techniques.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 82%</span>
                        <span><i class="fas fa-users"></i> 156 employees</span>
                        <span><i class="fas fa-building"></i> Operations</span>
                    </div>
                    <div class="skill-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-user-check"></i> View Experts
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Details
                        </button>
                    </div>
                </div>

                <div class="skill-card strength">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Vendor Negotiation</div>
                            <div class="skill-category">Procurement Skill</div>
                        </div>
                        <span class="status-badge status-good">Good</span>
                    </div>
                    <p>Effective negotiation skills resulting in favorable terms and cost savings.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 78%</span>
                        <span><i class="fas fa-users"></i> 89 employees</span>
                        <span><i class="fas fa-building"></i> Procurement</span>
                    </div>
                    <div class="skill-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-user-check"></i> View Experts
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Top Performers -->
            <h3><i class="fas fa-trophy"></i> Top Performers by Strength</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Top Strength</th>
                        <th>Strength Score</th>
                        <th>Recognition</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Merchandising</td>
                        <td>Product Knowledge</td>
                        <td>98%</td>
                        <td>Subject Matter Expert</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-user-graduate"></i> Mentor
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandising</td>
                        <td>Inventory Management</td>
                        <td>95%</td>
                        <td>Process Excellence</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-user-graduate"></i> Mentor
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Procurement</td>
                        <td>Vendor Negotiation</td>
                        <td>92%</td>
                        <td>Cost Savings Leader</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-user-graduate"></i> Mentor
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Sales</td>
                        <td>Customer Service</td>
                        <td>96%</td>
                        <td>Client Satisfaction</td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-user-graduate"></i> Mentor
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Identify Gaps -->
        <div id="tab-gaps" class="tab-content <?php echo $active_tab == 'gaps' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Identify Skill Gaps</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Gap Analysis
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-bullseye"></i> Priority Analysis
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Gap Severity</label>
                    <select>
                        <option>All Severities</option>
                        <option>Critical Gaps</option>
                        <option>High Priority</option>
                        <option>Medium Priority</option>
                        <option>Low Priority</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Affected Department</label>
                    <select>
                        <option>All Departments</option>
                        <option selected>Merchandising</option>
                        <option>Marketing</option>
                        <option>Sales</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Impact Level</label>
                    <select>
                        <option>All Impacts</option>
                        <option>High Business Impact</option>
                        <option>Medium Business Impact</option>
                        <option>Low Business Impact</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Analyze
                    </button>
                </div>
            </div>

            <!-- Gap Analysis Priority -->
            <div class="gap-analysis-section">
                <h3><i class="fas fa-fire"></i> Critical Skill Gaps Analysis</h3>
                <p><strong>Primary Finding:</strong> Merchandising staff demonstrate strong traditional skills but lack modern data analysis capabilities needed for digital transformation.</p>
                
                <div class="progress-container">
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Data Analysis Skills</span>
                            <span class="progress-percentage">45%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-gap" style="width: 45%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-exclamation-circle"></i> Critical Gap</span>
                            <span><i class="fas fa-users"></i> 42 employees affected</span>
                            <span><i class="fas fa-building"></i> Merchandising</span>
                        </div>
                    </div>
                    
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Digital Tools Proficiency</span>
                            <span class="progress-percentage">58%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-gap" style="width: 58%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-exclamation-circle"></i> High Priority</span>
                            <span><i class="fas fa-users"></i> 45 employees affected</span>
                            <span><i class="fas fa-building"></i> Merchandising</span>
                        </div>
                    </div>
                    
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-name">Advanced Excel for Reporting</span>
                            <span class="progress-percentage">52%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-gap" style="width: 52%"></div>
                        </div>
                        <div class="skill-employees">
                            <span><i class="fas fa-exclamation-circle"></i> High Priority</span>
                            <span><i class="fas fa-users"></i> 38 employees affected</span>
                            <span><i class="fas fa-building"></i> Merchandising</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gap Cards -->
            <h3><i class="fas fa-search"></i> Detailed Gap Analysis</h3>
            <div class="skill-cards">
                <div class="skill-card gap">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Data Analysis</div>
                            <div class="skill-category">Modern Reporting Requirement</div>
                        </div>
                        <span class="status-badge status-high">Critical Gap</span>
                    </div>
                    <p><strong>Example:</strong> Merchandisers know inventory management but lack data analysis skills needed for modern reporting and forecasting.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 45%</span>
                        <span><i class="fas fa-users"></i> 42 employees</span>
                        <span><i class="fas fa-exclamation-triangle"></i> High Business Impact</span>
                    </div>
                    <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        <i class="fas fa-info-circle"></i> Affects: Sales forecasting, inventory optimization, performance reporting
                    </p>
                    <div class="skill-actions">
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-graduation-cap"></i> Training Needed
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Impact Analysis
                        </button>
                    </div>
                </div>

                <div class="skill-card gap">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Digital Merchandising Tools</div>
                            <div class="skill-category">Technical Skill Gap</div>
                        </div>
                        <span class="status-badge status-high">High Priority</span>
                    </div>
                    <p>Inability to effectively use modern merchandising software and digital platforms.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 58%</span>
                        <span><i class="fas fa-users"></i> 45 employees</span>
                        <span><i class="fas fa-exclamation-triangle"></i> Medium Business Impact</span>
                    </div>
                    <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        <i class="fas fa-info-circle"></i> Affects: Digital catalog management, online merchandising, automated reporting
                    </p>
                    <div class="skill-actions">
                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-graduation-cap"></i> Training Needed
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Impact Analysis
                        </button>
                    </div>
                </div>

                <div class="skill-card partial">
                    <div class="skill-card-header">
                        <div>
                            <div class="skill-title">Strategic Planning</div>
                            <div class="skill-category">Leadership Development</div>
                        </div>
                        <span class="status-badge status-medium">Medium Priority</span>
                    </div>
                    <p>Limited ability to develop long-term merchandising strategies and growth plans.</p>
                    <div class="skill-employees">
                        <span><i class="fas fa-chart-line"></i> Score: 65%</span>
                        <span><i class="fas fa-users"></i> 35 employees</span>
                        <span><i class="fas fa-exclamation-triangle"></i> Future Leadership Impact</span>
                    </div>
                    <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        <i class="fas fa-info-circle"></i> Affects: Career progression, department leadership, business growth
                    </p>
                    <div class="skill-actions">
                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-graduation-cap"></i> Development Needed
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-chart-bar"></i> Impact Analysis
                        </button>
                    </div>
                </div>
            </div>

            <!-- Affected Employees -->
            <h3><i class="fas fa-user-friends"></i> Employees Most Affected by Gaps</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Primary Gap</th>
                        <th>Gap Score</th>
                        <th>Impact on Role</th>
                        <th>Recommendation</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandising</td>
                        <td>Data Analysis</td>
                        <td>42%</td>
                        <td>Cannot generate modern reports</td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-graduation-cap"></i> Urgent Training
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>David Brown</td>
                        <td>Merchandising</td>
                        <td>Digital Tools</td>
                        <td>48%</td>
                        <td>Inefficient workflow</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Required Training
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Lisa Martinez</td>
                        <td>Merchandising</td>
                        <td>Advanced Excel</td>
                        <td>55%</td>
                        <td>Manual reporting processes</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Required Training
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Robert Wilson</td>
                        <td>Merchandising</td>
                        <td>Strategic Planning</td>
                        <td>60%</td>
                        <td>Limited promotion readiness</td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-chalkboard-teacher"></i> Coaching
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Guide Training -->
        <div id="tab-training" class="tab-content <?php echo $active_tab == 'training' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-graduation-cap"></i> Guide Training Programs</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-plus"></i> Create Training Program
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-calendar-alt"></i> Schedule Training
                    </button>
                </div>
            </div>

            <!-- Training Recommendations -->
            <div class="training-recommendations">
                <h3><i class="fas fa-bullseye"></i> Targeted Training Recommendations</h3>
                <p>Based on skill gap analysis, the following training programs are recommended:</p>
                
                <div class="training-card">
                    <div class="training-card-header">
                        <div class="training-title">Advanced Excel for Merchandisers</div>
                        <span class="status-badge status-high">High Priority</span>
                    </div>
                    <p>Addresses data analysis gap for 42 employees. Covers advanced formulas, pivot tables, data visualization, and automated reporting.</p>
                    <div class="training-impact">
                        <i class="fas fa-chart-line"></i> Expected Impact: 25% productivity increase in reporting tasks
                    </div>
                    <div class="skill-employees">
                        <span><i class="fas fa-clock"></i> Duration: 2 days</span>
                        <span><i class="fas fa-users"></i> 42 employees</span>
                        <span><i class="fas fa-dollar-sign"></i> Budget: $8,500</span>
                    </div>
                    <div class="skill-actions" style="margin-top: 15px;">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-calendar-plus"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>

                <div class="training-card">
                    <div class="training-card-header">
                        <div class="training-title">Digital Merchandising Tools Certification</div>
                        <span class="status-badge status-high">High Priority</span>
                    </div>
                    <p>Addresses digital tools gap for 45 employees. Covers modern merchandising software, digital catalog management, and automation tools.</p>
                    <div class="training-impact">
                        <i class="fas fa-chart-line"></i> Expected Impact: 30% efficiency gain in merchandising processes
                    </div>
                    <div class="skill-employees">
                        <span><i class="fas fa-clock"></i> Duration: 3 days</span>
                        <span><i class="fas fa-users"></i> 45 employees</span>
                        <span><i class="fas fa-dollar-sign"></i> Budget: $12,000</span>
                    </div>
                    <div class="skill-actions" style="margin-top: 15px;">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-calendar-plus"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>

                <div class="training-card">
                    <div class="training-card-header">
                        <div class="training-title">Strategic Planning Workshop</div>
                        <span class="status-badge status-medium">Medium Priority</span>
                    </div>
                    <p>Develops strategic thinking for 35 high-potential employees. Covers market analysis, competitive positioning, and growth strategies.</p>
                    <div class="training-impact">
                        <i class="fas fa-chart-line"></i> Expected Impact: Improved decision making and leadership readiness
                    </div>
                    <div class="skill-employees">
                        <span><i class="fas fa-clock"></i> Duration: 1 day</span>
                        <span><i class="fas fa-users"></i> 35 employees</span>
                        <span><i class="fas fa-dollar-sign"></i> Budget: $5,000</span>
                    </div>
                    <div class="skill-actions" style="margin-top: 15px;">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-calendar-plus"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Training Impact Analysis -->
            <h3><i class="fas fa-chart-line"></i> Training Impact Analysis</h3>
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Expected ROI by Training Program</h3>
                    <canvas id="trainingROIChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Skill Improvement Forecast</h3>
                    <canvas id="improvementChart" height="250"></canvas>
                </div>
            </div>

            <!-- Training Schedule -->
            <h3><i class="fas fa-calendar-alt"></i> Proposed Training Schedule</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Training Program</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Participants</th>
                        <th>Instructor</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Advanced Excel for Merchandisers</td>
                        <td>2024-04-01</td>
                        <td>2024-04-02</td>
                        <td>42</td>
                        <td>External Expert</td>
                        <td><span class="status-badge status-excellent">Scheduled</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Digital Tools Certification</td>
                        <td>2024-04-15</td>
                        <td>2024-04-17</td>
                        <td>45</td>
                        <td>Vendor Training</td>
                        <td><span class="status-badge status-good">Planned</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Strategic Planning Workshop</td>
                        <td>2024-05-01</td>
                        <td>2024-05-01</td>
                        <td>35</td>
                        <td>Internal Leadership</td>
                        <td><span class="status-badge status-good">Planned</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 5: Career Planning -->
        <div id="tab-career" class="tab-content <?php echo $active_tab == 'career' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-road"></i> Career Planning Support</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Career Plans
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Create Career Path
                    </button>
                </div>
            </div>

            <!-- Career Planning Overview -->
            <div class="career-planning">
                <div class="career-card">
                    <div class="career-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <h3>Promotion Readiness</h3>
                    <div class="stat-number">28</div>
                    <p>Employees ready for promotion after gap closure</p>
                    <button class="btn btn-primary" style="margin-top: 15px;">
                        View Candidates
                    </button>
                </div>

                <div class="career-card">
                    <div class="career-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Development Plans</h3>
                    <div class="stat-number">156</div>
                    <p>Personalized development plans created</p>
                    <button class="btn btn-primary" style="margin-top: 15px;">
                        View Plans
                    </button>
                </div>

                <div class="career-card">
                    <div class="career-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Career Progression</h3>
                    <div class="stat-number">85%</div>
                    <p>Employees with clear career paths</p>
                    <button class="btn btn-primary" style="margin-top: 15px;">
                        View Paths
                    </button>
                </div>
            </div>

            <!-- Career Path Development -->
            <h3><i class="fas fa-project-diagram"></i> Career Path Development</h3>
            <p>Prepare employees for promotions or new roles by developing missing skills:</p>

            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-user-tie"></i> Merchandiser → Senior Merchandiser Career Path</h4>
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-top: 15px;">
                    <div>
                        <h5>Current Skills (Strengths)</h5>
                        <ul style="margin-left: 20px; color: var(--success-green);">
                            <li>Product Knowledge: 87%</li>
                            <li>Inventory Management: 82%</li>
                            <li>Vendor Relations: 78%</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Skills Needed for Promotion (Gaps to Close)</h5>
                        <ul style="margin-left: 20px; color: var(--danger-red);">
                            <li>Data Analysis: 45% → Target: 80%</li>
                            <li>Strategic Planning: 65% → Target: 75%</li>
                            <li>Team Leadership: 60% → Target: 70%</li>
                        </ul>
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <h5>Development Plan:</h5>
                    <ol style="margin-left: 20px;">
                        <li>Complete Advanced Excel Training (April 2024)</li>
                        <li>Attend Strategic Planning Workshop (May 2024)</li>
                        <li>Shadow Senior Merchandiser (Q2 2024)</li>
                        <li>Lead small project team (Q3 2024)</li>
                    </ol>
                </div>
            </div>

            <!-- Employee Career Plans -->
            <h3><i class="fas fa-user-graduate"></i> Employee Career Development Plans</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Current Role</th>
                        <th>Target Role</th>
                        <th>Gaps to Close</th>
                        <th>Timeline</th>
                        <th>Readiness</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>Senior Merchandiser</td>
                        <td>Data Analysis, Digital Tools</td>
                        <td>6-9 months</td>
                        <td><span class="status-badge status-medium">65% Ready</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>Merchandising Manager</td>
                        <td>Strategic Planning, Budget Management</td>
                        <td>9-12 months</td>
                        <td><span class="status-badge status-good">75% Ready</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Merchandising Manager</td>
                        <td>Director of Merchandising</td>
                        <td>Executive Presentation, P&L Management</td>
                        <td>12-18 months</td>
                        <td><span class="status-badge status-excellent">85% Ready</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>Merchandiser</td>
                        <td>Product Knowledge, Basic Analytics</td>
                        <td>3-6 months</td>
                        <td><span class="status-badge status-good">70% Ready</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Succession Planning -->
            <h3 style="margin-top: 30px;"><i class="fas fa-chess-king"></i> Succession Planning</h3>
            <div style="background-color: #fff8e1; padding: 20px; border-radius: 8px; margin-top: 15px;">
                <h4><i class="fas fa-info-circle"></i> Key Succession Readiness</h4>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 15px;">
                    <div>
                        <h5>Critical Roles</h5>
                        <div class="stat-number" style="font-size: 2rem; color: var(--danger-red);">3</div>
                        <p>Roles with no identified successors</p>
                    </div>
                    <div>
                        <h5>Ready Successors</h5>
                        <div class="stat-number" style="font-size: 2rem; color: var(--success-green);">12</div>
                        <p>Employees ready for promotion</p>
                    </div>
                    <div>
                        <h5>Developing Successors</h5>
                        <div class="stat-number" style="font-size: 2rem; color: var(--warning-orange);">24</div>
                        <p>Employees in development</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 6: Reports -->
        <div id="tab-reports" class="tab-content <?php echo $active_tab == 'reports' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-file-alt"></i> Skill Gap Analysis Reports</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-calendar"></i> Date Range
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-file-pdf"></i> Generate Report
                    </button>
                </div>
            </div>

            <!-- Report Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-bar"></i> Comprehensive Gap Analysis</h3>
                    <p>Complete analysis of all skill gaps with detailed recommendations</p>
                    <div class="skill-actions" style="margin-top: 20px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Training Impact Report</h3>
                    <p>ROI analysis and effectiveness of training programs</p>
                    <div class="skill-actions" style="margin-top: 20px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-road"></i> Career Development Report</h3>
                    <p>Analysis of career progression and succession planning</p>
                    <div class="skill-actions" style="margin-top: 20px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Departmental Analysis</h3>
                    <p>Department-by-department skill gap breakdown</p>
                    <div class="skill-actions" style="margin-top: 20px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>
            </div>

            <!-- Custom Report Generator -->
            <div style="background-color: var(--light-gray); padding: 25px; border-radius: 8px; margin: 30px 0;">
                <h3><i class="fas fa-cogs"></i> Custom Report Generator</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
                    <div class="filter-group">
                        <label>Report Type</label>
                        <select>
                            <option>Gap Analysis Summary</option>
                            <option>Strength Analysis</option>
                            <option>Training Recommendations</option>
                            <option>Career Development</option>
                            <option>Executive Summary</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date Range</label>
                        <select>
                            <option>Last 30 days</option>
                            <option>Last quarter</option>
                            <option>Last 6 months</option>
                            <option>Year to date</option>
                            <option>Custom range</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Department</label>
                        <select>
                            <option>All Departments</option>
                            <option>Merchandising</option>
                            <option>Marketing</option>
                            <option>Sales</option>
                            <option>Operations</option>
                        </select>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
                    <div class="filter-group">
                        <label>Format</label>
                        <select>
                            <option>PDF Document</option>
                            <option>Excel Spreadsheet</option>
                            <option>PowerPoint Presentation</option>
                            <option>HTML Report</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Include Charts</label>
                        <select>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 30px;">
                    <button class="btn btn-primary">
                        <i class="fas fa-file-export"></i> Generate Custom Report
                    </button>
                </div>
            </div>

            <!-- Recent Reports -->
            <h3><i class="fas fa-history"></i> Recently Generated Reports</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Report Name</th>
                        <th>Generated Date</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Generated By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Q1 2024 Skill Gap Analysis.pdf</td>
                        <td>2024-03-15</td>
                        <td>PDF</td>
                        <td>2.4 MB</td>
                        <td><?php echo htmlspecialchars($admin_name); ?></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Merchandising Training Plan.xlsx</td>
                        <td>2024-03-14</td>
                        <td>Excel</td>
                        <td>1.8 MB</td>
                        <td><?php echo htmlspecialchars($admin_name); ?></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Executive Summary Presentation.pptx</td>
                        <td>2024-03-13</td>
                        <td>PowerPoint</td>
                        <td>3.2 MB</td>
                        <td><?php echo htmlspecialchars($admin_name); ?></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Skill Distribution Chart
            const skillDistCtx = document.getElementById('skillDistributionChart').getContext('2d');
            new Chart(skillDistCtx, {
                type: 'bar',
                data: {
                    labels: ['Product Knowledge', 'Technical Skills', 'Analytical', 'Communication', 'Leadership'],
                    datasets: [{
                        label: 'Current Score',
                        data: [87, 58, 45, 85, 65],
                        backgroundColor: '#1a4b8c'
                    }, {
                        label: 'Target Score',
                        data: [90, 85, 80, 90, 85],
                        backgroundColor: '#00a8a8'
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

            // Gap Severity Chart
            const gapSeverityCtx = document.getElementById('gapSeverityChart').getContext('2d');
            new Chart(gapSeverityCtx, {
                type: 'pie',
                data: {
                    labels: ['Critical Gaps', 'High Priority', 'Medium Priority', 'Low Priority'],
                    datasets: [{
                        data: [24, 42, 35, 25],
                        backgroundColor: ['#F44336', '#FF9800', '#FFC107', '#4CAF50']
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

            // Training ROI Chart
            const trainingROICtx = document.getElementById('trainingROIChart').getContext('2d');
            new Chart(trainingROICtx, {
                type: 'bar',
                data: {
                    labels: ['Excel Training', 'Digital Tools', 'Strategic Planning', 'Leadership Dev'],
                    datasets: [{
                        label: 'Expected ROI (%)',
                        data: [25, 30, 15, 20],
                        backgroundColor: '#4CAF50'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'ROI (%)'
                            }
                        }
                    }
                }
            });

            // Improvement Chart
            const improvementCtx = document.getElementById('improvementChart').getContext('2d');
            new Chart(improvementCtx, {
                type: 'line',
                data: {
                    labels: ['Current', 'Month 1', 'Month 3', 'Month 6'],
                    datasets: [{
                        label: 'Data Analysis Skills',
                        data: [45, 60, 75, 85],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }, {
                        label: 'Digital Tools',
                        data: [58, 70, 80, 88],
                        borderColor: '#00a8a8',
                        backgroundColor: 'rgba(0, 168, 168, 0.1)',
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

        // Generate report function
        function generateReport() {
            alert('Report generation would start. This is a demo.');
        }

        // Create training program
        function createTrainingProgram() {
            alert('Training program creation form would open. This is a demo.');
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
            console.log('Skill gap analysis data refreshed');
        }, 30000);
    </script>
</body>
</html>