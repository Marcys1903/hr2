<?php
// succession_planning.php - Admin Succession Planning Page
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
    <title>Succession Planning | HR2 Talent Platform</title>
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
            --purple: #9C27B0;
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

        .btn-purple {
            background-color: var(--purple);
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

        .status-secure {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-risk {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-critical {
            background-color: #ffebee;
            color: #c62828;
        }

        .status-ready {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-developing {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .status-identified {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        /* Role Criticality Matrix */
        .criticality-matrix {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .matrix-cell {
            background-color: var(--white);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .matrix-cell:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .matrix-cell.high-criticality {
            border-color: var(--danger-red);
            background-color: #ffebee;
        }

        .matrix-cell.medium-criticality {
            border-color: var(--warning-orange);
            background-color: #fff3e0;
        }

        .matrix-cell.low-criticality {
            border-color: var(--success-green);
            background-color: #e8f5e9;
        }

        .matrix-cell.future-criticality {
            border-color: var(--info-blue);
            background-color: #e3f2fd;
        }

        .matrix-title {
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .matrix-count {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* Succession Pipeline */
        .pipeline-container {
            background-color: var(--white);
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .pipeline-stages {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            min-width: 800px;
            position: relative;
        }

        .pipeline-stage {
            flex: 1;
            text-align: center;
            padding: 20px;
            position: relative;
        }

        .pipeline-stage:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -10px;
            width: 40px;
            height: 2px;
            background-color: var(--primary-blue);
            z-index: 1;
        }

        .pipeline-stage:not(:last-child)::before {
            content: '→';
            position: absolute;
            top: 50%;
            right: -25px;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-weight: bold;
            z-index: 2;
        }

        .stage-title {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-gray);
        }

        .stage-candidates {
            min-height: 200px;
        }

        .candidate-card {
            background-color: var(--light-blue);
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-blue);
        }

        .candidate-name {
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .candidate-info {
            font-size: 0.85rem;
            color: #666;
        }

        .candidate-readiness {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            margin-top: 8px;
        }

        /* Talent Gap Analysis */
        .talent-gap-analysis {
            background-color: #fff8e1;
            border-left: 4px solid #FF9800;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .talent-gap-analysis h3 {
            color: #ef6c00;
            margin-bottom: 20px;
        }

        .gap-item {
            padding: 15px;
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

        /* Leadership Development */
        .leadership-development {
            background-color: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .leadership-development h3 {
            color: #1565c0;
            margin-bottom: 20px;
        }

        .development-program {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .program-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .program-title {
            font-weight: 600;
            color: var(--primary-blue);
        }

        /* Risk Assessment */
        .risk-assessment {
            background-color: #ffebee;
            border-left: 4px solid #F44336;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .risk-assessment h3 {
            color: #c62828;
            margin-bottom: 20px;
        }

        .risk-item {
            padding: 15px;
            background-color: white;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .risk-level {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .risk-high {
            background-color: #ffebee;
            color: #c62828;
        }

        .risk-medium {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .risk-low {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        /* Employee Growth */
        .employee-growth {
            background-color: #f3e5f5;
            border-left: 4px solid #9C27B0;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .employee-growth h3 {
            color: #7b1fa2;
            margin-bottom: 20px;
        }

        /* Business Continuity */
        .business-continuity {
            background-color: #e8f5e9;
            border-left: 4px solid #4CAF50;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .business-continuity h3 {
            color: #2e7d32;
            margin-bottom: 20px;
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

        /* Progress Indicators */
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

        .progress-high {
            background-color: var(--danger-red);
        }

        .progress-medium {
            background-color: var(--warning-orange);
        }

        .progress-low {
            background-color: var(--success-green);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
            
            .criticality-matrix {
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

            .pipeline-stages {
                flex-direction: column;
                min-width: auto;
            }

            .pipeline-stage {
                width: 100%;
                margin-bottom: 20px;
            }

            .pipeline-stage:not(:last-child)::after {
                top: auto;
                bottom: -20px;
                left: 50%;
                right: auto;
                width: 2px;
                height: 40px;
                transform: translateX(-50%);
            }

            .pipeline-stage:not(:last-child)::before {
                top: auto;
                bottom: -35px;
                left: 50%;
                right: auto;
                transform: translateX(-50%) rotate(90deg);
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

            .criticality-matrix {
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
                <h1>Succession Planning</h1>
                <p>Identify key roles, develop future leaders, and ensure business continuity</p>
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
                        Dashboard
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=keyroles" class="tab-link <?php echo $active_tab == 'keyroles' ? 'active' : ''; ?>">
                        <i class="fas fa-key tab-icon"></i>
                        Key Roles & Gaps
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=leadership" class="tab-link <?php echo $active_tab == 'leadership' ? 'active' : ''; ?>">
                        <i class="fas fa-users tab-icon"></i>
                        Future Leaders
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=risk" class="tab-link <?php echo $active_tab == 'risk' ? 'active' : ''; ?>">
                        <i class="fas fa-shield-alt tab-icon"></i>
                        Risk Reduction
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=growth" class="tab-link <?php echo $active_tab == 'growth' ? 'active' : ''; ?>">
                        <i class="fas fa-seedling tab-icon"></i>
                        Employee Growth
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=continuity" class="tab-link <?php echo $active_tab == 'continuity' ? 'active' : ''; ?>">
                        <i class="fas fa-project-diagram tab-icon"></i>
                        Business Continuity
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=pipeline" class="tab-link <?php echo $active_tab == 'pipeline' ? 'active' : ''; ?>">
                        <i class="fas fa-sitemap tab-icon"></i>
                        Talent Pipeline
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Dashboard -->
        <div id="tab-dashboard" class="tab-content <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-line"></i> Succession Planning Dashboard</h2>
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
                    <h3><i class="fas fa-key"></i> Critical Roles</h3>
                    <p>Positions critical to organizational success</p>
                    <div class="card-stats">
                        <div class="stat-number">24</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-exclamation-triangle"></i> 3 at risk
                            </div>
                            <div class="stat-label">Require succession plans</div>
                        </div>
                    </div>
                    <div class="stat-label">85% covered by succession plans</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Successors Identified</h3>
                    <p>Internal candidates prepared for key roles</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 22%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Average 2.5 successors per critical role</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-shield-alt"></i> Risk Coverage</h3>
                    <p>Critical roles with emergency coverage</p>
                    <div class="card-stats">
                        <div class="stat-number">78%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">improvement</div>
                        </div>
                    </div>
                    <div class="stat-label">Reduced organizational risk</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Development Plans</h3>
                    <p>Active leadership development plans</p>
                    <div class="card-stats">
                        <div class="stat-number">89</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 32%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Future leaders in development</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Succession Readiness by Department</h3>
                    <canvas id="readinessChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Critical Role Coverage</h3>
                    <canvas id="coverageChart" height="250"></canvas>
                </div>
            </div>

            <!-- Risk Overview -->
            <div class="risk-assessment">
                <h3><i class="fas fa-exclamation-triangle"></i> High-Risk Areas Requiring Attention</h3>
                
                <div class="risk-item">
                    <div>
                        <strong>Director of Merchandising</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Only 1 identified successor at 60% readiness
                        </div>
                    </div>
                    <span class="risk-level risk-high">High Risk</span>
                </div>
                
                <div class="risk-item">
                    <div>
                        <strong>Senior Buyer (Procurement)</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            No identified successors for specialized role
                        </div>
                    </div>
                    <span class="risk-level risk-high">Critical Risk</span>
                </div>
                
                <div class="risk-item">
                    <div>
                        <strong>E-commerce Manager</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Emerging role with limited internal talent
                        </div>
                    </div>
                    <span class="risk-level risk-medium">Medium Risk</span>
                </div>
            </div>

            <!-- Recent Succession Activity -->
            <h3><i class="fas fa-history"></i> Recent Succession Planning Activity</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Action</th>
                        <th>Successors Added</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Merchandising Manager</td>
                        <td>Merchandising</td>
                        <td>Succession Plan Updated</td>
                        <td>3 new successors identified</td>
                        <td>2024-03-15</td>
                        <td><span class="status-badge status-secure">Secure</span></td>
                    </tr>
                    <tr>
                        <td>Senior Buyer</td>
                        <td>Procurement</td>
                        <td>Risk Identified</td>
                        <td>0 successors</td>
                        <td>2024-03-14</td>
                        <td><span class="status-badge status-critical">Critical</span></td>
                    </tr>
                    <tr>
                        <td>Marketing Director</td>
                        <td>Marketing</td>
                        <td>Development Plan Created</td>
                        <td>2 successors in development</td>
                        <td>2024-03-13</td>
                        <td><span class="status-badge status-developing">Developing</span></td>
                    </tr>
                    <tr>
                        <td>Operations Manager</td>
                        <td>Operations</td>
                        <td>Emergency Coverage Established</td>
                        <td>Backup team assigned</td>
                        <td>2024-03-12</td>
                        <td><span class="status-badge status-secure">Secure</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Key Roles & Gaps -->
        <div id="tab-keyroles" class="tab-content <?php echo $active_tab == 'keyroles' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-key"></i> Identify Key Roles and Talent Gaps</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Gap Analysis
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Critical Role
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
                        <option>Procurement</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Criticality Level</label>
                    <select>
                        <option>All Levels</option>
                        <option>High Criticality</option>
                        <option>Medium Criticality</option>
                        <option>Low Criticality</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Succession Status</label>
                    <select>
                        <option>All Status</option>
                        <option>No Successors</option>
                        <option>Developing Successors</option>
                        <option>Ready Successors</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Analyze
                    </button>
                </div>
            </div>

            <!-- Criticality Matrix -->
            <h3><i class="fas fa-th"></i> Role Criticality Matrix</h3>
            <p>Pinpoints which positions are critical to the organization's success</p>
            
            <div class="criticality-matrix">
                <div class="matrix-cell high-criticality">
                    <div class="matrix-title">High Criticality</div>
                    <div class="matrix-count">8</div>
                    <div class="matrix-desc">Critical roles with high business impact</div>
                    <div style="margin-top: 10px; font-size: 0.9rem;">
                        <span style="color: var(--danger-red);">3 at risk</span>
                    </div>
                </div>
                
                <div class="matrix-cell medium-criticality">
                    <div class="matrix-title">Medium Criticality</div>
                    <div class="matrix-count">12</div>
                    <div class="matrix-desc">Important roles with moderate impact</div>
                    <div style="margin-top: 10px; font-size: 0.9rem;">
                        <span style="color: var(--warning-orange);">5 developing</span>
                    </div>
                </div>
                
                <div class="matrix-cell low-criticality">
                    <div class="matrix-title">Low Criticality</div>
                    <div class="matrix-count">4</div>
                    <div class="matrix-desc">Roles with established backups</div>
                    <div style="margin-top: 10px; font-size: 0.9rem;">
                        <span style="color: var(--success-green);">All covered</span>
                    </div>
                </div>
                
                <div class="matrix-cell future-criticality">
                    <div class="matrix-title">Future Critical</div>
                    <div class="matrix-count">3</div>
                    <div class="matrix-desc">Emerging roles for digital transformation</div>
                    <div style="margin-top: 10px; font-size: 0.9rem;">
                        <span style="color: var(--info-blue);">Talent gaps identified</span>
                    </div>
                </div>
            </div>

            <!-- Talent Gap Analysis -->
            <div class="talent-gap-analysis">
                <h3><i class="fas fa-search"></i> Talent Gap Analysis</h3>
                <p>Recognizes potential talent shortages or areas where leadership or skills might be lacking:</p>
                
                <div class="gap-item">
                    <div>
                        <strong>Digital Merchandising Expertise</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Limited internal talent for e-commerce and digital transformation roles
                        </div>
                    </div>
                    <span class="gap-severity gap-high">High Priority</span>
                </div>
                
                <div class="gap-item">
                    <div>
                        <strong>Data Analytics Leadership</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Need for leaders who can drive data-driven decision making
                        </div>
                    </div>
                    <span class="gap-severity gap-high">High Priority</span>
                </div>
                
                <div class="gap-item">
                    <div>
                        <strong>Specialized Procurement Skills</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Limited successors for specialized buying roles
                        </div>
                    </div>
                    <span class="gap-severity gap-medium">Medium Priority</span>
                </div>
            </div>

            <!-- Critical Roles Table -->
            <h3><i class="fas fa-list-alt"></i> Critical Roles Analysis</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Critical Role</th>
                        <th>Department</th>
                        <th>Criticality</th>
                        <th>Current Incumbent</th>
                        <th>Successors</th>
                        <th>Readiness</th>
                        <th>Risk Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Director of Merchandising</td>
                        <td>Merchandising</td>
                        <td><span class="status-badge status-critical">High</span></td>
                        <td>Michael Chen</td>
                        <td>3</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 60%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>60%</span>
                            </div>
                        </td>
                        <td><span class="risk-level risk-high">High</span></td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-exclamation-triangle"></i> Address
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Senior Buyer</td>
                        <td>Procurement</td>
                        <td><span class="status-badge status-critical">High</span></td>
                        <td>Robert Wilson</td>
                        <td>0</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 0%; height: 100%; background-color: var(--danger-red); border-radius: 4px;"></div>
                                </div>
                                <span>0%</span>
                            </div>
                        </td>
                        <td><span class="risk-level risk-high">Critical</span></td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-exclamation-triangle"></i> Urgent
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Merchandising Manager</td>
                        <td>Merchandising</td>
                        <td><span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">Medium</span></td>
                        <td>Sarah Johnson (prospective)</td>
                        <td>5</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td><span class="risk-level risk-low">Low</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Secure
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>E-commerce Manager</td>
                        <td>Digital</td>
                        <td><span class="status-badge" style="background-color: #e3f2fd; color: #1565c0;">Future Critical</span></td>
                        <td>New Role</td>
                        <td>2</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 45%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>45%</span>
                            </div>
                        </td>
                        <td><span class="risk-level risk-medium">Medium</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Develop
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Action Plan -->
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin-top: 30px;">
                <h3><i class="fas fa-clipboard-list"></i> Gap Closure Action Plan</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h4>Immediate Actions (0-3 months)</h4>
                        <ul style="margin-left: 20px;">
                            <li>Initiate external search for Senior Buyer backup</li>
                            <li>Accelerate development of Director successors</li>
                            <li>Establish emergency coverage for high-risk roles</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Strategic Actions (3-12 months)</h4>
                        <ul style="margin-left: 20px;">
                            <li>Develop digital merchandising talent pipeline</li>
                            <li>Create rotational programs for cross-training</li>
                            <li>Establish mentorship for future critical roles</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Future Leaders -->
        <div id="tab-leadership" class="tab-content <?php echo $active_tab == 'leadership' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-users"></i> Prepare Future Leaders</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-user-plus"></i> Identify Talent
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-graduation-cap"></i> Create Development Plan
                    </button>
                </div>
            </div>

            <!-- Leadership Development Overview -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user-check"></i> Ready Now</h3>
                    <p>Internal candidates ready for promotion</p>
                    <div class="card-stats">
                        <div class="stat-number">28</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 25%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Meet 90%+ of next role requirements</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-clock"></i> Ready in 1-2 Years</h3>
                    <p>Candidates developing for leadership</p>
                    <div class="card-stats">
                        <div class="stat-number">45</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">In leadership development programs</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-seedling"></i> High Potentials</h3>
                    <p>Employees identified as future leaders</p>
                    <div class="card-stats">
                        <div class="stat-number">36</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Accelerated development paths</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> Development Progress</h3>
                    <p>Leadership competencies developed</p>
                    <div class="card-stats">
                        <div class="stat-number">78%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 12%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Average competency improvement</div>
                </div>
            </div>

            <!-- Leadership Development Programs -->
            <div class="leadership-development">
                <h3><i class="fas fa-graduation-cap"></i> Leadership Development Programs</h3>
                <p>Provides training, mentoring, and development programs tailored to future leadership needs:</p>
                
                <div class="development-program">
                    <div class="program-header">
                        <div class="program-title">Emerging Leaders Program</div>
                        <span class="status-badge status-ready">Active</span>
                    </div>
                    <p>12-month program for high-potential employees targeting management roles within 2-3 years.</p>
                    <div style="display: flex; gap: 20px; margin-top: 15px; font-size: 0.9rem;">
                        <span><i class="fas fa-users"></i> 15 participants</span>
                        <span><i class="fas fa-clock"></i> 12 months duration</span>
                        <span><i class="fas fa-chart-line"></i> 85% completion rate</span>
                    </div>
                    <div class="section-actions" style="margin-top: 15px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View Participants
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit Program
                        </button>
                    </div>
                </div>
                
                <div class="development-program">
                    <div class="program-header">
                        <div class="program-title">Executive Mentorship Program</div>
                        <span class="status-badge status-ready">Active</span>
                    </div>
                    <p>Pairs senior leaders with high-potential successors for knowledge transfer and career guidance.</p>
                    <div style="display: flex; gap: 20px; margin-top: 15px; font-size: 0.9rem;">
                        <span><i class="fas fa-users"></i> 8 mentor-mentee pairs</span>
                        <span><i class="fas fa-clock"></i> 6 months duration</span>
                        <span><i class="fas fa-chart-line"></i> 92% satisfaction</span>
                    </div>
                    <div class="section-actions" style="margin-top: 15px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View Pairs
                        </button>
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit Program
                        </button>
                    </div>
                </div>
                
                <div class="development-program">
                    <div class="program-header">
                        <div class="program-title">Digital Leadership Academy</div>
                        <span class="status-badge status-developing">In Development</span>
                    </div>
                    <p>Prepares leaders for digital transformation with focus on data analytics and e-commerce.</p>
                    <div style="display: flex; gap: 20px; margin-top: 15px; font-size: 0.9rem;">
                        <span><i class="fas fa-users"></i> Planned: 20 participants</span>
                        <span><i class="fas fa-clock"></i> 9 months duration</span>
                        <span><i class="fas fa-calendar"></i> Starts Q3 2024</span>
                    </div>
                    <div class="section-actions" style="margin-top: 15px;">
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Finalize Program
                        </button>
                    </div>
                </div>
            </div>

            <!-- Successor Pipeline -->
            <h3><i class="fas fa-sitemap"></i> Successor Pipeline for Critical Roles</h3>
            
            <div class="pipeline-container">
                <h4>Director of Merchandising Succession Pipeline</h4>
                <p>Develops internal candidates to step into key roles:</p>
                
                <div class="pipeline-stages">
                    <div class="pipeline-stage">
                        <div class="stage-title">Ready Now</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">John Smith</div>
                                <div class="candidate-info">Current: Senior Merchandiser</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 85%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pipeline-stage">
                        <div class="stage-title">Ready in 1-2 Years</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">Sarah Johnson</div>
                                <div class="candidate-info">Current: Merchandiser</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 65%</span>
                                </div>
                            </div>
                            <div class="candidate-card">
                                <div class="candidate-name">David Brown</div>
                                <div class="candidate-info">Current: Marketing Manager</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 60%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pipeline-stage">
                        <div class="stage-title">High Potentials (2-3 Years)</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">Emma Wilson</div>
                                <div class="candidate-info">Current: Junior Merchandiser</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 45%</span>
                                </div>
                            </div>
                            <div class="candidate-card">
                                <div class="candidate-name">Lisa Martinez</div>
                                <div class="candidate-info">Current: Buyer</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 40%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Individual Development Plans -->
            <h3><i class="fas fa-user-graduate"></i> Individual Leadership Development Plans</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Current Role</th>
                        <th>Target Role</th>
                        <th>Development Program</th>
                        <th>Mentor</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>Director of Merchandising</td>
                        <td>Executive Mentorship</td>
                        <td>Michael Chen</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>Merchandising Manager</td>
                        <td>Emerging Leaders Program</td>
                        <td>John Smith</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 65%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>65%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>Senior Merchandiser</td>
                        <td>High Potential Track</td>
                        <td>Sarah Johnson</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 45%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>45%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View Plan
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Risk Reduction -->
        <div id="tab-risk" class="tab-content <?php echo $active_tab == 'risk' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-shield-alt"></i> Reduce Organizational Risk</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-chart-bar"></i> Risk Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-user-shield"></i> Assign Emergency Coverage
                    </button>
                </div>
            </div>

            <!-- Risk Overview -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-triangle"></i> High-Risk Roles</h3>
                    <p>Roles with no identified successors</p>
                    <div class="card-stats">
                        <div class="stat-number">3</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-up"></i> 1 new risk
                            </div>
                            <div class="stat-label">Require immediate attention</div>
                        </div>
                    </div>
                    <div class="stat-label">Business operations at risk</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-clock"></i> Emergency Coverage</h3>
                    <p>Critical roles with interim backups</p>
                    <div class="card-stats">
                        <div class="stat-number">78%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">improvement</div>
                        </div>
                    </div>
                    <div class="stat-label">Ensures business continuity</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-business-time"></i> Recovery Time</h3>
                    <p>Average time to fill critical role</p>
                    <div class="card-stats">
                        <div class="stat-number">45 days</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-down"></i> 15 days
                            </div>
                            <div class="stat-label">improvement</div>
                        </div>
                    </div>
                    <div class="stat-label">Reduced disruption impact</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-balance-scale"></i> Risk Mitigation</h3>
                    <p>Succession plans reducing business risk</p>
                    <div class="card-stats">
                        <div class="stat-number">$2.8M</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 35%
                            </div>
                            <div class="stat-label">risk reduction value</div>
                        </div>
                    </div>
                    <div class="stat-label">Estimated cost avoidance</div>
                </div>
            </div>

            <!-- Risk Assessment -->
            <div class="risk-assessment">
                <h3><i class="fas fa-clipboard-check"></i> Organizational Risk Assessment</h3>
                <p>Ensures business operations aren't disrupted when someone leaves:</p>
                
                <div class="risk-item">
                    <div>
                        <strong>Single Point of Failure - Senior Buyer</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Specialized procurement knowledge concentrated in one person
                        </div>
                        <div style="font-size: 0.85rem; color: #c62828; margin-top: 8px;">
                            <i class="fas fa-exclamation-circle"></i>
                            Impact: Procurement delays, vendor relationship disruption
                        </div>
                    </div>
                    <span class="risk-level risk-high">Critical Risk</span>
                </div>
                
                <div class="risk-item">
                    <div>
                        <strong>Knowledge Concentration - Director of Merchandising</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Strategic relationships and institutional knowledge with one person
                        </div>
                        <div style="font-size: 0.85rem; color: #ef6c00; margin-top: 8px;">
                            <i class="fas fa-exclamation-circle"></i>
                            Impact: Strategic disruption, client relationship risk
                        </div>
                    </div>
                    <span class="risk-level risk-high">High Risk</span>
                </div>
                
                <div class="risk-item">
                    <div>
                        <strong>Emerging Skill Gap - Digital Expertise</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            Limited internal talent for digital transformation roles
                        </div>
                        <div style="font-size: 0.85rem; color: #ef6c00; margin-top: 8px;">
                            <i class="fas fa-exclamation-circle"></i>
                            Impact: Delayed digital initiatives, competitive disadvantage
                        </div>
                    </div>
                    <span class="risk-level risk-medium">Medium Risk</span>
                </div>
            </div>

            <!-- Emergency Coverage Plans -->
            <h3><i class="fas fa-first-aid"></i> Emergency Coverage Plans</h3>
            <p>Minimizes the negative impact of sudden departures in crucial roles:</p>
            
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-user-shield"></i> Director of Merchandising - Emergency Coverage Plan</h4>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h5>Immediate Backup (Day 1-30)</h5>
                        <ul style="margin-left: 20px;">
                            <li><strong>Interim Leader:</strong> John Smith (Senior Merchandiser)</li>
                            <li><strong>Support Team:</strong> Sarah Johnson, David Brown</li>
                            <li><strong>External Support:</strong> Interim consultant on retainer</li>
                            <li><strong>Knowledge Transfer:</strong> Weekly leadership meetings</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Transition Plan (30-90 days)</h5>
                        <ul style="margin-left: 20px;">
                            <li><strong>Permanent Successor:</strong> Internal promotion or external hire</li>
                            <li><strong>Training Period:</strong> 60-day transition with current Director</li>
                            <li><strong>Stakeholder Communication:</strong> Pre-approved messaging</li>
                            <li><strong>Business Continuity:</strong> Key processes documented</li>
                        </ul>
                    </div>
                </div>
                
                <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid var(--medium-gray);">
                    <h5>Risk Mitigation Measures</h5>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                        <span class="status-badge" style="background-color: #e8f5e9; color: #2e7d32;">Documented Processes</span>
                        <span class="status-badge" style="background-color: #e8f5e9; color: #2e7d32;">Cross-Trained Team</span>
                        <span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">External Backup Ready</span>
                        <span class="status-badge" style="background-color: #e8f5e9; color: #2e7d32;">Successor Identified</span>
                    </div>
                </div>
            </div>

            <!-- Risk Mitigation Progress -->
            <h3><i class="fas fa-chart-line"></i> Risk Mitigation Progress</h3>
            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Critical Role Coverage</span>
                        <span class="progress-percentage">78%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-medium" style="width: 78%"></div>
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Emergency Plan Completion</span>
                        <span class="progress-percentage">65%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-medium" style="width: 65%"></div>
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Knowledge Documentation</span>
                        <span class="progress-percentage">45%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-high" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <!-- Risk Mitigation Actions -->
            <h3><i class="fas fa-tasks"></i> Risk Mitigation Action Items</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Risk Area</th>
                        <th>Mitigation Action</th>
                        <th>Owner</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Risk Reduction</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senior Buyer Single Point of Failure</td>
                        <td>Cross-train merchandising staff on procurement basics</td>
                        <td>Robert Wilson</td>
                        <td>2024-04-30</td>
                        <td><span class="status-badge status-developing">In Progress</span></td>
                        <td><span style="color: var(--warning-orange);">Medium</span></td>
                    </tr>
                    <tr>
                        <td>Director Knowledge Concentration</td>
                        <td>Document strategic relationships and processes</td>
                        <td>Michael Chen</td>
                        <td>2024-05-15</td>
                        <td><span class="status-badge status-identified">Not Started</span></td>
                        <td><span style="color: var(--danger-red);">High</span></td>
                    </tr>
                    <tr>
                        <td>Digital Skills Gap</td>
                        <td>Launch Digital Leadership Academy</td>
                        <td>HR Development</td>
                        <td>2024-07-01</td>
                        <td><span class="status-badge status-developing">Planning</span></td>
                        <td><span style="color: var(--warning-orange);">Medium</span></td>
                    </tr>
                    <tr>
                        <td>Emergency Coverage Gaps</td>
                        <td>Assign interim backups for all critical roles</td>
                        <td>Department Heads</td>
                        <td>2024-04-15</td>
                        <td><span class="status-badge status-ready">75% Complete</span></td>
                        <td><span style="color: var(--success-green);">High</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 5: Employee Growth -->
        <div id="tab-growth" class="tab-content <?php echo $active_tab == 'growth' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-seedling"></i> Support Employee Growth</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-chart-line"></i> Growth Analytics
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-road"></i> Link to Career Paths
                    </button>
                </div>
            </div>

            <!-- Employee Growth Overview -->
            <div class="employee-growth">
                <h3><i class="fas fa-chart-line"></i> Employee Growth Impact</h3>
                <p>Employees see opportunities for advancement, which can boost engagement and retention:</p>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h4>Engagement Impact</h4>
                        <div style="background-color: white; padding: 20px; border-radius: 8px; margin-top: 15px;">
                            <div class="stat-number" style="color: var(--success-green);">4.2</div>
                            <div class="stat-label">Engagement Score (with succession plan)</div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 0.8 higher than average
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4>Retention Impact</h4>
                        <div style="background-color: white; padding: 20px; border-radius: 8px; margin-top: 15px;">
                            <div class="stat-number" style="color: var(--success-green);">24%</div>
                            <div class="stat-label">Higher retention rate</div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> vs employees without growth path
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Succession-Career Path Connection -->
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 25px 0;">
                <h3><i class="fas fa-link"></i> Succession Planning Connects with Career Pathing</h3>
                <p><strong>Key Connection:</strong> Succession planning prepares employees for the roles they aspire to by identifying development needs early and creating clear pathways.</p>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h4><i class="fas fa-user-check"></i> For Employees</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Clear visibility into future opportunities</li>
                            <li>Personalized development plans</li>
                            <li>Mentorship from current leaders</li>
                            <li>Accelerated career progression</li>
                            <li>Increased job security and satisfaction</li>
                        </ul>
                    </div>
                    <div>
                        <h4><i class="fas fa-building"></i> For Organization</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Reduced recruitment costs</li>
                            <li>Faster internal promotions</li>
                            <li>Higher employee engagement</li>
                            <li>Better retention of top talent</li>
                            <li>Stronger employer brand</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Employee Success Stories -->
            <h3><i class="fas fa-trophy"></i> Employee Success Stories</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 20px 0;">
                <div style="background-color: white; border-radius: 8px; padding: 25px; box-shadow: var(--shadow);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background-color: var(--primary-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">JS</div>
                        <div>
                            <h4 style="margin-bottom: 5px;">John Smith</h4>
                            <p style="color: #666; font-size: 0.9rem;">Merchandising Manager</p>
                        </div>
                    </div>
                    <p><strong>Succession Journey:</strong> Junior Merchandiser → Merchandiser → Senior → Manager</p>
                    <p><strong>Development:</strong> 3-year leadership development program with executive mentorship</p>
                    <p><strong>Quote:</strong> "Knowing there was a clear path to leadership kept me motivated and committed to developing the necessary skills."</p>
                </div>
                
                <div style="background-color: white; border-radius: 8px; padding: 25px; box-shadow: var(--shadow);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background-color: var(--primary-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">SJ</div>
                        <div>
                            <h4 style="margin-bottom: 5px;">Sarah Johnson</h4>
                            <p style="color: #666; font-size: 0.9rem;">Senior Merchandiser</p>
                        </div>
                    </div>
                    <p><strong>Succession Journey:</strong> Merchandiser → Senior Merchandiser (in progress)</p>
                    <p><strong>Development:</strong> Emerging Leaders Program with targeted skill development</p>
                    <p><strong>Quote:</strong> "The succession plan gave me confidence that the company was investing in my growth and had a role for me to grow into."</p>
                </div>
            </div>

            <!-- Employee Growth Opportunities -->
            <h3><i class="fas fa-bullseye"></i> Employee Growth Opportunities from Succession Planning</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Current Role</th>
                        <th>Succession Target</th>
                        <th>Growth Opportunity</th>
                        <th>Timeline</th>
                        <th>Engagement Impact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>Senior Merchandiser</td>
                        <td>Leadership development, strategic skills</td>
                        <td>6-9 months</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>High</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-road"></i> View Path
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>Merchandiser</td>
                        <td>Skill development, increased responsibility</td>
                        <td>3-6 months</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 90%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>Very High</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-road"></i> View Path
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>David Brown</td>
                        <td>Marketing Manager</td>
                        <td>Director of Merchandising (cross-functional)</td>
                        <td>Broadened expertise, executive preparation</td>
                        <td>12-18 months</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 75%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>Medium</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-road"></i> View Path
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Growth Metrics -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Employee Engagement by Succession Status</h3>
                    <canvas id="engagementChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Retention Rate Comparison</h3>
                    <canvas id="retentionComparisonChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Tab 6: Business Continuity -->
        <div id="tab-continuity" class="tab-content <?php echo $active_tab == 'continuity' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-project-diagram"></i> Maintain Business Continuity</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Continuity Plan
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Update Strategy Alignment
                    </button>
                </div>
            </div>

            <!-- Business Continuity Overview -->
            <div class="business-continuity">
                <h3><i class="fas fa-shield-alt"></i> Business Continuity through Succession Planning</h3>
                <p>Keeps the organization aligned with long-term goals, ensuring leadership and talent pipelines match strategic plans:</p>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h4>Strategic Alignment</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Leadership pipeline matches 3-year strategic plan</li>
                            <li>Talent development aligned with digital transformation</li>
                            <li>Succession plans support market expansion goals</li>
                            <li>Critical roles defined by strategic importance</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Continuity Measures</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Emergency coverage for all critical roles</li>
                            <li>Documented processes and knowledge transfer</li>
                            <li>Cross-trained teams for key functions</li>
                            <li>Regular succession plan testing and updates</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Strategic Alignment -->
            <h3><i class="fas fa-bullseye"></i> Strategic Alignment Analysis</h3>
            
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-chart-line"></i> Digital Transformation Strategy (2024-2026)</h4>
                <p><strong>Strategic Goal:</strong> Become data-driven organization with strong e-commerce presence</p>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h5>Required Leadership Capabilities</h5>
                        <ul style="margin-left: 20px;">
                            <li>Data Analytics Expertise</li>
                            <li>Digital Platform Management</li>
                            <li>E-commerce Strategy</li>
                            <li>Change Management</li>
                            <li>Innovation Leadership</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Current Succession Pipeline Gaps</h5>
                        <ul style="margin-left: 20px;">
                            <li>Limited data analytics leaders</li>
                            <li>Emerging digital skills in pipeline</li>
                            <li>E-commerce expertise needs development</li>
                            <li>Change management capability building</li>
                        </ul>
                    </div>
                </div>
                
                <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid var(--medium-gray);">
                    <h5>Alignment Actions Required</h5>
                    <ol style="margin-left: 20px; margin-top: 10px;">
                        <li>Launch Digital Leadership Academy (Q3 2024)</li>
                        <li>Develop data analytics talent pipeline (2024-2025)</li>
                        <li>Create cross-functional digital experience rotations</li>
                        <li>Establish external partnerships for specialized skills</li>
                    </ol>
                </div>
            </div>

            <!-- Continuity Readiness -->
            <h3><i class="fas fa-check-circle"></i> Business Continuity Readiness</h3>
            
            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Critical Role Emergency Coverage</span>
                        <span class="progress-percentage">78%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-medium" style="width: 78%"></div>
                    </div>
                    <div style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                        22% of critical roles lack immediate backup coverage
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Knowledge Documentation</span>
                        <span class="progress-percentage">45%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-high" style="width: 45%"></div>
                    </div>
                    <div style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                        Critical institutional knowledge needs documentation
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Succession Plan Testing</span>
                        <span class="progress-percentage">30%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill progress-high" style="width: 30%"></div>
                    </div>
                    <div style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                        Limited simulation and testing of succession plans
                    </div>
                </div>
            </div>

            <!-- Continuity Plans by Department -->
            <h3><i class="fas fa-building"></i> Department-Level Continuity Plans</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Critical Roles</th>
                        <th>Emergency Coverage</th>
                        <th>Knowledge Transfer</th>
                        <th>Plan Tested</th>
                        <th>Readiness Score</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Merchandising</td>
                        <td>8</td>
                        <td>75%</td>
                        <td>40%</td>
                        <td>No</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 65%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>65%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-tools"></i> Improve
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Procurement</td>
                        <td>3</td>
                        <td>33%</td>
                        <td>25%</td>
                        <td>No</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 30%; height: 100%; background-color: var(--danger-red); border-radius: 4px;"></div>
                                </div>
                                <span>30%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-exclamation-triangle"></i> Urgent
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Marketing</td>
                        <td>5</td>
                        <td>80%</td>
                        <td>60%</td>
                        <td>Yes</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Secure
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Operations</td>
                        <td>6</td>
                        <td>83%</td>
                        <td>70%</td>
                        <td>Yes</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 88%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>88%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Secure
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Continuity Testing Schedule -->
            <h3><i class="fas fa-calendar-check"></i> Continuity Plan Testing Schedule</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Test Scenario</th>
                        <th>Department</th>
                        <th>Critical Role Tested</th>
                        <th>Last Test Date</th>
                        <th>Next Test Due</th>
                        <th>Test Results</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sudden Departure - Director Level</td>
                        <td>Merchandising</td>
                        <td>Director of Merchandising</td>
                        <td>2023-11-15</td>
                        <td>2024-05-15</td>
                        <td><span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">Needs Improvement</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-redo"></i> Retest
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emergency Coverage Activation</td>
                        <td>Operations</td>
                        <td>Operations Manager</td>
                        <td>2024-02-28</td>
                        <td>2024-08-28</td>
                        <td><span class="status-badge status-secure">Successful</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-file-alt"></i> Report
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Knowledge Transfer Validation</td>
                        <td>Procurement</td>
                        <td>Senior Buyer</td>
                        <td>Never</td>
                        <td>2024-04-30</td>
                        <td><span class="status-badge status-critical">Not Tested</span></td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-play"></i> Schedule
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 7: Talent Pipeline -->
        <div id="tab-pipeline" class="tab-content <?php echo $active_tab == 'pipeline' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-sitemap"></i> Talent Pipeline Management</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Pipeline Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add to Pipeline
                    </button>
                </div>
            </div>

            <!-- Pipeline Overview -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user-check"></i> Ready Now Pipeline</h3>
                    <p>Candidates ready for immediate promotion</p>
                    <div class="card-stats">
                        <div class="stat-number">28</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 25%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Covers 65% of critical roles</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-clock"></i> 1-2 Year Pipeline</h3>
                    <p>Candidates developing for future roles</p>
                    <div class="card-stats">
                        <div class="stat-number">45</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Future leadership candidates</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-seedling"></i> High Potential Pipeline</h3>
                    <p>Early-career high potentials</p>
                    <div class="card-stats">
                        <div class="stat-number">36</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Long-term leadership development</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exchange-alt"></i> Cross-Functional Pipeline</h3>
                    <p>Candidates for lateral moves</p>
                    <div class="card-stats">
                        <div class="stat-number">24</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 32%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Broadening experience base</div>
                </div>
            </div>

            <!-- Pipeline Visualization -->
            <div class="pipeline-container">
                <h3><i class="fas fa-project-diagram"></i> Merchandising Leadership Pipeline</h3>
                
                <div class="pipeline-stages">
                    <div class="pipeline-stage">
                        <div class="stage-title">Ready Now</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">John Smith</div>
                                <div class="candidate-info">Target: Director of Merchandising</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 85%</span>
                                </div>
                            </div>
                            <div class="candidate-card">
                                <div class="candidate-name">Lisa Martinez</div>
                                <div class="candidate-info">Target: Senior Buyer</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 80%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pipeline-stage">
                        <div class="stage-title">Ready in 1-2 Years</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">Sarah Johnson</div>
                                <div class="candidate-info">Target: Merchandising Manager</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 65%</span>
                                </div>
                            </div>
                            <div class="candidate-card">
                                <div class="candidate-name">David Brown</div>
                                <div class="candidate-info">Target: Cross-functional Leader</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 60%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pipeline-stage">
                        <div class="stage-title">High Potentials (2-3 Years)</div>
                        <div class="stage-candidates">
                            <div class="candidate-card">
                                <div class="candidate-name">Emma Wilson</div>
                                <div class="candidate-info">Target: Senior Merchandiser</div>
                                <div class="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 45%</span>
                                </div>
                            </div>
                            <div class="candidate-card">
                                <div class="candidate-name">Robert Chen</div>
                                <div class="candidate-info">Target: Digital Merchandising Lead</div>
                                <div="candidate-readiness">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Readiness: 40%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pipeline Health Metrics -->
            <h3><i class="fas fa-heartbeat"></i> Pipeline Health Metrics</h3>
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Pipeline Diversity</h3>
                    <canvas id="pipelineDiversityChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Pipeline Movement Rate</h3>
                    <canvas id="pipelineMovementChart" height="250"></canvas>
                </div>
            </div>

            <!-- Pipeline Candidates -->
            <h3><i class="fas fa-users"></i> Pipeline Candidate Management</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Current Role</th>
                        <th>Pipeline Stage</th>
                        <th>Target Role</th>
                        <th>Readiness</th>
                        <th>Development Needs</th>
                        <th>Timeline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>Ready Now</td>
                        <td>Director of Merchandising</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td>Executive presentation skills</td>
                        <td>Immediate</td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Promote
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>1-2 Years</td>
                        <td>Merchandising Manager</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 65%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>65%</span>
                            </div>
                        </td>
                        <td>Strategic planning, data analysis</td>
                        <td>6-12 months</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Develop
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>High Potential</td>
                        <td>Senior Merchandiser</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 45%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>45%</span>
                            </div>
                        </td>
                        <td>Product knowledge, basic analytics</td>
                        <td>2-3 years</td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-seedling"></i> Nurture
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Pipeline Development Programs -->
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin-top: 30px;">
                <h3><i class="fas fa-graduation-cap"></i> Pipeline Development Programs</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4>Accelerated Leadership</h4>
                        <p>Fast-tracks high potentials for critical roles</p>
                        <div class="stat-number" style="font-size: 1.5rem;">12</div>
                        <div class="stat-label">Participants</div>
                    </div>
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4>Cross-Functional Rotation</h4>
                        <p>Develops broad experience for future leaders</p>
                        <div class="stat-number" style="font-size: 1.5rem;">8</div>
                        <div class="stat-label">Active rotations</div>
                    </div>
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4>Digital Leadership Academy</h4>
                        <p>Prepares leaders for digital transformation</p>
                        <div class="stat-number" style="font-size: 1.5rem;">20</div>
                        <div class="stat-label">Planned participants</div>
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
            // Readiness Chart
            const readinessCtx = document.getElementById('readinessChart').getContext('2d');
            new Chart(readinessCtx, {
                type: 'bar',
                data: {
                    labels: ['Merchandising', 'Marketing', 'Sales', 'Operations', 'Procurement', 'Digital'],
                    datasets: [{
                        label: 'Succession Readiness (%)',
                        data: [65, 85, 78, 88, 30, 45],
                        backgroundColor: '#1a4b8c'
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
                            max: 100
                        }
                    }
                }
            });

            // Coverage Chart
            const coverageCtx = document.getElementById('coverageChart').getContext('2d');
            new Chart(coverageCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Fully Covered', 'Partially Covered', 'No Coverage', 'At Risk'],
                    datasets: [{
                        data: [65, 20, 8, 7],
                        backgroundColor: ['#4CAF50', '#FFC107', '#FF9800', '#F44336']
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

            // Engagement Chart
            const engagementCtx = document.getElementById('engagementChart').getContext('2d');
            new Chart(engagementCtx, {
                type: 'bar',
                data: {
                    labels: ['In Succession Pipeline', 'Not in Pipeline', 'High Potential', 'Leadership Program'],
                    datasets: [{
                        label: 'Engagement Score',
                        data: [4.2, 3.4, 4.4, 4.6],
                        backgroundColor: '#00a8a8'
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
                            beginAtZero: false,
                            min: 3,
                            max: 5
                        }
                    }
                }
            });

            // Retention Comparison Chart
            const retentionComparisonCtx = document.getElementById('retentionComparisonChart').getContext('2d');
            new Chart(retentionComparisonCtx, {
                type: 'bar',
                data: {
                    labels: ['With Succession Plan', 'Without Succession Plan', 'High Potential Program'],
                    datasets: [{
                        label: 'Retention Rate (%)',
                        data: [92, 68, 95],
                        backgroundColor: ['#1a4b8c', '#FF9800', '#4CAF50']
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
                            max: 100
                        }
                    }
                }
            });

            // Pipeline Diversity Chart
            const pipelineDiversityCtx = document.getElementById('pipelineDiversityChart').getContext('2d');
            new Chart(pipelineDiversityCtx, {
                type: 'pie',
                data: {
                    labels: ['Merchandising', 'Marketing', 'Operations', 'Cross-Functional', 'Digital'],
                    datasets: [{
                        data: [35, 20, 25, 12, 8],
                        backgroundColor: ['#1a4b8c', '#00a8a8', '#4CAF50', '#FF9800', '#9C27B0']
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

            // Pipeline Movement Chart
            const pipelineMovementCtx = document.getElementById('pipelineMovementChart').getContext('2d');
            new Chart(pipelineMovementCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Pipeline Promotions',
                        data: [2, 3, 1, 4, 2, 3],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }, {
                        label: 'New Pipeline Additions',
                        data: [5, 4, 6, 3, 7, 5],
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

        // Add critical role
        function addCriticalRole() {
            alert('Critical role addition form would open. This is a demo.');
        }

        // Create development plan
        function createDevelopmentPlan() {
            alert('Development plan creation form would open. This is a demo.');
        }

        // Assign emergency coverage
        function assignEmergencyCoverage() {
            alert('Emergency coverage assignment interface would open. This is a demo.');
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
            console.log('Succession planning data refreshed');
        }, 30000);
    </script>
</body>
</html>