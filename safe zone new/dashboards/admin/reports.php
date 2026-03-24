<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch Reports with User Info
$query = "SELECT i.*, u.first_name, u.last_name, u.phone 
          FROM incidents i 
          JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('reports'); ?>
        
        <main class="main-content">
            <?php renderAdminHeader('Incident Reports'); ?>

            <div class="glass-card">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Reported By</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($row['type']); ?></div>
                                        <?php if($row['evidence']): ?>
                                            <a href="../../<?php echo htmlspecialchars($row['evidence']); ?>" target="_blank" style="font-size: 0.8rem; color: var(--accent);">
                                                <i class="fas fa-paperclip"></i> View Evidence
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></div>
                                        <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['phone']); ?></div>
                                    </td>
                                    <td style="color: var(--text-muted);"><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 0.9rem;">
                                        <?php echo date('M d, H:i', strtotime($row['created_at'])); ?>
                                    </td>
                                    <td>
                                        <button onclick="updateStatus(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')" class="btn-premium" style="padding: 0.5rem; font-size: 0.9rem;">
                                            Update
                                        </button>
                                        <button onclick="deleteIncident(<?php echo $row['id']; ?>)" class="btn-secondary" style="margin-left: 0.5rem; color: #ef4444; border-color: #fee2e2; background: #fef2f2;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="padding: 2rem; text-align: center; color: var(--text-muted);">No reports found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
    function updateStatus(id, currentStatus) {
        Swal.fire({
            title: 'Update Report Status',
            input: 'select',
            inputOptions: {
                'pending': 'Pending',
                'investigating': 'Investigating',
                'resolved': 'Resolved',
                'false_alarm': 'False Alarm'
            },
            inputValue: currentStatus,
            showCancelButton: true,
            confirmButtonText: 'Update',
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#94a3b8', // Better neutral color for cancel
            inputValidator: (value) => {
                if (!value) {
                    return 'You need to choose a status!';
                }
            }
        }).then(async (result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('action', 'update_status');
                formData.append('id', id); // FIXED: Changed incident_id to id
                formData.append('status', result.value);
                
                try {
                    const response = await fetch('../../api/incident.php', {
                        method: 'POST',
                        body: formData
                    });
                    // Check if response is ok and is valid JSON
                    const res = await response.json();
                    
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => location.reload());
                    } else {
                         throw new Error(res.message || 'Unknown error');
                    }
                } catch (e) {
                    console.error(e);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update status' });
                }
            }
        });
    }

    function deleteIncident(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, delete it!'
        }).then(async (result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('action', 'delete_incident');
                formData.append('id', id);

                try {
                    const response = await fetch('../../api/incident.php', { method: 'POST', body: formData });
                    const res = await response.json();

                    if (res.success) {
                        Swal.fire('Deleted!', 'Report has been deleted.', 'success')
                        .then(() => location.reload());
                    } else {
                        throw new Error(res.message);
                    }
                } catch (error) {
                    Swal.fire('Error', 'Failed to delete report', 'error');
                }
            }
        })
    }
    </script>
</body>
</html>
