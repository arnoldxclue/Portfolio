<?php
/**
 * Personal Portfolio - Contact Page
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Student
 */

define('PAGE_TITLE', 'Contact Me | Arnold A. Malon Jr.');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$flash = get_flash();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div style="padding-top: 80px;"></div>

<!-- Page Header Banner -->
<section class="section" style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <div class="section-badge"><i class="fa-solid fa-envelope"></i> Communication</div>
            <h1 class="section-title">Get In <span>Touch</span></h1>
            <p class="section-subtitle">Have a question, feedback on PrivARcy, or want to discuss PC hardware and software development? Drop me a message below.</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section section-alt" style="padding-top: 20px;">
    <div class="container">
        <div class="contact-grid">
            <!-- Left Info Card -->
            <div class="contact-info-card">
                <h3 style="font-family: var(--font-heading); font-size: 1.4rem; color: var(--text-primary); margin-bottom: 14px;">
                    Let's Connect!
                </h3>
                <p style="color: var(--text-secondary); font-size: 0.98rem; line-height: 1.7; margin-bottom: 26px;">
                    I am currently completing my fourth year in BS Computer Science (Section 4-B). Feel free to reach out for student collaborations, software development discussions, or hardware advice.
                </p>

                <div style="display: flex; flex-direction: column; gap: 18px;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(59,130,246,0.15); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase;">Full Name</div>
                            <div style="font-size: 0.98rem; color: var(--text-primary); font-weight: 600;">Arnold A. Malon Jr.</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(59,130,246,0.15); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase;">Address / Location</div>
                            <div style="font-size: 0.98rem; color: var(--text-primary); font-weight: 500;">Brgy. Taytay Zone II, Jaro, Iloilo City</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(16,185,129,0.15); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase;">Phone Number</div>
                            <a href="tel:09934487947" style="font-size: 0.98rem; color: var(--text-primary); font-weight: 600; text-decoration: none;">09934487947</a>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(59,130,246,0.15); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase;">Email Address</div>
                            <a href="mailto:arnold.malonjr@gmail.com" style="font-size: 0.98rem; color: var(--accent-primary); font-weight: 600; text-decoration: none;">arnold.malonjr@gmail.com</a>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(139,92,246,0.15); color: var(--accent-purple); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase;">Role &amp; Status</div>
                            <div style="font-size: 0.98rem; color: var(--accent-primary); font-weight: 600;">Streamer &bull; BSCS 4-B Senior</div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--border-color);">
                    <div style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 12px; letter-spacing: 0.5px;">Streamer &amp; Social Channels:</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="https://kick.com/ramplays" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(83, 252, 24, 0.12); border: 1px solid rgba(83, 252, 24, 0.35); color: #53fc18; text-decoration: none;">
                            <i class="fa-solid fa-gamepad"></i> Kick
                        </a>
                        <a href="https://tiktok.com/@ramlovesall" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(255, 0, 80, 0.12); border: 1px solid rgba(255, 0, 80, 0.35); color: #ff0050; text-decoration: none;">
                            <i class="fa-brands fa-tiktok"></i> TikTok
                        </a>
                        <a href="https://discord.com/users/ramlovesall" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(88, 101, 242, 0.12); border: 1px solid rgba(88, 101, 242, 0.35); color: #5865f2; text-decoration: none;">
                            <i class="fa-brands fa-discord"></i> Discord
                        </a>
                        <a href="https://github.com/arnoldxclue" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; background: rgba(255, 255, 255, 0.08); border: 1px solid var(--border-color); color: var(--text-primary); text-decoration: none;">
                            <i class="fa-brands fa-github"></i> GitHub
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Form Card -->
            <div class="contact-form-card">
                <?php if ($flash): ?>
                    <div style="padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.95rem; background: <?php echo $flash['type'] === 'success' ? 'rgba(16,185,129,0.15)' : 'rgba(239,68,68,0.15)'; ?>; border: 1px solid <?php echo $flash['type'] === 'success' ? '#10b981' : '#ef4444'; ?>; color: <?php echo $flash['type'] === 'success' ? '#34d399' : '#f87171'; ?>;">
                        <i class="fa-solid <?php echo $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form id="contactForm" method="POST" action="contact_process.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                    <div class="form-group">
                        <label for="contact_name" class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="contact_name" name="name" class="form-control" placeholder="Your name" required>
                        <div class="form-feedback" style="display:none; color: var(--danger); font-size: 0.82rem; margin-top: 4px;">Please provide your full name.</div>
                    </div>

                    <div class="form-group">
                        <label for="contact_email" class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                        <input type="email" id="contact_email" name="email" class="form-control" placeholder="your.email@example.com" required>
                        <div class="form-feedback" style="display:none; color: var(--danger); font-size: 0.82rem; margin-top: 4px;">Please enter a valid email address.</div>
                    </div>

                    <div class="form-group">
                        <label for="contact_subject" class="form-label">Subject <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="contact_subject" name="subject" class="form-control" placeholder="What is this regarding?" required>
                        <div class="form-feedback" style="display:none; color: var(--danger); font-size: 0.82rem; margin-top: 4px;">Please enter a subject.</div>
                    </div>

                    <div class="form-group">
                        <label for="contact_message" class="form-label">Message <span style="color:var(--danger)">*</span></label>
                        <textarea id="contact_message" name="message" class="form-control" placeholder="Write your message here..." required></textarea>
                        <div class="form-feedback" style="display:none; color: var(--danger); font-size: 0.82rem; margin-top: 4px;">Please write a message with at least 10 characters.</div>
                    </div>

                    <button type="submit" id="contactSubmitBtn" class="btn btn-primary" style="width: 100%;">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
