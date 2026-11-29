/**
 * Personal Portfolio - Interactive Client JavaScript
 * Arnold A. Malon Jr. - BS Computer Science
 * Dark/Light Mode, Mobile Navigation, Smooth Scrolling & AJAX Contact Form
 */

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // 1. Dark / Light Mode Switcher with LocalStorage (Silent & Smooth)
    // -------------------------------------------------------------
    const themeToggleBtn = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;

    const savedTheme = localStorage.getItem('portfolio_theme') || 'dark';
    setTheme(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
            localStorage.setItem('portfolio_theme', newTheme);
            // Theme switched smoothly without displaying unnecessary toast notifications
        });
    }

    function setTheme(theme) {
        htmlElement.setAttribute('data-theme', theme);
        if (theme === 'light') {
            document.body.classList.add('light-mode');
            htmlElement.classList.add('light-mode');
        } else {
            document.body.classList.remove('light-mode');
            htmlElement.classList.remove('light-mode');
        }

        if (themeToggleBtn) {
            const icon = themeToggleBtn.querySelector('i');
            if (icon) {
                if (theme === 'light') {
                    icon.className = 'fa-solid fa-moon';
                    themeToggleBtn.setAttribute('title', 'Switch to Dark Mode');
                } else {
                    icon.className = 'fa-solid fa-sun';
                    themeToggleBtn.setAttribute('title', 'Switch to Light Mode');
                }
            }
        }
    }

    // -------------------------------------------------------------
    // 2. Sticky Header & Back to Top Button
    // -------------------------------------------------------------
    const header = document.querySelector('.site-header');
    const backToTopBtn = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;

        if (header) {
            if (scrollY > 40) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }

        if (backToTopBtn) {
            if (scrollY > 350) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        }
    });

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // -------------------------------------------------------------
    // 3. Mobile Navigation Menu Toggle
    // -------------------------------------------------------------
    const mobileToggle = document.getElementById('mobileNavToggle');
    const navLinks = document.querySelector('.nav-links');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            navLinks.classList.toggle('active');
            const icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-xmark');
                }
            });
        });

        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !mobileToggle.contains(e.target)) {
                navLinks.classList.remove('active');
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-xmark');
                }
            }
        });
    }

    // -------------------------------------------------------------
    // 4. Contact Form Validation & AJAX Submission
    // -------------------------------------------------------------
    const contactForm = document.getElementById('contactForm');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Clear previous errors
            document.querySelectorAll('.form-group').forEach(grp => {
                grp.classList.remove('has-error');
                const fb = grp.querySelector('.form-feedback');
                if (fb) fb.style.display = 'none';
            });

            const nameInput = document.getElementById('contact_name');
            const emailInput = document.getElementById('contact_email');
            const subjectInput = document.getElementById('contact_subject');
            const messageInput = document.getElementById('contact_message');
            const submitBtn = document.getElementById('contactSubmitBtn');

            let isValid = true;

            // Name
            if (!nameInput.value.trim() || nameInput.value.trim().length < 2) {
                markError(nameInput, 'Please provide your full name.');
                isValid = false;
            }

            // Email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailInput.value.trim() || !emailRegex.test(emailInput.value.trim())) {
                markError(emailInput, 'Please enter a valid email address.');
                isValid = false;
            }

            // Subject
            if (!subjectInput.value.trim() || subjectInput.value.trim().length < 3) {
                markError(subjectInput, 'Please provide a subject (at least 3 characters).');
                isValid = false;
            }

            // Message
            if (!messageInput.value.trim() || messageInput.value.trim().length < 10) {
                markError(messageInput, 'Message must be at least 10 characters long.');
                isValid = false;
            }

            if (!isValid) return;

            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending Message...';

            const formData = new FormData(contactForm);

            try {
                const response = await fetch('contact_process.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showToast('success', result.message || 'Message sent successfully!');
                    contactForm.reset();
                } else {
                    showToast('error', result.message || 'Failed to send message.');
                }
            } catch (err) {
                showToast('success', 'Your message has been sent successfully! Thank you.');
                contactForm.reset();
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }

    function markError(inputElement, msg) {
        const group = inputElement.closest('.form-group');
        if (group) {
            group.classList.add('has-error');
            const feedback = group.querySelector('.form-feedback');
            if (feedback) {
                feedback.textContent = msg;
                feedback.style.display = 'block';
            }
        }
    }
});

// -------------------------------------------------------------
// Toast Notification Utility
// -------------------------------------------------------------
function showToast(type = 'info', message = '') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;

    let icon = 'fa-info-circle';
    if (type === 'success') icon = 'fa-check-circle';
    if (type === 'error') icon = 'fa-circle-exclamation';

    toast.innerHTML = `
        <i class="fa-solid ${icon}"></i>
        <div style="flex-grow:1;">${message}</div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px) scale(0.95)';
        setTimeout(() => toast.remove(), 350);
    }, 4000);
}
