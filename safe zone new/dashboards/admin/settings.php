<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
require_once 'layout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('settings'); ?>
        
        <main class="main-content">
            <?php renderAdminHeader('Account Settings'); ?>

            <!-- Personal Information Form -->
            <!-- Account Settings Main Card -->
            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                
                <form id="accountSettingsForm">
                    <!-- Section 1: Personal Information -->
                    <div style="margin-bottom: 2rem;">
                        <h3 style="color: white; margin-top: 0; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-user-circle" style="color: var(--primary);"></i> Personal Information
                        </h3>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="firstName" id="firstName" class="glass-input" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="lastName" id="lastName" class="glass-input">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" id="email" class="glass-input" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" id="phone" class="glass-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" id="address" class="glass-textarea" rows="2"></textarea>
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 2rem 0;">

                    <!-- Section 2: Security -->
                    <div>
                        <h3 style="color: white; margin-top: 0; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-lock" style="color: var(--accent);"></i> Security
                        </h3>
                        <p style="color: var(--text-muted); margin-bottom: 1rem; font-size: 0.9rem;">Leave blank if you don't want to change your password.</p>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="newPassword" id="newPassword" class="glass-input" minlength="6" placeholder="Min 6 characters (Optional)">
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="confirmPassword" id="confirmPassword" class="glass-input" placeholder="Retype password">
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 2rem; text-align: right;">
                        <button type="submit" class="btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">
                            <i class="fas fa-save"></i> Save All Changes
                        </button>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', async () => {
        // Load Profile Data
        try {
            const formData = new FormData();
            formData.append('action', 'get_profile');
            const res = await fetch('../../api/auth.php', { method: 'POST', body: formData });
            const result = await res.json();
            
            if (result.success) {
                const data = result.data;
                document.getElementById('firstName').value = data.first_name || '';
                document.getElementById('lastName').value = data.last_name || '';
                document.getElementById('email').value = data.email || '';
                document.getElementById('phone').value = data.phone || '';
                document.getElementById('address').value = data.address || '';
            }
        } catch (e) {
            console.error("Failed to load profile", e);
        }
    });

    document.getElementById('accountSettingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        
        // Password Validation (only if entered)
        const p1 = formData.get('newPassword');
        const p2 = formData.get('confirmPassword');
        
        if (p1 || p2) {
            if (p1 !== p2) {
                Swal.fire({ icon: 'error', title: 'Mismatch', text: 'Passwords do not match!', background: '#1e293b', color: '#fff' });
                return;
            }
            if (p1.length < 6) {
                Swal.fire({ icon: 'error', title: 'Weak Password', text: 'Password must be at least 6 characters.', background: '#1e293b', color: '#fff' });
                return;
            }
        }

        formData.append('action', 'update_profile');

        try {
            const res = await fetch('../../api/auth.php', { method: 'POST', body: formData });
            const result = await res.json();
             if (result.success) {
                Swal.fire({ 
                    icon: 'success', 
                    title: 'Saved', 
                    text: 'Account settings updated successfully!', 
                    background: '#1e293b', 
                    color: '#fff',
                    timer: 2000,
                    showConfirmButton: false
                });
                // Clear password fields
                document.getElementById('newPassword').value = '';
                document.getElementById('confirmPassword').value = '';
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: result.message, background: '#1e293b', color: '#fff' });
            }
        } catch (e) {
             Swal.fire({ icon: 'error', title: 'Error', text: 'Connection failed', background: '#1e293b', color: '#fff' });
        }
    });
    </script>
</body>
</html>
