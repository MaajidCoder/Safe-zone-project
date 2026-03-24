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
    <title>Broadcast Alert - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('broadcast'); ?>
        
        <main class="main-content">
            <?php renderAdminHeader('Broadcast Alert'); ?>

            <div class="glass-card" style="max-width: 700px;">
                <h3 style="margin-top: 0; margin-bottom: 2rem; border-bottom: 1px solid var(--border-light); padding-bottom: 1rem;">Send Official Alert</h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                    This will post an alert on every citizen's "Safety Alerts" dashboard. Use this for general announcements or community warnings.
                </p>

                <form id="broadcastForm">
                    <div class="form-group">
                        <label>Alert Type</label>
                        <select name="type" class="glass-select" required>
                            <option value="Official Alert">Official Announcement</option>
                            <option value="Weather Warning">Weather Warning</option>
                            <option value="Community Notice">Community Notice</option>
                            <option value="Drill">Safety Drill</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Location / Scope</label>
                        <input type="text" name="location" class="glass-input" placeholder="e.g. All Neighborhoods, Downtown..." required>
                    </div>

                    <div class="form-group">
                        <label>Message Content</label>
                        <textarea name="description" class="glass-textarea" rows="4" placeholder="Enter the details of the alert..." required></textarea>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-paper-plane"></i> Publish Alert
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
    // Defining the handler properly now
    document.getElementById('broadcastForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        formData.append('action', 'admin_broadcast'); 

        try {
            const response = await fetch('../../api/incident.php', { method: 'POST', body: formData });
            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Broadcast Sent',
                    text: 'The alert is now live.',
                    confirmButtonColor: '#3b82f6'
                }).then(() => {
                    e.target.reset();
                });
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message,
                confirmButtonColor: '#3b82f6'
            });
        }
    });
    </script>
</body>
</html>
