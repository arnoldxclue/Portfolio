<?php
/**
 * Personal Portfolio - Achievements Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 * Note: Only genuine Dean's List recognitions are included.
 */

define('PAGE_TITLE', 'Academic Recognition | Arnold A. Malon Jr.');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();
$achievements = get_dean_list_achievements($pdo);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-award"></i> Academic Standing</div>
            <h1 class="section-title">Academic <span>Recognition</span></h1>
            <p class="section-subtitle">A realistic, authentic summary of official academic honors received during my Computer Science studies.</p>
        </div>
    </div>
</section>

<!-- Dean's List Recognitions Section -->
<section class="section section-alt" style="padding-top: 30px;">
    <div class="container">
        <div class="recognition-grid">
            <?php foreach ($achievements as $ach): ?>
                <div class="recognition-card">
                    <div class="recognition-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <span class="recognition-term">
                            <i class="fa-regular fa-calendar-check" style="margin-right: 4px;"></i>
                            <?php echo escape($ach['term']); ?>
                        </span>
                        <h3 class="recognition-title"><?php echo escape($ach['title']); ?></h3>
                        <p class="recognition-desc"><?php echo escape($ach['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Academic Philosophy Note -->
        <div class="card" style="max-width: 800px; margin: 40px auto 0; border-left: 4px solid var(--accent-primary);">
            <div style="display: flex; align-items: flex-start; gap: 16px;">
                <div style="color: var(--accent-primary); font-size: 1.4rem; margin-top: 2px;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 700; margin-bottom: 6px;">
                        Grounded &amp; Practical Academic Approach
                    </h4>
                    <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7;">
                        While I am proud of earning Dean's List recognition in my earlier semesters, my primary focus in my senior year is on practical problem-solving, building hands-on technical competencies, completing our thesis project (PrivARcy), and preparing for real-world software engineering opportunities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
