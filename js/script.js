/* AGRO PROJECT – ENHANCED FORM VALIDATION */

// Email validation pattern
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Show custom error message
function showError(message) {
    // Create custom alert with better styling
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) existingAlert.remove();
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'custom-alert error';
    alertDiv.innerHTML = `
        <span class="alert-icon">⚠</span>
        <span class="alert-message">${message}</span>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 4000);
}

// Show success message
function showSuccess(message) {
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) existingAlert.remove();
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'custom-alert success';
    alertDiv.innerHTML = `
        <span class="alert-icon">✓</span>
        <span class="alert-message">${message}</span>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 4000);
}

// Registration form validation
function validateRegisterForm() {
    const form = document.forms["regForm"];
    const name = form["name"].value.trim();
    const email = form["email"].value.trim();
    const pass = form["password"].value;
    const confirmPass = form["confirm_password"].value;

    // Name validation
    if (name.length < 3) {
        showError("Name must be at least 3 characters long");
        form["name"].focus();
        return false;
    }

    // Email validation
    if (!emailPattern.test(email)) {
        showError("Please enter a valid email address");
        form["email"].focus();
        return false;
    }

    // Password strength validation
    if (pass.length < 6) {
        showError("Password must be at least 6 characters long");
        form["password"].focus();
        return false;
    }

    if (!/[A-Z]/.test(pass) || !/[a-z]/.test(pass) || !/[0-9]/.test(pass)) {
        showError("Password must contain uppercase, lowercase, and numbers");
        form["password"].focus();
        return false;
    }

    // Password match validation
    if (pass !== confirmPass) {
        showError("Passwords do not match");
        form["confirm_password"].focus();
        return false;
    }

    return true;
}

// Login form validation
function validateLoginForm() {
    const form = document.forms["loginForm"];
    const email = form["email"].value.trim();
    const password = form["password"].value;

    // Email validation
    if (!emailPattern.test(email)) {
        showError("Please enter a valid email address");
        form["email"].focus();
        return false;
    }

    // Password check
    if (password.length < 6) {
        showError("Password must be at least 6 characters");
        form["password"].focus();
        return false;
    }

    return true;
}

// Add real-time validation feedback
document.addEventListener('DOMContentLoaded', function() {
    // Add input event listeners for real-time feedback
    const inputs = document.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateInput(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateInput(this);
            }
        });
    });
});

// Validate individual input
function validateInput(input) {
    const value = input.value.trim();
    const type = input.type;
    
    // Remove previous error state
    input.classList.remove('error', 'success');
    
    if (value === '') {
        input.classList.add('error');
        return false;
    }
    
    // Email validation
    if (type === 'email' && !emailPattern.test(value)) {
        input.classList.add('error');
        return false;
    }
    
    // Password validation
    if (type === 'password' && value.length < 6) {
        input.classList.add('error');
        return false;
    }
    
    input.classList.add('success');
    return true;
}

// Add CSS for custom alerts and input states dynamically
const style = document.createElement('style');
style.textContent = `
    .custom-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        max-width: 400px;
    }
    
    .custom-alert.error {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    .custom-alert.success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-icon {
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .alert-message {
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
    
    input.error {
        border-color: #dc3545 !important;
        background-color: #fff5f5 !important;
    }
    
    input.success {
        border-color: #28a745 !important;
    }
    
    @media (max-width: 480px) {
        .custom-alert {
            top: 10px;
            right: 10px;
            left: 10px;
            max-width: none;
        }
    }
`;
document.head.appendChild(style);