<?php
// dashboards/admin/layout.php
// dashboards/admin/layout.php
function renderAdminSidebar($activePage) {
    ?>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> SafeZone
        </div>
        <nav class="nav-links">
            <a href="home.php" class="nav-item <?php echo $activePage == 'home' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="users.php" class="nav-item <?php echo $activePage == 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users-cog"></i> Users
            </a>
            <a href="reports.php" class="nav-item <?php echo $activePage == 'reports' ? 'active' : ''; ?>">
                <i class="fas fa-file-contract"></i> Reports
            </a>
            <a href="analytics.php" class="nav-item <?php echo $activePage == 'analytics' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Analytics
            </a>
            <a href="broadcast.php" class="nav-item <?php echo $activePage == 'broadcast' ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Broadcast
            </a>
            <a href="settings.php" class="nav-item <?php echo $activePage == 'settings' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="../../index.html" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    <?php
}

function renderAdminHeader($title) {
    ?>
    <div class="page-header">
        <div class="welcome-text">
            <h1><?php echo $title; ?></h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></p>
        </div>
    </div>
    <?php
}
?>
