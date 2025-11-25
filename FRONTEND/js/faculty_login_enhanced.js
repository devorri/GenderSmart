// Faculty Login Enhanced JavaScript - FIXED VERSION (No AJAX)
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('faculty-login-form');
    const facultyIdInput = document.getElementById('faculty_id');
    const passwordInput = document.getElementById('password');
    
    // Close error popup function
    window.closeErrorPopup = function() {
        const errorPopup = document.getElementById('errorPopup');
        if (errorPopup) {
            errorPopup.style.opacity = '0';
            setTimeout(() => {
                errorPopup.style.display = 'none';
            }, 300);
        }
    };
    
    // Auto-hide error popup after 5 seconds
    const errorPopup = document.getElementById('errorPopup');
    if (errorPopup) {
        // Show animation
        setTimeout(() => {
            errorPopup.style.opacity = '1';
            errorPopup.style.transform = 'translateY(0)';
        }, 100);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            closeErrorPopup();
        }, 5000);
    }
    
    // Form submission handling - BASIC VALIDATION ONLY (NO AJAX)
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessage = '';
            
            // Faculty ID validation
            const facultyId = facultyIdInput.value.trim();
            if (!facultyId) {
                isValid = false;
                errorMessage = 'Faculty ID is required.';
                highlightError(facultyIdInput);
            } else if (facultyId.length < 3) {
                isValid = false;
                errorMessage = 'Faculty ID must be at least 3 characters long.';
                highlightError(facultyIdInput);
            } else {
                removeError(facultyIdInput);
            }
            
            // Password validation
            const password = passwordInput.value;
            if (!password) {
                isValid = false;
                if (!errorMessage) errorMessage = 'Password is required.';
                highlightError(passwordInput);
            } else if (password.length < 8) {
                isValid = false;
                if (!errorMessage) errorMessage = 'Password must be at least 8 characters long.';
                highlightError(passwordInput);
            } else {
                removeError(passwordInput);
            }
            
            if (!isValid) {
                e.preventDefault();
                showBasicError(errorMessage);
            } else {
                // Show loading state but DON'T prevent form submission
                const submitBtn = this.querySelector('.signin-btn');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
                submitBtn.disabled = true;
                
                // Form will submit normally to PHP backend
                // Let PHP handle the redirect to dashboard
            }
        });
    }
    
    // Real-time input validation
    if (facultyIdInput) {
        facultyIdInput.addEventListener('input', function() {
            validateFacultyId(this);
        });
        
        facultyIdInput.addEventListener('blur', function() {
            validateFacultyId(this);
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            validatePassword(this);
        });
        
        passwordInput.addEventListener('blur', function() {
            validatePassword(this);
        });
    }
    
    // Add password visibility toggle
    const passwordGroup = document.querySelector('.form-group:has(#password)');
    if (passwordGroup && !passwordGroup.querySelector('.password-toggle')) {
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'password-toggle';
        toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
        toggleBtn.style.cssText = `
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 5px;
            z-index: 2;
            font-size: 16px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        `;
        
        toggleBtn.addEventListener('mouseenter', function() {
            this.style.background = 'rgba(102, 126, 234, 0.1)';
            this.style.color = '#667eea';
        });
        
        toggleBtn.addEventListener('mouseleave', function() {
            this.style.background = 'none';
            this.style.color = '#666';
        });
        
        toggleBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
        
        passwordGroup.appendChild(toggleBtn);
    }
    
    // Input focus effects
    const inputs = document.querySelectorAll('.form-group input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    
    // Prevent browser auto-fill styles from breaking design
    setTimeout(() => {
        document.querySelectorAll('input').forEach(input => {
            if (input.value) {
                input.parentElement.classList.add('has-value');
            }
        });
    }, 100);
});

// Basic error display function (for client-side validation only)
function showBasicError(message) {
    // Use the existing error popup structure
    let errorDiv = document.getElementById('errorPopup');
    if (!errorDiv) {
        // Create error popup if it doesn't exist
        errorDiv = document.createElement('div');
        errorDiv.id = 'errorPopup';
        errorDiv.className = 'error-popup';
        errorDiv.setAttribute('role', 'alert');
        errorDiv.setAttribute('aria-live', 'assertive');
        
        const errorContent = document.createElement('div');
        errorContent.className = 'error-content';
        
        const icon = document.createElement('i');
        icon.className = 'fas fa-exclamation-triangle';
        icon.setAttribute('aria-hidden', 'true');
        
        const span = document.createElement('span');
        
        const closeBtn = document.createElement('button');
        closeBtn.className = 'close-btn';
        closeBtn.setAttribute('aria-label', 'Close error');
        closeBtn.innerHTML = '&times;';
        closeBtn.onclick = function() {
            errorDiv.style.display = 'none';
        };
        
        errorContent.appendChild(icon);
        errorContent.appendChild(span);
        errorContent.appendChild(closeBtn);
        errorDiv.appendChild(errorContent);
        
        // Insert after form header
        const formHeader = document.querySelector('.form-header');
        if (formHeader) {
            formHeader.parentNode.insertBefore(errorDiv, formHeader.nextSibling);
        }
    }
    
    errorDiv.querySelector('span').textContent = message;
    errorDiv.style.display = 'block';
    errorDiv.style.opacity = '1';
    errorDiv.style.transform = 'translateY(0)';
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        closeErrorPopup();
    }, 5000);
}

// Validation functions
function validateFacultyId(input) {
    const value = input.value.trim();
    if (value.length > 0 && value.length < 3) {
        input.style.borderColor = '#e74c3c';
        input.style.background = '#fee';
    } else if (value.length >= 3) {
        input.style.borderColor = '#27ae60';
        input.style.background = '#f8fff8';
    } else {
        input.style.borderColor = '#e1e8ed';
        input.style.background = '#f8f9fa';
    }
}

function validatePassword(input) {
    const value = input.value;
    if (value.length > 0 && value.length < 8) {
        input.style.borderColor = '#e74c3c';
        input.style.background = '#fee';
    } else if (value.length >= 8) {
        input.style.borderColor = '#27ae60';
        input.style.background = '#f8fff8';
    } else {
        input.style.borderColor = '#e1e8ed';
        input.style.background = '#f8f9fa';
    }
}

// Helper functions
function highlightError(input) {
    input.style.borderColor = '#e74c3c';
    input.style.background = '#fee';
    input.focus();
}

function removeError(input) {
    const value = input.value;
    if (input.type === 'text' && value.length >= 3) {
        input.style.borderColor = '#27ae60';
        input.style.background = '#f8fff8';
    } else if (input.type === 'password' && value.length >= 8) {
        input.style.borderColor = '#27ae60';
        input.style.background = '#f8fff8';
    } else {
        input.style.borderColor = '#e1e8ed';
        input.style.background = '#f8f9fa';
    }
}

// Add enhanced CSS styles
const enhancedStyles = `
    .error-popup {
        transition: all 0.3s ease-out !important;
        transform: translateY(-10px);
        opacity: 0;
    }
    
    .form-group.focused input {
        border-color: #667eea !important;
        background: white !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    }
    
    .form-group.has-value input {
        background: #f8fff8 !important;
    }
    
    .signin-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .password-toggle:hover {
        background: rgba(102, 126, 234, 0.1) !important;
        color: #667eea !important;
    }
    
    input:valid {
        border-color: #e1e8ed !important;
    }
    
    input:invalid:not(:focus):not(:placeholder-shown) {
        border-color: #e74c3c !important;
        background: #fee !important;
    }
    
    input:valid:not(:focus):not(:placeholder-shown) {
        border-color: #27ae60 !important;
        background: #f8fff8 !important;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
`;

// Inject styles
const styleSheet = document.createElement('style');
styleSheet.textContent = enhancedStyles;
document.head.appendChild(styleSheet);

// Force page reload when coming from back/forward cache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});

// Clear form when page is loaded (prevent cached form data)
window.addEventListener('load', function() {
    const form = document.getElementById('faculty-login-form');
    const urlParams = new URLSearchParams(window.location.search);
    
    // Only reset form if there's no error parameter
    if (form && !urlParams.has('error')) {
        form.reset();
        
        // Reset input styles
        document.querySelectorAll('.form-group input').forEach(input => {
            input.style.borderColor = '';
            input.style.background = '';
        });
    }
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl + Enter to submit form
    if (e.ctrlKey && e.key === 'Enter') {
        const form = document.getElementById('faculty-login-form');
        if (form) {
            form.dispatchEvent(new Event('submit'));
        }
    }
    
    // Escape to close error popup
    if (e.key === 'Escape') {
        closeErrorPopup();
    }
});

// Enhanced input animations
function enhanceInputAnimations() {
    const inputs = document.querySelectorAll('.form-group input');
    
    inputs.forEach(input => {
        // Add ripple effect on focus
        input.addEventListener('focus', function() {
            this.style.transition = 'all 0.3s ease';
        });
        
        // Add success animation when valid
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.parentElement.classList.add('valid');
                setTimeout(() => {
                    this.parentElement.classList.remove('valid');
                }, 2000);
            }
        });
    });
}

// Initialize enhanced animations
setTimeout(enhanceInputAnimations, 100);