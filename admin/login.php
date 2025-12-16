<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Redirect if already logged in
redirectIfLoggedIn();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $userType = trim($_POST['user_type'] ?? 'admin');
    
    if ($email === '') $errors[] = 'Email is required';
    if ($password === '') $errors[] = 'Password is required';
    if ($userType === '') $errors[] = 'User type is required';
    
    if (!$errors) {
        global $conn;
        if ($userType === 'admin') {
            // Admin login
            $stmt = $conn->prepare("SELECT * FROM admins WHERE Email = ? AND IsActive = 1");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($admin = $result->fetch_assoc()) {
                // Verify password
                if (password_verify($password, $admin['Password'])) {
                    // Set session variables for admin
                    $_SESSION['admin_id'] = $admin['AdminID'];
                    $_SESSION['admin_email'] = $admin['Email'];
                    $_SESSION['admin_name'] = $admin['Name'];
                    $_SESSION['admin_role'] = $admin['Role'];
                    $_SESSION['user_type'] = 'admin';
                    
                    // Redirect to admin dashboard
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Invalid email or password';
                }
            } else {
                $errors[] = 'Invalid email or password';
            }
        } elseif ($userType === 'student') {
            // Student login
            $stmt = $conn->prepare("SELECT * FROM studentlogin WHERE Email = ? AND IsActive = 1");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($student = $result->fetch_assoc()) {
                // Verify password
                if (password_verify($password, $student['Password'])) {
                    // Set session variables for student
                    $_SESSION['student_id'] = $student['StudentID'];
                    $_SESSION['student_email'] = $student['Email'];
                    $_SESSION['student_name'] = $student['Name'];
                    $_SESSION['student_role'] = 'student';
                    $_SESSION['user_type'] = 'student';
                    
                    // Redirect to student dashboard
                    header('Location: student-dashboard.php');
                    exit;
                } else {
                    $errors[] = 'Invalid email or password';
                }
            } else {
                $errors[] = 'Invalid email or password';
            }
        } else {
            $errors[] = 'Invalid user type selected';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMHRC Admin Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            background: #ffffff;
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .login-header img {
            max-height: 120px;
            margin-bottom: 15px;
        }
        .login-header h3 {
            color: #333;
            font-weight: 600;
            margin: 0;
        }
        .login-body {
            padding: 40px;
        }
        .form-floating > label {
            color: #666;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        .forgot-link {
            font-size: 0.9rem;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .login-card {
                margin: 20px;
                border-radius: 10px;
            }
            .login-header {
                padding: 20px;
            }
            .login-body {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="https://imhrc.org/IMHRC-LOGO.jpg" alt="IMHRC Logo" class="img-fluid" onerror="this.style.display='none'">
                <h3>IMHRC Admin Panel</h3>
                <p class="text-muted mt-2">Sign in to your account</p>
            </div>
            <div class="login-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3 form-floating">
                        <select class="form-select" id="user_type" name="user_type" required style="padding-top: 1.625rem; height: calc(3.5rem + 2px);">
                            <option value="admin" <?php echo (($_POST['user_type'] ?? 'admin') === 'admin') ? 'selected' : ''; ?>>Admin Panel</option>
                            <option value="student" <?php echo (($_POST['user_type'] ?? '') === 'student') ? 'selected' : ''; ?>>Student Portal</option>
                        </select>
                        <label for="user_type">Login As</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        <label for="email">Email address</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="forgot-password.php" class="text-decoration-none forgot-link">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login w-100">Sign In</button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">
                        © <?php echo date('Y'); ?> IMHRC. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
