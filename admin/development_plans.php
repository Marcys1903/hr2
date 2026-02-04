<?php
// development_plans.php - Development Plans Page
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
$main_menu = 'Career Pathing';
$submenu = 'Development Plans';
$page_title = "Development Plans | Talent Competency Platform";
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
            border-left: 4px solid var(--accent-teal);
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .benefit-icon {
            width: 50px;
            height: 50px;
            background-color: var(--light-blue);
            color: var(--accent-teal);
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

        /* Development Plans List */
        .plans-section {
            background-color: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .plans-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-plan-btn {
            background-color: var(--accent-teal);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .add-plan-btn:hover {
            background-color: #008c8c;
            transform: translateY(-2px);
        }

        .plans-table {
            width: 100%;
            border-collapse: collapse;
        }

        .plans-table th {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid var(--medium-gray);
        }

        .plans-table td {
            padding: 15px;
            border-bottom: 1px solid var(--medium-gray);
        }

        .plans-table tr:hover {
            background-color: var(--light-gray);
        }

        .plan-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-draft {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .status-completed {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .plan-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            background: none;
            border: none;
            color: var(--primary-blue);
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
            padding: 5px;
        }

        .action-btn:hover {
            color: var(--accent-teal);
            transform: scale(1.1);
        }

        /* Key Features Section */
        .features-section {
            margin-bottom: 30px;
        }

        .features-section h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .feature-item {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .feature-icon {
            color: var(--primary-blue);
            font-size: 1.2rem;
            margin-top: 3px;
        }

        .feature-content h4 {
            color: var(--dark-gray);
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .feature-content p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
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

            .plans-table {
                display: block;
                overflow-x: auto;
            }

            .benefits-grid,
            .features-grid,
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .logout-btn {
                padding: 6px 15px;
                font-size: 0.85rem;
            }

            .plan-actions {
                flex-direction: column;
                gap: 5px;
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
                <h1>Development Plans</h1>
                <div class="page-breadcrumb">
                    <span>Career Pathing</span>
                    <span class="separator">/</span>
                    <span class="current-page">Development Plans</span>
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
            <h2>Employee Development Plans</h2>
            <p>Development plans are structured roadmaps that help employees acquire the skills and competencies needed for career growth. They bridge the gap between current capabilities and future role requirements, supporting both individual career goals and organizational talent development strategies.</p>
            <p>Effective development plans combine targeted learning opportunities with clear milestones to track progress and measure success.</p>
        </section>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-number">564</div>
                <div class="stat-label">Active Development Plans</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">87%</div>
                <div class="stat-label">On-Track Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">342</div>
                <div class="stat-label">Linked Career Paths</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">92%</div>
                <div class="stat-label">Employee Satisfaction</div>
            </div>
        </div>

        <!-- Benefits Section -->
        <section class="benefits-section">
            <h3>Key Benefits of Development Plans</h3>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Identify Skills and Competency Gaps</h4>
                    <p>Pinpoints what an employee needs to learn or improve to perform better. Focuses on both current job requirements and future career goals.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-flag-checkered"></i>
                    </div>
                    <h4>Set Clear Goals and Milestones</h4>
                    <p>Defines short-term and long-term objectives for growth. Establishes measurable steps to track progress and ensure accountability.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Provide Learning Opportunities</h4>
                    <p>Includes training programs, workshops, mentorship, certifications, or on-the-job learning. Helps employees acquire the skills they need for career advancement.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Enhance Performance and Productivity</h4>
                    <p>Improves an employee's effectiveness in their current role. Encourages continuous improvement and accountability.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <h4>Support Career Progression</h4>
                    <p>Connects with career pathing and succession planning by preparing employees for future roles. Gives employees a sense of direction and motivation, increasing engagement and retention.</p>
                </div>
            </div>
        </section>

        <!-- Development Plans List -->
        <section class="plans-section">
            <h3>
                Active Development Plans
                <button class="add-plan-btn" onclick="openCreatePlanModal()">
                    <i class="fas fa-plus"></i>
                    Create New Plan
                </button>
            </h3>
            
            <table class="plans-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Position</th>
                        <th>Development Focus</th>
                        <th>Target Role</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Michael Chen</td>
                        <td>Senior Developer</td>
                        <td>Leadership & Project Management</td>
                        <td>Technical Lead</td>
                        <td>
                            <div class="competency-bar">
                                <div class="competency-fill" style="width: 75%"></div>
                            </div>
                            <small>75% complete</small>
                        </td>
                        <td><span class="plan-status status-active">Active</span></td>
                        <td>
                            <div class="plan-actions">
                                <button class="action-btn" title="View Plan"><i class="fas fa-eye"></i></button>
                                <button class="action-btn" title="Edit Plan"><i class="fas fa-edit"></i></button>
                                <button class="action-btn" title="Track Progress"><i class="fas fa-chart-line"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>Marketing Specialist</td>
                        <td>Digital Marketing & Analytics</td>
                        <td>Marketing Manager</td>
                        <td>
                            <div class="competency-bar">
                                <div class="competency-fill" style="width: 90%"></div>
                            </div>
                            <small>90% complete</small>
                        </td>
                        <td><span class="plan-status status-active">Active</span></td>
                        <td>
                            <div class="plan-actions">
                                <button class="action-btn" title="View Plan"><i class="fas fa-eye"></i></button>
                                <button class="action-btn" title="Edit Plan"><i class="fas fa-edit"></i></button>
                                <button class="action-btn" title="Track Progress"><i class="fas fa-chart-line"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>David Wilson</td>
                        <td>HR Associate</td>
                        <td>Strategic HR & Compliance</td>
                        <td>HR Manager</td>
                        <td>
                            <div class="competency-bar">
                                <div class="competency-fill" style="width: 60%"></div>
                            </div>
                            <small>60% complete</small>
                        </td>
                        <td><span class="plan-status status-active">Active</span></td>
                        <td>
                            <div class="plan-actions">
                                <button class="action-btn" title="View Plan"><i class="fas fa-eye"></i></button>
                                <button class="action-btn" title="Edit Plan"><i class="fas fa-edit"></i></button>
                                <button class="action-btn" title="Track Progress"><i class="fas fa-chart-line"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Emily Rodriguez</td>
                        <td>Sales Representative</td>
                        <td>Sales Strategy & Team Management</td>
                        <td>Sales Manager</td>
                        <td>
                            <div class="competency-bar">
                                <div class="competency-fill" style="width: 45%"></div>
                            </div>
                            <small>45% complete</small>
                        </td>
                        <td><span class="plan-status status-active">Active</span></td>
                        <td>
                            <div class="plan-actions">
                                <button class="action-btn" title="View Plan"><i class="fas fa-eye"></i></button>
                                <button class="action-btn" title="Edit Plan"><i class="fas fa-edit"></i></button>
                                <button class="action-btn" title="Track Progress"><i class="fas fa-chart-line"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>James Thompson</td>
                        <td>Financial Analyst</td>
                        <td>Financial Planning & Leadership</td>
                        <td>Finance Manager</td>
                        <td>
                            <div class="competency-bar">
                                <div class="competency-fill" style="width: 100%"></div>
                            </div>
                            <small>100% complete</small>
                        </td>
                        <td><span class="plan-status status-completed">Completed</span></td>
                        <td>
                            <div class="plan-actions">
                                <button class="action-btn" title="View Plan"><i class="fas fa-eye"></i></button>
                                <button class="action-btn" title="Review"><i class="fas fa-clipboard-check"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Key Features Section -->
        <section class="features-section">
            <h3>Development Plan Components</h3>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Gap Analysis</h4>
                        <p>Identify current skills vs. required competencies for target roles</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="feature-content">
                        <h4>SMART Goals</h4>
                        <p>Specific, measurable, achievable, relevant, and time-bound objectives</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Timeline & Milestones</h4>
                        <p>Clear timeline with checkpoints for reviewing progress</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Learning Resources</h4>
                        <p>Curated training materials, courses, and development activities</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Mentorship & Support</h4>
                        <p>Assigned mentors and regular check-in meetings</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Progress Tracking</h4>
                        <p>Regular assessments and progress measurement tools</p>
                    </div>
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

    <script>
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

        // Function to open create plan modal (placeholder)
        function openCreatePlanModal() {
            alert('Create New Plan functionality would open here. In a real application, this would open a modal or redirect to a creation form.');
            // window.location.href = 'create_development_plan.php';
        }

        // Handle page visibility change (tab switching)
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

        // Add competency bar styles
        const style = document.createElement('style');
        style.textContent = `
            .competency-bar {
                height: 8px;
                background-color: #e6e9ef;
                border-radius: 4px;
                overflow: hidden;
                margin-bottom: 5px;
            }
            
            .competency-fill {
                height: 100%;
                background-color: #00a8a8;
                border-radius: 4px;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>