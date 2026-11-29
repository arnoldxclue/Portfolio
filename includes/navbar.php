<?php
/**
 * Shared Public Navigation Bar Component
 * Arnold A. Malon Jr. Portfolio
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Navigation Header -->
<header class="site-header">
    <div class="container">
        <nav class="navbar">
            <!-- Brand Logo -->
            <a href="index.php" class="nav-brand">
                <div class="nav-brand-logo">
                    <i class="fa-solid fa-terminal"></i>
                </div>
                <span>Arnold<span style="color:var(--accent-primary);">.exe</span></span>
            </a>

            <!-- Navigation Links (All 7 Required Pages) -->
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link <?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="about.php" class="nav-link <?php echo ($currentPage === 'about.php') ? 'active' : ''; ?>">About Me</a></li>
                <li><a href="skills.php" class="nav-link <?php echo ($currentPage === 'skills.php') ? 'active' : ''; ?>">Skills</a></li>
                <li><a href="projects.php" class="nav-link <?php echo ($currentPage === 'projects.php') ? 'active' : ''; ?>">Projects</a></li>
                <li><a href="my-setup.php" class="nav-link <?php echo ($currentPage === 'my-setup.php') ? 'active' : ''; ?>">My Setup</a></li>
                <li><a href="achievements.php" class="nav-link <?php echo ($currentPage === 'achievements.php') ? 'active' : ''; ?>">Achievements</a></li>
                <li><a href="contact.php" class="nav-link <?php echo ($currentPage === 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
            </ul>

            <!-- Navigation Actions: Dark Mode Toggle, Admin, Mobile Toggle -->
            <div class="nav-actions">
                <!-- Theme Mode Toggle -->
                <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle theme mode" title="Toggle Dark/Light Mode">
                    <i class="fa-solid fa-sun"></i>
                </button>

                <!-- Admin Portal Link -->
                <a href="admin/login.php" class="btn btn-outline btn-sm" title="Admin Control Center">
                    <i class="fa-solid fa-lock"></i> <span>Admin</span>
                </a>

                <!-- Mobile Menu Hamburger -->
                <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle mobile navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </nav>
    </div>
</header>
