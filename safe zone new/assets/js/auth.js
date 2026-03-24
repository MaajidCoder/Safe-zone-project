// Authentication JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Login Form Handler
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    // Register Form Handler
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }

    // Role Selection Animation
    const roleOptions = document.querySelectorAll('.role-option');
    roleOptions.forEach(option => {
        option.addEventListener('click', function() {
            roleOptions.forEach(r => r.querySelector('.role-card').classList.remove('selected'));
            this.querySelector('.role-card').classList.add('selected');
        });
    });

    // Form Validation
    setupFormValidation();
});

async function handleLogin(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Validate form (client-side)
    const data = Object.fromEntries(formData);
    if (!validateLoginForm(data)) return;
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
    submitBtn.disabled = true;
    
    try {
        formData.append('action', 'login');
        const response = await fetch('api/auth.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            console.error('Server response was not JSON:', text);
            throw new Error('Server returned invalid response: ' + text.substring(0, 100));
        }
        
        if (result.success) {
            showMessage('success', 'Login successful! Redirecting...');
            setTimeout(() => {
                window.location.href = result.redirect;
            }, 1000);
        } else {
            showMessage('error', result.message || 'Login failed');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Login error:', error);
        showMessage('error', error.message || 'An error occurred. Please try again.');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

async function handleRegister(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validate form (client-side)
    if (!validateRegisterForm(data)) return;
    
    // Check password match
    if (data.password !== data.confirmPassword) {
        showMessage('error', 'Passwords do not match');
        return;
    }
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...';
    submitBtn.disabled = true;
    
    try {
        formData.append('action', 'register');
        const response = await fetch('api/auth.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            console.error('Server response was not JSON:', text);
            throw new Error('Server returned invalid response: ' + text.substring(0, 100));
        }
        
        if (result.success) {
            showMessage('success', 'Account created! Redirecting to login...');
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 1500);
        } else {
            showMessage('error', result.message || 'Registration failed');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Registration error:', error);
        showMessage('error', error.message || 'An error occurred. Please try again.');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

function validateLoginForm(data) {
    if (!data.email || !data.password) {
        showMessage('error', 'Please fill in all required fields');
        return false;
    }
    
    if (!isValidEmail(data.email)) {
        showMessage('error', 'Please enter a valid email address');
        return false;
    }
    
    return true;
}

function validateRegisterForm(data) {
    const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'password', 'confirmPassword', 'address', 'userType'];
    
    for (const field of requiredFields) {
        if (!data[field]) {
            showMessage('error', `Please fill in ${field.replace(/([A-Z])/g, ' $1').toLowerCase()}`);
            return false;
        }
    }
    
    if (!isValidEmail(data.email)) {
        showMessage('error', 'Please enter a valid email address');
        return false;
    }
    
    if (!isValidPhone(data.phone)) {
        showMessage('error', 'Please enter a valid phone number');
        return false;
    }
    
    if (data.password.length < 8) {
        showMessage('error', 'Password must be at least 8 characters long');
        return false;
    }
    
    // No terms checkbox in HTML, removed check
    return true;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
}

function showMessage(type, text) {
    // Remove existing messages
    const existingMessages = document.querySelectorAll('.error-message, .success-message');
    existingMessages.forEach(msg => msg.remove());
    
    const messageDiv = document.createElement('div');
    messageDiv.className = type === 'error' ? 'error-message' : 'success-message';
    messageDiv.innerHTML = `
        <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
        <span>${text}</span>
    `;
    
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        padding: 15px 20px;
        border-radius: 8px;
        background: white;
        color: ${type === 'error' ? '#ef4444' : '#10b981'};
        border-left: 4px solid ${type === 'error' ? '#ef4444' : '#10b981'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideIn 0.3s ease-out;
    `;
    
    // Add animation styles if not present
    if (!document.getElementById('msg-style')) {
        const style = document.createElement('style');
        style.id = 'msg-style';
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => messageDiv.remove(), 300);
    }, 5000);
}

function setupFormValidation() {
    // Real-time password validation
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.id === 'password' || this.id === 'newPassword') {
                updatePasswordStrength(this.value);
            }
        });
    });
    
    // Confirm password validation
    const confirmPasswordInputs = document.querySelectorAll('#confirmPassword, #confirmNewPassword');
    confirmPasswordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const passwordId = this.id === 'confirmPassword' ? 'password' : 'newPassword';
            const password = document.getElementById(passwordId);
            validatePasswordMatch(password.value, this.value);
        });
    });
}

function updatePasswordStrength(password) {
    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.querySelector('.strength-text');
    
    if (!strengthBar || !strengthText) return;
    
    let strength = 0;
    const requirements = [
        password.length >= 8,
        /[A-Z]/.test(password),
        /[a-z]/.test(password),
        /[0-9]/.test(password),
        /[^A-Za-z0-9]/.test(password)
    ];
    
    requirements.forEach((met, index) => {
        const requirementElement = document.querySelector(`.requirement:nth-child(${index + 1})`);
        if (requirementElement) {
            if (met) {
                requirementElement.classList.add('requirement-met');
                requirementElement.classList.remove('requirement-unmet');
                strength++;
            } else {
                requirementElement.classList.add('requirement-unmet');
                requirementElement.classList.remove('requirement-met');
            }
        }
    });
    
    // Update strength bar
    const percentage = (strength / requirements.length) * 100;
    strengthBar.style.width = `${percentage}%`;
    
    // Update colors and text
    if (percentage < 40) {
        strengthBar.style.background = '#ef4444';
        strengthText.textContent = 'Password strength: Weak';
    } else if (percentage < 70) {
        strengthBar.style.background = '#f59e0b';
        strengthText.textContent = 'Password strength: Fair';
    } else if (percentage < 90) {
        strengthBar.style.background = '#3b82f6';
        strengthText.textContent = 'Password strength: Good';
    } else {
        strengthBar.style.background = '#10b981';
        strengthText.textContent = 'Password strength: Strong';
    }
}

function validatePasswordMatch(password, confirmPassword) {
    const confirmInput = document.getElementById('confirmPassword') || document.getElementById('confirmNewPassword');
    if (!confirmInput) return;
    
    if (password && confirmPassword) {
        if (password === confirmPassword) {
            confirmInput.style.borderColor = '#10b981';
        } else {
            confirmInput.style.borderColor = '#ef4444';
        }
    }
}

// Add CSS for password requirements
const requirementStyles = `
    .requirement-met {
        color: #10b981;
    }
    
    .requirement-met::before {
        content: '✓ ';
    }
    
    .requirement-unmet {
        color: #6b7280;
    }
    
    .requirement-unmet::before {
        content: '○ ';
    }
    
    .password-strength {
        margin-top: 8px;
    }
    
    .strength-bar {
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        margin-bottom: 4px;
        transition: all 0.3s;
    }
    
    .strength-text {
        font-size: 0.875rem;
        color: #6b7280;
    }
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = requirementStyles;
document.head.appendChild(styleSheet);
