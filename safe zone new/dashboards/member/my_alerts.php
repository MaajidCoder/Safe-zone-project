<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    // header("Location: ../../login.html");
    // exit();
}
require_once 'layout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Alerts - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('alerts'); ?>
        
        <main class="main-content">
            <?php renderHeader('Safety Alerts'); ?>

            <div class="container" style="max-width: 900px; margin: 0;">
                <div id="alertsFeed">
                    <!-- Alerts loaded via JS -->
                    <div style="text-align: center; color: var(--text-muted); padding: 2rem;">
                        <i class="fas fa-circle-notch fa-spin"></i> Loading alerts...
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', loadAlerts);

        async function loadAlerts() {
            try {
                const response = await fetch('../../api/data.php?action=get_alerts');
                const result = await response.json();
                
                const container = document.getElementById('alertsFeed');
                container.innerHTML = '';

                if (result.success && result.data.length > 0) {
                    result.data.forEach(alert => {
                        const date = new Date(alert.created_at).toLocaleDateString();
                        let icon = 'exclamation-circle';
                        let color = '#3b82f6';
                        let badgeBg = 'rgba(59, 130, 246, 0.2)';
                        
                        if (alert.type.includes('SOS')) { 
                            icon = 'radiation'; color = '#ef4444'; badgeBg = 'rgba(239, 68, 68, 0.2)';
                        }
                        else if (alert.type.includes('Theft')) { 
                            icon = 'mask'; color = '#f59e0b'; badgeBg = 'rgba(245, 158, 11, 0.2)';
                        }

                        const html = `
                            <div class="alert-card">
                                <div style="background: ${badgeBg}; padding: 1rem; border-radius: 12px; color: ${color}; flex-shrink: 0;">
                                    <i class="fas fa-${icon}" style="font-size: 1.5rem;"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem;">
                                        <h3 style="color: var(--text-main); margin: 0; font-size: 1.1rem;">${alert.type}</h3>
                                        <span style="font-size: 0.85rem; color: var(--text-muted); background: var(--bg-body); padding: 2px 8px; border-radius: 4px;">${date}</span>
                                    </div>
                                    <div style="color: var(--text-muted); margin-bottom: 0.75rem; font-size: 0.95rem; line-height: 1.5;">${alert.description}</div>
                                    <div style="font-size: 0.85rem; color: var(--accent); display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fas fa-map-marker-alt"></i> ${alert.location}
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += html;
                    });
                } else {
                    container.innerHTML = '<div class="glass-card" style="text-align: center; color: var(--text-muted); padding: 3rem;"><i class="fas fa-check-circle" style="font-size: 3rem; color: #10b981; margin-bottom: 1rem; opacity: 0.5;"></i><p>No active alerts in your area.</p></div>';
                }
            } catch (e) {
                console.error(e);
                container.innerHTML = '<div class="glass-card" style="text-align: center; color: #ef4444;">Failed to load alerts.</div>';
            }
        }
    </script>
</body>
</html>
