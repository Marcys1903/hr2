<?php
// super_admin_dashboard.php - Super Admin Dashboard
// Start session for authentication
session_start();

// Check if user is logged in AND has super admin privileges
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../auth/login.php');
    exit;
}

// Check if user has super admin role
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'super_admin') {
    // Redirect to regular admin dashboard or show access denied
    header('Location: superadmin_dashboard.php');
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

$_SESSION['last_activity'] = time();

// Admin data
$admin_name = $_SESSION['admin_name'] ?? 'Super Admin';
$admin_role = $_SESSION['admin_role'] ?? 'Super Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR2 Super Admin Dashboard | Talent Competency Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #6a11cb;
            --secondary-purple: #8a2be2;
            --accent-gold: #ffd700;
            --light-purple: #f3e8ff;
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
            background: linear-gradient(135deg, #f5f7fa 0%, #f3e8ff 100%);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        /* Super Admin Badge */
        .super-admin-badge {
            background: linear-gradient(45deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 10px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: var(--transition);
            min-height: 100vh;
        }

        /* Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--white) 0%, #f9f5ff 100%);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 6px solid var(--primary-purple);
        }

        .header-left h1 {
            background: linear-gradient(45deg, var(--primary-purple), var(--secondary-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            font-size: 2rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--light-purple);
            padding: 10px 20px;
            border-radius: 50px;
            border: 2px solid var(--primary-purple);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(45deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(106, 17, 203, 0.3);
        }

        /* Super Admin Stats */
        .super-admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card:nth-child(1) {
            border-color: var(--primary-purple);
            background: linear-gradient(135deg, #fff 0%, #f9f5ff 100%);
        }

        .stat-card:nth-child(2) {
            border-color: var(--accent-gold);
            background: linear-gradient(135deg, #fff 0%, #fffaf0 100%);
        }

        .stat-card:nth-child(3) {
            border-color: #00a8a8;
            background: linear-gradient(135deg, #fff 0%, #f0fffe 100%);
        }

        .stat-card:nth-child(4) {
            border-color: #4CAF50;
            background: linear-gradient(135deg, #fff 0%, #f0fff4 100%);
        }

        .stat-icon {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 2.5rem;
            opacity: 0.15;
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(45deg, var(--primary-purple), var(--secondary-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 5px;
        }

        /* System Health */
        .system-health {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border: 2px solid var(--light-purple);
        }

        .health-indicators {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .health-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: var(--light-gray);
            border-radius: 8px;
        }

        .health-status {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .health-status.good { background: #4CAF50; }
        .health-status.warning { background: #FF9800; }
        .health-status.critical { background: #F44336; }

        /* Admin Management */
        .admin-management {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .admin-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .admin-card {
            background: var(--light-gray);
            padding: 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: var(--transition);
        }

        .admin-card:hover {
            background: var(--light-purple);
            transform: translateX(5px);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-purple);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* System Logs */
        .system-logs {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            max-height: 400px;
            overflow-y: auto;
        }

        .log-entry {
            padding: 12px;
            border-bottom: 1px solid var(--medium-gray);
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }

        .log-entry.critical { color: #F44336; background: #ffebee; }
        .log-entry.warning { color: #FF9800; background: #fff3e0; }
        .log-entry.info { color: #2196F3; }

        /* Super Admin Actions */
        .super-admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .super-action-card {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(106, 17, 203, 0.2);
        }

        .super-action-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(106, 17, 203, 0.3);
        }

        .super-action-card.warning {
            background: linear-gradient(135deg, #FF9800, #FF5722);
        }

        .super-action-card.danger {
            background: linear-gradient(135deg, #F44336, #D32F2F);
        }

        .super-action-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--accent-gold);
        }

        /* Database Backup Status */
        .backup-status {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .backup-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: var(--light-gray);
            border-radius: 8px;
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .super-admin-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .super-admin-stats {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .user-profile {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Include Super Admin Sidebar -->
    <?php if (file_exists('super_admin_sidebar.php')): ?>
        <?php include 'super_admin_sidebar.php'; ?>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Dashboard Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Super Admin Dashboard</h1>
                <p>Full system control and administration privileges</p>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($admin_name); ?></h4>
                        <div class="super-admin-badge">
                            <i class="fas fa-crown"></i> SUPER ADMIN
                        </div>
                    </div>
                </div>
                <a href="../auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Super Admin Stats -->
        <section class="super-admin-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number"><?php echo getAdminCount(); ?></div>
                <div class="stat-title">System Administrators</div>
                <div class="stat-trend">
                    <i class="fas fa-eye"></i> Full access to all admins
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-database"></i>
                </div>
                <div class="stat-number"><?php echo formatBytes(getDatabaseSize()); ?></div>
                <div class="stat-title">Database Size</div>
                <div class="stat-trend">
                    <i class="fas fa-server"></i> <?php echo getTableCount(); ?> tables
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="stat-number"><?php echo getAuditLogCount(); ?></div>
                <div class="stat-title">Audit Log Entries</div>
                <div class="stat-trend">
                    <i class="fas fa-clock"></i> Last 30 days
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-number"><?php echo getSecurityScore(); ?>%</div>
                <div class="stat-title">Security Score</div>
                <div class="stat-trend positive">
                    <i class="fas fa-check-circle"></i> All systems secure
                </div>
            </div>
        </section>

        <!-- System Health -->
        <section class="system-health">
            <h3><i class="fas fa-heartbeat"></i> System Health Status</h3>
            <div class="health-indicators">
                <div class="health-item">
                    <div class="health-status good"></div>
                    <div>
                        <strong>Database Connection</strong>
                        <p>Connected: <?php echo getDatabaseServer(); ?></p>
                    </div>
                </div>
                <div class="health-item">
                    <div class="health-status good"></div>
                    <div>
                        <strong>Server Uptime</strong>
                        <p><?php echo getServerUptime(); ?></p>
                    </div>
                </div>
                <div class="health-item">
                    <div class="health-status good"></div>
                    <div>
                        <strong>Storage Space</strong>
                        <p><?php echo getStorageUsage(); ?> used</p>
                    </div>
                </div>
                <div class="health-item">
                    <div class="health-status warning"></div>
                    <div>
                        <strong>Backup Status</strong>
                        <p>Last backup: <?php echo getLastBackupDate(); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Super Admin Actions -->
        <section class="super-admin-actions">
            <div class="super-action-card" onclick="window.location.href='manage_admins.php'">
                <div class="super-action-icon">
                    <i class="fas fa-user-crown"></i>
                </div>
                <h4>Manage Administrators</h4>
                <p>Add/remove system admins</p>
            </div>
            
            <div class="super-action-card" onclick="window.location.href='system_config.php'">
                <div class="super-action-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h4>System Configuration</h4>
                <p>Global settings</p>
            </div>
            
            <div class="super-action-card warning" onclick="window.location.href='database_backup.php'">
                <div class="super-action-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h4>Database Backup</h4>
                <p>Create system backup</p>
            </div>
            
            <div class="super-action-card danger" onclick="showAuditLogs()">
                <div class="super-action-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h4>Audit Logs</h4>
                <p>View all system activities</p>
            </div>
        </section>

        <!-- Admin Management -->
        <section class="admin-management">
            <h3><i class="fas fa-users-cog"></i> Administrator Management</h3>
            <div class="admin-list">
                <?php displayActiveAdmins(); ?>
            </div>
        </section>

        <!-- Database Backup Status -->
        <section class="backup-status">
            <h3><i class="fas fa-save"></i> Backup Status</h3>
            <?php displayBackupStatus(); ?>
        </section>

        <!-- System Logs -->
        <section class="system-logs">
            <h3><i class="fas fa-terminal"></i> Recent System Logs</h3>
            <?php displayRecentLogs(); ?>
        </section>

        <!-- System Information -->
        <section class="system-info">
            <h3><i class="fas fa-info-circle"></i> System Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                </div>
                <div class="info-item">
                    <strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
                </div>
                <div class="info-item">
                    <strong>MySQL Version:</strong> <?php echo getMySQLVersion(); ?>
                </div>
                <div class="info-item">
                    <strong>System Load:</strong> <?php echo getSystemLoad(); ?>
                </div>
            </div>
        </section>
    </div>

    <!-- Super Admin Modal -->
    <div class="modal" id="superAdminModal">
        <div class="modal-content">
            <h3 id="modalTitle"></h3>
            <div id="modalBody"></div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Super Admin specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize system health chart
            initSystemHealthChart();
            
            // Load real-time data
            loadRealtimeData();
            
            // Set up auto-refresh for system metrics
            setInterval(loadRealtimeData, 30000);
        });

        function initSystemHealthChart() {
            // System health monitoring chart
            const ctx = document.createElement('canvas');
            document.querySelector('.system-health').appendChild(ctx);
            
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: ['Performance', 'Security', 'Database', 'Network', 'Storage', 'Uptime'],
                    datasets: [{
                        label: 'System Health',
                        data: [95, 98, 92, 96, 88, 99],
                        backgroundColor: 'rgba(106, 17, 203, 0.2)',
                        borderColor: 'rgba(106, 17, 203, 1)',
                        borderWidth: 2
                    }]
                },
                options: {
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }

        function loadRealtimeData() {
            // Fetch real-time system data
            fetch('api/get_system_metrics.php')
                .then(response => response.json())
                .then(data => {
                    updateDashboardMetrics(data);
                });
        }

        function showAuditLogs() {
            // Load and display audit logs in modal
            fetch('api/get_audit_logs.php')
                .then(response => response.json())
                .then(data => {
                    showModal('System Audit Logs', formatAuditLogs(data));
                });
        }

        function showModal(title, content) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalBody').innerHTML = content;
            document.getElementById('superAdminModal').style.display = 'block';
        }

        // Session management with extended timeout for super admin
        let sessionTimeout = 45 * 60 * 1000; // 45 minutes for super admin
        let sessionTimer;

        function resetSessionTimer() {
            clearTimeout(sessionTimer);
            sessionTimer = setTimeout(() => {
                window.location.href = '../auth/logout.php?timeout=1';
            }, sessionTimeout);
        }

        // Reset timer on user activity
        ['click', 'mousemove', 'keypress'].forEach(event => {
            document.addEventListener(event, resetSessionTimer);
        });

        resetSessionTimer(); // Start initial timer
    </script>
</body>
</html>

<?php
// Helper functions (these would typically be in separate include files)

function getAdminCount() {
    // Database query to get admin count
    return 5; // Example count
}

function getDatabaseSize() {
    // Calculate database size
    return 1024 * 1024 * 150; // 150MB example
}

function formatBytes($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

function getAuditLogCount() {
    // Get audit log count from database
    return 1248;
}

function getSecurityScore() {
    // Calculate security score
    return 96;
}

function getDatabaseServer() {
    return 'MySQL 8.0';
}

function getServerUptime() {
    return '15 days, 6 hours';
}

function getStorageUsage() {
    return '65%';
}

function getLastBackupDate() {
    return '2024-01-15 02:00:00';
}

function displayActiveAdmins() {
    // Display list of active admins
    $admins = [
        ['name' => 'John Doe', 'email' => 'john@example.com', 'last_login' => '2024-01-20 10:30'],
        ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'last_login' => '2024-01-20 09:15'],
        ['name' => 'Mike Johnson', 'email' => 'mike@example.com', 'last_login' => '2024-01-19 16:45'],
    ];
    
    foreach ($admins as $admin) {
        echo '<div class="admin-card">';
        echo '<div class="admin-avatar">' . strtoupper(substr($admin['name'], 0, 1)) . '</div>';
        echo '<div>';
        echo '<strong>' . htmlspecialchars($admin['name']) . '</strong><br>';
        echo '<small>' . htmlspecialchars($admin['email']) . '</small><br>';
        echo '<small>Last login: ' . $admin['last_login'] . '</small>';
        echo '</div></div>';
    }
}

function displayBackupStatus() {
    // Display backup status
    $backups = [
        ['name' => 'Full Database', 'size' => '45MB', 'date' => '2024-01-20', 'status' => 'success'],
        ['name' => 'Incremental', 'size' => '12MB', 'date' => '2024-01-19', 'status' => 'success'],
        ['name' => 'User Data', 'size' => '28MB', 'date' => '2024-01-18', 'status' => 'warning'],
    ];
    
    foreach ($backups as $backup) {
        echo '<div class="backup-item">';
        echo '<div><strong>' . $backup['name'] . '</strong><br>';
        echo '<small>' . $backup['date'] . ' • ' . $backup['size'] . '</small></div>';
        echo '<span class="health-status ' . $backup['status'] . '"></span>';
        echo '</div>';
    }
}

function displayRecentLogs() {
    // Display recent system logs
    $logs = [
        ['message' => 'SUPER_ADMIN: Configuration updated by John Doe', 'level' => 'info', 'time' => '10:30:45'],
        ['message' => 'SECURITY: Failed login attempt from IP 192.168.1.100', 'level' => 'warning', 'time' => '10:25:12'],
        ['message' => 'DATABASE: Backup completed successfully', 'level' => 'info', 'time' => '02:00:00'],
        ['message' => 'SYSTEM: High memory usage detected', 'level' => 'critical', 'time' => '01:45:33'],
        ['message' => 'USER: New administrator account created', 'level' => 'info', 'time' => '01:30:15'],
    ];
    
    foreach ($logs as $log) {
        echo '<div class="log-entry ' . $log['level'] . '">';
        echo '[' . $log['time'] . '] ' . $log['message'];
        echo '</div>';
    }
}

function getMySQLVersion() {
    // Get MySQL version
    return '8.0.35';
}

function getSystemLoad() {
    // Get system load
    if (function_exists('sys_getloadavg')) {
        $load = sys_getloadavg();
        return round($load[0], 2) . ', ' . round($load[1], 2) . ', ' . round($load[2], 2);
    }
    return 'N/A';
}

function getTableCount() {
    // Get table count from database
    return 24;
}
?>