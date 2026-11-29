<?php
/**
 * Personal Portfolio - Homepage
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student (BSCS 4-B)
 */

define('PAGE_TITLE', 'Arnold.exe | Arnold A. Malon Jr. - BS Computer Science Portfolio');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();

// Fetch content from MySQL
$aboutItem    = get_portfolio_by_category($pdo, 'About Me');
$thesisItem   = get_portfolio_by_category($pdo, 'Projects');
$pcItem       = get_portfolio_by_category($pdo, 'My Setup');
$pcSpecs      = get_pc_setup($pdo);
$pcGallery    = get_pc_gallery($pdo);
$achievements = get_dean_list_achievements($pdo);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- ==============================================================
     HERO SECTION
     ============================================================== -->
<section class="hero-section">
    <div class="hero-glow-bg"></div>
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="pulse-dot"></span>
                    <span>BS Computer Science &bull; 4th Year &bull; Streamer</span>
                </div>

                <h1 class="hero-title">
                    Hi, I'm <span>Arnold A. Malon Jr.</span>
                </h1>

                <div class="hero-tagline">
                    Streamer &bull; BS Computer Science (4-B) &bull; Frontend Developer &bull; PC Enthusiast
                </div>

                <div class="hero-status-pill">
                    <i class="fa-solid fa-school"></i>
                    <span>Iloilo Science and Technology University</span>
                </div>

                <p class="hero-desc">
                    I am a 4th-year BS Computer Science student and streamer who enjoys exploring technology, learning modern software concepts, developing practical coding solutions, and building custom PC hardware.
                </p>

                <div class="hero-buttons">
                    <a href="projects.php" class="btn btn-primary">
                        <i class="fa-solid fa-shield-halved"></i> View Thesis Project
                    </a>
                    <a href="my-setup.php" class="btn btn-outline">
                        <i class="fa-solid fa-microchip"></i> My PC Setup
                    </a>
                    <a href="contact.php" class="btn btn-outline">
                        <i class="fa-solid fa-envelope"></i> Contact Me
                    </a>
                </div>

                <!-- Social & Streamer Channels -->
                <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px; flex-wrap: wrap;">
                    <span style="font-size: 0.82rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Connect &amp; Stream:</span>
                    <a href="https://kick.com/ramplays" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Kick Live Stream" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(83, 252, 24, 0.12); border: 1px solid rgba(83, 252, 24, 0.35); color: #53fc18; text-decoration: none;">
                        <i class="fa-solid fa-gamepad"></i> Kick
                    </a>
                    <a href="https://tiktok.com/@ramlovesall" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="TikTok Profile" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(255, 0, 80, 0.12); border: 1px solid rgba(255, 0, 80, 0.35); color: #ff0050; text-decoration: none;">
                        <i class="fa-brands fa-tiktok"></i> TikTok
                    </a>
                    <a href="https://discord.com/users/ramlovesall" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Discord Community" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(88, 101, 242, 0.12); border: 1px solid rgba(88, 101, 242, 0.35); color: #5865f2; text-decoration: none;">
                        <i class="fa-brands fa-discord"></i> Discord
                    </a>
                    <a href="https://github.com/arnoldxclue" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="GitHub Code" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(255, 255, 255, 0.08); border: 1px solid var(--border-color); color: var(--text-primary); text-decoration: none;">
                        <i class="fa-brands fa-github"></i> GitHub
                    </a>
                </div>
            </div>

            <!-- Hero Avatar Graphic -->
            <div class="hero-image-wrap">
                <div class="hero-avatar-card">
                    <div class="hero-avatar-inner">
                        <img src="assets/uploads/profile/arnold-profile.jpg" alt="Arnold A. Malon Jr. - BSCS Student and Streamer">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================
     PROFILE HIGHLIGHTS & OVERVIEW SECTION (No Duplicate Biography)
     ============================================================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fa-solid fa-id-card"></i> Profile Overview</div>
            <h2 class="section-title">Who I <span>Am</span></h2>
            <p class="section-subtitle">A balanced focus on academic problem-solving, gaming community streaming, and practical technical craft.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 32px; align-items: stretch;">
            <!-- Left: Executive Summary -->
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 8px; color: var(--accent-primary); font-size: 0.82rem; font-weight: 700; text-transform: uppercase; margin-bottom: 12px;">
                        <i class="fa-solid fa-terminal"></i> Student &bull; Streamer &bull; Builder
                    </div>
                    <h3 style="font-family: var(--font-heading); font-size: 1.45rem; color: var(--text-primary); margin-bottom: 16px;">
                        Driven by Technology, Code, and Community
                    </h3>
                    <p style="color: var(--text-secondary); font-size: 1.02rem; line-height: 1.8; margin-bottom: 16px;">
                        Welcome to my portfolio! I am <strong>Arnold A. Malon Jr.</strong>, currently completing my fourth and final year in <strong>Bachelor of Science in Computer Science (BSCS 4-B)</strong> at Iloilo Science and Technology University (ISAT U).
                    </p>
                    <p style="color: var(--text-secondary); font-size: 0.98rem; line-height: 1.75; margin-bottom: 24px;">
                        My technical passion centers on frontend engineering and computer hardware architectures. Simultaneously, I stream competitive gaming sessions on Kick and TikTok, connecting with fellow players across NBA 2K27, GTA V, VALORANT, and Mobile Legends.
                    </p>
                </div>
                <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                    <a href="about.php" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-user"></i> Full Biography &amp; Hobbies &rarr;
                    </a>
                    <a href="contact.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-paper-plane"></i> Get in Touch
                    </a>
                </div>
            </div>

            <!-- Right: 4 Focus Pillars (Distinct from About page biography) -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="card" style="padding: 20px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(59, 130, 246, 0.14); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h4 style="font-size: 1.05rem; color: var(--text-primary); margin-bottom: 6px;">BSCS Senior</h4>
                    <p style="font-size: 0.86rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                        Final year BSCS student at ISAT U developing the PrivARcy video privacy protection thesis.
                    </p>
                </div>

                <div class="card" style="padding: 20px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(83, 252, 24, 0.14); color: #53fc18; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <h4 style="font-size: 1.05rem; color: var(--text-primary); margin-bottom: 6px;">Game Streamer</h4>
                    <p style="font-size: 0.86rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                        Live streaming on Kick and posting gaming clips on TikTok for competitive titles.
                    </p>
                </div>

                <div class="card" style="padding: 20px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(139, 92, 246, 0.14); color: var(--accent-purple); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h4 style="font-size: 1.05rem; color: var(--text-primary); margin-bottom: 6px;">Frontend Dev</h4>
                    <p style="font-size: 0.86rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                        Building responsive, accessible web interfaces using HTML, CSS, JavaScript, and PHP.
                    </p>
                </div>

                <div class="card" style="padding: 20px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(245, 158, 11, 0.14); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <h4 style="font-size: 1.05rem; color: var(--text-primary); margin-bottom: 6px;">PC Builder</h4>
                    <p style="font-size: 0.86rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                        Custom desktop builder with handpicked MSI hardware and Attack Shark peripherals.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================
     FEATURED THESIS PROJECT (PrivARcy - Status: In Progress)
     ============================================================== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fa-solid fa-code-branch"></i> In Progress BSCS Research</div>
            <h2 class="section-title">Thesis <span>Project</span></h2>
            <p class="section-subtitle">A featured look at my 4th-year Computer Science thesis implementation.</p>
        </div>

        <div class="thesis-card">
            <div class="thesis-grid">
                <div class="thesis-media">
                    <img src="assets/images/privarcy-project.gif" alt="PrivARcy System Screenshot">
                </div>
                <div class="thesis-body">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 10px;">
                        <div class="thesis-badge">
                            <i class="fa-solid fa-graduation-cap"></i> Thesis Project
                        </div>
                        <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.4); color: #f59e0b;">
                            <span class="pulse-dot" style="background: #f59e0b; box-shadow: 0 0 8px #f59e0b;"></span>
                            Status: In Progress
                        </div>
                    </div>

                    <h3 class="thesis-title">PrivARcy</h3>
                    <div class="thesis-role-pill">
                        <i class="fa-solid fa-laptop-code"></i> My Contribution: Frontend Development
                    </div>
                    <p class="thesis-desc">
                        "PrivARcy: A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification"
                    </p>

                    <div class="tech-tags-wrap">
                        <span class="tech-tag"><i class="fa-brands fa-python"></i> Python</span>
                        <span class="tech-tag"><i class="fa-solid fa-eye"></i> YOLO26</span>
                        <span class="tech-tag"><i class="fa-solid fa-font"></i> TrOCR</span>
                        <span class="tech-tag"><i class="fa-brands fa-html5"></i> HTML</span>
                        <span class="tech-tag"><i class="fa-brands fa-css3-alt"></i> CSS</span>
                        <span class="tech-tag"><i class="fa-brands fa-js"></i> JavaScript</span>
                        <span class="tech-tag"><i class="fa-solid fa-shield-halved"></i> Rule-Based Classification</span>
                    </div>

                    <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 14px;">
                        <a href="projects.php" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-arrow-right"></i> View Full Thesis Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================
     MY PC SETUP PREVIEW
     ============================================================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fa-solid fa-microchip"></i> Hardware Craft &amp; Setup</div>
            <h2 class="section-title">My Custom <span>PC Build &amp; Setup</span></h2>
            <p class="section-subtitle">I enjoy building custom PCs and exploring computer hardware. Here is a glimpse of my workstation and hardware components.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 30px; align-items: stretch;" class="pc-preview-split">
            <!-- Setup Photo Card -->
            <?php 
            $heroPhoto = $pcGallery[0] ?? [
                'title' => 'Main Battlestation & Desk Setup',
                'caption' => 'Dual-monitor workspace with desktop tower and clean peripheral layout.',
                'image' => 'assets/images/setup/battlestation-main.jpg'
            ];
            ?>
            <div class="setup-photo-card" style="height: 100%; display: flex; flex-direction: column;">
                <div class="setup-photo-img-wrap" style="height: 240px;">
                    <span class="setup-photo-overlay-badge">
                        <i class="fa-solid fa-camera"></i> Setup Showcase
                    </span>
                    <img src="<?php echo escape($heroPhoto['image']); ?>" alt="<?php echo escape($heroPhoto['title']); ?>" class="setup-photo-img">
                </div>
                <div class="setup-photo-card-body" style="padding: 20px;">
                    <h3 class="setup-photo-title" style="font-size: 1.15rem; margin-bottom: 6px;"><?php echo escape($heroPhoto['title']); ?></h3>
                    <p class="setup-photo-caption" style="font-size: 0.88rem;"><?php echo escape($heroPhoto['caption']); ?></p>
                </div>
            </div>

            <!-- Preview Component Cards -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <?php 
                $previewSpecs = array_slice($pcSpecs, 0, 4);
                foreach ($previewSpecs as $spec):
                    $specVal = trim($spec['spec_value']);
                    $isPlaceholder = ($specVal === '[EDIT HERE]' || empty($specVal));
                ?>
                    <div class="hardware-card" style="box-shadow: none;">
                        <div class="hardware-card-thumb" style="height: 105px;">
                            <span class="hardware-category-tag" style="font-size: 0.65rem; padding: 2px 8px;">
                                <?php echo escape($spec['category'] ?? 'Core Hardware'); ?>
                            </span>
                            <img src="<?php echo escape($spec['image'] ?? 'assets/images/components/cpu.jpg'); ?>" alt="<?php echo escape($spec['component']); ?>">
                        </div>
                        <div class="hardware-card-body" style="padding: 12px 14px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                <i class="<?php echo escape($spec['icon']); ?>" style="color: var(--accent-primary); font-size: 0.95rem;"></i>
                                <span style="font-size: 0.88rem; font-weight: 700; color: var(--text-primary);"><?php echo escape($spec['component']); ?></span>
                            </div>
                            <div style="font-size: 0.82rem; font-family: monospace;">
                                <?php if ($isPlaceholder): ?>
                                    <span class="hardware-spec-placeholder" style="font-size: 0.72rem; padding: 1px 6px;">
                                        [EDIT HERE]
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--accent-primary); font-weight: 600;"><?php echo escape($specVal); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="my-setup.php" class="btn btn-primary">
                <i class="fa-solid fa-desktop"></i> View All 11 PC Components &amp; Setup Gallery &rarr;
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
