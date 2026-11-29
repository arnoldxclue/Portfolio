-- ==============================================================
-- Database: personal_portfolio
-- Personal Portfolio Website of Arnold A. Malon Jr.
-- 4th-Year BS Computer Science Student (BSCS 4-B)
-- Branding: Arnold.exe
-- ==============================================================

CREATE DATABASE IF NOT EXISTS `personal_portfolio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `personal_portfolio`;

-- --------------------------------------------------------
-- Table structure for table `users` (Admin Authentication)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Admin User: username = admin, password = admin123
INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$Yia0Oc2IvkU9Sb0a7WGT9OfDJ7QO/CZzlXz.w0Hgep9IaCnUD9aaq');

-- --------------------------------------------------------
-- Table structure for table `portfolio` (Main Content Table)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `portfolio`;
CREATE TABLE `portfolio` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Genuine Portfolio Content Records for Arnold A. Malon Jr.
INSERT INTO `portfolio` (`id`, `title`, `category`, `description`, `image`, `created_at`) VALUES
(1, 
 'Arnold A. Malon Jr. - BSCS Student & Streamer', 
 'About Me', 
 'Hello! I\'m Arnold A. Malon Jr., a 21-year-old BS Computer Science student currently in my fourth year (BSCS 4-B) and content creator / Streamer. I am someone who enjoys exploring technology, learning new programming concepts, developing practical solutions through coding, and streaming gaming sessions.\r\n\r\nOutside academics, I enjoy streaming games, playing basketball, working out at the gym, building custom PCs, and riding motorcycles. I am a gamer who enjoys NBA 2K27, GTA V, VALORANT, and Mobile Legends.\r\n\r\nAs a computer science student and streamer, I continuously develop my technical knowledge and skills while exploring opportunities that can help me grow personally and professionally.', 
 'assets/uploads/profile/arnold-profile.jpg',
 NOW()
),
(2, 
 'Technical Skills & Competencies', 
 'Technical Skills', 
 'Programming and Web Development: HTML, CSS, JavaScript, Java, C++, PHP.\r\nDatabase Management: MySQL, phpMyAdmin.\r\nOther Technical Interests: Frontend Development, Responsive Web Design, Basic Backend Development, Custom PC Building & Hardware Components, and Basic Computer Troubleshooting.', 
 'assets/images/tech-workspace.jpg',
 NOW()
),
(3, 
 'PrivARcy: Video Privacy Protection System', 
 'Projects', 
 '\"PrivARcy: A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification\"\r\n\r\nStatus: In Progress\r\nMy Role: Frontend Development\r\nTechnologies Actually Used: Python, YOLO26 (Custom-Trained), TrOCR, HTML, CSS, JavaScript, Rule-Based Sensitivity Classification\r\n\r\nDedicated thesis project created to protect individual privacy in video streams through intelligent sensitivity detection and modern frontend interaction.', 
 'assets/images/privarcy-project.gif', 
 NOW()
),
(4, 
 'Custom PC Hardware Build', 
 'My Setup', 
 'Custom PC setup configured for software development, algorithmic computing, and modern gaming. Highlighting component synergy, thermal airflow, and clean cable management.', 
 'assets/uploads/setup/bad2e8164f21145cbcd7_1795540292.jpg',
 NOW()
),
(5, 
 'My Career Goals', 
 'Career Goals', 
 'My goal is to become a successful professional at a young age through continuous learning, hard work, and dedication. I want to develop my skills in the technology industry, gain real-world experience, and create projects that can make a meaningful impact.\r\n\r\nI believe success comes from taking opportunities, learning from mistakes, and consistently improving myself. I am motivated to build a career that allows me to grow both professionally and personally.', 
 'assets/images/goal.jpg',
 NOW()
);

-- --------------------------------------------------------
-- Table structure for table `pc_setup` (Individual PC Components with Images)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pc_setup`;
CREATE TABLE `pc_setup` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `component` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) DEFAULT 'Core Hardware',
  `spec_value` VARCHAR(255) NOT NULL DEFAULT '[EDIT HERE]',
  `image` VARCHAR(255) NOT NULL DEFAULT 'assets/images/components/cpu.jpg',
  `icon` VARCHAR(50) DEFAULT 'fa-solid fa-microchip',
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pc_setup` (`id`, `component`, `category`, `spec_value`, `image`, `icon`, `sort_order`) VALUES
(1, 'Processor (CPU)', 'Core Processing', 'Ryzen 7 5700X', 'assets/uploads/components/0adbbb11db5cbacb6ece_1795539352.jpg', 'fa-solid fa-microchip', 1),
(2, 'Motherboard', 'System Board', 'Gigabyte B550M DS3H R2', 'assets/uploads/components/d5a3aaf4dd9292816240_1795539412.webp', 'fa-solid fa-chess-board', 2),
(3, 'Graphics Card (GPU)', 'Dedicated Graphics', 'MSI GeForce RTX 5060 VENTUS 2X OC 8GB', 'assets/uploads/components/81700a94fd4140363caa_1795539626.jpg', 'fa-solid fa-vr-cardboard', 3),
(4, 'RAM', 'System Memory', 'Corsair Vengeance LPX DDR4', 'assets/uploads/components/d562311860a1ae1e42a8_1795539626.webp', 'fa-solid fa-memory', 4),
(5, 'Storage', 'High-Speed Storage', 'Fikwot MARS PCIe 3.0 NVMe SSD', 'assets/uploads/components/1fdd5bd97a574814433a_1795539626.jpg', 'fa-solid fa-hard-drive', 5),
(6, 'Power Supply (PSU)', 'Power Delivery', 'MSI MAG A650BN 650W 80 Plus Bronze', 'assets/uploads/components/b3cd7c1327c47d995b43_1795539657.jpg', 'fa-solid fa-bolt', 6),
(7, 'PC Case', 'Chassis & Enclosure', 'DB330M Mesh M-ATX', 'assets/uploads/components/8135998613a68cadeeb5_1795539685.webp', 'fa-solid fa-box', 7),
(8, 'CPU Cooler', 'Thermal Cooling', 'MSI MAG Coreliquid A13 240 CPU Liquid Cooler Black', 'assets/uploads/components/ab3506c9ce3488d4d1bf_1795539685.webp', 'fa-solid fa-fan', 8),
(9, 'Monitor', 'Visual Display', 'MSI Gaming Monitor 100hz', 'assets/uploads/components/beb7bd1520aea9e68951_1795539685.png', 'fa-solid fa-display', 9),
(10, 'Keyboard', 'Input Device', 'ATTACK SHARK X68 HE', 'assets/uploads/components/98a9e4dda7c155fa89a5_1795539685.webp', 'fa-solid fa-keyboard', 10),
(11, 'Mouse', 'Input Device', 'ATTACK SHARK X11 Wireless Gaming Mouse with RGB Magnetic Charging Dock', 'assets/uploads/components/bc12feef31de8141eceb_1795539685.jpg', 'fa-solid fa-computer-mouse', 11);

-- --------------------------------------------------------
-- Table structure for table `pc_gallery` (Photos of Actual Computer Setup)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pc_gallery`;
CREATE TABLE `pc_gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `caption` VARCHAR(255) DEFAULT '',
  `image` VARCHAR(255) NOT NULL,
  `is_primary` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pc_gallery` (`id`, `title`, `caption`, `image`, `is_primary`, `sort_order`) VALUES
(1, 'Main Battlestation & Desk Setup', 'Dual-monitor workspace with desktop tower, peripheral layout, and ambient purple lighting.', 'assets/uploads/setup/bad2e8164f21145cbcd7_1795540292.jpg', 1, 1),
(2, 'Rig Chassis & Interior Hardware', 'Close-up of motherboard, MSI MAG Coreliquid A13 240mm AIO cooler, RTX graphics card, and clean cable management.', 'assets/images/setup/rig-chassis.jpg', 0, 2),
(3, 'Peripherals & Battlestation Audio', 'Attack Shark mechanical keyboard, wireless gaming mouse with RGB charging dock, and desk setup.', 'assets/images/setup/peripherals.jpg', 0, 3);

-- --------------------------------------------------------
-- Table structure for table `social_links`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `social_links`;
CREATE TABLE `social_links` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `platform` VARCHAR(50) NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(50) NOT NULL,
  `badge` VARCHAR(50) DEFAULT '',
  `color` VARCHAR(20) DEFAULT '#38bdf8',
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `social_links` (`id`, `platform`, `username`, `url`, `icon`, `badge`, `color`, `sort_order`) VALUES
(1, 'Kick', 'arnoldexe', 'https://kick.com/ramplays', 'fa-solid fa-gamepad', 'Live Streaming', '#53fc18', 1),
(2, 'TikTok', '@arnold.exe', 'https://tiktok.com/@ramlovesall', 'fa-brands fa-tiktok', 'Shorts & Clips', '#ff0050', 2),
(3, 'Discord', 'arnold.exe', 'https://discord.com/users/ramlovesall', 'fa-brands fa-discord', 'Gaming Community', '#5865f2', 3),
(4, 'GitHub', 'arnoldmalon', 'https://github.com/arnoldxclue', 'fa-brands fa-github', 'Code Repositories', '#ffffff', 4);

-- --------------------------------------------------------
-- Table structure for table `personal_info`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `personal_info`;
CREATE TABLE `personal_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL DEFAULT 'Arnold A. Malon Jr.',
  `age` INT DEFAULT 21,
  `degree` VARCHAR(150) DEFAULT 'Bachelor of Science in Computer Science (BSCS)',
  `year_level` VARCHAR(50) DEFAULT '4-B (4th Year Senior)',
  `role_title` VARCHAR(100) DEFAULT 'Streamer & BSCS Student',
  `address` VARCHAR(255) DEFAULT 'Brgy. Taytay Zone II, Jaro, Iloilo City',
  `phone` VARCHAR(50) DEFAULT '09934487947',
  `email` VARCHAR(100) DEFAULT 'arnold.malonjr@gmail.com',
  `university` VARCHAR(150) DEFAULT 'Iloilo Science and Technology University'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `personal_info` (`id`, `full_name`, `age`, `degree`, `year_level`, `role_title`, `address`, `phone`, `email`, `university`) VALUES
(1, 'Arnold A. Malon Jr.', 21, 'Bachelor of Science in Computer Science (BSCS)', '4-B (4th Year Senior)', 'Streamer & BSCS Student', 'Brgy. Taytay Zone II, Jaro, Iloilo City', '09934487947', 'arnold.malonjr@gmail.com', 'Iloilo Science and Technology University');

-- --------------------------------------------------------
-- Table structure for table `achievements` (Dean\'s List Recognitions)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `term` VARCHAR(100) NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'Academic Recognition',
  `description` TEXT NOT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `achievements` (`id`, `title`, `term`, `category`, `description`, `sort_order`) VALUES
(1, 'Dean\'s Lister', '1st Year, 1st Semester', 'Academic Recognition', 'Earned Dean\'s List recognition for academic consistency and dedication during the first semester of the first academic year in Bachelor of Science in Computer Science.', 1),
(2, 'Dean\'s Lister', '2nd Year, 1st Semester', 'Academic Recognition', 'Earned Dean\'s List recognition for academic consistency and dedication during the first semester of the second academic year in Bachelor of Science in Computer Science.', 2);

-- --------------------------------------------------------
-- Table structure for table `contact_messages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
