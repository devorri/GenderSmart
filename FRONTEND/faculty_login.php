<?php
session_start();
// If already logged in, redirect to dashboard
if (isset($_SESSION['faculty_id'])) {
    header("Location: faculty_dashboard.php");
    exit;
}

// Check for error message from backend
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']); // Clear error after displaying
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Login - Gender Smart E-Learning</title>
    <link rel="stylesheet" href="css/faculty_login_enhanced.css">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="info-panel slide-from-left">
            <img src="../image/logo.png" alt="Gender Smart Logo" class="logo">
            <h1>Gender Smart</h1>
            <h2>Faculty Portal</h2>
            <p>
                Welcome to Gender Smart Faculty Portal, your comprehensive platform for managing
                student accounts, creating interactive modules, and tracking academic progress
                through our innovative e-learning system.
            </p>
            <ul class="feature-list">
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="feature-text">Student Management</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <span class="feature-text">Interactive Modules</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span class="feature-text">Analytics & Reports</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <span class="feature-text">Activity Management</span>
                </li>
            </ul>
            <small>
                Access your faculty account to manage your students and course materials.
            </small>
        </div>

        <div class="form-panel slide-from-right">
            <div class="form-header">
                <h2>FACULTY LOGIN</h2>
                <p>Access your faculty account</p>
            </div>

            <!-- SHOW ERROR MESSAGE -->
            <?php if (!empty($error)) : ?>
                <div class="error-popup" id="errorPopup" role="alert" aria-live="assertive">
                    <div class="error-content">
                        <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                        <button onclick="closeErrorPopup()" class="close-btn" aria-label="Close error">&times;</button>
                    </div>
                </div>
            <?php endif; ?>

            <form id="faculty-login-form" class="login-form" method="POST" action="../BACKEND/faculty_login.php" autocomplete="on">
                <div class="form-group">
                    <label for="faculty_id">Faculty ID</label>
                    <input type="text" id="faculty_id" name="faculty_id" placeholder="Enter your faculty ID" required autocomplete="username" minlength="3" value="<?php echo htmlspecialchars($_POST['faculty_id'] ?? ''); ?>">
                    <i class="fas fa-id-card" aria-hidden="true"></i>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your faculty password" required autocomplete="current-password" minlength="8">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                </div>

                <button type="submit" class="signin-btn">Sign In</button>
            </form>

            <div class="signup-text">
                <p>Don't have an account? Contact your administrator.</p>
                <div class="help-links">
                    <a href="admin_login.php" class="help-link">
                        <i class="fas fa-user-shield" aria-hidden="true"></i>
                        Admin Login
                    </a>
                    <a href="homepage/homepage.html" class="help-link">
                        <i class="fas fa-home" aria-hidden="true"></i>
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="js/faculty_login_enhanced.js"></script>
</body>
</html>