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
    
    // Terms check removed as checkbox was removed
    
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
    
    const style = document.createElement('style');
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
    if (!document.getElementById('msg-style')) {
        style.id = 'msg-style';
        document.head.appendChild(style);
    }
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => messageDiv.remove(), 300);
    }, 5000);
}
