<?php
// user_management.php - User Management Page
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
$active_tab = $_GET['tab'] ?? 'add-users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | HR2 Talent Platform</title>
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

        .btn-success {
            background-color: #4CAF50;
            color: white;
        }

        .btn-success:hover {
            background-color: #45a049;
        }

        .btn-danger {
            background-color: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background-color: #da190b;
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

        .dashboard-card p {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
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

        .status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }

        .status-pending {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        /* Form Styles */
        .form-container {
            background-color: var(--light-blue);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-col {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(26, 75, 140, 0.1);
        }

        /* Permission Grid */
        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .permission-item {
            background-color: var(--white);
            border: 1px solid var(--medium-gray);
            border-radius: 6px;
            padding: 15px;
        }

        .permission-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .permission-header h4 {
            margin-bottom: 0;
            color: var(--primary-blue);
        }

        .permission-actions {
            display: flex;
            gap: 5px;
        }

        .permission-action {
            background: none;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            padding: 3px 8px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .permission-action.active {
            background-color: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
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

        /* User Card */
        .user-card {
            display: flex;
            align-items: center;
            padding: 20px;
            background-color: var(--white);
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .user-card-avatar {
            width: 60px;
            height: 60px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            margin-right: 20px;
        }

        .user-card-info {
            flex: 1;
        }

        .user-card-info h4 {
            margin-bottom: 5px;
            color: var(--primary-blue);
        }

        .user-card-info p {
            color: #666;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .user-card-actions {
            display: flex;
            gap: 10px;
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

            .form-row {
                flex-direction: column;
                gap: 0;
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

            .user-card {
                flex-direction: column;
                text-align: center;
            }

            .user-card-avatar {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .user-card-actions {
                margin-top: 15px;
                justify-content: center;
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

            .permissions-grid {
                grid-template-columns: 1fr;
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
                <h1>User Management</h1>
                <p>Manage system users, permissions, and access controls</p>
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
                    <a href="?tab=add-users" class="tab-link <?php echo $active_tab == 'add-users' ? 'active' : ''; ?>">
                        <i class="fas fa-user-plus tab-icon"></i>
                        Add Users
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=edit-users" class="tab-link <?php echo $active_tab == 'edit-users' ? 'active' : ''; ?>">
                        <i class="fas fa-edit tab-icon"></i>
                        Edit Users
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=roles-permissions" class="tab-link <?php echo $active_tab == 'roles-permissions' ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield tab-icon"></i>
                        Roles & Permissions
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=manage-access" class="tab-link <?php echo $active_tab == 'manage-access' ? 'active' : ''; ?>">
                        <i class="fas fa-user-slash tab-icon"></i>
                        Manage Access
                    </a>
                </li>
                <li class="tab-item">
                    <a href="?tab=user-reports" class="tab-link <?php echo $active_tab == 'user-reports' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar tab-icon"></i>
                        User Reports
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Tab 1: Add Users -->
        <div id="tab-add-users" class="tab-content <?php echo $active_tab == 'add-users' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-user-plus"></i> Create and Add Users</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary" onclick="resetAddUserForm()">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                    <button class="btn btn-success" onclick="submitAddUserForm()">
                        <i class="fas fa-save"></i> Save User
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-users"></i> Add Employees</h3>
                    <p>Add new employees to the system with their basic information, department assignment, and initial role.</p>
                    <div class="card-stats">
                        <div class="stat-label">Last Added: Today</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-tag"></i> Add Customers</h3>
                    <p>Create customer accounts with appropriate access levels and permissions for external collaboration.</p>
                    <div class="card-stats">
                        <div class="stat-label">Last Added: 2 days ago</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-cog"></i> Add System Users</h3>
                    <p>Create accounts for system administrators, managers, and other internal users with specific privileges.</p>
                    <div class="card-stats">
                        <div class="stat-label">Last Added: Yesterday</div>
                    </div>
                </div>
            </div>

            <div class="form-container">
                <h3>Add New User</h3>
                <form id="addUserForm">
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="userType">User Type *</label>
                                <select id="userType" name="userType" required>
                                    <option value="">Select user type</option>
                                    <option value="employee">Employee</option>
                                    <option value="customer">Customer</option>
                                    <option value="admin">System Administrator</option>
                                    <option value="manager">Manager</option>
                                    <option value="viewer">View-Only User</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="username">Username *</label>
                                <input type="text" id="username" name="username" required placeholder="Enter username">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required placeholder="Enter first name">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required placeholder="Enter last name">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="Enter email address">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <select id="department" name="department">
                                    <option value="">Select department</option>
                                    <option value="merchandising">Merchandising</option>
                                    <option value="marketing">Marketing</option>
                                    <option value="sales">Sales</option>
                                    <option value="operations">Operations</option>
                                    <option value="hr">Human Resources</option>
                                    <option value="it">IT</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <input type="password" id="password" name="password" required placeholder="Enter password">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="confirmPassword">Confirm Password *</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm password">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="initialRole">Initial Role *</label>
                                <select id="initialRole" name="initialRole" required>
                                    <option value="">Select initial role</option>
                                    <option value="user">Standard User</option>
                                    <option value="viewer">View-Only</option>
                                    <option value="editor">Editor</option>
                                    <option value="manager">Manager</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="startDate">Start Date</label>
                                <input type="date" id="startDate" name="startDate">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Any additional information about this user"></textarea>
                    </div>

                    <div class="form-group">
                        <div style="background-color: #e8f5e9; padding: 15px; border-radius: 4px; margin-top: 20px;">
                            <h4><i class="fas fa-info-circle"></i> What happens next?</h4>
                            <p style="margin-bottom: 0;">After saving, the user will receive an email with login instructions and their initial password. You can later modify their permissions and access levels.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tab 2: Edit Users -->
        <div id="tab-edit-users" class="tab-content <?php echo $active_tab == 'edit-users' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-edit"></i> Edit or Update User Information</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-search"></i> Search Users
                    </button>
                    <button class="btn btn-primary" onclick="exportUserData()">
                        <i class="fas fa-download"></i> Export User List
                    </button>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>Search by Name or Email</label>
                    <input type="text" placeholder="Enter name or email" id="searchUser">
                </div>
                <div class="filter-group">
                    <label>Department</label>
                    <select id="filterDepartment">
                        <option value="">All Departments</option>
                        <option value="merchandising">Merchandising</option>
                        <option value="marketing">Marketing</option>
                        <option value="sales">Sales</option>
                        <option value="operations">Operations</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select id="filterStatus">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary" onclick="filterUsers()">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>

            <!-- User Cards -->
            <div id="userList">
                <div class="user-card">
                    <div class="user-card-avatar">JS</div>
                    <div class="user-card-info">
                        <h4>John Smith</h4>
                        <p>john.smith@company.com</p>
                        <p>Merchandising Department | Senior Merchandiser</p>
                        <p><span class="status-badge status-active">Active</span> | Last login: Today</p>
                    </div>
                    <div class="user-card-actions">
                        <button class="btn btn-secondary" onclick="editUser(1)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-secondary" onclick="viewUser(1)">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </div>

                <div class="user-card">
                    <div class="user-card-avatar">SJ</div>
                    <div class="user-card-info">
                        <h4>Sarah Johnson</h4>
                        <p>sarah.j@company.com</p>
                        <p>Marketing Department | Marketing Manager</p>
                        <p><span class="status-badge status-active">Active</span> | Last login: Yesterday</p>
                    </div>
                    <div class="user-card-actions">
                        <button class="btn btn-secondary" onclick="editUser(2)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-secondary" onclick="viewUser(2)">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </div>

                <div class="user-card">
                    <div class="user-card-avatar">MC</div>
                    <div class="user-card-info">
                        <h4>Michael Chen</h4>
                        <p>michael.chen@company.com</p>
                        <p>Operations Department | Operations Lead</p>
                        <p><span class="status-badge status-pending">Password Reset Required</span> | Last login: 5 days ago</p>
                    </div>
                    <div class="user-card-actions">
                        <button class="btn btn-secondary" onclick="editUser(3)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-secondary" onclick="viewUser(3)">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </div>

                <div class="user-card">
                    <div class="user-card-avatar">EW</div>
                    <div class="user-card-info">
                        <h4>Emma Wilson</h4>
                        <p>emma.w@company.com</p>
                        <p>Merchandising Department | Junior Merchandiser</p>
                        <p><span class="status-badge status-active">Active</span> | Last login: Today</p>
                    </div>
                    <div class="user-card-actions">
                        <button class="btn btn-secondary" onclick="editUser(4)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-secondary" onclick="viewUser(4)">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </div>
            </div>

            <!-- Edit User Form (Hidden by default) -->
            <div id="editUserFormContainer" style="display: none;">
                <div class="form-container">
                    <h3>Edit User Information</h3>
                    <form id="editUserForm">
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editFirstName">First Name *</label>
                                    <input type="text" id="editFirstName" name="editFirstName" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editLastName">Last Name *</label>
                                    <input type="text" id="editLastName" name="editLastName" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editEmail">Email Address *</label>
                                    <input type="email" id="editEmail" name="editEmail" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editPhone">Phone Number</label>
                                    <input type="tel" id="editPhone" name="editPhone">
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editDepartment">Department</label>
                                    <select id="editDepartment" name="editDepartment">
                                        <option value="">Select department</option>
                                        <option value="merchandising">Merchandising</option>
                                        <option value="marketing">Marketing</option>
                                        <option value="sales">Sales</option>
                                        <option value="operations">Operations</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="editPosition">Position/Title</label>
                                    <input type="text" id="editPosition" name="editPosition">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Login Credentials</label>
                            <div style="background-color: var(--light-gray); padding: 15px; border-radius: 4px;">
                                <p style="margin-bottom: 10px;">Reset password or update login information:</p>
                                <button type="button" class="btn btn-secondary" onclick="resetPassword()">
                                    <i class="fas fa-key"></i> Reset Password
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="sendLoginReminder()">
                                    <i class="fas fa-envelope"></i> Send Login Reminder
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="cancelEdit()">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 3: Roles & Permissions -->
        <div id="tab-roles-permissions" class="tab-content <?php echo $active_tab == 'roles-permissions' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-user-shield"></i> Assign Roles and Permissions</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-copy"></i> Duplicate Role
                    </button>
                    <button class="btn btn-primary" onclick="createNewRole()">
                        <i class="fas fa-plus"></i> Create New Role
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user"></i> Standard User</h3>
                    <p>Basic access with view-only permissions for assigned modules</p>
                    <div class="card-stats">
                        <div class="stat-number">156</div>
                        <div class="stat-label">Users assigned</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-edit"></i> Editor</h3>
                    <p>Can view and edit data but cannot delete or manage users</p>
                    <div class="card-stats">
                        <div class="stat-number">42</div>
                        <div class="stat-label">Users assigned</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-tie"></i> Manager</h3>
                    <p>Full access to team data, can manage team members and reports</p>
                    <div class="card-stats">
                        <div class="stat-number">18</div>
                        <div class="stat-label">Users assigned</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-cog"></i> Administrator</h3>
                    <p>Full system access including user management and system settings</p>
                    <div class="card-stats">
                        <div class="stat-number">5</div>
                        <div class="stat-label">Users assigned</div>
                    </div>
                </div>
            </div>

            <h3>Role Permissions Matrix</h3>
            <div class="permissions-grid">
                <div class="permission-item">
                    <div class="permission-header">
                        <h4>User Management</h4>
                        <div class="permission-actions">
                            <button class="permission-action active">None</button>
                            <button class="permission-action">View</button>
                            <button class="permission-action">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>Manage user accounts and permissions</p>
                </div>

                <div class="permission-item">
                    <div class="permission-header">
                        <h4>Competency Data</h4>
                        <div class="permission-actions">
                            <button class="permission-action">None</button>
                            <button class="permission-action active">View</button>
                            <button class="permission-action">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>View and edit competency assessment data</p>
                </div>

                <div class="permission-item">
                    <div class="permission-header">
                        <h4>Reports</h4>
                        <div class="permission-actions">
                            <button class="permission-action">None</button>
                            <button class="permission-action active">View</button>
                            <button class="permission-action">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>Generate and view system reports</p>
                </div>

                <div class="permission-item">
                    <div class="permission-header">
                        <h4>Training Modules</h4>
                        <div class="permission-actions">
                            <button class="permission-action">None</button>
                            <button class="permission-action">View</button>
                            <button class="permission-action active">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>Manage training content and assignments</p>
                </div>

                <div class="permission-item">
                    <div class="permission-header">
                        <h4>System Settings</h4>
                        <div class="permission-actions">
                            <button class="permission-action active">None</button>
                            <button class="permission-action">View</button>
                            <button class="permission-action">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>Configure system parameters and settings</p>
                </div>

                <div class="permission-item">
                    <div class="permission-header">
                        <h4>Data Export</h4>
                        <div class="permission-actions">
                            <button class="permission-action">None</button>
                            <button class="permission-action active">View</button>
                            <button class="permission-action">Edit</button>
                            <button class="permission-action">Full</button>
                        </div>
                    </div>
                    <p>Export data to external formats</p>
                </div>
            </div>

            <div style="margin-top: 30px; padding: 20px; background-color: var(--light-blue); border-radius: 8px;">
                <h3><i class="fas fa-info-circle"></i> About Role Permissions</h3>
                <p>Permissions determine what users can see and do in the system:</p>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li><strong>None:</strong> Cannot access this module</li>
                    <li><strong>View:</strong> Can only view data (read-only)</li>
                    <li><strong>Edit:</strong> Can view and edit data but cannot delete</li>
                    <li><strong>Full:</strong> Full access including delete and management functions</li>
                </ul>
            </div>
        </div>

        <!-- Tab 4: Manage Access -->
        <div id="tab-manage-access" class="tab-content <?php echo $active_tab == 'manage-access' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-user-slash"></i> Deactivate or Delete Users</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary" onclick="showInactiveUsers()">
                        <i class="fas fa-eye"></i> View Inactive Users
                    </button>
                    <button class="btn btn-danger" onclick="bulkDeactivate()">
                        <i class="fas fa-user-slash"></i> Bulk Deactivate
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-user-check"></i> Active Users</h3>
                    <p>Users with current system access</p>
                    <div class="card-stats">
                        <div class="stat-number">221</div>
                        <div class="stat-label">Currently active</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-user-clock"></i> Inactive Users</h3>
                    <p>Users whose access has been deactivated</p>
                    <div class="card-stats">
                        <div class="stat-number">34</div>
                        <div class="stat-label">Deactivated accounts</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-exclamation-triangle"></i> Pending Deactivation</h3>
                    <p>Scheduled for access removal</p>
                    <div class="card-stats">
                        <div class="stat-number">8</div>
                        <div class="stat-label">To be deactivated</div>
                    </div>
                </div>
            </div>

            <h3>Users Scheduled for Deactivation</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Department</th>
                        <th>Last Login</th>
                        <th>Deactivation Reason</th>
                        <th>Scheduled Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>Robert Brown</strong><br>
                            robert.b@company.com
                        </td>
                        <td>Sales</td>
                        <td>2024-02-15</td>
                        <td>Left the organization</td>
                        <td>2024-03-30</td>
                        <td>
                            <button class="btn btn-danger" onclick="deactivateUser(5)">
                                <i class="fas fa-user-slash"></i> Deactivate Now
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Lisa Wang</strong><br>
                            lisa.w@company.com
                        </td>
                        <td>Marketing</td>
                        <td>2024-02-28</td>
                        <td>Contract ended</td>
                        <td>2024-04-05</td>
                        <td>
                            <button class="btn btn-danger" onclick="deactivateUser(6)">
                                <i class="fas fa-user-slash"></i> Deactivate Now
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>David Miller</strong><br>
                            david.m@company.com
                        </td>
                        <td>Operations</td>
                        <td>2024-03-01</td>
                        <td>Role change (no longer needs access)</td>
                        <td>2024-03-25</td>
                        <td>
                            <button class="btn btn-danger" onclick="deactivateUser(7)">
                                <i class="fas fa-user-slash"></i> Deactivate Now
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 30px; padding: 20px; background-color: #fff3e0; border-radius: 8px;">
                <h3><i class="fas fa-shield-alt"></i> Security Note</h3>
                <p>Deactivating users helps maintain security and data integrity by:</p>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li>Preventing unauthorized access by former employees</li>
                    <li>Reducing license costs for inactive accounts</li>
                    <li>Maintaining clean user directories</li>
                    <li>Ensuring compliance with data protection regulations</li>
                </ul>
                <p style="margin-top: 15px; font-weight: 500;">Note: Deactivated users can be reactivated if needed.</p>
            </div>

            <div class="form-container" style="margin-top: 30px;">
                <h3>Deactivate User</h3>
                <form id="deactivateUserForm">
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="deactivateUser">Select User *</label>
                                <select id="deactivateUser" name="deactivateUser" required>
                                    <option value="">Select user to deactivate</option>
                                    <option value="1">John Smith (Merchandising)</option>
                                    <option value="2">Sarah Johnson (Marketing)</option>
                                    <option value="3">Michael Chen (Operations)</option>
                                    <option value="4">Emma Wilson (Merchandising)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="deactivationReason">Reason *</label>
                                <select id="deactivationReason" name="deactivationReason" required>
                                    <option value="">Select reason</option>
                                    <option value="left">Left the organization</option>
                                    <option value="contract">Contract ended</option>
                                    <option value="role">Role change</option>
                                    <option value="access">No longer needs access</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deactivationNotes">Additional Notes</label>
                        <textarea id="deactivationNotes" name="deactivationNotes" rows="3" placeholder="Any additional information about this deactivation"></textarea>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="sendNotification" name="sendNotification" checked>
                            Send notification email to user
                        </label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-user-slash"></i> Deactivate User
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="resetDeactivateForm()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tab 5: User Reports -->
        <div id="tab-user-reports" class="tab-content <?php echo $active_tab == 'user-reports' ? 'active' : ''; ?>">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> User Reports</h2>
                <div class="section-actions">
                    <button class="btn btn-secondary">
                        <i class="fas fa-calendar"></i> Set Date Range
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-file-pdf"></i> Generate PDF Report
                    </button>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-line"></i> User Growth</h3>
                    <canvas id="userGrowthChart" width="300" height="150"></canvas>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-pie"></i> Role Distribution</h3>
                    <canvas id="roleDistributionChart" width="300" height="150"></canvas>
                </div>

                <div class="dashboard-card">
                    <h3><i class="fas fa-chart-bar"></i> Department Breakdown</h3>
                    <canvas id="departmentChart" width="300" height="150"></canvas>
                </div>
            </div>

            <h3>Available Reports</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 20px;">
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-file-alt"></i> User Activity Report</h4>
                    <p>Login activity and system usage by user</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-user-clock"></i> Inactive Users Report</h4>
                    <p>List of users with no recent activity</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-user-shield"></i> Permission Audit Report</h4>
                    <p>Review of user permissions and access levels</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
                <div style="background-color: var(--light-blue); padding: 20px; border-radius: 8px;">
                    <h4><i class="fas fa-history"></i> User Change History</h4>
                    <p>Track changes to user accounts and permissions</p>
                    <button class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>

            <h3 style="margin-top: 30px;">Recent User Activity</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Last Login</th>
                        <th>Actions Today</th>
                        <th>Active Sessions</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>2024-03-15 09:24</td>
                        <td>42</td>
                        <td>1</td>
                        <td><span class="status-badge status-active">Online Now</span></td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>2024-03-15 08:15</td>
                        <td>28</td>
                        <td>0</td>
                        <td><span class="status-badge status-active">Offline</span></td>
                    </tr>
                    <tr>
                        <td>Michael Chen</td>
                        <td>2024-03-14 14:32</td>
                        <td>15</td>
                        <td>0</td>
                        <td><span class="status-badge status-active">Offline</span></td>
                    </tr>
                    <tr>
                        <td>Emma Wilson</td>
                        <td>2024-03-15 10:05</td>
                        <td>56</td>
                        <td>1</td>
                        <td><span class="status-badge status-active">Online Now</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize charts for Reports tab
        document.addEventListener('DOMContentLoaded', function() {
            // User Growth Chart
            const growthCtx = document.getElementById('userGrowthChart').getContext('2d');
            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Total Users',
                        data: [180, 195, 210, 215, 220, 225],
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

            // Role Distribution Chart
            const roleCtx = document.getElementById('roleDistributionChart').getContext('2d');
            new Chart(roleCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Standard Users', 'Editors', 'Managers', 'Administrators'],
                    datasets: [{
                        data: [156, 42, 18, 5],
                        backgroundColor: ['#1a4b8c', '#00a8a8', '#2c6cb0', '#e6e9ef']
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

            // Department Chart
            const deptCtx = document.getElementById('departmentChart').getContext('2d');
            new Chart(deptCtx, {
                type: 'bar',
                data: {
                    labels: ['Merchandising', 'Marketing', 'Sales', 'Operations', 'HR', 'IT'],
                    datasets: [{
                        label: 'Users',
                        data: [85, 42, 38, 28, 15, 13],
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
        });

        // Form submission for adding users
        function submitAddUserForm() {
            const form = document.getElementById('addUserForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }

            // In a real application, you would send this data to the server
            alert('User added successfully! An email has been sent to the user with login instructions.');
            resetAddUserForm();
        }

        function resetAddUserForm() {
            document.getElementById('addUserForm').reset();
        }

        // User management functions
        function editUser(userId) {
            // In a real application, you would fetch user data from the server
            document.getElementById('editUserFormContainer').style.display = 'block';
            document.getElementById('userList').style.display = 'none';
            
            // Pre-populate form with user data (mock data for demo)
            document.getElementById('editFirstName').value = 'John';
            document.getElementById('editLastName').value = 'Smith';
            document.getElementById('editEmail').value = 'john.smith@company.com';
            document.getElementById('editPhone').value = '+1 (555) 123-4567';
            document.getElementById('editDepartment').value = 'merchandising';
            document.getElementById('editPosition').value = 'Senior Merchandiser';
        }

        function viewUser(userId) {
            alert('Viewing user details for user ID: ' + userId + '\nIn a real application, this would show detailed user information.');
        }

        function cancelEdit() {
            document.getElementById('editUserFormContainer').style.display = 'none';
            document.getElementById('userList').style.display = 'block';
        }

        function resetPassword() {
            alert('Password reset email sent to user. They will receive instructions to set a new password.');
        }

        function sendLoginReminder() {
            alert('Login reminder email sent to user.');
        }

        function filterUsers() {
            alert('Filtering users based on search criteria...');
        }

        function exportUserData() {
            alert('Exporting user list to CSV file...');
        }

        // Roles and permissions functions
        function createNewRole() {
            alert('Create New Role dialog would open here. This is a demo.');
        }

        // Permission button functionality
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.permission-action').forEach(button => {
                button.addEventListener('click', function() {
                    const parent = this.parentElement;
                    parent.querySelectorAll('.permission-action').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    this.classList.add('active');
                });
            });
        });

        // User deactivation functions
        function deactivateUser(userId) {
            if (confirm('Are you sure you want to deactivate this user? They will lose access to the system.')) {
                alert('User deactivated successfully. Their access has been revoked.');
                // In a real application, you would send a request to the server
            }
        }

        function bulkDeactivate() {
            alert('Bulk deactivation dialog would open here. This is a demo.');
        }

        function showInactiveUsers() {
            alert('Showing list of inactive users...');
        }

        function resetDeactivateForm() {
            document.getElementById('deactivateUserForm').reset();
        }

        // Handle deactivate user form submission
        document.getElementById('deactivateUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to deactivate this user?')) {
                alert('User deactivation scheduled successfully.');
                this.reset();
            }
        });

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