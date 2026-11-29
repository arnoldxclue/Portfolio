<?php
/**
 * Personal Portfolio - Technical Skills Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 */

define('PAGE_TITLE', 'Technical Skills | Arnold A. Malon Jr.');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();
$skillsItem = get_portfolio_by_category($pdo, 'Technical Skills');

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-sliders"></i> Competencies</div>
            <h1 class="section-title">Technical <span>Skills</span></h1>
            <p class="section-subtitle">Core programming languages, web tools, database management, and hands-on computer hardware proficiencies.</p>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="section section-alt" style="padding-top: 20px;">
    <div class="container">
        <div class="skills-category-grid">
            <!-- 1. Programming and Web Development -->
            <div class="skills-category-card">
                <div class="skills-category-header">
                    <div class="skills-category-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <div>
                        <h3 class="skills-category-title">Programming &amp; Web Development</h3>
                        <small style="color: var(--text-muted);">Languages, Scripting &amp; Markup</small>
                    </div>
                </div>

                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 20px;">
                    Foundational languages learned and practiced through academic laboratory projects, assignments, and practical software design.
                </p>

                <div class="skills-badge-list">
                    <div class="skill-badge">
                        <i class="fa-brands fa-html5" style="color: #e34f26;"></i>
                        <span>HTML5</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-brands fa-css3-alt" style="color: #264de4;"></i>
                        <span>CSS</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-brands fa-js" style="color: #f7df1e;"></i>
                        <span>JavaScript</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-brands fa-java" style="color: #f89820;"></i>
                        <span>Java</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-file-code" style="color: #00599c;"></i>
                        <span>C++</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-brands fa-php" style="color: #777bb4;"></i>
                        <span>PHP</span>
                    </div>
                </div>
            </div>

            <!-- 2. Database Management -->
            <div class="skills-category-card">
                <div class="skills-category-header">
                    <div class="skills-category-icon" style="color: #38bdf8; background: rgba(56,189,248,0.15);">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <div>
                        <h3 class="skills-category-title">Database Management</h3>
                        <small style="color: var(--text-muted);">Relational Design &amp; Querying</small>
                    </div>
                </div>

                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 20px;">
                    Designing relational schemas, performing CRUD operations, relational keys, and managing local databases in development environments.
                </p>

                <div class="skills-badge-list">
                    <div class="skill-badge">
                        <i class="fa-solid fa-database" style="color: #00758f;"></i>
                        <span>MySQL</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-server" style="color: #6c78af;"></i>
                        <span>phpMyAdmin</span>
                    </div>
                </div>
            </div>

            <!-- 3. Other Technical Interests -->
            <div class="skills-category-card" style="grid-column: 1 / -1;">
                <div class="skills-category-header">
                    <div class="skills-category-icon" style="color: #a78bfa; background: rgba(139,92,246,0.15);">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <div>
                        <h3 class="skills-category-title">Other Technical Interests &amp; Hardware</h3>
                        <small style="color: var(--text-muted);">Web Interfaces, Hardware &amp; Troubleshooting</small>
                    </div>
                </div>

                <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
                    Specialized practical interests including user-friendly interface development, hardware assembly, component selection, and desktop diagnostics.
                </p>

                <div class="skills-badge-list">
                    <div class="skill-badge">
                        <i class="fa-solid fa-palette"></i>
                        <span>Frontend Development</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-mobile-screen"></i>
                        <span>Responsive Web Design</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-gears"></i>
                        <span>Basic Backend Development</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-microchip"></i>
                        <span>PC Building &amp; Hardware Components</span>
                    </div>
                    <div class="skill-badge">
                        <i class="fa-solid fa-wrench"></i>
                        <span>Basic Computer Troubleshooting</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technical Approach Note -->
        <div class="card" style="margin-top: 40px; border-left: 4px solid var(--accent-primary);">
            <div style="display: flex; align-items: flex-start; gap: 16px;">
                <div style="color: var(--accent-primary); font-size: 1.5rem; margin-top: 2px;">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 700; margin-bottom: 6px;">
                        Practical Learning &amp; Authenticity
                    </h4>
                    <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7;">
                        As a 4th-year Computer Science student, I believe in honest capability over arbitrary percentage bars. My technical skillset is grounded in academic coursework, hands-on development on my thesis project (PrivARcy), and practical hardware tinkering.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
