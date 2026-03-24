<?php
// helpers/volunteer_layout.php
function renderSidebar($activePage) {
    ?>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> SafeZone
        </div>
        <div class="sidebar-brand" style="padding: 0 2rem; margin-bottom: 2rem; opacity: 0.7; font-size: 0.9rem;">
            <i class="fas fa-hands-helping"></i> Volunteer Portal
        </div>
        <nav class="nav-links">
            <a href="home.php" class="nav-item <?php echo $activePage == 'home' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Overview
            </a>
            <a href="report.php" class="nav-item <?php echo $activePage == 'report' ? 'active' : ''; ?>">
                <i class="fas fa-exclamation-triangle"></i> Report Incident
            </a>
            <a href="history.php" class="nav-item <?php echo $activePage == 'history' ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> My History
            </a>
            <a href="alerts.php" class="nav-item <?php echo $activePage == 'alerts' ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Safety Alerts
            </a>
             <a href="contacts.php" class="nav-item <?php echo $activePage == 'contacts' ? 'active' : ''; ?>">
                <i class="fas fa-address-book"></i> Contacts
            </a>
            <a href="../../index.html" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    <?php
}

function renderHeader($title) {
    ?>
    <div class="page-header">
        <div class="welcome-text">
            <h1><?php echo $title; ?></h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Volunteer'); ?></p>
        </div>
        <button id="sosBtn" class="btn-danger pulse-animation" style="border:none; padding: 0.8rem 1.5rem; border-radius: 12px; font-weight: bold; cursor: pointer; color: white; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-broadcast-tower"></i> EMERGENCY SOS
        </button>
    </div>
    <?php
}
?>
