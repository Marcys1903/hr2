<?php
// competency_monitoring.php - Admin Competency Monitoring Page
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
$active_tab = $_GET['tab'] ?? 'monitoring';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competency Monitoring | HR2 Talent Platform</title>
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

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .stat-trend.positive {
            color: #4CAF50;
        }

        .stat-trend.negative {
            color: #F44336;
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
        }

        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-pending {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-draft {
            background-color: #e3f2fd;
            color: #1565c0;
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
            background-color: var(--accent-teal);
            border-radius: 4px;
            transition: width 1s ease;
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
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .tabs-list {
                flex-wrap: wrap;
            }

            .tab-item {
                flex: 1 0 50%;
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
                flex: 1 0 100%;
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
                <h1>Competency Monitoring</h1>
                <p>Track and manage employee competencies across the organization</p>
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
                    <a href="?tab=monitoring" class="tab-link <?php echo $active_tab == 'monitoring' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line tab-icon"></i>
                        Monitoring Dashboard
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=competencies" class="tab-link <?php echo $active_tab == 'competencies' ? 'active' : ''; ?>">
                        <i class="fas fa-list-alt tab-icon"></i>
                        Define Competencies
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=roles" class="tab-link <?php echo $active_tab == 'roles' ? 'active' : ''; ?>">
                        <i class="fas fa-briefcase tab-icon"></i>
                        Map Roles
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=assessment" class="tab-link <?php echo $active_tab == 'assessment' ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-check tab-icon"></i>
                        Assess Employee Skills
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=training" class="tab-link <?php echo $active_tab == 'training' ? 'active' : ''; ?>">
                        <i class="fas fa-graduation-cap tab-icon"></i>
                        Training & Development
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=succession" class="tab-link <?php echo $active_tab == 'succession' ? 'active' : ''; ?>">
                        <i class="fas fa-arrow-up tab-icon"></i>
                        Succession Planning
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=reports" class="tab-link <?php echo $active_tab == 'reports' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar tab-icon"></i>
                        Reports & Analytics
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Monitoring Dashboard -->
        <div id="tab-monitoring" class="tab-content <?php echo $active_tab == 'monitoring' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-line"></i> Competency Monitoring Dashboard</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Total Employees Assessed</h3>
                    <p>Employees who have completed competency assessments this quarter</p>
                    <div class="card-stats">
                        <div class="stat-number">856</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 12.5%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-pie"></i> Average Competency Score</h3>
                    <p>Overall average score across all competency assessments</p>
                    <div class="card-stats">
                        <div class="stat-number">78.5%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 4.2%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-triangle"></i> Critical Skill Gaps</h3>
                    <p>Number of critical competency gaps identified</p>
                    <div class="card-stats">
                        <div class="stat-number">142</div>
                        <div>
                            <div class="stat-trend negative">
                                <i class="fas fa-arrow-down"></i> 8.3%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-graduation-cap"></i> Training Completion</h3>
                    <p>Percentage of assigned training completed</p>
                    <div class="card-stats">
                        <div class="stat-number">67%</div>
                        <div>
                            <div class="stat-trend positive">
                                <i class="fas fa-arrow-up"></i> 15.7%
                            </div>
                            <div class="stat-label">vs last quarter</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Section -->
            <div class="progress-container">
                <h3>Top Competency Progress</h3>
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Leadership Skills</span>
                        <span class="progress-percentage">78%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 78%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Technical Proficiency</span>
                        <span class="progress-percentage">92%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 92%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Communication</span>
                        <span class="progress-percentage">85%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 85%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-name">Project Management</span>
                        <span class="progress-percentage">67%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 67%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Define Competencies -->
        <div id="tab-competencies" class="tab-content <?php echo $active_tab == 'competencies' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-list-alt"></i> Define Competencies</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <button class="btn btn-primary" onclick="openCompetencyModal()">
                        <i class="fas fa-plus"></i> Add Competency
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Competency Type</label>
                    <select>
                        <option>All Types</option>
                        <option>Core Competencies</option>
                        <option>Functional Competencies</option>
                        <option>Behavioral Competencies</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Proficiency Level</label>
                    <select>
                        <option>All Levels</option>
                        <option>Beginner</option>
                        <option>Intermediate</option>
                        <option>Advanced</option>
                        <option>Expert</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select>
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                        <option>Draft</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Competencies Table -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Competency Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Proficiency Levels</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Strategic Thinking</td>
                        <td>Core Competency</td>
                        <td>Leadership</td>
                        <td>Beginner → Expert</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Data Analysis</td>
                        <td>Functional Competency</td>
                        <td>Analytics</td>
                        <td>Beginner → Expert</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Team Collaboration</td>
                        <td>Behavioral Competency</td>
                        <td>Teamwork</td>
                        <td>Beginner → Expert</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Merchandising Strategy</td>
                        <td>Functional Competency</td>
                        <td>Merchandising</td>
                        <td>Intermediate → Expert</td>
                        <td><span class="status-badge status-draft">Draft</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Map Roles -->
        <div id="tab-roles" class="tab-content <?php echo $active_tab == 'roles' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-briefcase"></i> Map Roles to Competencies</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Mapping
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-link"></i> Map New Role
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user-tie"></i> Senior Merchandiser</h3>
                    <p>Required Competencies: 12 | Desired: 8</p>
                    <div class="progress-bar" style="margin-top: 15px;">
                        <div class="progress-fill" style="width: 85%"></div>
                    </div>
                    <div style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        85% of employees meet requirements
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-tie"></i> Junior Merchandiser</h3>
                    <p>Required Competencies: 8 | Desired: 5</p>
                    <div class="progress-bar" style="margin-top: 15px;">
                        <div class="progress-fill" style="width: 92%"></div>
                    </div>
                    <div style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        92% of employees meet requirements
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-tie"></i> Merchandising Manager</h3>
                    <p>Required Competencies: 15 | Desired: 10</p>
                    <div class="progress-bar" style="margin-top: 15px;">
                        <div class="progress-fill" style="width: 65%"></div>
                    </div>
                    <div style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        65% of employees meet requirements
                    </div>
                </div>
            </div>

            <h3 style="margin-top: 30px;">Role Competency Mapping Details</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Required Competencies</th>
                        <th>Desired Competencies</th>
                        <th>Employees in Role</th>
                        <th>Compliance Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senior Merchandiser</td>
                        <td>12</td>
                        <td>8</td>
                        <td>45</td>
                        <td>85%</td>
                    </tr>
                    <tr>
                        <td>Junior Merchandiser</td>
                        <td>8</td>
                        <td>5</td>
                        <td>78</td>
                        <td>92%</td>
                    </tr>
                    <tr>
                        <td>Merchandising Manager</td>
                        <td>15</td>
                        <td>10</td>
                        <td>12</td>
                        <td>65%</td>
                    </tr>
                    <tr>
                        <td>Buyer</td>
                        <td>10</td>
                        <td>6</td>
                        <td>23</td>
                        <td>78%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Assess Employee Skills -->
        <div id="tab-assessment" class="tab-content <?php echo $active_tab == 'assessment' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-clipboard-check"></i> Assess Employee Skills</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-file-export"></i> Export Assessments
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Assessment
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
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
                <div class="filter-group">
                    <label>Assessment Type</label>
                    <select>
                        <option>All Types</option>
                        <option>Self-Assessment</option>
                        <option>Supervisor Evaluation</option>
                        <option>360 Assessment</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select>
                        <option>All Status</option>
                        <option>Completed</option>
                        <option>In Progress</option>
                        <option>Pending</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Assessment Table -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Assessment Type</th>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Skill Gaps</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Merchandising</td>
                        <td>360 Assessment</td>
                        <td>2024-03-15</td>
                        <td>85%</td>
                        <td>2</td>
                        <td><span class="status-badge status-active">Completed</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Merchandising</td>
                        <td>Self-Assessment</td>
                        <td>2024-03-14</td>
                        <td>78%</td>
                        <td>4</td>
                        <td><span class="status-badge status-pending">In Progress</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Marketing</td>
                        <td>Supervisor Evaluation</td>
                        <td>2024-03-13</td>
                        <td>92%</td>
                        <td>0</td>
                        <td><span class="status-badge status-active">Completed</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>Merchandising</td>
                        <td>Self-Assessment</td>
                        <td>2024-03-12</td>
                        <td>67%</td>
                        <td>6</td>
                        <td><span class="status-badge status-pending">Pending Review</span></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 30px; padding: 20px; background-color: var(--light-blue); border-radius: 8px;">
                <h3><i class="fas fa-exclamation-triangle"></i> Identified Skill Gaps</h3>
                <p>Based on recent assessments, the following skill gaps have been identified:</p>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li>Advanced Data Analysis - 42 employees</li>
                    <li>Strategic Planning - 35 employees</li>
                    <li>Advanced Excel Skills - 28 employees</li>
                    <li>Presentation Skills - 25 employees</li>
                </ul>
            </div>
        </div>

        <!-- Tab 5: Training & Development -->
        <div id="tab-training" class="tab-content <?php echo $active_tab == 'training' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-graduation-cap"></i> Training & Development Integration</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-sync-alt"></i> Sync Training Data
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Training Module
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-book"></i> Available Training Modules</h3>
                    <div class="stat-number">156</div>
                    <div class="stat-label">Linked to competencies</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Active Training Programs</h3>
                    <div class="stat-number">24</div>
                    <div class="stat-label">In progress</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-check-circle"></i> Completion Rate</h3>
                    <div class="stat-number">78%</div>
                    <div class="stat-label">Average completion</div>
                </div>
            </div>

            <h3>Training Recommendations Based on Skill Gaps</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Competency Gap</th>
                        <th>Recommended Training</th>
                        <th>Duration</th>
                        <th>Format</th>
                        <th>Employees Recommended</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Data Analysis</td>
                        <td>Advanced Excel for Business Analysis</td>
                        <td>8 hours</td>
                        <td>Online Course</td>
                        <td>42</td>
                        <td>
                            <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                Assign
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Strategic Planning</td>
                        <td>Strategic Thinking Workshop</td>
                        <td>2 days</td>
                        <td>In-person Workshop</td>
                        <td>35</td>
                        <td>
                            <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                Assign
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Presentation Skills</td>
                        <td>Effective Presentation Skills</td>
                        <td>6 hours</td>
                        <td>Virtual Workshop</td>
                        <td>25</td>
                        <td>
                            <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                Assign
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 6: Succession Planning -->
        <div id="tab-succession" class="tab-content <?php echo $active_tab == 'succession' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-arrow-up"></i> Succession Planning</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-download"></i> Export Readiness Report
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Identify Candidates
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user-check"></i> Ready for Promotion</h3>
                    <div class="stat-number">28</div>
                    <div class="stat-label">Employees meeting 90%+ of next role requirements</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-clock"></i> Developing</h3>
                    <div class="stat-number">56</div>
                    <div class="stat-label">Employees with 70-89% readiness</div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-triangle"></i> Critical Roles</h3>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Roles with no identified successors</div>
                </div>
            </div>

            <h3>Succession Readiness by Role</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Current Incumbents</th>
                        <th>Ready Successors</th>
                        <th>Developing Successors</th>
                        <th>Readiness Score</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Merchandising Manager</td>
                        <td>12</td>
                        <td>8</td>
                        <td>15</td>
                        <td>85%</td>
                        <td><span class="status-badge status-active">Healthy</span></td>
                    </tr>
                    <tr>
                        <td>Senior Merchandiser</td>
                        <td>45</td>
                        <td>32</td>
                        <td>25</td>
                        <td>78%</td>
                        <td><span class="status-badge status-active">Adequate</span></td>
                    </tr>
                    <tr>
                        <td>Buying Manager</td>
                        <td>8</td>
                        <td>2</td>
                        <td>6</td>
                        <td>45%</td>
                        <td><span class="status-badge status-pending">At Risk</span></td>
                    </tr>
                    <tr>
                        <td>Category Manager</td>
                        <td>15</td>
                        <td>5</td>
                        <td>12</td>
                        <td>52%</td>
                        <td><span class="status-badge status-pending">At Risk</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab 7: Reports & Analytics -->
        <div id="tab-reports" class="tab-content <?php echo $active_tab == 'reports' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Reports & Analytics</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-calendar"></i> Set Date Range
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-file-pdf"></i> Generate Report
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> Competency Growth</h3>
                    <canvas id="growthChart" width="300" height="150"></canvas>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-bullseye"></i> Skill Gap Analysis</h3>
                    <canvas id="gapChart" width="300" height="150"></canvas>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-pie"></i> Training Effectiveness</h3>
                    <canvas id="trainingChart" width="300" height="150"></canvas>
                </div>
            </div>

            <h3>Available Reports</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 20px;">
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-file-alt"></i> Competency Assessment Report</h4>
                    <p>Detailed assessment results by department</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-chart-bar"></i> Skill Gap Dashboard</h4>
                    <p>Visual representation of competency gaps</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-user-graduate"></i> Training Impact Report</h4>
                    <p>ROI and effectiveness of training programs</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-arrow-up"></i> Succession Readiness Report</h4>
                    <p>Analysis of promotion readiness</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize charts for Reports tab
        document.addEventListener('DOMContentLoaded', function() {
            // Growth Chart
            const growthCtx = document.getElementById('growthChart').getContext('2d');
            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                    datasets: [{
                        label: 'Competency Score',
                        data: [65, 72, 78, 85],
                        borderColor: '#1a4b8c',
                        backgroundColor: 'rgba(26, 75, 140, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Gap Chart
            const gapCtx = document.getElementById('gapChart').getContext('2d');
            new Chart(gapCtx, {
                type: 'bar',
                data: {
                    labels: ['Data Analysis', 'Strategic Planning', 'Leadership', 'Communication'],
                    datasets: [{
                        label: 'Skill Gaps',
                        data: [42, 35, 28, 25],
                        backgroundColor: '#00a8a8'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Training Chart
            const trainingCtx = document.getElementById('trainingChart').getContext('2d');
            new Chart(trainingCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'In Progress', 'Not Started'],
                    datasets: [{
                        data: [78, 15, 7],
                        backgroundColor: ['#1a4b8c', '#00a8a8', '#e6e9ef']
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

        // Function to open competency modal (stub)
        function openCompetencyModal() {
            alert('Add Competency modal would open here. This is a demo.');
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
    </script>
</body>
</html>