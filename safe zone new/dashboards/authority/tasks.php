<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'authority') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch Investigating Incidents
$sql = "SELECT i.*, u.first_name, u.phone FROM incidents i JOIN users u ON i.user_id = u.id WHERE i.status = 'investigating' ORDER BY i.created_at ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Tasks - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAuthoritySidebar('tasks'); ?>
        
        <main class="main-content">
            <?php renderAuthorityHeader('Active Investigations'); ?>

            <div class="glass-card">
                <h2 style="margin-bottom: 1.5rem;">Ongoing Operations</h2>
                
                <?php if ($result->num_rows > 0): ?>
                    <div class="task-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                        <?php while($row = $result->fetch_assoc()): ?>
                            <div class="glass-card" style="background: rgba(255,255,255,0.05); border: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                    <span style="font-weight: bold; font-size: 1.1rem; color: var(--accent);">
                                        <?php echo htmlspecialchars($row['type']); ?>
                                    </span>
                                    <span class="status-badge status-investigating">Investigating</span>
                                </div>
                                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-map-marker-alt" style="width: 20px;"></i> <?php echo htmlspecialchars($row['location']); ?>
                                </p>
                                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                                    <i class="far fa-clock" style="width: 20px;"></i> <?php echo date('M j, H:i', strtotime($row['created_at'])); ?>
                                </p>
                                <p style="margin-bottom: 1.5rem; line-height: 1.5;">
                                    <?php echo htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : ''); ?>
                                </p>
                                
                                <a href="incident_details.php?id=<?php echo $row['id']; ?>&source=tasks" class="btn-premium" style="width: 100%; text-align: center; text-decoration: none;">
                                    Manage Incident
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="padding: 3rem; text-align: center; color: var(--text-secondary);">
                        <i class="fas fa-clipboard-check" style="font-size: 3rem; color: #3b82f6; margin-bottom: 1rem;"></i>
                        <p>No active investigations at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
