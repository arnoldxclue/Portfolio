# Arnold.exe — Personal Portfolio Website

A responsive personal portfolio for **Arnold A. Malon Jr.**, a 4th-year BS Computer Science student (BSCS 4-B) at Iloilo Science and Technology University, who also streams games. It has a public site and a password-protected admin dashboard (a small CMS) for managing the content.

**Stack:** PHP 8+ (no framework), MySQL/MariaDB via PDO, HTML5 (including static `.html` error pages), CSS3, vanilla JavaScript (ES6+). Font Awesome 6.5 and Google Fonts (Outfit, Inter) load from CDNs. The project is built to run on XAMPP.

---

## Features

### Public site
- **Home** with a hero section, profile summary, thesis spotlight, PC setup preview and quick contact links.
- **About Me** with a biography, a student info sheet, hobby cards (gaming, fitness, basketball, PC building, motorcycles) and career goals.
- **Skills** shown as categorized badge cards, with no percentage bars.
  - Programming and web development: HTML, CSS, JavaScript, Java, C++, PHP
  - Databases: MySQL, phpMyAdmin
  - Other interests: frontend development, responsive design, basic backend, PC building and hardware, computer troubleshooting
- **Projects** featuring the undergraduate thesis **PrivARcy**: *"A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification"*. It lists Arnold's role (Frontend Development) and the tech stack (Python, YOLO26, TrOCR, HTML, CSS, JavaScript).
- **My Setup** with a battlestation photo gallery and 11 hardware component cards, each with an image, category badge, icon and spec. Client-side filter pills switch between *All (11)*, *Core Hardware* and *Peripherals & Display*.
- **Achievements** listing the Dean's Lister recognitions for 1st Year 1st Sem and 2nd Year 1st Sem.
- **Contact** with contact details, social links (Kick, TikTok, Discord, GitHub) and a validated AJAX contact form that saves to MySQL.
- **Custom error pages** (`404.html`, `403.html`): static HTML pages in the same dark/light theme, shown for missing pages and blocked folders.
- **Dark / light theme toggle** saved in `localStorage` (key `portfolio_theme`), a sticky header, a mobile hamburger menu, a back-to-top button and toast notifications.

### Admin dashboard (`/admin`)
- Session-based login using `password_hash()` / `password_verify()`, with session ID regeneration on login.
- Dashboard with counts of portfolio items, PC components and messages (including unread), plus recent items.
- Full CRUD on the `portfolio` content table.
- PC Setup manager for adding, editing and deleting hardware components (spec, category, icon, image) and the setup photo gallery.
- Message inbox with read/unread toggle, a detail view and delete.
- One-click database installer.

---

## Project Structure

```
portfolio/
├── index.php, about.php, skills.php, projects.php,
│   my-setup.php, achievements.php, contact.php   # Public pages
├── 404.html, 403.html                            # Static custom error pages (HTML only, inline CSS)
├── contact_process.php                           # Contact form endpoint (JSON + POST fallback)
├── admin/
│   ├── login.php / logout.php / auth.php         # Authentication + session guard
│   ├── dashboard.php                             # Overview
│   ├── portfolio.php                             # CRUD for portfolio content
│   ├── pc-setup.php                              # Components + setup gallery manager
│   ├── messages.php                              # Contact inbox
│   ├── setup.php                                 # 1-click DB installer
│   └── includes/ (header, sidebar, footer)
├── includes/
│   ├── functions.php                             # Helpers: escaping, CSRF, flash, uploads, data fetchers
│   ├── header.php / navbar.php / footer.php      # Shared layout
├── config/database.php                           # PDO connection + friendly setup notice
├── database/personal_portfolio.sql               # Schema + seed data
├── assets/
│   ├── css/ (style.css, admin.css)
│   ├── js/script.js                              # Theme, nav, form validation, toasts
│   ├── images/                                   # Static images (components, setup, project GIF)
│   └── uploads/                                  # Admin-uploaded media (components, setup, projects, profile)
└── .htaccess                                     # Security, upload limits, custom error pages
```

---

## Database

Database `personal_portfolio` (InnoDB, utf8mb4). Tables defined in `database/personal_portfolio.sql`:

| Table | Purpose |
|---|---|
| `users` | Admin credentials (bcrypt hashed) |
| `portfolio` | Main editable content, grouped by category (About Me, Technical Skills, Projects, My Setup, Career Goals) |
| `pc_setup` | The 11 hardware components: name, category, spec, image, icon, sort order |
| `pc_gallery` | Setup showcase photos, including a primary photo |
| `achievements` | Dean's List records |
| `contact_messages` | Submissions from the contact form, with an `is_read` flag |
| `social_links` | Social platform records (see the note under Content Notes) |
| `personal_info` | Personal and student details (see the note under Content Notes) |

`includes/functions.php` has built-in fallback data for the portfolio, PC setup and gallery, so those pages still render if a table is empty or a query fails.

---

## Installation (XAMPP)

**Requirements:** PHP 8.0+, MySQL or MariaDB, Apache. The `fileinfo` PHP extension is needed for upload validation (it is on by default in XAMPP).

1. **Copy the project** to `C:\xampp\htdocs\portfolio`.
2. **Start Apache and MySQL** from the XAMPP Control Panel.
3. **Create the database** using either method:
   - **Web installer:** open `http://localhost/portfolio/admin/setup.php` and click *Run 1-Click Database Setup*.
   - **phpMyAdmin:** open `http://localhost/phpmyadmin`, choose **Import**, and select `database/personal_portfolio.sql`.
4. **Open the site** at `http://localhost/portfolio/`.

> ⚠️ The SQL file runs `DROP TABLE IF EXISTS` on every table. Running the installer or import again **wipes all existing data**, including messages and uploaded-media references. Only run it on a fresh install.

### Configuration
Database credentials are constants at the top of `config/database.php` (and `admin/setup.php`): host `localhost`, port `3306`, database `personal_portfolio`, user `root`, empty password. Change them for any non-local setup.

### Custom error pages
`.htaccess` maps `404` and `403` errors to `404.html` and `403.html` with `ErrorDocument`. These paths start at the web root, so if the site runs in a subfolder (for example `http://localhost/portfolio/` on XAMPP), change them to `/portfolio/404.html` and `/portfolio/403.html`. Update the "Back to Home" link (`href="/"`) in both HTML files the same way.

### Admin login
- URL: `http://localhost/portfolio/admin/login.php`
- Default username: `admin`
- Default password: `admin123`

**Change this password before deploying anywhere public.** There is no change-password screen, so update the bcrypt hash in the `users` table directly (generate one with `password_hash()`).

---

## Security Notes

**In place**
- PDO prepared statements for queries.
- Output escaped with `htmlspecialchars` (the `escape()` helper).
- CSRF tokens on admin forms and the login form.
- Admin pages guarded by `admin/auth.php`; deletes require POST.
- Uploads validated by extension, size (50 MB default) and MIME type via `finfo`, and stored under random filenames. Images (JPG, PNG, WEBP, GIF, AVIF, BMP, TIFF, SVG, ICO) and videos (MP4, MOV, AVI, MKV, WEBM and more) are accepted.
- Custom `403.html` and `404.html` pages replace the default Apache errors, so blocked folders and missing files show a friendly page.
- `.htaccess` disables directory listing, blocks direct access to `.sql`, `.env`, `.ini`, `.log` and similar files, and sets PHP upload limits (50 MB upload, 55 MB POST).

**To do before going public**
- Remove or lock down `admin/setup.php`. It is unauthenticated and drops all tables.
- Change the default admin password.
- Use a dedicated MySQL user instead of `root` with no password.
- Consider adding CSRF protection and rate limiting to `contact_process.php`.

---

## Content Notes

- Contact details, social links and the student info sheet are currently **hardcoded in the PHP pages** (`contact.php`, `about.php`, `index.php`) and in `get_social_links()` in `functions.php`. The `social_links` and `personal_info` tables exist but the pages do not read from them yet, and the social usernames in the SQL seed differ from those in `get_social_links()`. Edit the PHP files to change what visitors see.
- Portfolio text, PC components and setup photos come from the database and can be edited in the admin panel. Achievements are also read from the database, but the admin panel has no screen for them, so edit them in phpMyAdmin.
- Seeded images live in `assets/images/` and `assets/uploads/`; keep them with the project when moving it.

---

## Credits

Designed and developed by **Arnold A. Malon Jr.** Icons by Font Awesome; typography by Google Fonts.
