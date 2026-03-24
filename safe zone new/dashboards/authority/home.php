<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'authority') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch Active Incidents
$sql = "SELECT i.*, u.first_name, u.phone FROM incidents i JOIN users u ON i.user_id = u.id WHERE i.status = 'pending' OR i.status = 'investigating' ORDER BY i.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAuthoritySidebar('home'); ?>
        
        <main class="main-content">
            <?php renderAuthorityHeader('Command Center'); ?>

            <div class="glass-card">
                <h2 style="margin-bottom: 1.5rem;">Incoming Alerts</h2>
                
                <?php if ($result->num_rows > 0): ?>
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Reporter</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('H:i', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <span style="font-weight: bold; color: var(--text-main);">
                                            <?php echo htmlspecialchars($row['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td><?php echo htmlspecialchars($row['first_name']); ?> <br> <small style="color:var(--text-muted)"><?php echo htmlspecialchars($row['phone']); ?></small></td>
                                    <td>
                                        <?php 
                                            $statusClass = 'status-pending';
                                            if($row['status'] == 'investigating') $statusClass = 'status-investigating';
                                        ?>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="incident_details.php?id=<?php echo $row['id']; ?>&source=home" class="btn-primary" style="padding: 0.5rem 1rem; text-decoration: none;">Respond</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="padding: 3rem; text-align: center; color: var(--text-secondary);">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: #10b981; margin-bottom: 1rem;"></i>
                        <p>All clear. No active incidents requiring attention.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
