<?php
session_start();
$error = '';
if (isset($_SESSION['admin_error'])) {
    $error = $_SESSION['admin_error'];
    unset($_SESSION['admin_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login - Gender Smart</title>
  <link rel="stylesheet" href="css/admin_login.css">
  <link rel="stylesheet" href="css/animations.css">
</head>
<body>
  <div class="transition-overlay"></div>
  <div class="admin-login-container page-transition">
    <div class="admin-info-panel slide-from-left">
      <img src="../image/logo.png" alt="Gender Smart Logo" class="logo">
      <h1>Admin Portal</h1>
      <h2>Gender Smart Management</h2>
      <p>
        Welcome to the Gender Smart Admin Portal. This secure area is reserved for authorized administrators only.
        Manage users, content, and system settings with administrative privileges.
      </p>
      <ul class="admin-feature-list">
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-users-cog"></i>
          </div>
          <span class="admin-feature-text">User Management</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-chart-bar"></i>
          </div>
          <span class="admin-feature-text">Analytics Dashboard</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-cogs"></i>
          </div>
          <span class="admin-feature-text">System Settings</span>
        </li>
        <li class="admin-feature-item">
          <div class="admin-feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <span class="admin-feature-text">Security Controls</span>
        </li>
      </ul>
      <small>
        Authorized personnel only. All activities are logged and monitored.
      </small>
    </div>

    <div class="admin-form-panel slide-from-right">
      <div class="admin-form-header">
        <h2>ADMIN LOGIN</h2>
        <p>Secure administrator access</p>
      </div>

      <!-- SHOW ERROR MESSAGE -->
      <?php if (!empty($error)) : ?>
        <div class="admin-error-popup" id="adminErrorPopup">
          <div class="admin-error-content">
            <div class="popup-icon">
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

      <form id="admin-login-form">
        <div class="admin-form-group">
          <label>Admin Username</label>
          <input type="text" name="admin_username" placeholder="Enter admin username" required>
          <i class="fas fa-user-shield"></i>
        </div>

        <div class="admin-form-group">
          <label>Password <a href="#" onclick="showAdminHelp()"></a></label>
          <input type="password" name="password" placeholder="Enter admin password" required>
          <i class="fas fa-lock"></i>
        </div>

        <button type="submit" class="admin-signin-btn" id="adminLoginBtn">
          <span class="btn-text">Sign In as Admin</span>
        </button>
      </form>

      <div class="admin-signup-text">
        <p>Need an admin account? <a href="admin_register.php">Register Admin</a></p>
        <p><a href="../FRONTEND/homepage/homepage.html">← Back to Homepage</a></p>
      </div>
    </div>
  </div>

  <script>
    function toggleAdminPassword() {
      const passwordInput = document.querySelector('input[name="password"]');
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

    function showAdminHelp() {
      alert('Contact your system administrator for login credentials or password reset.');
    }

    // Page transition
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        if (this.href.includes('login.php') || this.href.includes('homepage.html') || this.href.includes('admin_register.php')) {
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

    // Auto-hide admin error popup after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
      const popup = document.getElementById('adminErrorPopup');
      if (!popup) return;
      
      // Initial state
      popup.style.opacity = '0';
      popup.style.transform = 'translateY(-20px) scale(0.95)';
      
      // Animate in
      requestAnimationFrame(() => {
        popup.style.transition = 'all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
        popup.style.opacity = '1';
        popup.style.transform = 'translateY(0) scale(1)';
      });
      
      // Auto-hide after 5 seconds
      setTimeout(() => {
        closeAdminErrorPopup();
      }, 5000);
    });

    // Handle admin login form submission
    document.getElementById('admin-login-form').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const adminUsername = document.querySelector('input[name="admin_username"]').value.trim();
      const password = document.querySelector('input[name="password"]').value;
      
      if (!adminUsername || !password) {
        showMessage('Login Failed', 'Please fill in all fields', 'error');
        return;
      }
      
      // Show loading state
      const loginBtn = document.getElementById('adminLoginBtn');
      const btnText = loginBtn.querySelector('.btn-text');
      const originalText = btnText.textContent;
      btnText.textContent = 'Signing In...';
      loginBtn.disabled = true;
      
      const formData = new FormData(this);
      
      fetch('../BACKEND/admin_login.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          showMessage('Login Successful!', 'Redirecting to admin dashboard...', 'success');
          setTimeout(() => {
            window.location.href = 'admin_dashboard.php';
          }, 1500);
        } else {
          // Restore button state on error
          btnText.textContent = originalText;
          loginBtn.disabled = false;
          showMessage('Login Failed', data.error, 'error');
        }
      })
      .catch(error => {
        // Restore button state on error
        btnText.textContent = originalText;
        loginBtn.disabled = false;
        showMessage('Login Failed', 'An error occurred. Please try again.', 'error');
      });
    });

    function showMessage(title, description, type) {
      // Create modal notification element
      const notification = document.createElement('div');
      notification.className = `message-popup ${type}`;
      notification.innerHTML = `
        <div class="message-popup-content">
          <div class="message-content">
            <div class="message-icon">
              <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            </div>
            <div class="message-text">
              <h3>${title}</h3>
              <p>${description}</p>
            </div>
            <button class="message-close" onclick="closeMessageModal()">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      `;
      
      // Add to page
      document.body.appendChild(notification);
      
      // Show modal with animation
      setTimeout(() => {
        notification.classList.add('show');
      }, 100);
      
      // For success messages, don't auto-remove (let the redirect handle it)
      if (type !== 'success') {
        // Remove error messages after 5 seconds
        setTimeout(() => {
          closeMessageModal();
        }, 5000);
      }
    }

    function closeMessageModal() {
      const notification = document.querySelector('.message-popup');
      if (notification) {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
      }
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
      if (e.target.classList.contains('message-popup')) {
        closeMessageModal();
      }
    });
  </script>

  <style>
    /* Enhanced Popup Styling */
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

    /* Animations */
    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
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

    /* Enhanced Message Popup Styling */
    .message-popup {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(10px);
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .message-popup.show {
      opacity: 1;
      visibility: visible;
    }

    .message-popup-content {
      background: linear-gradient(135deg, #4CAF50, #45a049, #2E7D32);
      border-radius: 20px;
      overflow: hidden;
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
      min-width: 400px;
      max-width: 500px;
      transform: scale(0.8);
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
      position: relative;
    }

    .message-popup.show .message-popup-content {
      transform: scale(1);
    }

    .message-popup.error .message-popup-content {
      background: linear-gradient(135deg, #ff6b6b, #ee5a52, #c0392b);
    }

    .message-popup-content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
      animation: shimmer 3s infinite;
    }

    .message-popup.success .message-popup-content::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
      background-size: 20px 20px;
      animation: particleFloat 8s linear infinite;
      pointer-events: none;
    }

    .message-content {
      display: flex;
      align-items: center;
      padding: 20px;
      gap: 16px;
      position: relative;
      z-index: 2;
    }

    .message-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      position: relative;
      overflow: hidden;
    }

    .message-popup.success .message-icon {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      animation: successIconFloat 3s ease-in-out infinite;
    }

    .message-popup.error .message-icon {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      animation: errorIconFloat 3s ease-in-out infinite;
    }

    .message-icon i {
      font-size: 28px;
      color: #fff;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
      animation: iconBounce 2s ease-in-out infinite;
    }

    .message-text {
      flex: 1;
      color: #fff;
    }

    .message-text h3 {
      margin: 0 0 8px 0;
      font-size: 18px;
      font-weight: 700;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
      letter-spacing: 0.5px;
    }

    .message-text p {
      margin: 0;
      font-size: 14px;
      opacity: 0.95;
      line-height: 1.4;
      font-weight: 500;
    }

    .message-close {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .message-close:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: scale(1.1);
    }

    .message-close i {
      font-size: 14px;
    }

    /* Enhanced Login Button Styling */
    .admin-signin-btn {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .admin-signin-btn:disabled {
      background: linear-gradient(135deg, #6c757d, #5a6268);
      cursor: not-allowed;
      opacity: 0.8;
      animation: loadingPulse 1.5s infinite;
    }

    .admin-signin-btn:disabled .btn-text {
      animation: loadingText 1.5s infinite;
    }

    /* Enhanced Animations */
    @keyframes successIconFloat {
      0%, 100% { 
        transform: translateY(0) scale(1);
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
      }
      50% { 
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 0 0 8px rgba(255, 255, 255, 0);
      }
    }

    @keyframes errorIconFloat {
      0%, 100% { 
        transform: translateY(0) scale(1);
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
      }
      50% { 
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 0 0 8px rgba(255, 255, 255, 0);
      }
    }

    @keyframes iconBounce {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    @keyframes particleFloat {
      0% {
        transform: translateY(0) rotate(0deg);
      }
      100% {
        transform: translateY(-100px) rotate(360deg);
      }
    }

    @keyframes loadingPulse {
      0%, 100% { 
        opacity: 0.8;
        transform: scale(1);
      }
      50% { 
        opacity: 1;
        transform: scale(1.02);
      }
    }

    @keyframes loadingText {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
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

      .message-popup-content {
        min-width: 300px;
        max-width: calc(100vw - 40px);
        margin: 0 20px;
      }
      
      .message-content {
        padding: 16px;
        gap: 12px;
      }
      
      .message-icon {
        width: 50px;
        height: 50px;
      }
      
      .message-icon i {
        font-size: 24px;
      }
      
      .message-text h3 {
        font-size: 16px;
      }
      
      .message-text p {
        font-size: 13px;
      }
    }
  </style>
</body>
</html>
