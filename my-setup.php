<?php
/**
 * Personal Portfolio - My Custom PC Build / Setup Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 * Branding: Arnold.exe
 */

define('PAGE_TITLE', 'My Custom PC Setup | Arnold.exe');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();

// Fetch components and setup photo showcase from database/fallback
$specs = get_pc_setup($pdo);
$gallery = get_pc_gallery($pdo);

// Separate primary setup photo and secondary photos
$primaryPhoto = null;
$secondaryPhotos = [];
foreach ($gallery as $photo) {
    if ($photo['is_primary'] && $primaryPhoto === null) {
        $primaryPhoto = $photo;
    } else {
        $secondaryPhotos[] = $photo;
    }
}
if (!$primaryPhoto && !empty($gallery)) {
    $primaryPhoto = array_shift($secondaryPhotos);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-microchip"></i> Hardware Craft &amp; Battlestation</div>
            <h1 class="section-title">My Custom <span>PC Setup</span></h1>
            <p class="section-subtitle">
                I enjoy building custom PCs, exploring computer hardware architectures, optimizing airflow dynamics, and fine-tuning desktop environments for programming, deep learning, and gaming.
            </p>
        </div>
    </div>
</section>

<!-- ==============================================================
     1. ACTUAL PC SETUP WORKSPACE SHOWCASE GALLERY
     ============================================================== -->
<section class="section section-alt" style="padding-top: 20px; padding-bottom: 40px;">
    <div class="container">
        <div class="section-header" style="text-align: left; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="font-family: var(--font-heading); font-size: 1.55rem; color: var(--text-primary); margin-bottom: 4px;">
                        <i class="fa-solid fa-camera" style="color: var(--accent-primary); margin-right: 8px;"></i>
                        Computer Setup &amp; Battlestation Photos
                    </h2>
                    <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                        Visual showcase of my current desktop workspace, interior hardware configuration, and peripherals.
                    </p>
                </div>
                <div>
                    <a href="admin/pc-setup.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-pen-to-square"></i> Manage Photos &amp; Specs in Admin
                    </a>
                </div>
            </div>
        </div>

        <div class="pc-gallery-grid">
            <!-- Primary Setup Showcase -->
            <?php if ($primaryPhoto): ?>
                <div class="setup-photo-card is-primary">
                    <div class="setup-photo-img-wrap">
                        <span class="setup-photo-overlay-badge">
                            <i class="fa-solid fa-desktop"></i> Primary Battlestation
                        </span>
                        <?php if (is_video_file($primaryPhoto['image'])): ?>
                            <video src="<?php echo escape($primaryPhoto['image']); ?>" class="setup-photo-img" controls autoplay muted loop playsinline></video>
                        <?php else: ?>
                        <img src="<?php echo escape($primaryPhoto['image']); ?>" 
                             alt="<?php echo escape($primaryPhoto['title']); ?>" 
                             class="setup-photo-img"
                             loading="lazy">
                        <?php endif; ?>
                    </div>
                    <div class="setup-photo-card-body">
                        <h3 class="setup-photo-title"><?php echo escape($primaryPhoto['title']); ?></h3>
                        <p class="setup-photo-caption"><?php echo escape($primaryPhoto['caption']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Secondary Setup Showcase Views -->
            <div class="pc-gallery-subgrid">
                <?php foreach ($secondaryPhotos as $index => $photo): ?>
                    <div class="setup-photo-card">
                        <div class="setup-photo-img-wrap">
                            <span class="setup-photo-overlay-badge">
                                <i class="<?php echo $index === 0 ? 'fa-solid fa-microchip' : 'fa-solid fa-keyboard'; ?>"></i>
                                <?php echo $index === 0 ? 'Rig Interior' : 'Peripherals & Desk'; ?>
                            </span>
                            <?php if (is_video_file($photo['image'])): ?>
                                <video src="<?php echo escape($photo['image']); ?>" class="setup-photo-img" controls autoplay muted loop playsinline></video>
                            <?php else: ?>
                            <img src="<?php echo escape($photo['image']); ?>" 
                                 alt="<?php echo escape($photo['title']); ?>" 
                                 class="setup-photo-img"
                                 loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="setup-photo-card-body">
                            <h4 class="setup-photo-title" style="font-size: 1.05rem;"><?php echo escape($photo['title']); ?></h4>
                            <p class="setup-photo-caption" style="font-size: 0.86rem;"><?php echo escape($photo['caption']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================
     2. INDIVIDUAL HARDWARE COMPONENT CARDS & SPECIFICATIONS
     ============================================================== -->
<section class="section" style="padding-top: 30px; padding-bottom: 60px;">
    <div class="container">
        <div class="hardware-filter-bar">
            <div>
                <h2 style="font-family: var(--font-heading); font-size: 1.55rem; color: var(--text-primary); margin-bottom: 4px;">
                    <i class="fa-solid fa-layer-group" style="color: var(--accent-primary); margin-right: 8px;"></i>
                    Hardware Components &amp; Specifications
                </h2>
                <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                    Complete hardware breakdown with images, component categories, and exact technical specifications.
                </p>
            </div>
            <div class="hardware-filter-pills" id="hwFilterPills">
                <button type="button" class="hw-filter-btn active" data-filter="all">All (11)</button>
                <button type="button" class="hw-filter-btn" data-filter="core">Core Hardware</button>
                <button type="button" class="hw-filter-btn" data-filter="peripherals">Peripherals &amp; Display</button>
            </div>
        </div>

        <!-- 11 Hardware Component Cards Grid -->
        <div class="hardware-components-grid" id="hwComponentsGrid">
            <?php 
            foreach ($specs as $index => $spec): 
                $category = $spec['category'] ?? 'Core Hardware';
                $isPeripheral = in_array($spec['component'], ['Monitor', 'Keyboard', 'Mouse']);
                $filterGroup = $isPeripheral ? 'peripherals' : 'core';
                $specValue = trim($spec['spec_value']);
                $isPlaceholder = ($specValue === '[EDIT HERE]' || empty($specValue));
            ?>
                <div class="hardware-card" data-group="<?php echo $filterGroup; ?>">
                    <div class="hardware-card-thumb">
                        <span class="hardware-category-tag">
                            <i class="fa-solid fa-tag" style="margin-right: 4px; font-size: 0.65rem;"></i>
                            <?php echo escape($category); ?>
                        </span>
                        <span class="hardware-order-badge">#<?php echo $index + 1; ?></span>
                        <?php $compMedia = $spec['image'] ?? 'assets/images/components/cpu.jpg'; ?>
                        <?php if (is_video_file($compMedia)): ?>
                            <video src="<?php echo escape($compMedia); ?>" controls autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                        <?php else: ?>
                        <img src="<?php echo escape($compMedia); ?>" 
                             alt="<?php echo escape($spec['component']); ?> photo"
                             loading="lazy">
                        <?php endif; ?>
                    </div>
                    <div class="hardware-card-body">
                        <div>
                            <div class="hardware-name-row">
                                <div class="hardware-icon-box">
                                    <i class="<?php echo escape($spec['icon']); ?>"></i>
                                </div>
                                <h3 class="hardware-name"><?php echo escape($spec['component']); ?></h3>
                            </div>
                        </div>

                        <div class="hardware-spec-box">
                            <div class="hardware-spec-label">
                                <span>Specification</span>
                                <?php if ($isPlaceholder): ?>
                                    <span style="color: #f59e0b; font-size: 0.68rem; font-weight: 600;">Pending Input</span>
                                <?php else: ?>
                                    <span style="color: var(--success); font-size: 0.68rem; font-weight: 600;"><i class="fa-solid fa-check"></i> Configured</span>
                                <?php endif; ?>
                            </div>
                            <div class="hardware-spec-val">
                                <?php if ($isPlaceholder): ?>
                                    <span class="hardware-spec-placeholder">
                                        <i class="fa-solid fa-pen-to-square"></i> [EDIT HERE]
                                    </span>
                                <?php else: ?>
                                    <?php echo escape($specValue); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Footnote info & Admin Link -->
        <div class="card" style="margin-top: 36px; background: var(--bg-card); border-left: 4px solid var(--accent-primary);">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <i class="fa-solid fa-circle-info" style="color: var(--accent-primary); font-size: 1.4rem;"></i>
                    <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0; line-height: 1.6;">
                        Hardware components marked with <code style="color: #f59e0b; background: rgba(245, 158, 11, 0.1); padding: 2px 6px; border-radius: 4px;">[EDIT HERE]</code> and component image files can be personalized anytime via the 
                        <a href="admin/pc-setup.php" style="color: var(--accent-primary); font-weight: 600;">Admin Dashboard &rarr; PC Setup &amp; Components</a>.
                    </p>
                </div>
                <a href="admin/pc-setup.php" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-pen-to-square"></i> Open Hardware
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Filter Script for Hardware Cards -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#hwFilterPills .hw-filter-btn');
    const cards = document.querySelectorAll('#hwComponentsGrid .hardware-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            cards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-group') === filter) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
