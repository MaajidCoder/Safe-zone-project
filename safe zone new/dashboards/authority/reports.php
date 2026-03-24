<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'authority') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Stats: Incident by Type
$typeSql = "SELECT type, COUNT(*) as count FROM incidents GROUP BY type";
$typeResult = $conn->query($typeSql);
$types = [];
$typeCounts = [];
while($row = $typeResult->fetch_assoc()) {
    $types[] = $row['type'];
    $typeCounts[] = $row['count'];
}

// Stats: Incident by Status
$statusSql = "SELECT status, COUNT(*) as count FROM incidents GROUP BY status";
$statusResult = $conn->query($statusSql);
$statuses = [];
$statusCounts = [];
while($row = $statusResult->fetch_assoc()) {
    $statuses[] = ucfirst($row['status']);
    $statusCounts[] = $row['count'];
}

// Stats: Recent Activity (Last 7 Days)
$dateSql = "SELECT DATE(created_at) as date, COUNT(*) as count FROM incidents WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY GROUP BY DATE(created_at) ORDER BY date ASC";
$dateResult = $conn->query($dateSql);
$dates = [];
$dateCounts = [];
while($row = $dateResult->fetch_assoc()) {
    $dates[] = date('M j', strtotime($row['date']));
    $dateCounts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Reports - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .chart-container {
            background: rgba(255,255,255,0.05); /* Glass effect base */
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .chart-header {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
            padding-bottom: 0.5rem;
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--text-main);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAuthoritySidebar('reports'); ?>
        
        <main class="main-content">
            <?php renderAuthorityHeader('Analytics & Reports'); ?>

            <div class="glass-card">
                <h2 style="margin-bottom: 2rem;">Safety Insights</h2>
                
                <div class="charts-grid">
                    <!-- Incident Types (Bar Chart) -->
                    <div class="chart-container">
                        <div class="chart-header"><i class="fas fa-chart-bar" style="color: #3b82f6;"></i> Incidents by Type</div>
                        <canvas id="typeChart"></canvas>
                    </div>

                    <!-- Status Overview (Doughnut Chart) -->
                    <div class="chart-container">
                        <div class="chart-header"><i class="fas fa-chart-pie" style="color: #10b981;"></i> Status Distribution</div>
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity (Line Chart) -->
                <div class="chart-container">
                    <div class="chart-header"><i class="fas fa-chart-line" style="color: #f59e0b;"></i> Activity Trend (Last 7 Days)</div>
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
            
            <script>
                // Defaults for Chart.js to match Dark Theme
                Chart.defaults.color = '#94a3b8';
                Chart.defaults.scale.grid.color = 'rgba(255, 255, 255, 0.1)';

                // 1. Types Chart
                new Chart(document.getElementById('typeChart'), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($types); ?>,
                        datasets: [{
                            label: 'Incidents',
                            data: <?php echo json_encode($typeCounts); ?>,
                            backgroundColor: 'rgba(59, 130, 246, 0.6)',
                            borderColor: '#3b82f6',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });

                // 2. Status Chart
                new Chart(document.getElementById('statusChart'), {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($statuses); ?>,
                        datasets: [{
                            data: <?php echo json_encode($statusCounts); ?>,
                            backgroundColor: [
                                'rgba(239, 68, 68, 0.7)',  // Red (Pending/False)
                                'rgba(245, 158, 11, 0.7)', // Orange (Investigating)
                                'rgba(16, 185, 129, 0.7)', // Green (Resolved)
                                'rgba(107, 114, 128, 0.7)' // Grey
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });

                // 3. Trend Chart
                new Chart(document.getElementById('trendChart'), {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($dates); ?>,
                        datasets: [{
                            label: 'New Incidents',
                            data: <?php echo json_encode($dateCounts); ?>,
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.2)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } }
                        }
                    }
                });
            </script>
        </main>
    </div>
</body>
</html>
