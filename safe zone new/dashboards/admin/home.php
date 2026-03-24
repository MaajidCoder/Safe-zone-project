<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch System Stats
$userCount = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$reportCount = $conn->query("SELECT COUNT(*) as c FROM incidents")->fetch_assoc()['c'];
$pendingCount = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status='pending'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('home'); ?>
        
        <main class="main-content">
            <?php renderAdminHeader('System Overview'); ?>

            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div class="glass-card" style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: #eff6ff; padding: 1rem; border-radius: 12px; color: #3b82f6;">
                        <i class="fas fa-users" style="font-size: 1.8rem;"></i>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $userCount; ?></div>
                        <div style="color: var(--text-muted);">Total Users</div>
                    </div>
                </div>
                <div class="glass-card" style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: #fffbeb; padding: 1rem; border-radius: 12px; color: #f59e0b;">
                        <i class="fas fa-exclamation-circle" style="font-size: 1.8rem;"></i>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $pendingCount; ?></div>
                        <div style="color: var(--text-muted);">Pending Reports</div>
                    </div>
                </div>
                <div class="glass-card" style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: #f0fdf4; padding: 1rem; border-radius: 12px; color: #10b981;">
                        <i class="fas fa-clipboard-list" style="font-size: 1.8rem;"></i>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $reportCount; ?></div>
                        <div style="color: var(--text-muted);">Total Incidents</div>
                    </div>
                </div>
            </div>

            <div class="glass-card">
                <h2 style="color: var(--text-main); margin-top: 0;">Recent System Activity</h2>
                <p style="color: var(--text-muted);">System is running smoothly. All services operational.</p>
                <div style="margin-top: 1rem; color: #10b981; display: flex; gap: 1rem;">
                    <span><i class="fas fa-check-circle"></i> Database Connected</span>
                    <span><i class="fas fa-check-circle"></i> Email Service Active</span>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
