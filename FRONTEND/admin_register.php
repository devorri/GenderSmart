<?php
session_start();
$error = '';
$success = '';

if (isset($_SESSION['admin_register_error'])) {
    $error = $_SESSION['admin_register_error'];
    unset($_SESSION['admin_register_error']);
}

if (isset($_SESSION['admin_register_success'])) {
    $success = $_SESSION['admin_register_success'];
    unset($_SESSION['admin_register_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Registration - Gender Smart</title>
  <link rel="stylesheet" href="css/admin_login.css">
  <link rel="stylesheet" href="css/animations.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="transition-overlay"></div>
  <div class="admin-login-container page-transition">
    <div class="admin-info-panel slide-from-left">
      <img src="../image/logo.png" alt="Gender Smart Logo" class="logo">
      <h1>Admin Registration</h1>
      <h2>Create New Admin Account</h2>
      <p>
        Register a new administrator account for the Gender Smart system. 
        All admin accounts require approval and are subject to security verification.
      </p>
      <ul class="admin-feature-list">
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-user-plus"></i>
          </div>
          <span class="admin-feature-text">Secure Registration</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <span class="admin-feature-text">Role-Based Access</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-key"></i>
          </div>
          <span class="admin-feature-text">Encrypted Passwords</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-clipboard-check"></i>
          </div>
          <span class="admin-feature-text">Activity Logging</span>
        </li>
      </ul>
      <small>
        All admin registrations are logged and monitored for security purposes.
      </small>
    </div>

    <div class="admin-form-panel slide-from-right">
      <div class="admin-form-header">
        <h2>ADMIN REGISTRATION</h2>
        <p>Create new administrator account</p>
      </div>

      <!-- SHOW SUCCESS MESSAGE -->
      <?php if (!empty($success)) : ?>
        <div class="admin-success-popup" id="adminSuccessPopup">
          <div class="admin-success-content">
            <div class="popup-icon success-icon">
              <i class="fas fa-check-circle"></i>
            </div>
            <div class="popup-message">
              <h4>Success</h4>
              <p><?php echo htmlspecialchars($success); ?></p>
            </div>
            <button onclick="closeAdminSuccessPopup()" class="admin-close-btn">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      <?php endif; ?>

      <!-- SHOW ERROR MESSAGE -->
      <?php if (!empty($error)) : ?>
        <div class="admin-error-popup" id="adminErrorPopup">
          <div class="admin-error-content">
            <div class="popup-icon error-icon">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="popup-message">
              <h4>Error</h4>
              <p><?php echo htmlspecialchars($error); ?></p>
            </div>
            <button onclick="closeAdminErrorPopup()" class="admin-close-btn">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      <?php endif; ?>

      <form method="POST" action="../BACKEND/admin_register.php" id="adminRegisterForm">
        <div class="admin-form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" placeholder="Enter your full name" required>
          <i class="fas fa-user"></i>
        </div>

        <div class="admin-form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required>
          <i class="fas fa-envelope"></i>
        </div>

        <div class="admin-form-group">
          <label>Admin Username</label>
          <input type="text" name="admin_username" placeholder="Choose a username" required>
          <i class="fas fa-user-shield"></i>
        </div>

        <div class="admin-form-group">
          <label>Password</label>
          <input type="password" name="password" id="password" placeholder="Create a strong password" required>
          <i class="fas fa-lock"></i>
        </div>

        <div class="admin-form-group">
          <label>Confirm Password</label>
          <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
          <i class="fas fa-lock"></i>
        </div>

        <div class="admin-password-strength" id="passwordStrength">
          <div class="strength-bar">
            <div class="strength-fill" id="strengthFill"></div>
          </div>
          <span class="strength-text" id="strengthText">Password strength</span>
        </div>

        <button type="submit" class="admin-signin-btn">Register Admin Account</button>
      </form>

      <div class="admin-signup-text">
        <p>Already have an account? <a href="admin_login.php">Admin Login</a></p>
        <p><a href="../FRONTEND/homepage/homepage.html">← Back to Homepage</a></p>
      </div>
    </div>
  </div>

  <script>
    function toggleAdminPassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.querySelector('.admin-password-toggle i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    function toggleConfirmPassword() {
      const passwordInput = document.getElementById('confirm_password');
      const toggleIcon = document.querySelectorAll('.admin-password-toggle')[1].querySelector('i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // Password strength checker
    document.getElementById('password').addEventListener('input', function() {
      const password = this.value;
      const strengthBar = document.getElementById('strengthFill');
      const strengthText = document.getElementById('strengthText');
      
      let strength = 0;
      let strengthLabel = '';
      
      if (password.length >= 8) strength++;
      if (/[a-z]/.test(password)) strength++;
      if (/[A-Z]/.test(password)) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[^A-Za-z0-9]/.test(password)) strength++;
      
      switch(strength) {
        case 0:
        case 1:
          strengthLabel = 'Very Weak';
          strengthBar.style.width = '20%';
          strengthBar.style.backgroundColor = '#ff4444';
          break;
        case 2:
          strengthLabel = 'Weak';
          strengthBar.style.width = '40%';
          strengthBar.style.backgroundColor = '#ff8800';
          break;
        case 3:
          strengthLabel = 'Fair';
          strengthBar.style.width = '60%';
          strengthBar.style.backgroundColor = '#ffbb00';
          break;
        case 4:
          strengthLabel = 'Good';
          strengthBar.style.width = '80%';
          strengthBar.style.backgroundColor = '#88bb00';
          break;
        case 5:
          strengthLabel = 'Strong';
          strengthBar.style.width = '100%';
          strengthBar.style.backgroundColor = '#00bb00';
          break;
      }
      
      strengthText.textContent = strengthLabel;
    });

    // Form validation
    document.getElementById('adminRegisterForm').addEventListener('submit', function(e) {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      
      if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
      }
      
      if (password.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long!');
        return false;
      }
    });

    // Page transition
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        if (this.href.includes('admin_login.php') || this.href.includes('homepage.html')) {
          e.preventDefault();
          const overlay = document.querySelector('.transition-overlay');
          overlay.style.opacity = '1';
          
          setTimeout(() => {
            window.location.href = this.href;
          }, 300);
        }
      });
    });

    // Admin error popup functionality
    function closeAdminErrorPopup() {
      const popup = document.getElementById('adminErrorPopup');
      if (!popup) return;
      popup.style.transition = 'opacity 250ms ease-out, transform 250ms ease-out';
      popup.style.opacity = '0';
      popup.style.transform = 'translateY(-8px)';
      setTimeout(() => { popup.style.display = 'none'; }, 260);
    }

    // Admin success popup functionality
    function closeAdminSuccessPopup() {
      const popup = document.getElementById('adminSuccessPopup');
      if (!popup) return;
      popup.style.transition = 'opacity 250ms ease-out, transform 250ms ease-out';
      popup.style.opacity = '0';
      popup.style.transform = 'translateY(-8px)';
      setTimeout(() => { popup.style.display = 'none'; }, 260);
    }

    // Auto-hide popups after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
      const errorPopup = document.getElementById('adminErrorPopup');
      const successPopup = document.getElementById('adminSuccessPopup');
      
      if (errorPopup) {
        // Initial state
        errorPopup.style.opacity = '0';
        errorPopup.style.transform = 'translateY(-20px) scale(0.95)';
        
        // Animate in
        requestAnimationFrame(() => {
          errorPopup.style.transition = 'all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
          errorPopup.style.opacity = '1';
          errorPopup.style.transform = 'translateY(0) scale(1)';
        });
        
        setTimeout(() => {
          closeAdminErrorPopup();
        }, 5000);
      }
      
      if (successPopup) {
        // Initial state
        successPopup.style.opacity = '0';
        successPopup.style.transform = 'translateY(-20px) scale(0.95)';
        
        // Animate in
        requestAnimationFrame(() => {
          successPopup.style.transition = 'all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
          successPopup.style.opacity = '1';
          successPopup.style.transform = 'translateY(0) scale(1)';
        });
        
        setTimeout(() => {
          closeAdminSuccessPopup();
        }, 5000);
      }
    });
  </script>

  <style>
    /* Enhanced Popup Styling */
    .admin-success-popup {
      background: linear-gradient(135deg, #4CAF50, #45a049);
      color: white;
      padding: 0;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 8px 32px rgba(76, 175, 80, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      overflow: hidden;
      position: relative;
    }

    .admin-success-popup::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #4CAF50, #66BB6A, #81C784);
      animation: shimmer 2s infinite;
    }

    .admin-error-popup {
      background: linear-gradient(135deg, #ff6b6b, #ee5a52);
      color: white;
      padding: 0;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 8px 32px rgba(255, 107, 107, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      overflow: hidden;
      position: relative;
    }

    .admin-error-popup::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #ff4757, #ff6b6b, #ffa502);
      animation: shimmer 2s infinite;
    }

    .admin-success-content,
    .admin-error-content {
      display: flex;
      align-items: center;
      padding: 20px;
      gap: 15px;
      position: relative;
    }

    .popup-icon {
      width: 50px;
      height: 50px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      animation: pulse 2s infinite;
    }

    .success-icon {
      animation: successPulse 2s infinite;
    }

    .error-icon {
      animation: errorPulse 2s infinite;
    }

    .popup-icon i {
      font-size: 20px;
      color: white;
    }

    .popup-message {
      flex: 1;
    }

    .popup-message h4 {
      margin: 0 0 5px 0;
      font-size: 16px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .popup-message p {
      margin: 0;
      font-size: 14px;
      opacity: 0.9;
      line-height: 1.4;
    }

    .admin-close-btn {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      flex-shrink: 0;
    }

    .admin-close-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: scale(1.1);
    }

    .admin-close-btn i {
      font-size: 12px;
    }

    /* Password Strength Styling */
    .admin-password-strength {
      margin-top: 10px;
      margin-bottom: 20px;
    }

    .strength-bar {
      width: 100%;
      height: 6px;
      background-color: #e0e0e0;
      border-radius: 3px;
      overflow: hidden;
      margin-bottom: 8px;
      box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .strength-fill {
      height: 100%;
      width: 0%;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 3px;
      position: relative;
    }

    .strength-fill::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      animation: strengthShimmer 2s infinite;
    }

    .strength-text {
      font-size: 12px;
      color: #666;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Animations */
    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    @keyframes successPulse {
      0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.4);
      }
      50% { 
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(76, 175, 80, 0);
      }
    }

    @keyframes errorPulse {
      0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.4);
      }
      50% { 
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(255, 107, 107, 0);
      }
    }

    @keyframes strengthShimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    @keyframes slideInFromTop {
      0% {
        opacity: 0;
        transform: translateY(-30px) scale(0.9);
      }
      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .admin-success-content,
      .admin-error-content {
        padding: 15px;
        gap: 12px;
      }
      
      .popup-icon {
        width: 40px;
        height: 40px;
      }
      
      .popup-icon i {
        font-size: 16px;
      }
      
      .popup-message h4 {
        font-size: 14px;
      }
      
      .popup-message p {
        font-size: 13px;
      }
    }
  </style>
</body>
</html>
