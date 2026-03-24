<?php
// dashboards/authority/layout.php
function renderAuthoritySidebar($activePage) {
    ?>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-user-shield"></i> SafeZone
        </div>
        <nav class="nav-links">
            <a href="home.php" class="nav-item <?php echo $activePage == 'home' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Command Center
            </a>
            <a href="tasks.php" class="nav-item <?php echo $activePage == 'tasks' ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> Active Tasks
            </a>
            <a href="map_view.php" class="nav-item <?php echo $activePage == 'map' ? 'active' : ''; ?>">
                <i class="fas fa-map-marked-alt"></i> Global Map
            </a>
            <a href="reports.php" class="nav-item <?php echo $activePage == 'reports' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Analytics
            </a>
            <a href="history.php" class="nav-item <?php echo $activePage == 'history' ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> History
            </a>
            <a href="../../index.html" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    <?php
}

function renderAuthorityHeader($title) {
    ?>
    <div class="page-header">
        <div class="welcome-text">
            <h1><?php echo $title; ?></h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Authority'); ?></p>
        </div>
        <div style="background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 0.5rem 1rem; border-radius: 8px; font-weight: bold; border: 1px solid rgba(239, 68, 68, 0.4);">
            <i class="fas fa-circle pulse-animation"></i> LIVE STATUS: ACTIVE
        </div>
    </div>
    <?php
}
?>
