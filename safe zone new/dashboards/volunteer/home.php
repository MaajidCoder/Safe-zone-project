<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'volunteer') {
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
    <title>Volunteer Dashboard - SafeZone</title>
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
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <div class="stat-value" id="stat-available">--</div>
                    <div class="stat-label">Tasks Available</div>
                </div>
                <div class="glass-card">
                    <div class="stat-icon" style="color: #10b981;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value" id="stat-completed">--</div>
                    <div class="stat-label">Tasks Completed</div>
                </div>
                <div class="glass-card">
                    <div class="stat-icon" style="color: #f59e0b;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-value" id="stat-alerts">--</div>
                    <div class="stat-label">Active Alerts</div>
                </div>
            </div>

            <div class="glass-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>Community Needs</h2>
                    <button class="btn-premium" onclick="loadDashboardData()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
                
                <div id="tasks-container">
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Description</th>
                                <th>Acc. Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="tasks-body">
                            <!-- Dynamic Rows -->
                        </tbody>
                    </table>
                    <div id="loading-spinner" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        <i class="fas fa-circle-notch fa-spin"></i> Loading tasks...
                    </div>
                    <div id="no-tasks" style="display: none; text-align: center; padding: 2rem; color: var(--text-muted);">
                        <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 1rem; color: #10b981;"></i>
                        <p>No open tasks available right now. Great job!</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', loadDashboardData);

        async function loadDashboardData() {
            try {
                // Show loading
                document.getElementById('loading-spinner').style.display = 'block';
                document.getElementById('tasks-body').innerHTML = '';
                document.getElementById('no-tasks').style.display = 'none';

                const response = await fetch('../../api/data.php?action=get_volunteer_dashboard_data');
                const result = await response.json();
                
                if (result.success) {
                    // Update Stats
                    document.getElementById('stat-available').textContent = result.stats.available;
                    document.getElementById('stat-completed').textContent = result.stats.completed;
                    document.getElementById('stat-alerts').textContent = result.stats.alerts;

                    // Update Table
                    const tbody = document.getElementById('tasks-body');
                    const spinner = document.getElementById('loading-spinner');
                    const noTasks = document.getElementById('no-tasks');

                    spinner.style.display = 'none';

                    if (result.tasks.length > 0) {
                        result.tasks.forEach(task => {
                            const date = new Date(task.created_at).toLocaleDateString() + ' ' + new Date(task.created_at).toLocaleTimeString();
                            let statusClass = 'status-pending';
                            if (task.status === 'investigating') statusClass = 'status-investigating';

                            const row = `
                                <tr>
                                    <td><strong>${task.type}</strong></td>
                                    <td><i class="fas fa-map-marker-alt" style="color: var(--accent);"></i> ${task.location}</td>
                                    <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${task.description}</td>
                                    <td style="font-size: 0.85rem; color: var(--text-muted);">${date}</td>
                                    <td><span class="status-badge ${statusClass}">${task.status}</span></td>
                                </tr>
                            `;
                            tbody.innerHTML += row;
                        });
                    } else {
                        noTasks.style.display = 'block';
                    }
                }
            } catch (error) {
                console.error('Error loading dashboard:', error);
            }
        }
    </script>
