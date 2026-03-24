<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// --- Fetch Data for Summary Cards ---
$totalQuery = $conn->query("SELECT COUNT(*) as c FROM incidents");
$totalIncidents = $totalQuery->fetch_assoc()['c'];

$pendingQuery = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status = 'pending'");
$pendingIncidents = $pendingQuery->fetch_assoc()['c'];

$resolvedQuery = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status = 'resolved'");
$resolvedCount = $resolvedQuery->fetch_assoc()['c'];

$resolutionRate = $totalIncidents > 0 ? round(($resolvedCount / $totalIncidents) * 100, 1) : 0;

// --- Fetch Data for Charts ---
$statusCounts = $conn->query("SELECT status, COUNT(*) as c FROM incidents GROUP BY status");
$statuses = [];
$statusData = [];
while($row = $statusCounts->fetch_assoc()) {
    $statuses[] = ucfirst($row['status']);
    $statusData[] = $row['c'];
}

$typeCounts = $conn->query("SELECT type, COUNT(*) as c FROM incidents GROUP BY type");
$types = [];
$typeData = [];
while($row = $typeCounts->fetch_assoc()) {
    $types[] = $row['type'];
    $typeData[] = $row['c'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
    <style>
        .stat-card-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .chart-container {
            position: relative; 
            height: 300px; 
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('analytics'); ?>
        
        <main class="main-content">
            <?php renderAdminHeader('Analytics Overview'); ?>

            <!-- Summary Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
                
                <div class="glass-card" style="margin-bottom: 0;">
                    <div class="stat-card-icon" style="background: #eff6ff; color: #3b82f6;">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Total Incidents</div>
                    <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $totalIncidents; ?></div>
                </div>

                <div class="glass-card" style="margin-bottom: 0;">
                    <div class="stat-card-icon" style="background: #f0fdf4; color: #10b981;">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Resolution Rate</div>
                    <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $resolutionRate; ?>%</div>
                    <div style="font-size: 0.8rem; color: #10b981;">
                         <?php echo $resolvedCount; ?> resolved cases
                    </div>
                </div>

                <div class="glass-card" style="margin-bottom: 0;">
                    <div class="stat-card-icon" style="background: #fffbeb; color: #f59e0b;">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Pending Actions</div>
                    <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);"><?php echo $pendingIncidents; ?></div>
                </div>

            </div>

            <!-- Charts Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 2rem;">
                
                <!-- Status Chart -->
                <div class="glass-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="margin: 0; color: var(--text-main);">Status Distribution</h3>
                        <button class="btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"><i class="fas fa-ellipsis-h"></i></button>
                    </div>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Type Chart -->
                <div class="glass-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="margin: 0; color: var(--text-main);">Reports by Category</h3>
                        <button class="btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"><i class="fas fa-filter"></i> Filter</button>
                    </div>
                    <div class="chart-container">
                        <canvas id="typeChart"></canvas>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
    // --- Chart Config ---
    Chart.defaults.font.family = "'Outfit', sans-serif";
    Chart.defaults.color = '#64748b';
    
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const typeCtx = document.getElementById('typeChart').getContext('2d');

    // Create Gradient for Bar Chart
    let gradient = typeCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#3b82f6');
    gradient.addColorStop(1, '#06b6d4');

    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($statuses); ?>,
            datasets: [{
                data: <?php echo json_encode($statusData); ?>,
                backgroundColor: [
                    '#f59e0b', // Pending - Amber
                    '#3b82f6', // Investigating - Blue
                    '#10b981', // Resolved - Emerald
                    '#ef4444'  // False Alarm - Red
                ],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12 }
                    }
                }
            },
            layout: { padding: 20 }
        }
    });

    new Chart(typeCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($types); ?>,
            datasets: [{
                label: 'Incidents',
                data: <?php echo json_encode($typeData); ?>,
                backgroundColor: gradient,
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    ticks: {
                        padding: 10
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { size: 13 },
                    bodyFont: { size: 13 },
                    displayColors: false
                }
            }
        }
    });
    </script>
</body>
</html>
