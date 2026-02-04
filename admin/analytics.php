<?php
// analytics.php - Analytics Dashboard Page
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
$submenu = 'Analytics';
$page_title = "Analytics Dashboard | Talent Competency Platform";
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

        /* Analytics Stats */
        .analytics-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card:nth-child(1) {
            border-top: 4px solid var(--primary-blue);
        }

        .stat-card:nth-child(2) {
            border-top: 4px solid var(--accent-teal);
        }

        .stat-card:nth-child(3) {
            border-top: 4px solid #4CAF50;
        }

        .stat-card:nth-child(4) {
            border-top: 4px solid #FF9800;
        }

        .stat-icon {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 2.5rem;
            opacity: 0.1;
            color: var(--primary-blue);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .stat-title {
            color: #666;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            margin-top: auto;
        }

        .stat-trend.positive {
            color: #4CAF50;
        }

        .stat-trend.negative {
            color: #F44336;
        }

        .stat-trend i {
            margin-right: 5px;
        }

        /* Analytics Controls */
        .analytics-controls {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .analytics-controls h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .controls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .control-group {
            display: flex;
            flex-direction: column;
        }

        .control-group label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .control-group select,
        .control-group input {
            padding: 10px 12px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .control-group select:focus,
        .control-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(26, 75, 140, 0.1);
        }

        .controls-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: flex-end;
            margin-top: 20px;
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

        .btn-predictive {
            background-color: var(--accent-teal);
            color: white;
        }

        .btn-predictive:hover {
            background-color: #008c8c;
            transform: translateY(-2px);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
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
            font-size: 1.2rem;
        }

        /* Insights Section */
        .insights-section {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .insights-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .insight-card {
            background-color: var(--light-blue);
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--accent-teal);
        }

        .insight-card h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .insight-card p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .insight-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #888;
        }

        .insight-confidence {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }

        .confidence-high {
            color: #4CAF50;
        }

        .confidence-medium {
            color: #FF9800;
        }

        .confidence-low {
            color: #F44336;
        }

        /* Predictive Analytics */
        .predictive-section {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .predictive-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .predictive-models {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .model-card {
            background-color: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .model-card:hover {
            background-color: var(--light-blue);
            transform: translateY(-3px);
        }

        .model-icon {
            width: 60px;
            height: 60px;
            background-color: var(--white);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            box-shadow: var(--shadow);
        }

        .model-card h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .model-card p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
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

            .analytics-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .controls-grid {
                grid-template-columns: 1fr;
            }

            .insights-grid,
            .predictive-models,
            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .analytics-stats {
                grid-template-columns: 1fr;
            }

            .logout-btn {
                padding: 6px 15px;
                font-size: 0.85rem;
            }

            .controls-actions {
                flex-direction: column;
                width: 100%;
            }

            .controls-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .chart-container {
                padding: 15px;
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
                <h1>Analytics Dashboard</h1>
                <div class="page-breadcrumb">
                    <span>Reporting & Analytics</span>
                    <span class="separator">/</span>
                    <span class="current-page">Analytics</span>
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
            <h2>Advanced Analytics & Insights</h2>
            <p>Unlock the power of data with advanced analytics that transform raw information into actionable insights. Identify patterns, predict outcomes, and optimize your talent strategy with predictive models and real-time analysis.</p>
            <p>Our analytics platform uses machine learning algorithms to provide deep insights into employee performance, competency development, and organizational trends.</p>
        </section>

        <!-- Analytics Stats -->
        <section class="analytics-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number">94.2%</div>
                <div class="stat-title">Model Accuracy</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 2.3% from last quarter
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="stat-number">1.2s</div>
                <div class="stat-title">Avg. Processing Time</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 40% faster
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-database"></i>
                </div>
                <div class="stat-number">4.7M</div>
                <div class="stat-title">Data Points Analyzed</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 12% increase
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="stat-number">87</div>
                <div class="stat-title">Active Insights</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 15 new this month
                </div>
            </div>
        </section>

        <!-- Analytics Controls -->
        <section class="analytics-controls">
            <h3>Analytics Configuration</h3>
            <div class="controls-grid">
                <div class="control-group">
                    <label for="analyticsScope"><i class="fas fa-crosshairs"></i> Analysis Scope</label>
                    <select id="analyticsScope" name="analyticsScope">
                        <option value="organization">Organization-wide</option>
                        <option value="department">By Department</option>
                        <option value="team">By Team</option>
                        <option value="individual">Individual Level</option>
                        <option value="custom">Custom Group</option>
                    </select>
                </div>
                
                <div class="control-group">
                    <label for="timeframe"><i class="fas fa-calendar-alt"></i> Timeframe</label>
                    <select id="timeframe" name="timeframe">
                        <option value="realtime">Real-time</option>
                        <option value="last7">Last 7 Days</option>
                        <option value="last30">Last 30 Days</option>
                        <option value="quarter">Current Quarter</option>
                        <option value="year">Year to Date</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                
                <div class="control-group">
                    <label for="dataSource"><i class="fas fa-database"></i> Data Source</label>
                    <select id="dataSource" name="dataSource">
                        <option value="all">All Sources</option>
                        <option value="performance">Performance Data</option>
                        <option value="competency">Competency Assessments</option>
                        <option value="training">Training Records</option>
                        <option value="engagement">Engagement Surveys</option>
                        <option value="retention">Retention Data</option>
                    </select>
                </div>
                
                <div class="control-group">
                    <label for="algorithm"><i class="fas fa-robot"></i> Algorithm</label>
                    <select id="algorithm" name="algorithm">
                        <option value="auto">Auto-select</option>
                        <option value="regression">Regression Analysis</option>
                        <option value="clustering">Clustering</option>
                        <option value="classification">Classification</option>
                        <option value="timeseries">Time Series</option>
                        <option value="ensemble">Ensemble Methods</option>
                    </select>
                </div>
            </div>
            
            <div class="controls-actions">
                <button class="btn btn-secondary" onclick="resetAnalytics()">
                    <i class="fas fa-redo"></i> Reset Filters
                </button>
                <button class="btn btn-primary" onclick="runAnalytics()">
                    <i class="fas fa-play-circle"></i> Run Analysis
                </button>
                <button class="btn btn-predictive" onclick="runPredictiveModels()">
                    <i class="fas fa-crystal-ball"></i> Run Predictive Models
                </button>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="charts-section">
            <div class="chart-container">
                <h3>Performance Trend Analysis</h3>
                <canvas id="trendChart" height="250"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Competency Correlation Matrix</h3>
                <canvas id="correlationChart" height="250"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Skill Gap Distribution</h3>
                <canvas id="skillGapChart" height="250"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Training Effectiveness</h3>
                <canvas id="trainingChart" height="250"></canvas>
            </div>
        </section>

        <!-- Insights Section -->
        <section class="insights-section">
            <h3><i class="fas fa-lightbulb"></i> AI-Generated Insights</h3>
            <div class="insights-grid">
                <div class="insight-card">
                    <h4><i class="fas fa-chart-line"></i> Peak Performance Periods</h4>
                    <p>Analysis shows that employees in the Sales department perform 23% better during the first week of each month. Consider scheduling critical tasks during this period.</p>
                    <div class="insight-meta">
                        <span class="insight-confidence confidence-high">
                            <i class="fas fa-check-circle"></i> 92% Confidence
                        </span>
                        <span>Updated: Today</span>
                    </div>
                </div>
                
                <div class="insight-card">
                    <h4><i class="fas fa-graduation-cap"></i> Training Impact</h4>
                    <p>Employees who complete the "Advanced Leadership" program show a 45% increase in team productivity within 3 months. ROI on this training is 287%.</p>
                    <div class="insight-meta">
                        <span class="insight-confidence confidence-high">
                            <i class="fas fa-check-circle"></i> 88% Confidence
                        </span>
                        <span>Updated: 2 days ago</span>
                    </div>
                </div>
                
                <div class="insight-card">
                    <h4><i class="fas fa-users"></i> Retention Risk</h4>
                    <p>12 employees in Engineering show high flight risk (78% probability). Common factors: lack of career progression opportunities and limited skill development.</p>
                    <div class="insight-meta">
                        <span class="insight-confidence confidence-medium">
                            <i class="fas fa-exclamation-circle"></i> 76% Confidence
                        </span>
                        <span>Updated: 1 week ago</span>
                    </div>
                </div>
                
                <div class="insight-card">
                    <h4><i class="fas fa-project-diagram"></i> Cross-Team Collaboration</h4>
                    <p>Teams with members from at least 3 departments show 34% higher innovation scores. Consider forming cross-functional teams for complex projects.</p>
                    <div class="insight-meta">
                        <span class="insight-confidence confidence-high">
                            <i class="fas fa-check-circle"></i> 85% Confidence
                        </span>
                        <span>Updated: 3 days ago</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Predictive Analytics Section -->
        <section class="predictive-section">
            <h3><i class="fas fa-crystal-ball"></i> Predictive Models</h3>
            <div class="predictive-models">
                <div class="model-card" onclick="runModel('retention')">
                    <div class="model-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <h4>Employee Retention</h4>
                    <p>Predict which employees are at risk of leaving with 89% accuracy based on engagement, performance, and career progression data.</p>
                </div>
                
                <div class="model-card" onclick="runModel('performance')">
                    <div class="model-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Performance Forecast</h4>
                    <p>Forecast future performance trends and identify potential performance drops before they happen using historical data patterns.</p>
                </div>
                
                <div class="model-card" onclick="runModel('succession')">
                    <div class="model-icon">
                        <i class="fas fa-chess-king"></i>
                    </div>
                    <h4>Succession Readiness</h4>
                    <p>Identify employees ready for promotion and predict their success in new roles based on competency and leadership indicators.</p>
                </div>
                
                <div class="model-card" onclick="runModel('training')">
                    <div class="model-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Training Impact</h4>
                    <p>Predict the ROI of training programs and identify which employees will benefit most from specific development opportunities.</p>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="benefits-section">
            <h3>Value of Advanced Analytics</h3>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Identify Patterns and Trends</h4>
                    <p>Finds recurring behaviors or outcomes in data. For example, spotting that sales increase every December or that certain employees perform better after specific training.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4>Support Data-Driven Decision-Making</h4>
                    <p>Helps managers and leaders make decisions based on evidence, not guesswork. Can guide strategies in marketing, operations, HR, or finance.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-crystal-ball"></i>
                    </div>
                    <h4>Predict Future Outcomes</h4>
                    <p>Advanced analytics uses past data to forecast what might happen next. For example, predicting which employees are at risk of leaving or which products will sell best.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h4>Optimize Performance and Efficiency</h4>
                    <p>Shows where processes can be improved. Helps allocate resources more effectively and streamline operations for better results.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Measure Effectiveness of Strategies</h4>
                    <p>Evaluates whether programs, campaigns, or initiatives are achieving their goals. Helps tweak actions for better results and demonstrate ROI.</p>
                </div>
            </div>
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
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
                datasets: [
                    {
                        label: 'Actual Performance',
                        data: [78, 82, 85, 80, 88, 90, 87, 92],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Predicted Performance',
                        data: [75, 80, 83, 85, 86, 88, 90, 94],
                        borderColor: '#00a8a8',
                        backgroundColor: 'rgba(0, 168, 168, 0.05)',
                        borderWidth: 2,
                        borderDash: [5, 5],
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

        // Correlation Chart
        const correlationCtx = document.getElementById('correlationChart').getContext('2d');
        const correlationChart = new Chart(correlationCtx, {
            type: 'radar',
            data: {
                labels: ['Leadership', 'Technical Skills', 'Communication', 'Problem Solving', 'Teamwork', 'Innovation', 'Adaptability'],
                datasets: [
                    {
                        label: 'High Performers',
                        data: [92, 88, 95, 90, 93, 87, 91],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.2)',
                        borderWidth: 2
                    },
                    {
                        label: 'Average Performers',
                        data: [78, 82, 75, 80, 77, 72, 79],
                        borderColor: '#00a8a8',
                        backgroundColor: 'rgba(0, 168, 168, 0.2)',
                        borderWidth: 2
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
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20
                        }
                    }
                }
            }
        });

        // Skill Gap Chart
        const skillGapCtx = document.getElementById('skillGapChart').getContext('2d');
        const skillGapChart = new Chart(skillGapCtx, {
            type: 'bar',
            data: {
                labels: ['Engineering', 'Marketing', 'Sales', 'HR', 'Operations', 'Finance', 'IT'],
                datasets: [
                    {
                        label: 'Current Skill Level',
                        data: [85, 78, 82, 75, 80, 88, 92],
                        backgroundColor: '#1a4b8c',
                        borderColor: '#1a4b8c',
                        borderWidth: 1
                    },
                    {
                        label: 'Required Skill Level',
                        data: [95, 90, 88, 85, 92, 90, 95],
                        backgroundColor: '#00a8a8',
                        borderColor: '#00a8a8',
                        borderWidth: 1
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
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Skill Level %'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Training Chart
        const trainingCtx = document.getElementById('trainingChart').getContext('2d');
        const trainingChart = new Chart(trainingCtx, {
            type: 'scatter',
            data: {
                datasets: [
                    {
                        label: 'Training Effectiveness',
                        data: [
                            {x: 10, y: 15},
                            {x: 15, y: 25},
                            {x: 20, y: 35},
                            {x: 25, y: 45},
                            {x: 30, y: 50},
                            {x: 35, y: 55},
                            {x: 40, y: 60},
                            {x: 45, y: 65},
                            {x: 50, y: 70},
                            {x: 55, y: 72},
                            {x: 60, y: 75},
                            {x: 65, y: 78},
                            {x: 70, y: 80},
                            {x: 75, y: 82},
                            {x: 80, y: 84}
                        ],
                        backgroundColor: '#1a4b8c',
                        borderColor: '#1a4b8c',
                        borderWidth: 1,
                        pointRadius: 6
                    },
                    {
                        label: 'Trend Line',
                        data: [
                            {x: 10, y: 12},
                            {x: 80, y: 85}
                        ],
                        borderColor: '#FF9800',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 0,
                        showLine: true,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Hours: ${context.parsed.x}, Improvement: ${context.parsed.y}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Performance Improvement %'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Training Hours'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });

        // Analytics Functions
        function runAnalytics() {
            const scope = document.getElementById('analyticsScope').value;
            const timeframe = document.getElementById('timeframe').value;
            const source = document.getElementById('dataSource').value;
            const algorithm = document.getElementById('algorithm').value;
            
            // Show processing message
            showNotification(`Running ${algorithm} analysis on ${scope} data for ${timeframe} timeframe...`, 'info');
            
            // Simulate processing delay
            setTimeout(() => {
                showNotification('Analysis complete! 3 new insights generated.', 'success');
                
                // In a real app, you would:
                // 1. Make AJAX request to server
                // 2. Update charts with new data
                // 3. Generate new insights
            }, 2000);
        }

        function runPredictiveModels() {
            showNotification('Running predictive models... This may take a few moments.', 'info');
            
            // Simulate processing
            setTimeout(() => {
                showNotification('Predictive models completed! Check the Predictive Models section for results.', 'success');
                
                // In a real app, update model results
            }, 3000);
        }

        function runModel(modelType) {
            const modelNames = {
                'retention': 'Employee Retention Prediction',
                'performance': 'Performance Forecast',
                'succession': 'Succession Readiness',
                'training': 'Training Impact Analysis'
            };
            
            showNotification(`Running ${modelNames[modelType]} model...`, 'info');
            
            setTimeout(() => {
                showNotification(`${modelNames[modelType]} complete! View results in the insights panel.`, 'success');
            }, 1500);
        }

        function resetAnalytics() {
            document.getElementById('analyticsScope').value = 'organization';
            document.getElementById('timeframe').value = 'realtime';
            document.getElementById('dataSource').value = 'all';
            document.getElementById('algorithm').value = 'auto';
            
            showNotification('Filters reset to default values.', 'info');
        }

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div style="position: fixed; top: 20px; right: 20px; background-color: ${type === 'success' ? '#4CAF50' : '#2196F3'}; color: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 1000; display: flex; align-items: center; gap: 10px; animation: slideInRight 0.3s ease;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            // Add animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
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

        // Auto-refresh insights every 5 minutes
        setInterval(() => {
            console.log('Refreshing analytics insights...');
            // In a real application, you would fetch updated insights here
        }, 300000);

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

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Add tooltip functionality to model cards
            const modelCards = document.querySelectorAll('.model-card');
            modelCards.forEach(card => {
                card.title = 'Click to run this predictive model';
            });
        });
    </script>
</body>
</html>