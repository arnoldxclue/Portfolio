<?php
/**
 * Personal Portfolio - About Me Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 */

define('PAGE_TITLE', 'About Me | Arnold A. Malon Jr.');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();
$aboutItem = get_portfolio_by_category($pdo, 'About Me');
$careerItem = get_portfolio_by_category($pdo, 'Career Goals');

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-user"></i> Personal Background</div>
            <h1 class="section-title">About <span>Me</span></h1>
            <p class="section-subtitle">A natural and authentic look at my personality, life outside the screen, and professional vision.</p>
        </div>
    </div>
</section>

<!-- Personal Introduction Section -->
<section class="section section-alt" style="padding-top: 30px;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 36px; align-items: start;">
            <!-- Narrative Biography Card -->
            <div class="card">
                <h3 style="font-family: var(--font-heading); font-size: 1.45rem; color: var(--text-primary); margin-bottom: 18px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-code" style="color: var(--accent-primary);"></i>
                    <span>Hello &amp; Welcome!</span>
                </h3>

                <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.85; margin-bottom: 18px;">
                    Hello! I'm <strong>Arnold A. Malon Jr.</strong>, a 22 year old BS Computer Science student currently in my fourth year. I am someone who enjoys exploring technology, learning new programming concepts, and developing practical solutions through coding.
                </p>

                <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.85; margin-bottom: 18px;">
                    Outside academics, I enjoy playing basketball, working out at the gym, building custom PCs, and riding motorcycles. I am also a gamer who enjoys NBA 2K27, GTA V, RedM, VALORANT, and Mobile Legends.
                </p>

                <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.85;">
                    As a computer science student, I continuously develop my technical knowledge and skills while exploring opportunities that can help me grow personally and professionally.
                </p>
            </div>

            <!-- Profile Summary Card -->
            <div class="card">
                <h3 class="profile-details-title">
                    <i class="fa-solid fa-address-card" style="color: var(--accent-primary);"></i>
                    <span>Profile Details</span>
                </h3>

                <div style="display: flex; flex-direction: column; gap: 14px; font-size: 0.95rem;">
                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Full Name</strong>
                        <span class="profile-detail-value">Arnold A. Malon Jr.</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Age</strong>
                        <span class="profile-detail-value">22 Years Old</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Course</strong>
                        <span class="profile-detail-value">Bachelor of Science in Computer Science (BSCS)</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Year &amp; Section</strong>
                        <span class="profile-detail-value">4-B (4th Year)</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Role &amp; Identity</strong>
                        <span class="profile-detail-value" style="color: var(--accent-primary);"><i class="fa-solid fa-video" style="margin-right: 4px;"></i> Streamer &bull; BSCS Student</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Location &amp; Address</strong>
                        <span class="profile-detail-value" style="color: var(--text-secondary); font-weight: 500;"><i class="fa-solid fa-location-dot" style="color: var(--accent-primary); margin-right: 4px;"></i> Brgy. Taytay Zone II, Jaro, Iloilo City</span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Contact Phone</strong>
                        <span class="profile-detail-value"><a href="tel:09934487947"><i class="fa-solid fa-phone" style="color: var(--accent-primary); margin-right: 4px;"></i> 09934487947</a></span>
                    </div>

                    <div class="profile-detail-item">
                        <strong class="profile-detail-label">Email Address</strong>
                        <span class="profile-detail-value"><a href="mailto:arnold.malonjr@gmail.com" style="color: var(--accent-primary);"><i class="fa-solid fa-envelope" style="margin-right: 4px;"></i> arnold.malonjr@gmail.com</a></span>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <a href="contact.php" class="btn btn-primary btn-sm" style="width: 100%;">
                        <i class="fa-solid fa-envelope"></i> Send Me a Message
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hobbies & Interests Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fa-solid fa-heart"></i> Passions &amp; Lifestyle</div>
            <h2 class="section-title">Hobbies &amp; <span>Interests</span></h2>
            <p class="section-subtitle">Activities that keep me active, energized, creative, and motivated outside the classroom.</p>
        </div>

        <div class="hobbies-grid">
            <!-- Streaming Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap" style="color: #53fc18; background: rgba(83,252,24,0.15);">
                    <i class="fa-solid fa-video"></i>
                </div>
                <h3 class="hobby-title">Streaming</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Live gaming streams, gaming content creation, and active community interaction across Kick, TikTok, and Discord.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">Kick Live</span>
                    <span class="hobby-tag">TikTok Gaming</span>
                    <span class="hobby-tag">Discord Community</span>
                </div>
            </div>

            <!-- Gaming Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap" style="color: #a78bfa; background: rgba(139,92,246,0.15);">
                    <i class="fa-solid fa-gamepad"></i>
                </div>
                <h3 class="hobby-title">Gaming</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Enjoy competitive teamwork, strategy, and immersive gaming experiences across sports, shooter, and open-world genres.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">NBA 2K27</span>
                    <span class="hobby-tag">GTA V</span>
                    <span class="hobby-tag">RedM</span>
                    <span class="hobby-tag">VALORANT</span>
                    <span class="hobby-tag">Mobile Legends</span>
                </div>
            </div>

            <!-- Fitness Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap" style="color: #34d399; background: rgba(16,185,129,0.15);">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
                <h3 class="hobby-title">Fitness</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Disciplined gym sessions focused on physical strength training, conditioning, and maintaining an active, healthy lifestyle.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">Gym Workouts</span>
                    <span class="hobby-tag">Strength Training</span>
                    <span class="hobby-tag">Active Lifestyle</span>
                </div>
            </div>

            <!-- Sports Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap" style="color: #fbbf24; background: rgba(245,158,11,0.15);">
                    <i class="fa-solid fa-basketball"></i>
                </div>
                <h3 class="hobby-title">Sports</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Playing basketball with friends on weekends, honing ball-handling skills, shooting consistency, and team play.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">Basketball</span>
                    <span class="hobby-tag">Playing with Friends</span>
                    <span class="hobby-tag">Skill Improvement</span>
                </div>
            </div>

            <!-- Technology Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h3 class="hobby-title">Technology</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Passionate about assembling custom PC rigs, exploring latest hardware architectures, benchmarking, and learning new tools.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">Custom PC Building</span>
                    <span class="hobby-tag">Hardware Components</span>
                    <span class="hobby-tag">Emerging Tech</span>
                </div>
            </div>

            <!-- Lifestyle Card -->
            <div class="hobby-card">
                <div class="hobby-icon-wrap" style="color: #f87171; background: rgba(239,68,68,0.15);">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <h3 class="hobby-title">Lifestyle</h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px;">
                    Motorcycle riding, road trips to scenic spots, exploring new destinations, and unwinding through outdoor adventures.
                </p>
                <div class="hobby-items-list">
                    <span class="hobby-tag">Motorcycle Riding</span>
                    <span class="hobby-tag">Exploring Places</span>
                    <span class="hobby-tag">Outdoor Activities</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Career Goals Section -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fa-solid fa-bullseye"></i> Future Aspirations</div>
            <h2 class="section-title">My <span>Career Goals</span></h2>
            <p class="section-subtitle">Real-world growth, lifelong learning, and professional ambition.</p>
        </div>

        <div class="card" style="max-width: 860px; margin: 0 auto; padding: 40px; border-left: 4px solid var(--accent-secondary);">
            <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.85; margin-bottom: 20px;">
                "My goal is to become a successful professional at a young age through continuous learning, hard work, and dedication. I want to develop my skills in the technology industry, gain real-world experience, and create projects that can make a meaningful impact."
            </p>
            <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.85; margin-bottom: 24px;">
                "I believe success comes from taking opportunities, learning from mistakes, and consistently improving myself. I am motivated to build a career that allows me to grow both professionally and personally."
            </p>
            <div style="display: flex; gap: 14px; flex-wrap: wrap; padding-top: 20px; border-top: 1px solid var(--border-color); align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #10b981; box-shadow: 0 0 10px #10b981;"></span>
                    <span style="font-size: 0.88rem; color: var(--text-muted); font-weight: 500;">Focused on Frontend Engineering, Custom PC Building &amp; Gaming Streams</span>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="projects.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-code"></i> PrivARcy Thesis</a>
                    <a href="contact.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-envelope"></i> Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
