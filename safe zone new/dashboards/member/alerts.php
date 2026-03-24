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
    <title>Safety Alerts - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container" style="display: flex;">
        <?php renderSidebar('alerts'); ?>
        
        <main class="main-content" style="flex: 1; padding: 2rem;">
            <?php renderHeader('Safety Alerts'); ?>
            
            <div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b; padding: 1rem; margin-bottom: 2rem; border-radius: 8px; color: var(--text-main);">
                <h4 style="margin: 0 0 0.5rem 0; color: #f59e0b;"><i class="fas fa-bullhorn"></i> Community Safety Feed</h4>
                <p style="margin: 0; font-size: 0.95rem;">This feed shows <strong>public safety alerts</strong> and major incidents reported in your area. These are NOT your personal reports.</p>
            </div>

            <div class="container">
                <div id="alertsFeed" style="display: grid; gap: 1.5rem; max-width: 800px; margin: 0 auto;">
                    <!-- Alerts loaded via JS -->
                    <div style="text-align: center; color: var(--text-muted);">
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
                        let color = 'var(--primary)';
                        
                        if (alert.type.includes('SOS')) { icon = 'radiation'; color = '#ef4444'; }
                        else if (alert.type.includes('Theft')) { icon = 'mask'; color = '#f59e0b'; }

                        const html = `
                            <div class="glass-card" style="background: var(--bg-card); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border-light); display: flex; gap: 1.5rem; align-items: flex-start;">
                                <div style="background: ${color}20; padding: 1rem; border-radius: 12px; color: ${color};">
                                    <i class="fas fa-${icon}" style="font-size: 1.5rem;"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <h3 style="color: white; margin: 0;">${alert.type}</h3>
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">${date}</span>
                                    </div>
                                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">${alert.description}</p>
                                    <div style="font-size: 0.9rem; color: var(--accent);">
                                        <i class="fas fa-map-marker-alt"></i> ${alert.location}
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += html;
                    });
                } else {
                    container.innerHTML = '<p style="text-align:center; color: var(--text-muted);">No public community alerts found in your area.</p>';
                }
            } catch (e) {
                console.error(e);
            }
        }
    </script>
</body>
</html>
