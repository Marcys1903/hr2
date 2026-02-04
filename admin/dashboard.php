<?php
// dashboard.php - Complete Admin Dashboard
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR2 Admin Dashboard | Talent Competency Platform</title>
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

        /* Dashboard Stats */
        .dashboard-stats {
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
        }

        .stat-trend {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .stat-trend.positive {
            color: #4CAF50;
        }

        .stat-trend.negative {
            color: #F44336;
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

        /* Recent Activity */
        .recent-activity {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .recent-activity h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--medium-gray);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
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

        .activity-content h4 {
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .activity-content p {
            color: #666;
            font-size: 0.9rem;
        }

        .activity-time {
            margin-left: auto;
            color: #999;
            font-size: 0.8rem;
        }

        /* Competency Status */
        .competency-status {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .competency-status h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .competency-item {
            margin-bottom: 15px;
        }

        .competency-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .competency-name {
            font-weight: 500;
        }

        .competency-percentage {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .competency-bar {
            height: 8px;
            background-color: var(--medium-gray);
            border-radius: 4px;
            overflow: hidden;
        }

        .competency-fill {
            height: 100%;
            background-color: var(--accent-teal);
            border-radius: 4px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-card {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .action-card:hover {
            transform: translateY(-5px);
            background-color: var(--light-blue);
        }

        .action-icon {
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

        .action-card h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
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
            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

            .header-right {
                flex-direction: column;
                align-items: flex-end;
                gap: 10px;
            }

            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .dashboard-stats, .quick-actions {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-right {
                align-items: flex-start;
                width: 100%;
            }

            .chart-container {
                padding: 15px;
            }

            .logout-btn {
                padding: 6px 15px;
                font-size: 0.85rem;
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
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($admin_name); ?>! Here's what's happening with your platform.</p>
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
                <!-- FIXED: Logout link points to auth/logout.php -->
                <a href="../auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Dashboard Stats -->
        <section class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">1,248</div>
                <div class="stat-title">Total Employees</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 12% from last month
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number">87%</div>
                <div class="stat-title">Competency Completion</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 5% from last month
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-road"></i>
                </div>
                <div class="stat-number">342</div>
                <div class="stat-title">Career Paths Created</div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i> 8% from last month
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-number">564</div>
                <div class="stat-title">Active Development Plans</div>
                <div class="stat-trend negative">
                    <i class="fas fa-arrow-down"></i> 3% from last month
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="charts-section">
            <div class="chart-container">
                <h3>Competency Assessment Trends</h3>
                <canvas id="competencyChart" height="250"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Employee Distribution by Department</h3>
                <canvas id="departmentChart" height="250"></canvas>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="quick-actions">
            <div class="action-card" onclick="window.location.href='manage_users.php'">
                <div class="action-icon">
                    <i class="fas fa-user-cog"></i>
                </div>
                <h4>Manage Users</h4>
                <p>Add, edit, or remove user accounts</p>
            </div>
            
            <div class="action-card" onclick="window.location.href='competency_framework.php'">
                <div class="action-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h4>Competency Framework</h4>
                <p>Define and manage competencies</p>
            </div>
            
            <div class="action-card" onclick="window.location.href='career_paths.php'">
                <div class="action-icon">
                    <i class="fas fa-road"></i>
                </div>
                <h4>Career Paths</h4>
                <p>Create and edit career progression paths</p>
            </div>
            
            <div class="action-card" onclick="window.location.href='reports.php'">
                <div class="action-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h4>Reports</h4>
                <p>Generate and view analytics reports</p>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="recent-activity">
            <h3>Recent Activity</h3>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <h4>New User Added</h4>
                        <p>Sarah Johnson joined the Marketing department</p>
                    </div>
                    <div class="activity-time">10 min ago</div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Assessment Completed</h4>
                        <p>Michael Chen completed leadership competency assessment</p>
                    </div>
                    <div class="activity-time">1 hour ago</div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Career Path Updated</h4>
                        <p>Senior Developer career path was modified</p>
                    </div>
                    <div class="activity-time">2 hours ago</div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Development Plan Created</h4>
                        <p>New development plan for Project Manager role</p>
                    </div>
                    <div class="activity-time">5 hours ago</div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Report Generated</h4>
                        <p>Q3 Talent Development Report exported</p>
                    </div>
                    <div class="activity-time">Yesterday</div>
                </li>
            </ul>
        </section>

        <!-- Competency Status -->
        <section class="competency-status">
            <h3>Top Competencies Status</h3>
            <div class="competency-item">
                <div class="competency-header">
                    <span class="competency-name">Leadership Skills</span>
                    <span class="competency-percentage">78%</span>
                </div>
                <div class="competency-bar">
                    <div class="competency-fill" style="width: 78%"></div>
                </div>
            </div>
            <div class="competency-item">
                <div class="competency-header">
                    <span class="competency-name">Technical Proficiency</span>
                    <span class="competency-percentage">92%</span>
                </div>
                <div class="competency-bar">
                    <div class="competency-fill" style="width: 92%"></div>
                </div>
            </div>
            <div class="competency-item">
                <div class="competency-header">
                    <span class="competency-name">Communication</span>
                    <span class="competency-percentage">85%</span>
                </div>
                <div class="competency-bar">
                    <div class="competency-fill" style="width: 85%"></div>
                </div>
            </div>
            <div class="competency-item">
                <div class="competency-header">
                    <span class="competency-name">Project Management</span>
                    <span class="competency-percentage">67%</span>
                </div>
                <div class="competency-bar">
                    <div class="competency-fill" style="width: 67%"></div>
                </div>
            </div>
            <div class="competency-item">
                <div class="competency-header">
                    <span class="competency-name">Strategic Thinking</span>
                    <span class="competency-percentage">71%</span>
                </div>
                <div class="competency-bar">
                    <div class="competency-fill" style="width: 71%"></div>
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
        // Competency Chart
        const competencyCtx = document.getElementById('competencyChart').getContext('2d');
        const competencyChart = new Chart(competencyCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'Competency Score',
                    data: [65, 70, 75, 72, 80, 85, 87],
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
                        min: 50,
                        max: 100,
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

        // Department Chart
        const departmentCtx = document.getElementById('departmentChart').getContext('2d');
        const departmentChart = new Chart(departmentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Engineering', 'Marketing', 'Sales', 'HR', 'Operations', 'Finance'],
                datasets: [{
                    data: [30, 15, 20, 10, 15, 10],
                    backgroundColor: [
                        '#1a4b8c',
                        '#00a8a8',
                        '#2c6cb0',
                        '#4CAF50',
                        '#FF9800',
                        '#9C27B0'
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
                    }
                }
            }
        });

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
            
            // FIXED: Logout redirect points to auth/logout.php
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
            // FIXED: Use proper path for extend_session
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

        // Auto-refresh dashboard data every 30 seconds
        setInterval(() => {
            console.log('Dashboard data refreshed');
            // In a real application, you would fetch updated data from the server here
        }, 30000);

        // Handle page visibility change (tab switching)
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                // Page is visible again, check session
                // FIXED: Use proper path for check_session
                fetch('../check_session.php')
                    .then(response => response.json())
                    .then(data => {
                        if (!data.valid) {
                            window.location.href = '../auth/logout.php?expired=1';
                        }
                    });
            }
        });
    </script>
</body>
</html>