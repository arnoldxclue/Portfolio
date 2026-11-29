================================================================================
PROJECT NAME: ARNOLD.EXE – PERSONAL PORTFOLIO WEBSITE (ARNOLD A. MALON JR.)
================================================================================

Student: Arnold A. Malon Jr.
Branding: Arnold.exe
Degree Program: Bachelor of Science in Computer Science (BSCS)
Year and Section: 4-B (4th Year Senior)
Academic Recognition: Dean's Lister (1st Year, 1st Sem & 2nd Year, 1st Sem)
Theme: Modern Developer Portfolio (Dark Navy/Charcoal, Cyan/Blue Accents, Responsive)

================================================================================
1. PROJECT OVERVIEW
================================================================================
A modern, responsive, clean, and authentic personal developer portfolio website
built with HTML5, CSS3, JavaScript (ES6+), PHP 8+, and MySQL Database.
Focuses on Arnold A. Malon Jr.'s authentic personality, technical competencies,
undergraduate thesis project (PrivARcy), custom PC build showcase with actual
battlestation setup photos and individual component images, hobbies, interests,
career goals, and personal motto without exaggerating academic achievements.

Includes a password-protected Admin Dashboard with full CRUD capability
(Create, Read, Update, and POST-protected Delete) for managing portfolio content,
uploading setup photos, managing component images, and editing hardware specs.

================================================================================
2. DATABASE INFORMATION
================================================================================
Database Name: personal_portfolio
Database Type: MySQL / MariaDB (InnoDB, utf8mb4)
SQL Export File: database/personal_portfolio.sql

Tables Included:
- users               : Admin credentials with password_hash() BCRYPT security
- portfolio           : Main content table for CRUD operations (About, Skills, Thesis, Setup, Goals, Motto)
- pc_setup            : 11 hardware components with images, categories, and editable specifications
- pc_gallery          : Setup showcase photos (Main Battlestation, Interior Rig, Peripherals)
- achievements        : Authentic Dean's List academic recognition records
- contact_messages    : Contact form inquiry log

================================================================================
3. ADMIN CREDENTIALS (LOCAL DEMONSTRATION)
================================================================================
Admin Username : admin
Admin Password : admin123
Admin Login URL: http://localhost/portfolio/admin/login.php

Security Details:
- auth.php enforces session authentication on every admin endpoint.
- Unauthorized users are automatically redirected to login.php.
- Password checked using PHP password_verify().
- Session ID regenerated upon successful authentication.
- All DELETE actions require POST requests with confirmation alerts.
- Prepared statements utilized on all MySQL queries to prevent SQL Injection.
- Secure file upload validator with file type and size validation.

================================================================================
4. LIST OF WEBSITE PAGES
================================================================================
Public Pages:
1. Home (index.php)
   - Introduction, profile summary, featured PrivARcy thesis project card,
     custom PC setup photo preview with component cards, motto banner, and quick contact.
2. About Me (about.php)
   - Friendly and natural biography, student details sheet, visual cards for
     Gaming, Fitness, Sports, Technology, and Lifestyle hobbies, and Career Goals.
3. Skills (skills.php)
   - Categorized skills:
     * Programming & Web Development (HTML, CSS, JavaScript, Java, C++, PHP)
     * Database Management (MySQL, phpMyAdmin)
     * Other Technical Interests (Frontend Development, Responsive Design,
       Basic Backend, PC Building & Hardware, Computer Troubleshooting)
     * Uses clean skill badges and icons (NO fake percentage bars!).
4. Projects (projects.php)
   - Prominently showcases the undergraduate thesis:
     "PrivARcy: A Video Privacy Protection System Using custom-trained
     YOLO26 and TrOCR with Rule-Based Sensitivity Classification"
     * My Role: Frontend Development
     * Technologies actually used: Python, YOLO26, TrOCR, HTML, CSS, JavaScript
5. My Setup (my-setup.php)
   - Dedicated Computer Setup & Custom PC Build showcase featuring:
     * Actual Computer Setup Photo Gallery:
       - Main Battlestation & Desk Workspace photo
       - Rig Chassis & Interior Hardware photo
       - Peripherals & Battlestation Audio photo
     * 11 Individual Hardware Component Cards:
       - Processor (CPU), Motherboard, Graphics Card (GPU), RAM, Storage,
         Power Supply (PSU), PC Case, CPU Cooler, Monitor, Keyboard, Mouse.
       - Each component displays its dedicated image, category badge, icon,
         component name, and clear specification value box.
       - Quick filter pills for "All (11)", "Core Hardware", and "Peripherals & Display".
6. Achievements (achievements.php)
   - Authentic, grounded Academic Recognition section featuring ONLY:
     * Dean's Lister – 1st Year, 1st Semester
     * Dean's Lister – 2nd Year, 1st Semester
7. Contact (contact.php)
   - Direct student information, personal motto, and a fully functional
     AJAX/POST contact form saving inquiries directly into MySQL.

Admin CMS Pages (under /admin/):
1. admin/login.php       - Secure administrator login portal
2. admin/auth.php        - Session authentication guard protecting all admin pages
3. admin/dashboard.php   - Metrics overview, recent portfolio items, and quick links
4. admin/portfolio.php   - Complete CRUD operations (Add, View, Edit, Delete via POST)
5. admin/pc-setup.php    - Interactive manager for Setup Photos and all 11 PC hardware specs/images
6. admin/messages.php    - Inbox viewer for contact form submissions with delete
7. admin/setup.php       - 1-Click Database Initializer & migration tool
8. admin/logout.php      - Secure session destruction and sign-out

================================================================================
5. INSTRUCTIONS FOR RUNNING THE PROJECT USING XAMPP
================================================================================
Step 1: Place Project in XAMPP
   Extract or copy the project folder to your XAMPP htdocs directory:
   C:\xampp\htdocs\portfolio

Step 2: Start Apache and MySQL
   1. Open the XAMPP Control Panel.
   2. Click "Start" on Apache.
   3. Click "Start" on MySQL.

Step 3: Accessing phpMyAdmin & Database Import
   You can initialize the database using either Method A or Method B:

   METHOD A: 1-Click Web Setup (Easiest)
   1. Open your browser and navigate to:
      http://localhost/portfolio/admin/setup.php
   2. Click the "Run 1-Click Database Setup" button.
   3. The script will automatically create the database, build all tables,
      and seed genuine data for Arnold A. Malon Jr.

   METHOD B: Manual Import via phpMyAdmin
   1. Open your browser and navigate to:
      http://localhost/phpmyadmin
   2. Click the "Import" tab at the top.
   3. Click "Choose File" and select:
      C:\xampp\htdocs\portfolio\database\personal_portfolio.sql
   4. Click "Import" or "Go" at the bottom of the page.

Step 4: View the Website
   Open your browser and navigate to:
   http://localhost/portfolio/index.php

Step 5: Access the Admin Dashboard
   Navigate to:
   http://localhost/portfolio/admin/login.php
   - Username: admin
   - Password: admin123
================================================================================
