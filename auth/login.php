<?php
// login.php
session_start();

// Include the config file from config folder
include_once '../config/config.php';

// Define role-based redirections
$role_redirects = [
    'superadmin' => '../superadmin/superadmin_dashboard.php',
    'admin' => '../admin/dashboard.php',
    'hr' => '../hr/dashboard.php',
    'employee' => '../employee/dashboard.php'
];

// If user is already logged in, redirect based on role
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['user_role']) && isset($role_redirects[$_SESSION['user_role']])) {
        header('Location: ' . $role_redirects[$_SESSION['user_role']]);
        exit;
    } else {
        // If role not found, logout the user
        session_destroy();
        header('Location: login.php?error=invalid_role');
        exit;
    }
}

// Handle form submission
$login_error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';
    
    // Validate inputs
    if (empty($email) || empty($password_input)) {
        $login_error = 'Email and password are required.';
    } else {
        try {
            // Prepare SQL statement to get user with role validation
            $stmt = $pdo->prepare("
                SELECT id, username, email, password_hash, first_name, last_name, role, is_active
                FROM users 
                WHERE email = :email 
                AND is_active = 1
                AND role IN ('superadmin', 'admin', 'hr', 'employee')
            ");
            
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // Verify password
                if (password_verify($password_input, $user['password_hash'])) {
                    // Update last login
                    $updateStmt = $pdo->prepare("
                        UPDATE users 
                        SET last_login = NOW() 
                        WHERE id = :id
                    ");
                    $updateStmt->execute([':id' => $user['id']]);
                    
                    // Set session variables
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['login_time'] = time();
                    
                    // Set session timeout (8 hours)
                    $_SESSION['session_expire'] = time() + (8 * 60 * 60);
                    
                    // Redirect based on role
                    if (isset($role_redirects[$user['role']])) {
                        header('Location: ' . $role_redirects[$user['role']]);
                        exit;
                    } else {
                        $login_error = 'Invalid user role. Contact administrator.';
                    }
                    
                } else {
                    $login_error = 'Invalid email or password.';
                }
            } else {
                $login_error = 'Invalid email or password or account not active.';
            }
            
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $login_error = 'An error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR2 Admin | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a4b8c;
            --secondary-blue: #2c6cb0;
            --accent-teal: #00a8a8;
            --super-admin-red: #8B0000;
            --hr-purple: #6a0dad;
            --employee-green: #228B22;
            --light-blue: #e8f1f9;
            --light-gray: #f5f7fa;
            --medium-gray: #e6e9ef;
            --dark-gray: #333;
            --white: #ffffff;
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }

        /* Login Form Side */
        .login-form-container {
            flex: 1;
            background-color: var(--white);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
        }

        .logo-text h1 {
            color: var(--primary-blue);
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .logo-text p {
            color: #666;
            font-size: 0.9rem;
        }

        .login-header h2 {
            color: var(--dark-gray);
            font-size: 1.8rem;
        }

        .login-header p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Form Styling */
        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
        }

        .form-control {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid var(--medium-gray);
            border-radius: 6px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-gray);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            background-color: var(--white);
            box-shadow: 0 0 0 3px rgba(26, 75, 140, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
        }

        .remember-me label {
            margin-bottom: 0;
            color: #666;
            font-size: 0.9rem;
        }

        .forgot-password {
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .forgot-password:hover {
            color: var(--secondary-blue);
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 20px;
        }

        .login-btn:hover {
            background-color: var(--secondary-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 75, 140, 0.2);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .error-message {
            background-color: rgba(244, 67, 54, 0.1);
            color: #F44336;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        .error-message i {
            margin-right: 10px;
        }

        .success-message {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        .success-message i {
            margin-right: 10px;
        }

        /* Illustration Side */
        .login-illustration {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-illustration::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }

        .illustration-content {
            position: relative;
            z-index: 1;
        }

        .illustration-content h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: white;
        }

        .illustration-content p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .features-list {
            list-style: none;
            margin-bottom: 40px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .features-list i {
            width: 25px;
            height: 25px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 0.8rem;
        }

        .illustration-img {
            text-align: center;
            margin-top: 30px;
        }

        .illustration-img i {
            font-size: 8rem;
            opacity: 0.8;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
            color: #666;
        }

        .login-footer a {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .login-form-container {
                padding: 40px 30px;
            }
            
            .login-illustration {
                padding: 40px 30px;
            }
            
            .illustration-content h2 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .login-container {
                min-height: auto;
            }
            
            .login-form-container, .login-illustration {
                padding: 30px 20px;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .forgot-password {
                margin-top: 10px;
            }
            
            .logo {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-icon {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Login Form -->
        <div class="login-form-container">
            <div class="login-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="logo-text">
                        <h1>Human Resource</h1>
                        <p>Talent Competency Platform</p>
                    </div>
                </div>
                <h2>Welcome Back</h2>
                <p>Please enter your credentials to access the system.</p>
            </div>

            <?php if ($login_error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['logout']) && $_GET['logout'] == '1'): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    You have been successfully logged out.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['timeout']) && $_GET['timeout'] == '1'): ?>
                <div class="error-message">
                    <i class="fas fa-clock"></i>
                    Your session has expired. Please login again.
                </div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Enter your email address" 
                            value="<?php echo htmlspecialchars($email); ?>"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter your password" 
                            required
                        >
                    </div>
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="login-footer">
                <p>© <?php echo date('Y'); ?> HR2 Talent Competency Platform. All rights reserved.</p>
            </div>
        </div>

        <!-- Illustration Side -->
        <div class="login-illustration">
            <div class="illustration-content">
                <h2>Transform Your Talent Management</h2>
                <p>Access powerful tools to develop competencies, create career paths, and drive organizational growth through strategic talent development.</p>
                
                <ul class="features-list">
                    <li>
                        <i class="fas fa-check"></i>
                        <span>Track employee competency development</span>
                    </li>
                    <li>
                        <i class="fas fa-check"></i>
                        <span>Design personalized career progression paths</span>
                    </li>
                    <li>
                        <i class="fas fa-check"></i>
                        <span>Generate insightful analytics and reports</span>
                    </li>
                    <li>
                        <i class="fas fa-check"></i>
                        <span>Monitor talent development in real-time</span>
                    </li>
                </ul>

                <div class="illustration-img">
                    <i class="fas fa-chart-network"></i>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation and interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.querySelector('.login-form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const loginBtn = document.querySelector('.login-btn');
            
            // Add focus effects
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
            
            // Form submission animation
            loginForm.addEventListener('submit', function(e) {
                // Basic validation
                if (!emailInput.value || !passwordInput.value) {
                    e.preventDefault();
                    return;
                }
                
                // Show loading state
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
                loginBtn.disabled = true;
            });
            
            // Password visibility toggle
            const passwordToggle = document.createElement('span');
            passwordToggle.innerHTML = '<i class="fas fa-eye"></i>';
            passwordToggle.style.position = 'absolute';
            passwordToggle.style.right = '15px';
            passwordToggle.style.top = '50%';
            passwordToggle.style.transform = 'translateY(-50%)';
            passwordToggle.style.cursor = 'pointer';
            passwordToggle.style.color = '#777';
            passwordToggle.style.zIndex = '10';
            
            passwordInput.parentElement.appendChild(passwordToggle);
            
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
            
            // Auto-focus on email field
            emailInput.focus();
        });
    </script>
</body>
</html>