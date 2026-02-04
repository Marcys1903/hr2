<?php
// Get current page for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <h2>HR<span>2</span></h2>
            <p>Admin Panel</p>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <ul class="menu-items">
            <li class="menu-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="menu-section">
                <span>User Management</span>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'manage_users.php' ? 'active' : ''; ?>">
                <a href="manage_users.php">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                    <span class="badge">42</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'user_roles.php' ? 'active' : ''; ?>">
                <a href="user_roles.php">
                    <i class="fas fa-user-tag"></i>
                    <span>User Roles</span>
                </a>
            </li>
            
            <li class="menu-section">
                <span>Competency Management</span>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'competency_monitoring.php' ? 'active' : ''; ?>">
                <a href="competency_monitoring.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Competency Monitoring</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'assessments.php' ? 'active' : ''; ?>">
                <a href="assessments.php">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Assessments</span>
                    <span class="badge">128</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'skill_gap.php' ? 'active' : ''; ?>">
                <a href="skill_gap.php">
                    <i class="fas fa-lightbulb"></i>
                    <span>Skill Gap Analysis</span>
                </a>
            </li>
            
            <li class="menu-section">
                <span>Career Pathing</span>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'career_paths.php' ? 'active' : ''; ?>">
                <a href="career_paths.php">
                    <i class="fas fa-road"></i>
                    <span>Career Paths</span>
                    <span class="badge">24</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'succession_planning.php' ? 'active' : ''; ?>">
                <a href="succession_planning.php">
                    <i class="fas fa-bullseye"></i>
                    <span>Succession Planning</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'development_plans.php' ? 'active' : ''; ?>">
                <a href="development_plans.php">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Development Plans</span>
                    <span class="badge">89</span>
                </a>
            </li>
            
            <li class="menu-section">
                <span>Reporting & Analytics</span>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <a href="reports.php">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span>
                </a>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>">
                <a href="analytics.php">
                    <i class="fas fa-chart-pie"></i>
                    <span>Analytics</span>
                </a>
            </li>
            
            
            <li class="menu-section">
                <span>System</span>
            </li>
            
            <li class="menu-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <a href="settings.php">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
            
            <li class="menu-item">
                <a href="help.php">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="system-status">
            <div class="status-indicator active"></div>
            <span>System Status: <strong>Online</strong></span>
        </div>
        <div class="version-info">
            <span>v2.1.4</span>
        </div>
    </div>
</aside>

<style>
    /* Sidebar Styles */
    .sidebar {
        width: var(--sidebar-width);
        background-color: var(--white);
        box-shadow: var(--shadow);
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        transition: var(--transition);
    }

    .sidebar-header {
        padding: 25px 20px;
        border-bottom: 1px solid var(--medium-gray);
    }

    .sidebar-header .logo h2 {
        color: var(--primary-blue);
        font-size: 1.8rem;
        margin-bottom: 5px;
    }

    .sidebar-header .logo span {
        color: var(--accent-teal);
    }

    .sidebar-header .logo p {
        color: #666;
        font-size: 0.8rem;
        margin: 0;
    }

    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 20px 0;
    }

    .menu-items {
        list-style: none;
    }

    .menu-section {
        padding: 15px 20px 5px;
        color: #666;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .menu-item {
        margin-bottom: 5px;
    }

    .menu-item a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: var(--dark-gray);
        text-decoration: none;
        transition: var(--transition);
        position: relative;
    }

    .menu-item a:hover {
        background-color: var(--light-blue);
        color: var(--primary-blue);
    }

    .menu-item.active a {
        background-color: var(--light-blue);
        color: var(--primary-blue);
        border-left: 4px solid var(--primary-blue);
    }

    .menu-item a i {
        width: 20px;
        margin-right: 12px;
        font-size: 1.1rem;
    }

    .menu-item a .badge {
        margin-left: auto;
        background-color: var(--accent-teal);
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 600;
    }

    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid var(--medium-gray);
        background-color: var(--light-gray);
    }

    .system-status {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 8px;
    }

    .status-indicator.active {
        background-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
    }

    .system-status span {
        font-size: 0.8rem;
        color: #666;
    }

    .system-status strong {
        color: var(--primary-blue);
    }

    .version-info {
        text-align: center;
        font-size: 0.7rem;
        color: #999;
    }

    /* Responsive Sidebar */
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.active {
            transform: translateX(0);
        }
    }
</style>