<?php
// career_paths.php - Admin Career Paths Management Page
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
    <title>Career Paths | HR2 Talent Platform</title>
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

        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-draft {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .status-archived {
            background-color: #f5f5f5;
            color: #616161;
        }

        .status-ready {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-completed {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        /* Career Path Visualization */
        .career-path-visualization {
            background-color: var(--white);
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .path-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            min-width: 800px;
            position: relative;
        }

        .path-stage {
            flex: 1;
            text-align: center;
            padding: 20px;
            position: relative;
        }

        .path-stage:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -10px;
            width: 40px;
            height: 2px;
            background-color: var(--primary-blue);
            z-index: 1;
        }

        .path-stage:not(:last-child)::before {
            content: '→';
            position: absolute;
            top: 50%;
            right: -25px;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-weight: bold;
            z-index: 2;
        }

        .stage-card {
            background-color: var(--light-blue);
            border-radius: 8px;
            padding: 20px;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 2px solid var(--primary-blue);
            transition: var(--transition);
        }

        .stage-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(26, 75, 140, 0.2);
        }

        .stage-title {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .stage-info {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }

        .stage-employees {
            font-size: 0.8rem;
            color: var(--primary-blue);
            font-weight: 500;
        }

        /* Path Options */
        .path-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .path-option-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 25px;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary-blue);
            transition: var(--transition);
        }

        .path-option-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .path-option-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .path-option-title {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 1.1rem;
        }

        .path-option-type {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }

        .path-option-details {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #666;
        }

        .path-option-details span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .path-option-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Skill Development */
        .skill-development {
            background-color: #e8f5e9;
            border-left: 4px solid #4CAF50;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .skill-development h3 {
            color: #2e7d32;
            margin-bottom: 20px;
        }

        .skill-item {
            padding: 15px;
            background-color: white;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .skill-importance {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .skill-critical {
            background-color: #ffebee;
            color: #c62828;
        }

        .skill-important {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .skill-desirable {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        /* Alignment Cards */
        .alignment-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .alignment-card {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .alignment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .alignment-icon {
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

        /* Engagement Metrics */
        .engagement-metrics {
            background-color: #fff3e0;
            border-left: 4px solid #FF9800;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .engagement-metrics h3 {
            color: #ef6c00;
            margin-bottom: 20px;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .metric-item {
            text-align: center;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .metric-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Performance Integration */
        .performance-integration {
            background-color: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .performance-integration h3 {
            color: #1565c0;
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

            .path-container {
                flex-direction: column;
                min-width: auto;
            }

            .path-stage {
                width: 100%;
                margin-bottom: 20px;
            }

            .path-stage:not(:last-child)::after {
                top: auto;
                bottom: -20px;
                left: 50%;
                right: auto;
                width: 2px;
                height: 40px;
                transform: translateX(-50%);
            }

            .path-stage:not(:last-child)::before {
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

            .path-options {
                grid-template-columns: 1fr;
            }

            .alignment-cards {
                grid-template-columns: 1fr;
            }

            .metric-grid {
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

            .path-option-actions {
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
                <h1>Career Paths</h1>
                <p>Define growth opportunities and align employee development with organizational needs</p>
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
                    <a href="?tab=paths" class="tab-link <?php echo $active_tab == 'paths' ? 'active' : ''; ?>">
                        <i class="fas fa-road tab-icon"></i>
                        Career Paths
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=growth" class="tab-link <?php echo $active_tab == 'growth' ? 'active' : ''; ?>">
                        <i class="fas fa-arrow-up tab-icon"></i>
                        Growth Opportunities
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=alignment" class="tab-link <?php echo $active_tab == 'alignment' ? 'active' : ''; ?>">
                        <i class="fas fa-bullseye tab-icon"></i>
                        Organizational Alignment
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=development" class="tab-link <?php echo $active_tab == 'development' ? 'active' : ''; ?>">
                        <i class="fas fa-graduation-cap tab-icon"></i>
                        Skill Development
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=engagement" class="tab-link <?php echo $active_tab == 'engagement' ? 'active' : ''; ?>">
                        <i class="fas fa-heart tab-icon"></i>
                        Engagement & Retention
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=performance" class="tab-link <?php echo $active_tab == 'performance' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar tab-icon"></i>
                        Performance Integration
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Dashboard -->
        <div id="tab-dashboard" class="tab-content <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-line"></i> Career Paths Dashboard</h2>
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
                    <h3><i class="fas fa-road"></i> Active Career Paths</h3>
                    <p>Defined career progression paths</p>
                    <div class="card-stats">
                        <div class="stat-number">28</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Covering 85% of roles</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Employees on Paths</h3>
                    <p>Employees with assigned career paths</p>
                    <div class="card-stats">
                        <div class="stat-number">856</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 22%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">72% of total workforce</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Development Plans</h3>
                    <p>Active individual development plans</p>
                    <div class="card-stats">
                        <div class="stat-number">342</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Linked to career paths</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-arrow-up"></i> Promotions (YTD)</h3>
                    <p>Employees promoted this year</p>
                    <div class="card-stats">
                        <div class="stat-number">48</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 32%
                            </div>
                            <div class="stat-label">vs last year</div>
                        </div>
                    </div>
                    <div class="stat-label">Following career paths</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Career Path Utilization</h3>
                    <canvas id="pathUtilizationChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Promotion Readiness by Department</h3>
                    <canvas id="promotionReadinessChart" height="250"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <h3><i class="fas fa-history"></i> Recent Career Path Activity</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Action</th>
                        <th>Career Path</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandising</td>
                        <td>Career Path Assigned</td>
                        <td>Merchandiser → Senior Merchandiser</td>
                        <td>2024-03-15</td>
                        <td><span class="status-badge status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Merchandising</td>
                        <td>Promotion Achieved</td>
                        <td>Senior Merchandiser → Manager</td>
                        <td>2024-03-14</td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Marketing</td>
                        <td>Development Plan Created</td>
                        <td>Marketing Specialist → Manager</td>
                        <td>2024-03-13</td>
                        <td><span class="status-badge status-ready">In Progress</span></td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Merchandising</td>
                        <td>Lateral Move Initiated</td>
                        <td>Buyer → Merchandiser</td>
                        <td>2024-03-12</td>
                        <td><span class="status-badge status-active">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Career Paths -->
        <div id="tab-paths" class="tab-content <?php echo $active_tab == 'paths' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-road"></i> Define and Manage Career Paths</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-copy"></i> Duplicate Path
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Path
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
                    <label>Path Status</label>
                    <select>
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Draft</option>
                        <option>Archived</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Career Level</label>
                    <select>
                        <option>All Levels</option>
                        <option>Entry Level</option>
                        <option>Mid Level</option>
                        <option>Senior Level</option>
                        <option>Leadership</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Career Path Visualization -->
            <div class="career-path-visualization">
                <h3><i class="fas fa-project-diagram"></i> Merchandising Career Path</h3>
                <p>Clear progression from entry-level to leadership positions</p>
                
                <div class="path-container">
                    <div class="path-stage">
                        <div class="stage-card">
                            <div class="stage-title">Junior Merchandiser</div>
                            <div class="stage-info">
                                <p>Entry-level position focusing on inventory support and basic product analysis</p>
                                <p><strong>Typical Duration:</strong> 1-2 years</p>
                            </div>
                            <div class="stage-employees">
                                <i class="fas fa-users"></i> 45 employees in this role
                            </div>
                        </div>
                    </div>
                    
                    <div class="path-stage">
                        <div class="stage-card">
                            <div class="stage-title">Merchandiser</div>
                            <div class="stage-info">
                                <p>Core merchandising role with product selection, pricing, and inventory management</p>
                                <p><strong>Typical Duration:</strong> 2-4 years</p>
                            </div>
                            <div class="stage-employees">
                                <i class="fas fa-users"></i> 78 employees in this role
                            </div>
                        </div>
                    </div>
                    
                    <div class="path-stage">
                        <div class="stage-card">
                            <div class="stage-title">Senior Merchandiser</div>
                            <div class="stage-info">
                                <p>Advanced role with category management and strategic decision making</p>
                                <p><strong>Typical Duration:</strong> 3-5 years</p>
                            </div>
                            <div class="stage-employees">
                                <i class="fas fa-users"></i> 32 employees in this role
                            </div>
                        </div>
                    </div>
                    
                    <div class="path-stage">
                        <div class="stage-card">
                            <div class="stage-title">Merchandising Manager</div>
                            <div class="stage-info">
                                <p>Leadership role overseeing merchandising team and strategy</p>
                                <p><strong>Typential Duration:</strong> 4+ years</p>
                            </div>
                            <div class="stage-employees">
                                <i class="fas fa-users"></i> 12 employees in this role
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <button class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Edit This Path
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-eye"></i> View Detailed Progression
                    </button>
                </div>
            </div>

            <!-- Lateral Movement Options -->
            <h3><i class="fas fa-exchange-alt"></i> Lateral Movement Opportunities</h3>
            <p>Employees can transition to related roles to develop broader skills:</p>
            
            <div class="path-options">
                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Merchandiser to Buyer</div>
                            <div class="path-option-type">Lateral Move</div>
                        </div>
                        <span class="status-badge status-active">Available</span>
                    </div>
                    <p>Develops procurement and vendor management skills while leveraging product knowledge.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 6-12 month transition</span>
                        <span><i class="fas fa-users"></i> 5 employees made this move</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-info-circle"></i> Requirements
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-user-check"></i> Match Employees
                        </button>
                    </div>
                </div>

                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Merchandiser to Marketing</div>
                            <div class="path-option-type">Cross-Functional Move</div>
                        </div>
                        <span class="status-badge status-active">Available</span>
                    </div>
                    <p>Transitions to product marketing role, leveraging deep product knowledge for market positioning.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 9-18 month transition</span>
                        <span><i class="fas fa-users"></i> 3 employees made this move</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-info-circle"></i> Requirements
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-user-check"></i> Match Employees
                        </button>
                    </div>
                </div>

                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Senior Merchandiser to Operations</div>
                            <div class="path-option-type">Skill-Based Transition</div>
                        </div>
                        <span class="status-badge status-draft">In Development</span>
                    </div>
                    <p>Leverages inventory management expertise for operations leadership role.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 12-24 month transition</span>
                        <span><i class="fas fa-users"></i> New opportunity</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-secondary btn-sm">
                            <i class="fas fa-info-circle"></i> Requirements
                        </button>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-user-check"></i> Match Employees
                        </button>
                    </div>
                </div>
            </div>

            <!-- All Career Paths -->
            <h3><i class="fas fa-list-alt"></i> All Defined Career Paths</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Career Path</th>
                        <th>Department</th>
                        <th>Stages</th>
                        <th>Employees</th>
                        <th>Avg. Progression Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Merchandising Path</td>
                        <td>Merchandising</td>
                        <td>4</td>
                        <td>167</td>
                        <td>8-10 years</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Marketing Career Path</td>
                        <td>Marketing</td>
                        <td>5</td>
                        <td>89</td>
                        <td>7-9 years</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sales Progression</td>
                        <td>Sales</td>
                        <td>4</td>
                        <td>124</td>
                        <td>6-8 years</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Tech Career Ladder</td>
                        <td>IT</td>
                        <td>6</td>
                        <td>56</td>
                        <td>10-12 years</td>
                        <td><span class="status-badge status-draft">Draft</span></td>
                        <td>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Growth Opportunities -->
        <div id="tab-growth" class="tab-content <?php echo $active_tab == 'growth' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-arrow-up"></i> Identify Growth Opportunities</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Opportunities
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Assign Opportunities
                    </button>
                </div>
            </div>

            <!-- Growth Opportunities Summary -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-arrow-up"></i> Promotion Ready</h3>
                    <p>Employees ready for next-level roles</p>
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
                    <h3><i class="fas fa-exchange-alt"></i> Lateral Move Candidates</h3>
                    <p>Employees suitable for lateral moves</p>
                    <div class="card-stats">
                        <div class="stat-number">45</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Skill-based transitions available</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Development in Progress</h3>
                    <p>Employees developing for next role</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 32%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Active development plans</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-bullseye"></i> High Potential Employees</h3>
                    <p>Employees identified as high potential</p>
                    <div class="card-stats">
                        <div class="stat-number">36</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Accelerated career paths available</div>
                </div>
            </div>

            <!-- Employee Growth Opportunities -->
            <h3><i class="fas fa-user-check"></i> Employee Growth Opportunities</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Current Role</th>
                        <th>Growth Opportunity</th>
                        <th>Type</th>
                        <th>Readiness</th>
                        <th>Timeline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser</td>
                        <td>Senior Merchandiser</td>
                        <td>Promotion</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td>6-9 months</td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Ready
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior Merchandiser</td>
                        <td>Merchandising Manager</td>
                        <td>Promotion</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 78%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>78%</span>
                            </div>
                        </td>
                        <td>9-12 months</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Develop
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>David Brown</td>
                        <td>Merchandiser</td>
                        <td>Buyer</td>
                        <td>Lateral Move</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 65%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>65%</span>
                            </div>
                        </td>
                        <td>12-18 months</td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-exchange-alt"></i> Explore
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior Merchandiser</td>
                        <td>Merchandiser</td>
                        <td>Promotion</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 72%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>72%</span>
                            </div>
                        </td>
                        <td>3-6 months</td>
                        <td>
                            <button class="btn btn-warning btn-sm">
                                <i class="fas fa-graduation-cap"></i> Develop
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Growth Path Recommendations -->
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin-top: 30px;">
                <h3><i class="fas fa-lightbulb"></i> Growth Path Recommendations</h3>
                <p><strong>Key Insight:</strong> 45 merchandising employees have potential for lateral moves to buyer roles, which would:</p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>Develop procurement and vendor management skills</li>
                    <li>Provide cross-functional experience</li>
                    <li>Prepare for senior leadership roles requiring broader expertise</li>
                    <li>Address organizational skill gaps in procurement</li>
                </ul>
                <div style="margin-top: 20px;">
                    <button class="btn btn-primary">
                        <i class="fas fa-users"></i> View All Lateral Move Candidates
                    </button>
                </div>
            </div>
        </div>

        <!-- Tab 4: Organizational Alignment -->
        <div id="tab-alignment" class="tab-content <?php echo $active_tab == 'alignment' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-bullseye"></i> Align Employee Goals with Organizational Needs</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Alignment Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Update Alignment
                    </button>
                </div>
            </div>

            <!-- Alignment Overview -->
            <div class="alignment-cards">
                <div class="alignment-card">
                    <div class="alignment-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Skill Alignment</h3>
                    <div class="stat-number">78%</div>
                    <p>Employee skills match future organizational needs</p>
                    <div class="stat-trend positive" style="margin-top: 10px;">
                        <i class="fas fa-arrow-up"></i> 12% improvement
                    </div>
                </div>

                <div class="alignment-card">
                    <div class="alignment-icon">
                        <i class="fas fa-chess-king"></i>
                    </div>
                    <h3>Succession Coverage</h3>
                    <div class="stat-number">85%</div>
                    <p>Critical roles with identified successors</p>
                    <div class="stat-trend positive" style="margin-top: 10px;">
                        <i class="fas fa-arrow-up"></i> 8% improvement
                    </div>
                </div>

                <div class="alignment-card">
                    <div class="alignment-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Future Readiness</h3>
                    <div class="stat-number">65%</div>
                    <p>Workforce ready for digital transformation</p>
                    <div class="stat-trend negative" style="margin-top: 10px;">
                        <i class="fas fa-arrow-down"></i> 5% gap identified
                    </div>
                </div>

                <div class="alignment-card">
                    <div class="alignment-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3>Role Coverage</h3>
                    <div class="stat-number">92%</div>
                    <p>Current roles aligned with business strategy</p>
                    <div class="stat-trend positive" style="margin-top: 10px;">
                        <i class="fas fa-arrow-up"></i> 15% improvement
                    </div>
                </div>
            </div>

            <!-- Future Talent Needs -->
            <h3><i class="fas fa-crystal-ball"></i> Future Organizational Talent Needs</h3>
            <div style="background-color: #e3f2fd; padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-info-circle"></i> Digital Transformation Impact (Next 3 Years)</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
                    <div>
                        <h5>New Skills Needed</h5>
                        <ul style="margin-left: 20px;">
                            <li>Data Analysis & Analytics</li>
                            <li>Digital Merchandising Tools</li>
                            <li>Automation & AI Literacy</li>
                            <li>E-commerce Expertise</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Roles to Develop</h5>
                        <ul style="margin-left: 20px;">
                            <li>Data-Driven Merchandisers</li>
                            <li>Digital Operations Managers</li>
                            <li>E-commerce Specialists</li>
                            <li>Analytics Team Leaders</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Succession Planning -->
            <h3><i class="fas fa-chess-king"></i> Succession Planning Alignment</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Critical Role</th>
                        <th>Current Incumbent</th>
                        <th>Successors Identified</th>
                        <th>Readiness</th>
                        <th>Timeline</th>
                        <th>Risk Level</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Director of Merchandising</td>
                        <td>Michael Chen</td>
                        <td>3</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 75%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>75%</span>
                            </div>
                        </td>
                        <td>18-24 months</td>
                        <td><span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">Medium</span></td>
                    </tr>
                    <tr>
                        <td>Senior Buyer</td>
                        <td>Robert Wilson</td>
                        <td>2</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 60%; height: 100%; background-color: var(--danger-red); border-radius: 4px;"></div>
                                </div>
                                <span>60%</span>
                            </div>
                        </td>
                        <td>12-18 months</td>
                        <td><span class="status-badge" style="background-color: #ffebee; color: #c62828;">High</span></td>
                    </tr>
                    <tr>
                        <td>Merchandising Manager</td>
                        <td>Sarah Johnson (prospective)</td>
                        <td>5</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td>6-12 months</td>
                        <td><span class="status-badge" style="background-color: #e8f5e9; color: #2e7d32;">Low</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- Skill Gap Alignment -->
            <div class="skill-development">
                <h3><i class="fas fa-exclamation-triangle"></i> Critical Skill Gaps to Address</h3>
                <p>Aligning career paths with organizational needs requires addressing these gaps:</p>
                
                <div class="skill-item">
                    <div>
                        <strong>Data Analysis Skills</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            42 merchandising employees need development for digital transformation
                        </div>
                    </div>
                    <span class="skill-importance skill-critical">Critical</span>
                </div>
                
                <div class="skill-item">
                    <div>
                        <strong>Digital Tools Proficiency</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            45 employees need training for modern merchandising platforms
                        </div>
                    </div>
                    <span class="skill-importance skill-critical">Critical</span>
                </div>
                
                <div class="skill-item">
                    <div>
                        <strong>Strategic Planning</strong>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                            35 high-potential employees need development for leadership roles
                        </div>
                    </div>
                    <span class="skill-importance skill-important">Important</span>
                </div>
            </div>
        </div>

        <!-- Tab 5: Skill Development -->
        <div id="tab-development" class="tab-content <?php echo $active_tab == 'development' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-graduation-cap"></i> Guide Skill Development and Training</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-plus"></i> Add Training Program
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-calendar-alt"></i> Schedule Training
                    </button>
                </div>
            </div>

            <!-- Development Overview -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-book"></i> Required Skills</h3>
                    <p>Skills needed for career progression</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 18%
                            </div>
                            <div class="stat-label">mapped to paths</div>
                        </div>
                    </div>
                    <div class="stat-label">Linked to specific career stages</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-certificate"></i> Required Certifications</h3>
                    <p>Certifications for career advancement</p>
                    <div class="card-stats">
                        <div class="stat-number">24</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 12%
                            </div>
                            <div class="stat-label">new this year</div>
                        </div>
                    </div>
                    <div class="stat-label">Industry-recognized credentials</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-briefcase"></i> Experience Requirements</h3>
                    <p>Practical experience milestones</p>
                    <div class="card-stats">
                        <div class="stat-number">89</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 25%
                            </div>
                            <div class="stat-label">clearly defined</div>
                        </div>
                    </div>
                    <div class="stat-label">Project & leadership experiences</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> Development Progress</h3>
                    <p>Employees actively developing skills</p>
                    <div class="card-stats">
                        <div class="stat-number">342</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 32%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                    <div class="stat-label">Following development plans</div>
                </div>
            </div>

            <!-- Skill Development by Career Stage -->
            <h3><i class="fas fa-road"></i> Skill Development Requirements by Career Stage</h3>
            
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-user-tie"></i> Merchandiser → Senior Merchandiser Development Path</h4>
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
                    <div>
                        <h5>Skills to Develop</h5>
                        <ul style="margin-left: 20px;">
                            <li>Advanced Data Analysis</li>
                            <li>Strategic Planning</li>
                            <li>Vendor Negotiation</li>
                            <li>Team Leadership</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Certifications Required</h5>
                        <ul style="margin-left: 20px;">
                            <li>Advanced Excel Certification</li>
                            <li>Project Management (PMP)</li>
                            <li>Data Analytics Certificate</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Experience Milestones</h5>
                        <ul style="margin-left: 20px;">
                            <li>Lead category management</li>
                            <li>Manage vendor relationships</li>
                            <li>Complete strategic project</li>
                            <li>Mentor junior staff</li>
                        </ul>
                    </div>
                </div>
                
                <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid var(--medium-gray);">
                    <h5>Recommended Training Timeline</h5>
                    <ol style="margin-left: 20px;">
                        <li><strong>Months 1-3:</strong> Advanced Excel & Data Analysis Training</li>
                        <li><strong>Months 4-6:</strong> Strategic Planning Workshop</li>
                        <li><strong>Months 7-9:</strong> Project Management Certification</li>
                        <li><strong>Months 10-12:</strong> Leadership Development Program</li>
                    </ol>
                </div>
            </div>

            <!-- Training Programs -->
            <h3><i class="fas fa-graduation-cap"></i> Recommended Training Programs</h3>
            <div class="path-options">
                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Advanced Excel for Merchandisers</div>
                            <div class="path-option-type">Technical Skill Training</div>
                        </div>
                        <span class="status-badge status-active">Required</span>
                    </div>
                    <p>Essential for data analysis and modern reporting requirements in merchandising roles.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 2 days</span>
                        <span><i class="fas fa-users"></i> 42 employees need</span>
                        <span><i class="fas fa-dollar-sign"></i> $8,500 budget</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-calendar-check"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>

                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Strategic Planning Workshop</div>
                            <div class="path-option-type">Leadership Development</div>
                        </div>
                        <span class="status-badge status-active">Recommended</span>
                    </div>
                    <p>Develops strategic thinking skills needed for senior merchandising and management roles.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 1 day</span>
                        <span><i class="fas fa-users"></i> 35 employees need</span>
                        <span><i class="fas fa-dollar-sign"></i> $5,000 budget</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-calendar-check"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>

                <div class="path-option-card">
                    <div class="path-option-header">
                        <div>
                            <div class="path-option-title">Digital Merchandising Certification</div>
                            <div class="path-option-type">Digital Transformation</div>
                        </div>
                        <span class="status-badge status-active">Required</span>
                    </div>
                    <p>Covers modern digital tools and platforms essential for e-commerce and digital merchandising.</p>
                    <div class="path-option-details">
                        <span><i class="fas fa-clock"></i> 3 days</span>
                        <span><i class="fas fa-users"></i> 45 employees need</span>
                        <span><i class="fas fa-dollar-sign"></i> $12,000 budget</span>
                    </div>
                    <div class="path-option-actions">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-calendar-check"></i> Schedule
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Individual Development Plans -->
            <h3><i class="fas fa-user-graduate"></i> Individual Development Plans</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Career Path</th>
                        <th>Next Role</th>
                        <th>Skills to Develop</th>
                        <th>Training Assigned</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandising Path</td>
                        <td>Senior Merchandiser</td>
                        <td>Data Analysis, Strategic Planning</td>
                        <td>Advanced Excel, Strategy Workshop</td>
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
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Merchandising Path</td>
                        <td>Merchandising Manager</td>
                        <td>Leadership, Budget Management</td>
                        <td>Leadership Program, Finance Training</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 45%; height: 100%; background-color: var(--danger-red); border-radius: 4px;"></div>
                                </div>
                                <span>45%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Merchandising Path</td>
                        <td>Merchandiser</td>
                        <td>Product Knowledge, Basic Analytics</td>
                        <td>Product Training, Excel Basics</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 100px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 80%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>80%</span>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 6: Engagement & Retention -->
        <div id="tab-engagement" class="tab-content <?php echo $active_tab == 'engagement' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-heart"></i> Boost Employee Engagement and Retention</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-chart-bar"></i> Engagement Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-user-check"></i> Retention Analysis
                    </button>
                </div>
            </div>

            <!-- Engagement Metrics -->
            <div class="engagement-metrics">
                <h3><i class="fas fa-chart-line"></i> Career Path Impact on Engagement</h3>
                
                <div class="metric-grid">
                    <div class="metric-item">
                        <div class="metric-value">4.2</div>
                        <div class="metric-label">Engagement Score</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> 0.8 points
                        </div>
                    </div>
                    
                    <div class="metric-item">
                        <div class="metric-value">24%</div>
                        <div class="metric-label">Higher Retention</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> vs no career path
                        </div>
                    </div>
                    
                    <div class="metric-item">
                        <div class="metric-value">87%</div>
                        <div class="metric-label">Satisfaction Rate</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> 15% improvement
                        </div>
                    </div>
                    
                    <div class="metric-item">
                        <div class="metric-value">3.1</div>
                        <div class="metric-label">Years Avg Tenure</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +8 months
                        </div>
                    </div>
                </div>
            </div>

            <!-- Engagement Drivers -->
            <h3><i class="fas fa-bullseye"></i> Career Path Impact on Engagement Drivers</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 20px 0;">
                <div>
                    <h4><i class="fas fa-check-circle" style="color: var(--success-green);"></i> Positive Impacts</h4>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li><strong>Clear Growth Path:</strong> Employees see promotion opportunities</li>
                        <li><strong>Skill Development:</strong> Continuous learning opportunities</li>
                        <li><strong>Goal Alignment:</strong> Personal goals match company needs</li>
                        <li><strong>Recognition:</strong> Progress milestones are celebrated</li>
                        <li><strong>Future Security:</strong> Long-term career planning</li>
                    </ul>
                </div>
                <div>
                    <h4><i class="fas fa-exclamation-triangle" style="color: var(--danger-red);"></i> Retention Risks Without Paths</h4>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li><strong>Career Stagnation:</strong> No visible growth opportunities</li>
                        <li><strong>Skill Obsolescence:</strong> Falling behind industry trends</li>
                        <li><strong>Lack of Purpose:</strong> Unclear how role contributes to growth</li>
                        <li><strong>External Recruitment:</strong> Employees look elsewhere for growth</li>
                        <li><strong>Disengagement:</strong> Reduced motivation and productivity</li>
                    </ul>
                </div>
            </div>

            <!-- Success Stories -->
            <div style="background-color: #e8f5e9; padding: 25px; border-radius: 8px; margin: 25px 0;">
                <h3><i class="fas fa-trophy"></i> Success Stories: Career Path Impact</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <div class="employee-profile">
                            <div class="employee-avatar">JS</div>
                            <div class="employee-info">
                                <h4>John Smith</h4>
                                <p>Merchandising Manager</p>
                            </div>
                        </div>
                        <p><strong>Journey:</strong> Junior Merchandiser → Merchandiser → Senior → Manager</p>
                        <p><strong>Timeline:</strong> 6 years</p>
                        <p><strong>Impact:</strong> 35% revenue growth in managed categories</p>
                    </div>
                    
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <div class="employee-profile">
                            <div class="employee-avatar">SJ</div>
                            <div class="employee-info">
                                <h4>Sarah Johnson</h4>
                                <p>Senior Merchandiser</p>
                            </div>
                        </div>
                        <p><strong>Journey:</strong> Merchandiser → Senior Merchandiser (in progress)</p>
                        <p><strong>Timeline:</strong> 3 years (on track for promotion)</p>
                        <p><strong>Impact:</strong> 25% efficiency improvement in processes</p>
                    </div>
                </div>
            </div>

            <!-- Retention Analysis -->
            <h3><i class="fas fa-chart-pie"></i> Retention Analysis by Career Path Status</h3>
            <div class="charts-container">
                <div class="chart-card">
                    <h3>Retention Rate Comparison</h3>
                    <canvas id="retentionChart" height="250"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Engagement Score by Path Stage</h3>
                    <canvas id="engagementChart" height="250"></canvas>
                </div>
            </div>

            <!-- Employee Feedback -->
            <h3><i class="fas fa-comments"></i> Employee Feedback on Career Paths</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Career Path Stage</th>
                        <th>Feedback</th>
                        <th>Sentiment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser → Senior</td>
                        <td>"Having a clear development plan gives me confidence in my future here."</td>
                        <td><span style="color: var(--success-green);">Very Positive</span></td>
                        <td>2024-03-15</td>
                    </tr>
                    <tr>
                        <td>David Brown</td>
                        <td>Merchandiser</td>
                        <td>"The lateral move options show the company invests in our growth."</td>
                        <td><span style="color: var(--success-green);">Positive</span></td>
                        <td>2024-03-14</td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior → Merchandiser</td>
                        <td>"Knowing exactly what skills I need to develop keeps me motivated."</td>
                        <td><span style="color: var(--success-green);">Very Positive</span></td>
                        <td>2024-03-13</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 7: Performance Integration -->
        <div id="tab-performance" class="tab-content <?php echo $active_tab == 'performance' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Support Performance Management</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-link"></i> Link to Performance
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-target"></i> Set Performance Goals
                    </button>
                </div>
            </div>

            <!-- Performance Integration Overview -->
            <div class="performance-integration">
                <h3><i class="fas fa-link"></i> Career Path Integration with Performance Management</h3>
                <p>Career paths provide structured framework for performance evaluations and goal setting:</p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4><i class="fas fa-bullseye"></i> Goal Alignment</h4>
                        <p>Individual performance goals directly linked to career path progression requirements.</p>
                        <div class="stat-trend positive" style="margin-top: 10px;">
                            <i class="fas fa-check-circle"></i> 85% of goals aligned
                        </div>
                    </div>
                    
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4><i class="fas fa-chart-line"></i> Competency Focus</h4>
                        <p>Performance evaluations assess competencies needed for next career stage.</p>
                        <div class="stat-trend positive" style="margin-top: 10px;">
                            <i class="fas fa-check-circle"></i> 12 core competencies tracked
                        </div>
                    </div>
                    
                    <div style="background-color: white; padding: 20px; border-radius: 8px;">
                        <h4><i class="fas fa-calendar-check"></i> Development Focus</h4>
                        <p>Performance reviews include development planning for career progression.</p>
                        <div class="stat-trend positive" style="margin-top: 10px;">
                            <i class="fas fa-check-circle"></i> 342 development plans active
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Goals by Career Stage -->
            <h3><i class="fas fa-bullseye"></i> Performance Goals Linked to Career Paths</h3>
            
            <div style="background-color: var(--light-blue); padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h4><i class="fas fa-user-tie"></i> Merchandiser Performance Goals (Aligned with Senior Merchandiser Path)</h4>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 20px;">
                    <div>
                        <h5>Business Performance Goals</h5>
                        <ul style="margin-left: 20px;">
                            <li>Achieve 95% inventory accuracy</li>
                            <li>Increase category sales by 15%</li>
                            <li>Reduce stockouts to < 2%</li>
                            <li>Improve margin by 3%</li>
                        </ul>
                    </div>
                    <div>
                        <h5>Development Goals (Career Path)</h5>
                        <ul style="margin-left: 20px;">
                            <li>Complete Advanced Excel training</li>
                            <li>Lead one strategic project</li>
                            <li>Develop vendor negotiation skills</li>
                            <li>Mentor one junior team member</li>
                        </ul>
                    </div>
                </div>
                
                <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid var(--medium-gray);">
                    <h5>Performance Review Focus Areas</h5>
                    <div style="display: flex; gap: 20px; margin-top: 15px;">
                        <span class="status-badge" style="background-color: #e3f2fd; color: #1565c0;">Product Knowledge</span>
                        <span class="status-badge" style="background-color: #e3f2fd; color: #1565c0;">Analytical Skills</span>
                        <span class="status-badge" style="background-color: #e3f2fd; color: #1565c0;">Strategic Thinking</span>
                        <span class="status-badge" style="background-color: #e3f2fd; color: #1565c0;">Leadership Potential</span>
                    </div>
                </div>
            </div>

            <!-- Performance Tracking -->
            <h3><i class="fas fa-chart-line"></i> Performance Tracking Against Career Goals</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Career Path Stage</th>
                        <th>Business Goals</th>
                        <th>Development Goals</th>
                        <th>Overall Performance</th>
                        <th>Promotion Readiness</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandiser → Senior</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 92%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>92%</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 78%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>78%</span>
                            </div>
                        </td>
                        <td><span class="status-badge status-active">Exceeds Expectations</span></td>
                        <td><span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">6-9 months</span></td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-chart-bar"></i> Review
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Smith</td>
                        <td>Senior → Manager</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 88%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>88%</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 65%; height: 100%; background-color: var(--warning-orange); border-radius: 4px;"></div>
                                </div>
                                <span>65%</span>
                            </div>
                        </td>
                        <td><span class="status-badge status-active">Meets Expectations</span></td>
                        <td><span class="status-badge" style="background-color: #fff3e0; color: #ef6c00;">12-18 months</span></td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-chart-bar"></i> Review
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Junior → Merchandiser</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 95%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>95%</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 80px; height: 8px; background-color: var(--medium-gray); border-radius: 4px;">
                                    <div style="width: 85%; height: 100%; background-color: var(--success-green); border-radius: 4px;"></div>
                                </div>
                                <span>85%</span>
                            </div>
                        </td>
                        <td><span class="status-badge status-active">Exceeds Expectations</span></td>
                        <td><span class="status-badge" style="background-color: #e8f5e9; color: #2e7d32;">3-6 months</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Promote
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Performance-Career Integration -->
            <div style="background-color: #f3e5f5; padding: 25px; border-radius: 8px; margin-top: 30px;">
                <h3><i class="fas fa-cogs"></i> Performance-Career Integration Benefits</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
                    <div>
                        <h4><i class="fas fa-check" style="color: var(--success-green);"></i> For Employees</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Clear understanding of performance expectations</li>
                            <li>Development-focused performance reviews</li>
                            <li>Goals aligned with career aspirations</li>
                            <li>Regular feedback on progression readiness</li>
                            <li>Transparent promotion criteria</li>
                        </ul>
                    </div>
                    <div>
                        <h4><i class="fas fa-check" style="color: var(--success-green);"></i> For Organization</h4>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Structured performance evaluation framework</li>
                            <li>Development-oriented management approach</li>
                            <li>Succession planning integration</li>
                            <li>Reduced bias in promotions</li>
                            <li>Data-driven talent decisions</li>
                        </ul>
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
            // Path Utilization Chart
            const pathUtilizationCtx = document.getElementById('pathUtilizationChart').getContext('2d');
            new Chart(pathUtilizationCtx, {
                type: 'doughnut',
                data: {
                    labels: ['On Career Path', 'No Career Path', 'Path in Development'],
                    datasets: [{
                        data: [72, 18, 10],
                        backgroundColor: ['#1a4b8c', '#FF9800', '#00a8a8']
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

            // Promotion Readiness Chart
            const promotionReadinessCtx = document.getElementById('promotionReadinessChart').getContext('2d');
            new Chart(promotionReadinessCtx, {
                type: 'bar',
                data: {
                    labels: ['Merchandising', 'Marketing', 'Sales', 'Operations', 'IT'],
                    datasets: [{
                        label: 'Promotion Ready (%)',
                        data: [28, 22, 35, 18, 15],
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
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // Retention Chart
            const retentionCtx = document.getElementById('retentionChart').getContext('2d');
            new Chart(retentionCtx, {
                type: 'bar',
                data: {
                    labels: ['With Career Path', 'Without Career Path', 'High Potential Program'],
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

            // Engagement Chart
            const engagementCtx = document.getElementById('engagementChart').getContext('2d');
            new Chart(engagementCtx, {
                type: 'line',
                data: {
                    labels: ['Entry Level', 'Intermediate', 'Senior', 'Leadership'],
                    datasets: [{
                        label: 'Engagement Score',
                        data: [3.8, 4.1, 4.3, 4.5],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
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

        // Create new career path
        function createCareerPath() {
            alert('Career path creation form would open. This is a demo.');
        }

        // Assign career path to employee
        function assignCareerPath() {
            alert('Employee assignment interface would open. This is a demo.');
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
            console.log('Career paths data refreshed');
        }, 30000);
    </script>
</body>
</html>