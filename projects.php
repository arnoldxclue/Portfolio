<?php
/**
 * Personal Portfolio - Projects Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 */

define('PAGE_TITLE', 'Projects | Arnold A. Malon Jr.');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();

// Fetch thesis item and all project category items from MySQL portfolio table
$thesisItem = get_portfolio_by_category($pdo, 'Projects');
$otherProjects = $pdo->query("SELECT * FROM portfolio WHERE category = 'Projects' AND title NOT LIKE '%PrivARcy%' ORDER BY id DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-code-branch"></i> Academic &amp; Applied Work</div>
            <h1 class="section-title">Featured <span>Projects</span></h1>
            <p class="section-subtitle">Practical projects created throughout my Computer Science journey, with a primary focus on my ongoing thesis project.</p>
        </div>
    </div>
</section>

<!-- Thesis Project Section -->
<section class="section section-alt" style="padding-top: 30px;">
    <div class="container">
        <div class="thesis-card">
            <div class="thesis-grid">
                <div class="thesis-media">
                    <?php $thesisMedia = $thesisItem['image'] ?? 'assets/images/privarcy-project.gif'; ?>
                    <?php if (is_video_file($thesisMedia)): ?>
                        <video src="<?php echo escape($thesisMedia); ?>" controls autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                    <?php else: ?>
                        <img src="<?php echo escape($thesisMedia); ?>" alt="PrivARcy System Screenshot">
                    <?php endif; ?>
                </div>
                <div class="thesis-body">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
                        <div class="thesis-badge">
                            <i class="fa-solid fa-graduation-cap"></i> BSCS Thesis (Ongoing)
                        </div>
                        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.45); color: #f59e0b;">
                            <span class="pulse-dot" style="background: #f59e0b; box-shadow: 0 0 10px #f59e0b;"></span>
                            Status: In Progress
                        </div>
                    </div>

                    <h2 class="thesis-title">PrivARcy</h2>

                    <div class="thesis-role-pill">
                        <i class="fa-solid fa-user-gear"></i> My Role &amp; Contribution: <strong>Frontend Development</strong>
                    </div>

                    <p class="thesis-desc">
                        "PrivARcy: A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification"
                    </p>

                    <div class="thesis-scope-card">
                        <h4 class="thesis-scope-title">
                            <i class="fa-solid fa-circle-check"></i> Project Scope &amp; Contribution
                        </h4>
                        <p class="thesis-scope-text">
                            Focused on developing the user-facing web interface, video player interaction controls, privacy configuration controls, and seamless visual feedback for automated detection bounding boxes and sensitivity classification tags.
                        </p>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 8px;">
                            Technologies Actually Used:
                        </span>
                        <div class="tech-tags-wrap">
                            <span class="tech-tag"><i class="fa-brands fa-python"></i> Python</span>
                            <span class="tech-tag"><i class="fa-solid fa-eye"></i> YOLO26 (Custom-Trained)</span>
                            <span class="tech-tag"><i class="fa-solid fa-font"></i> TrOCR</span>
                            <span class="tech-tag"><i class="fa-brands fa-html5"></i> HTML</span>
                            <span class="tech-tag"><i class="fa-brands fa-css3-alt"></i> CSS</span>
                            <span class="tech-tag"><i class="fa-brands fa-js"></i> JavaScript</span>
                            <span class="tech-tag"><i class="fa-solid fa-shield-halved"></i> Rule-Based Sensitivity Classification</span>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; padding-top: 8px; color: var(--text-muted); font-size: 0.9rem;">
                        <i class="fa-solid fa-flask" style="color: var(--accent-primary);"></i>
                        <span>University Research Prototype &bull; Status: <strong style="color: #f59e0b;">In Progress</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($otherProjects)): ?>
            <div style="margin-top: 50px;">
                <h3 style="font-family: var(--font-heading); color: var(--text-primary); font-size: 1.4rem; margin-bottom: 20px;">
                    Additional Projects
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
                    <?php foreach ($otherProjects as $p): ?>
                        <div class="card">
                            <?php if (!empty($p['image'])): ?>
                                <div style="height: 180px; border-radius: var(--radius-md); overflow: hidden; margin-bottom: 16px; background: var(--bg-card-alt);">
                                    <?php if (is_video_file($p['image'])): ?>
                                        <video src="<?php echo escape($p['image']); ?>" controls muted loop playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                                    <?php else: ?>
                                        <img src="<?php echo escape($p['image']); ?>" alt="Project Thumbnail" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <h4 style="font-family: var(--font-heading); font-size: 1.2rem; color: var(--text-primary); margin-bottom: 8px;"><?php echo escape($p['title']); ?></h4>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 14px;"><?php echo nl2br(escape($p['description'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
