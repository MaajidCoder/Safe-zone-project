<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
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
    <title>Dashboard - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('home'); ?>
        
        <main class="main-content">
            <?php renderHeader('Overview'); ?>

            <div class="stats-grid">
                <div class="glass-card">
                    <div class="stat-icon" style="color: #3b82f6;">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value">12</div>
                    <div class="stat-label">Reports Submitted</div>
                </div>
                <div class="glass-card">
                    <div class="stat-icon" style="color: #10b981;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value">8</div>
                    <div class="stat-label">Cases Resolved</div>
                </div>
                <div class="glass-card">
                    <div class="stat-icon" style="color: #f59e0b;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-value">3</div>
                    <div class="stat-label">Active Alerts</div>
                </div>
            </div>

            <div class="glass-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>Recent Community Activity</h2>
                    <button class="btn-premium" onclick="window.location.href='report.php'">
                        <i class="fas fa-plus"></i> New Report
                    </button>
                </div>
                
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-walking" style="color: #f59e0b; margin-right: 8px;"></i> Suspicious Activity</td>
                            <td>Central Park, North Entrance</td>
                            <td><span class="status-badge status-investigating">Investigating</span></td>
                            <td>2 hours ago</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-lightbulb" style="color: #64748b; margin-right: 8px;"></i> Infrastructure</td>
                            <td>5th Avenue Street Light</td>
                            <td><span class="status-badge status-resolved">Resolved</span></td>
                            <td>5 hours ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
