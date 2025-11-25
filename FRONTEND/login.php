<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gender Smart Login</title>
  <link rel="stylesheet" href="css/login.css">
  <link rel="stylesheet" href="css/login_enhanced.css">
  <link rel="stylesheet" href="css/animations.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script defer src="js/login_enhanced.js"></script>
</head>
<body>
<div class="transition-overlay"></div>
    <div class="login-container page-transition">
    <div class="info-panel slide-from-left">
    <img src="../image/logo.png" alt="Gender Smart Logo" class="logo">
    <h1>Gender Smart</h1>
      <h2>Student Portal</h2>
      <p>
        Welcome to Gender Smart Student Portal, an interactive educational platform designed to promote
        gender sensitivity and inclusive practices through engaging, gamified learning experiences.
      </p>
      <ul class="feature-list">
        <li class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <span class="feature-text">Interactive Learning Modules</span>
        </li>
        <li class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <span class="feature-text">Progress Tracking & Analytics</span>
        </li>
        <li class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-route"></i>
          </div>
          <span class="feature-text">Personalized Learning Path</span>
        </li>
        <li class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-star"></i>
          </div>
          <span class="feature-text">Expert-Curated Content</span>
        </li>
      </ul>
      <small>
        Developed with gender studies experts and educational technologists.
      </small>
    </div>
    <div class="form-panel slide-from-right">
      <div class="form-header">
        <h2>STUDENT LOGIN</h2>
        <p>Access your student account</p>
      </div>

      <?php if (!empty($error)): ?>
      <div class="error-popup" id="errorPopup">
        <div class="error-content">
          <i class="fas fa-exclamation-triangle"></i>
          <span><?= htmlspecialchars($error) ?></span>
          <button onclick="closeErrorPopup()" class="close-btn">&times;</button>
        </div>
      </div>
      <?php endif; ?>

      <form id="login-form" class="login-form">
        <div class="form-group">
          <label>Student ID</label>
          <input type="text" name="student_id" placeholder="Enter your student ID" required>
          <i class="fas fa-id-card"></i>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Enter your password" required>
          <i class="fas fa-lock"></i>
        </div>

        <button type="submit" class="signin-btn">Sign In</button>
      </form>

      <div class="signup-text">
        <p>Don't have an account? <a href="register.php">Sign up</a></p>
      </div>
    </div>
  </div>
</body>
</html>
