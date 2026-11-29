<?php
/**
 * Admin Panel Sidebar
 * Arnold A. Malon Jr. Portfolio
 */
?>
<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-brand">
        <div class="logo-box">
            <i class="fa-solid fa-code"></i>
        </div>
        <div>
            <h3 style="font-size: 1.05rem; font-weight: 700; color: #fff;">Arnold A. Malon Jr.</h3>
            <span style="font-size: 0.75rem; color: var(--admin-accent);">Arnold.exe Portfolio</span>
        </div>
    </div>

    <nav class="admin-nav">
        <div class="admin-nav-heading">Main Navigation</div>

        <a href="dashboard.php" class="admin-nav-item <?php echo ($activePage === 'dashboard') ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard Overview</span>
        </a>

        <a href="portfolio.php" class="admin-nav-item <?php echo ($activePage === 'portfolio') ? 'active' : ''; ?>">
            <i class="fa-solid fa-layer-group"></i>
            <span>Manage Content (CRUD)</span>
        </a>

        <a href="portfolio.php?action=add" class="admin-nav-item <?php echo ($activePage === 'portfolio-add') ? 'active' : ''; ?>">
            <i class="fa-solid fa-square-plus"></i>
            <span>Add New Content</span>
        </a>

        <a href="pc-setup.php" class="admin-nav-item <?php echo ($activePage === 'pc-setup') ? 'active' : ''; ?>">
            <i class="fa-solid fa-microchip"></i>
            <span>PC Setup &amp; Hardware</span>
        </a>

        <a href="messages.php" class="admin-nav-item <?php echo ($activePage === 'messages') ? 'active' : ''; ?>">
            <i class="fa-solid fa-envelope"></i>
            <span>Contact Messages</span>
            <?php if (!empty($unreadMessagesCount) && $unreadMessagesCount > 0): ?>
                <span class="badge"><?php echo $unreadMessagesCount; ?></span>
            <?php endif; ?>
        </a>

        <div class="admin-nav-heading" style="margin-top: 15px;">Site &amp; System</div>

        <a href="../index.php" target="_blank" class="admin-nav-item">
            <i class="fa-solid fa-globe"></i>
            <span>View Public Site</span>
        </a>

        <a href="setup.php" class="admin-nav-item">
            <i class="fa-solid fa-database"></i>
            <span>Database Setup</span>
        </a>

        <a href="logout.php" class="admin-nav-item" style="color: #f87171;" onclick="return confirm('Are you sure you want to log out?');">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </nav>
</aside>
