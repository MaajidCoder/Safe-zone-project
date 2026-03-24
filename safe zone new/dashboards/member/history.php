<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch user history
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM incidents WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My History - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('history'); ?>
        
        <main class="main-content">
            <?php renderHeader('Incident History'); ?>
            
            <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981; padding: 1rem; margin-bottom: 2rem; border-radius: 8px; color: var(--text-main);">
                <h4 style="margin: 0 0 0.5rem 0; color: #10b981;"><i class="fas fa-user-clock"></i> Your Personal Log</h4>
                <p style="margin: 0; font-size: 0.95rem;">This page displays a history of incidents <strong>you have reported</strong>. Use this to track the status of your submissions.</p>
            </div>

            <div class="glass-card">
                <?php if ($result->num_rows > 0): ?>
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                                    <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo htmlspecialchars($row['description']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td>
                                        <?php 
                                            $statusClass = 'status-pending';
                                            if($row['status'] == 'resolved') $statusClass = 'status-resolved';
                                            if($row['status'] == 'investigating') $statusClass = 'status-investigating';
                                        ?>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 4rem; color: var(--text-secondary);">
                        <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>No reports found in your history.</p>
                        <button class="btn-premium" onclick="window.location.href='report.php'" style="margin-top: 1rem;">
                            Submit First Report
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
