<?php
/**
 * Admin Dashboard Overview
 * Arnold A. Malon Jr. Portfolio
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Dashboard Overview';
$activePage = 'dashboard';

$pdo = getDBConnection();

// Fetch summary metrics
$totalPortfolio = (int)$pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();
$totalPcSpecs   = (int)$pdo->query("SELECT COUNT(*) FROM pc_setup")->fetchColumn();
$totalMessages  = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$unreadMessages = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

// Fetch recent portfolio items
$recentPortfolio = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC LIMIT 5")->fetchAll();
// Fetch recent messages
$recentMessages  = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5")->fetchAll();

// Fetch specific showcase entries
$skillsItem = get_portfolio_by_category($pdo, 'Technical Skills');
$careerItem = get_portfolio_by_category($pdo, 'Career Goals');
$skillsId = $skillsItem['id'] ?? 2;
$careerId = $careerItem['id'] ?? 5;

$flash = get_flash();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="admin-page-title">
                <i class="fa-solid fa-gauge-high" style="color: var(--admin-accent);"></i>
                <span>Admin Dashboard</span>
            </div>
        </div>

        <div class="admin-user-pill">
            <span style="font-size: 0.9rem; color: #cbd5e1;">
                Signed in as: <strong style="color: #fff;"><?php echo escape($_SESSION['admin_user'] ?? 'admin'); ?></strong>
            </span>
            <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-globe"></i> View Site
            </a>
        </div>
    </header>

    <div class="admin-content">
        <?php if ($flash): ?>
            <div class="admin-alert admin-alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
                <i class="fa-solid <?php echo $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                <span><?php echo escape($flash['message']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59,130,246,0.18); color: #3b82f6;">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <div class="stat-val"><?php echo $totalPortfolio; ?></div>
                    <div class="stat-label">Total Portfolio Items</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(139,92,246,0.18); color: #a78bfa;">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <div class="stat-val"><?php echo $totalPcSpecs; ?></div>
                    <div class="stat-label">PC Hardware Specs</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(239,68,68,0.18); color: #f87171;">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <div class="stat-val"><?php echo $unreadMessages; ?> <small style="font-size: 0.85rem; color: #94a3b8; font-weight: normal;">/ <?php echo $totalMessages; ?> total</small></div>
                    <div class="stat-label">Unread Messages</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16,185,129,0.18); color: #34d399;">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <div class="stat-val" style="font-size: 1.3rem;">BSCS 4-B</div>
                    <div class="stat-label">Arnold A. Malon Jr.</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Banner -->
        <div class="card-box" style="padding: 18px 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                <div style="font-weight: 600; color: #fff;">
                    <i class="fa-solid fa-bolt" style="color: #fbbf24; margin-right: 8px;"></i> Quick Actions
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="portfolio.php?action=add" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus"></i> Add Portfolio Content
                    </a>
                    <a href="portfolio.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-table-list"></i> Manage Content
                    </a>
                    <a href="pc-setup.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-microchip"></i> Edit PC Setup
                    </a>
                    <a href="messages.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-envelope"></i> View Inquiries
                    </a>
                </div>
            </div>
        </div>

        <!-- ==============================================================
             ENHANCED VISUAL SECTIONS: TECHNICAL SKILLS & CAREER GOALS
             ============================================================== -->
        <div class="dashboard-visual-grid">
            <!-- A. Technical Skills & Competencies Card -->
            <div class="card-box" style="display: flex; flex-direction: column; overflow: hidden; padding: 0;">
                <div style="height: 200px; position: relative; overflow: hidden; background: #070b14; border-bottom: 1px solid var(--admin-border);">
                    <img src="../assets/images/tech-workspace.jpg"
                         alt="Technical Skills &amp; Competencies Illustration" 
                         style="width: 100%; height: 100%; object-fit: cover;">
                    <div style="position: absolute; top: 12px; left: 12px; background: rgba(14, 19, 31, 0.88); backdrop-filter: blur(8px); border: 1px solid rgba(56, 189, 248, 0.45); color: #38bdf8; font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">
                        <i class="fa-solid fa-code"></i> Skills &amp; Stack
                    </div>
                </div>
                <div style="padding: 20px 22px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 style="color: #fff; font-size: 1.15rem; font-weight: 700; margin-bottom: 8px;">Technical Skills &amp; Competencies</h3>
                        <p style="color: var(--admin-muted); font-size: 0.88rem; line-height: 1.6; margin-bottom: 14px;">
                            Full-stack web development (HTML, CSS, JS, PHP), relational database architecture (MySQL, phpMyAdmin), and custom PC hardware optimization.
                        </p>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3);">Frontend Dev</span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(0,117,143,0.18); color: #38bdf8; border: 1px solid rgba(0,117,143,0.4);">MySQL PDO</span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(119,123,180,0.18); color: #c084fc; border: 1px solid rgba(119,123,180,0.4);">PHP Backend</span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3);">Hardware Rig</span>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--admin-border);">
                        <a href="../skills.php" target="_blank" style="color: var(--admin-muted); font-size: 0.85rem; text-decoration: none;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Public Page
                        </a>
                        <a href="portfolio.php?action=edit&id=<?php echo (int)$skillsId; ?>" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Edit in CMS
                        </a>
                    </div>
                </div>
            </div>

            <!-- B. My Career Goals Card -->
            <div class="card-box" style="display: flex; flex-direction: column; overflow: hidden; padding: 0;">
                <div style="height: 200px; position: relative; overflow: hidden; background: #080c16; border-bottom: 1px solid var(--admin-border);">
                    <img src="../assets/images/goal.jpg" 
                         alt="Career Goals &amp; Professional Growth Illustration" 
                         style="width: 100%; height: 100%; object-fit: cover;">
                    <div style="position: absolute; top: 12px; left: 12px; background: rgba(14, 19, 31, 0.88); backdrop-filter: blur(8px); border: 1px solid rgba(168, 85, 247, 0.45); color: #c084fc; font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">
                        <i class="fa-solid fa-bullseye"></i> Vision &amp; Goals
                    </div>
                </div>
                <div style="padding: 20px 22px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 style="color: #fff; font-size: 1.15rem; font-weight: 700; margin-bottom: 8px;">My Career Goals &amp; Vision</h3>
                        <p style="color: var(--admin-muted); font-size: 0.88rem; line-height: 1.6; margin-bottom: 14px;">
                            "My goal is to become a successful professional at a young age through continuous learning, hard work, and dedication. I want to develop my skills in the technology industry, gain real-world experience, and create projects that make a meaningful impact."
                        </p>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3);">Continuous Learning</span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(56,189,248,0.15); color: #38bdf8; border: 1px solid rgba(56,189,248,0.3);">Tech Industry</span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 3px 10px; border-radius: 6px; background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3);">Real-World Impact</span>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--admin-border);">
                        <a href="../about.php" target="_blank" style="color: var(--admin-muted); font-size: 0.85rem; text-decoration: none;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Public Page
                        </a>
                        <a href="portfolio.php?action=edit&id=<?php echo (int)$careerId; ?>" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Edit in CMS
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 24px;">
            <!-- Main Content Overview -->
            <div class="card-box">
                <div class="card-box-header">
                    <div class="card-box-title">
                        <i class="fa-solid fa-database" style="color: var(--admin-accent);"></i>
                        <span>Recent Portfolio Records</span>
                    </div>
                    <a href="portfolio.php" style="color: var(--admin-accent); font-size: 0.88rem; font-weight: 600;">
                        View All (<?php echo $totalPortfolio; ?>) &rarr;
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPortfolio as $p): ?>
                                <tr>
                                    <td>
                                        <strong style="color: #fff;"><?php echo escape($p['title']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="table-badge"><?php echo escape($p['category']); ?></span>
                                    </td>
                                    <td>
                                        <a href="portfolio.php?action=edit&id=<?php echo (int)$p['id']; ?>" class="btn-action edit" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Profile Summary Card -->
            <div class="card-box">
                <div class="card-box-header">
                    <div class="card-box-title">
                        <i class="fa-solid fa-id-card" style="color: var(--admin-accent);"></i>
                        <span>Student Profile</span>
                    </div>
                </div>

                <div style="text-align: center; margin-bottom: 20px;">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(59,130,246,0.15); border: 2px solid #3b82f6; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #38bdf8; font-size: 26px; font-weight: 700;">
                        AM
                    </div>
                    <h3 style="color: #fff; font-size: 1.15rem; margin-bottom: 2px;">Arnold A. Malon Jr.</h3>
                    <p style="color: var(--admin-accent); font-size: 0.88rem;">BS Computer Science (BSCS 4-B)</p>
                    <small style="color: #94a3b8;">22 Years Old &bull; Streamer
                </div>

                <div style="background: #060910; border: 1px solid var(--admin-border); border-radius: 10px; padding: 14px; font-size: 0.85rem; color: #cbd5e1; display: flex; flex-direction: column; gap: 8px;">
                    <div><strong style="color: #fff;">Focus:</strong> Practical Software Development</div>
                    <div><strong style="color: #fff;">Thesis:</strong> PrivARcy Video Privacy System</div>
                    <div><strong style="color: #fff;">Interests:</strong> PC Building, Gaming, Fitness, Motos</div>
                    <div><strong style="color: #fff;">Streamer:</strong> Kick (@ramlovesall) &bull; TikTok (@ramlovesall)</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
