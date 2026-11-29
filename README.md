# Arnold.exe – Personal Portfolio Website (Arnold A. Malon Jr.)

A modern, responsive, clean, and authentic personal developer portfolio website representing **Arnold A. Malon Jr.**, a 4th-year **Bachelor of Science in Computer Science (BSCS 4-B)** student and Dean's Lister.

Branding: **Arnold.exe**  
Built using **HTML5, CSS3, JavaScript (ES6+), PHP 8+, and MySQL (PDO)**.

---

##  Key Highlights & Philosophy

- **Authentic Representation:** Focuses on personality, technical ability, hobbies (Gaming, Fitness, Basketball, Custom PC Building, Motorcycle Riding), and future career goals. No fake awards, fake testimonials, or fictional academic competitions.
- **Undergraduate Thesis Spotlight:** Prominently features **PrivARcy: A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification**, highlighting Arnold's actual role in **Frontend Development**.
- **Computer Setup & Custom PC Build Showcase:**
  - **Actual Battlestation Showcase Gallery:** Displays visual photos of the primary dual-monitor workspace, interior rig chassis, and desktop peripherals.
  - **11 Hardware Component Cards:** Clear breakdown for CPU, Motherboard, GPU, RAM, Storage, PSU, PC Case, CPU Cooler, Monitor, Keyboard, and Mouse with custom images, category badges, and clearly displayed specifications.
  - **Editable Placeholders:** Components use clean `[EDIT HERE]` tags so Arnold can replace them with actual hardware specs and photos at any time.
  - **Interactive Hardware Filtering:** Instant client-side filtering between *All (11)*, *Core Hardware*, and *Peripherals & Display*.
- **Clean Technical Skills:** Categorized programming, database, and hardware interests using skill cards and badges &mdash; **no fake percentage bars!**
- **Dean's List Recognitions:** Grounded academic record featuring only the two genuine semesters:
  - Dean's Lister – 1st Year, 1st Semester
  - Dean's Lister – 2nd Year, 1st Semester
- **Personal Motto:** *"You can't win at everything but you can try."*
- **Dark Developer Theme:** Modern developer palette (`#090c13`, `#0e131f`, `#131a29`) with cyan/blue (`#38bdf8`, `#3b82f6`) accents, with working light mode toggle and `localStorage` persistence.
- **Admin Dashboard & Hardware CMS:** Password-protected panel with session security (`admin/auth.php`), `password_hash()`, `password_verify()`, complete CRUD on `portfolio`, and a dedicated manager for setup photos and component specs/images.

---

## 📁 Required Website Pages

| Page | URL | Description |
|---|---|---|
| **Home** | `index.php` | Introduction, profile summary, PrivARcy preview, PC setup preview with photos & component cards, motto |
| **About Me** | `about.php` | Authentic biography, student info sheet, visual hobbies cards, Career Goals |
| **Skills** | `skills.php` | Categorized programming, database, and hardware skills (no fake percentages) |
| **Projects** | `projects.php` | Featured PrivARcy thesis project card with role & tech stack |
| **My Setup** | `my-setup.php` | Battlestation setup photo showcase and 11 hardware component cards with images and specs |
| **Achievements** | `achievements.php` | Dean's List academic recognition cards |
| **Contact** | `contact.php` | Student contact info and functional contact form connected to MySQL |

---

## 🔒 Admin Dashboard Pages

| Page | URL | Description |
|---|---|---|
| **Login** | `admin/login.php` | Secure admin login portal |
| **Auth Guard** | `admin/auth.php` | Session protection included across every admin page |
| **Dashboard** | `admin/dashboard.php` | Overview metrics, recent items, and quick action shortcuts |
| **Manage Content** | `admin/portfolio.php` | Full CRUD operations for the `portfolio` content table |
| **PC Setup & Hardware** | `admin/pc-setup.php` | Manager for setup showcase photos, component specs, and component images |
| **Messages Inbox** | `admin/messages.php` | View and manage contact form inquiries |
| **1-Click Setup** | `admin/setup.php` | 1-Click database initializer and table migrator |
| **Logout** | `admin/logout.php` | Session destruction and sign-out |

---

## 🔑 Default Admin Credentials

- **URL:** `http://localhost/portfolio/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

---

## Installation & Setup (XAMPP)

1. **Place Project in XAMPP:**
   Ensure this folder is placed at `C:\xampp\htdocs\portfolio`.
2. **Start Apache & MySQL:**
   Open the XAMPP Control Panel and start both Apache and MySQL.
3. **Initialize Database:**
   - **Method A (1-Click Web Installer):** Navigate to `http://localhost/portfolio/admin/setup.php` and click **Run 1-Click Database Setup**.
   - **Method B (phpMyAdmin):** Open `http://localhost/phpmyadmin`, click **Import**, select `database/personal_portfolio.sql`, and click **Go**.
4. **View Website:**
   Open `http://localhost/portfolio/index.php` in your browser.