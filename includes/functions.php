<?php
/**
 * Global Utility Functions & Security Helpers
 * Arnold A. Malon Jr. Portfolio
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output to prevent XSS attacks
 */
function escape($string) {
    return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize text input
 */
function clean_input($data) {
    $data = trim($data ?? '');
    $data = stripslashes($data);
    return $data;
}

/**
 * Generate CSRF Token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if admin is currently authenticated
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin authentication or redirect
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Set flash message for alert banners
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'error', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Retrieve and consume flash message
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Secure File Uploader
 * 
 * Supports all common image formats (JPG, PNG, WEBP, GIF, AVIF, BMP, TIFF, SVG, ICO)
 * and video formats (MP4, MOV, AVI, MKV, WEBM, etc.) up to 50 MB by default.
 * 
 * @param array $file $_FILES['input_name']
 * @param string $destinationDir Relative path from project root (e.g. 'assets/uploads/projects')
 * @param array $allowedExts Allowed file extensions (defaults to all images + videos)
 * @param int $maxSize Max size in bytes (default 50MB)
 * @return array ['success' => bool, 'path' => string, 'error' => string]
 */
function upload_secure_file($file, $destinationDir = 'assets/uploads/projects', $allowedExts = null, $maxSize = 52428800) {
    // Default: accept all image and video extensions
    if ($allowedExts === null) {
        $allowedExts = [
            // Images
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp', 'tiff', 'tif', 'svg', 'ico',
            // Videos
            'mp4', 'mov', 'avi', 'mkv', 'webm', 'ogv', 'mpeg', 'mpg', 'wmv', 'flv', '3gp', '3g2',
        ];
    }

    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the server upload limit (upload_max_filesize).',
            UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds MAX_FILE_SIZE in HTML form.',
            UPLOAD_ERR_PARTIAL    => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder on the server.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.'
        ];
        return [
            'success' => false,
            'path' => null,
            'error' => $errorMessages[$file['error']] ?? 'File upload error occurred.'
        ];
    }

    if ($file['size'] > $maxSize) {
        return [
            'success' => false,
            'path' => null,
            'error' => 'File size exceeds maximum limit of ' . round($maxSize / 1048576) . ' MB.'
        ];
    }

    $originalName = $file['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExts)) {
        return [
            'success' => false,
            'path' => null,
            'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedExts)
        ];
    }

    // Verify MIME type using finfo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // Comprehensive MIME type map for all supported image and video formats
    $allowedMimes = [
        // Images
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
        'gif'  => ['image/gif'],
        'avif' => ['image/avif'],
        'bmp'  => ['image/bmp', 'image/x-bmp', 'image/x-ms-bmp'],
        'tiff' => ['image/tiff', 'image/x-tiff'],
        'tif'  => ['image/tiff', 'image/x-tiff'],
        'svg'  => ['image/svg+xml', 'text/html', 'text/plain', 'text/xml', 'application/xml'],
        'ico'  => ['image/x-icon', 'image/vnd.microsoft.icon', 'image/ico'],
        // Videos
        'mp4'  => ['video/mp4', 'application/mp4'],
        'mov'  => ['video/quicktime'],
        'avi'  => ['video/x-msvideo', 'video/avi', 'video/msvideo'],
        'mkv'  => ['video/x-matroska'],
        'webm' => ['video/webm'],
        'ogv'  => ['video/ogg'],
        'mpeg' => ['video/mpeg'],
        'mpg'  => ['video/mpeg'],
        'wmv'  => ['video/x-ms-wmv'],
        'flv'  => ['video/x-flv'],
        '3gp'  => ['video/3gpp'],
        '3g2'  => ['video/3gpp2'],
    ];

    $acceptedMimes = $allowedMimes[$extension] ?? null;
    if (!$acceptedMimes || !in_array($mimeType, $acceptedMimes)) {
        // Some environments report generic MIME for certain formats — allow pass-through
        // for video and SVG types that finfo may misidentify
        $videoExts = ['mp4','mov','avi','mkv','webm','ogv','mpeg','mpg','wmv','flv','3gp','3g2'];
        $svgExts   = ['svg'];
        $isVideo   = in_array($extension, $videoExts) && strpos($mimeType, 'video/') === 0;
        $isAppVid  = in_array($extension, $videoExts) && strpos($mimeType, 'application/') === 0;
        $isSvg     = in_array($extension, $svgExts)   && in_array($mimeType, ['text/html','text/plain','text/xml','application/xml','image/svg+xml']);

        if (!$isVideo && !$isAppVid && !$isSvg) {
            return [
                'success' => false,
                'path' => null,
                'error' => 'Security check failed: File MIME type (' . $mimeType . ') does not match the .' . $extension . ' extension.'
            ];
        }
    }

    $baseDir = dirname(__DIR__);
    $fullTargetDir = $baseDir . '/' . trim($destinationDir, '/');

    if (!is_dir($fullTargetDir)) {
        mkdir($fullTargetDir, 0755, true);
    }

    $newFilename = bin2hex(random_bytes(10)) . '_' . time() . '.' . $extension;
    $targetFilePath = $fullTargetDir . '/' . $newFilename;
    $relativeSavePath = trim($destinationDir, '/') . '/' . $newFilename;

    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return [
            'success' => true,
            'path' => $relativeSavePath,
            'error' => null
        ];
    } else {
        return [
            'success' => false,
            'path' => null,
            'error' => 'Could not move uploaded file into destination folder.'
        ];
    }
}

/**
 * Check if a file path or URL points to a video file
 */
function is_video_file($path) {
    if (empty($path)) return false;
    $ext = strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?? $path, PATHINFO_EXTENSION));
    return in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm', 'ogv', 'mpeg', 'mpg', 'wmv', 'flv', '3gp', '3g2']);
}

/**
 * Render image or video HTML element automatically based on file type
 */
function render_media($path, $alt = '', $class = '', $style = '', $attrs = '') {
    $pathEsc = escape($path);
    $altEsc  = escape($alt);
    $classAttr = !empty($class) ? ' class="' . escape($class) . '"' : '';
    $styleAttr = !empty($style) ? ' style="' . escape($style) . '"' : '';

    if (is_video_file($path)) {
        return "<video src=\"{$pathEsc}\"{$classAttr}{$styleAttr} controls muted loop playsinline {$attrs}></video>";
    }
    return "<img src=\"{$pathEsc}\" alt=\"{$altEsc}\"{$classAttr}{$styleAttr} {$attrs}>";
}

/**
 * Fetch all items from the main 'portfolio' content table
 */
function get_portfolio_items($pdo, $category = null) {
    try {
        if ($category) {
            $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE category = ? ORDER BY id ASC");
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id ASC");
        }
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Fetch a single portfolio item by category or title keyword
 */
function get_portfolio_by_category($pdo, $category) {
    $fallbackPortfolio = [
        'About Me' => [
            'id' => 1,
            'title' => 'Arnold A. Malon Jr. - BSCS Student & Streamer',
            'category' => 'About Me',
            'description' => "Hello! I'm Arnold A. Malon Jr., a 21-year-old BS Computer Science student currently in my fourth year (BSCS 4-B) and content creator / Streamer. I am someone who enjoys exploring technology, learning new programming concepts, developing practical solutions through coding, and streaming gaming sessions.\r\n\r\nOutside academics, I enjoy streaming games, playing basketball, working out at the gym, building custom PCs, and riding motorcycles. I am a gamer who enjoys NBA 2K27, GTA V, VALORANT, and Mobile Legends.\r\n\r\nAs a computer science student and streamer, I continuously develop my technical knowledge and skills while exploring opportunities that can help me grow personally and professionally.",
            'image' => 'assets/uploads/profile/arnold-profile.jpg',
            'created_at' => date('Y-m-d H:i:s')
        ],
        'Projects' => [
            'id' => 2,
            'title' => 'PrivARcy: Video Privacy Protection System',
            'category' => 'Projects',
            'description' => "\"PrivARcy: A Video Privacy Protection System Using custom-trained YOLO26 and TrOCR with Rule-Based Sensitivity Classification\"\r\n\r\nStatus: In Progress\r\nMy Role: Frontend Development\r\nTechnologies Actually Used: Python, YOLO26 (Custom-Trained), TrOCR, HTML, CSS, JavaScript, Rule-Based Classification",
            'image' => 'assets/images/privarcy-project.gif',
            'created_at' => date('Y-m-d H:i:s')
        ],
        'My Setup' => [
            'id' => 3,
            'title' => "Arnold's Custom Gaming Rig & Battlestation",
            'category' => 'My Setup',
            'description' => "Hand-built custom gaming and developer battlestation featuring an Ryzen 7 5700X processor, MSI GeForce RTX graphics card, MSI MAG Coreliquid A13 240mm AIO cooler with magenta/purple illumination, darkFlash chassis, and Attack Shark mechanical peripherals.",
            'image' => 'assets/uploads/setup/bad2e8164f21145cbcd7_1795540292.jpg',
            'created_at' => date('Y-m-d H:i:s')
        ],
        'Career Goals' => [
            'id' => 4,
            'title' => 'My Career Goals',
            'category' => 'Career Goals',
            'description' => "\"My goal is to become a successful professional at a young age through continuous learning, hard work, and dedication. I want to develop my skills in the technology industry, gain real-world experience, and create projects that can make a meaningful impact.\r\n\r\nI believe success comes from taking initiative, embracing challenges, and staying committed to personal and professional growth.\"",
            'image' => 'assets/images/goal.jpg',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ];

    try {
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE category = ? LIMIT 1");
            $stmt->execute([$category]);
            $res = $stmt->fetch();
            if ($res) {
                return $res;
            }
        }
        return $fallbackPortfolio[$category] ?? null;
    } catch (Exception $e) {
        return $fallbackPortfolio[$category] ?? null;
    }
}

/**
 * Fetch PC Setup specifications
 */
function get_pc_setup($pdo) {
    $fallbackSpecs = [
        ['id' => 1, 'component' => 'Processor (CPU)', 'category' => 'Core Processing', 'spec_value' => 'Ryzen 7 5700X', 'image' => 'assets/uploads/components/0adbbb11db5cbacb6ece_1795539352.jpg', 'icon' => 'fa-solid fa-microchip', 'sort_order' => 1],
        ['id' => 2, 'component' => 'Motherboard', 'category' => 'System Board', 'spec_value' => 'Gigabyte B550M DS3H R2', 'image' => 'assets/uploads/components/d5a3aaf4dd9292816240_1795539412.webp', 'icon' => 'fa-solid fa-chess-board', 'sort_order' => 2],
        ['id' => 3, 'component' => 'Graphics Card (GPU)', 'category' => 'Dedicated Graphics', 'spec_value' => 'MSI GeForce RTX 5060 VENTUS 2X OC 8GB', 'image' => 'assets/uploads/components/81700a94fd4140363caa_1795539626.jpg', 'icon' => 'fa-solid fa-vr-cardboard', 'sort_order' => 3],
        ['id' => 4, 'component' => 'RAM', 'category' => 'System Memory', 'spec_value' => 'Corsair Vengeance LPX DDR4', 'image' => 'assets/uploads/components/d562311860a1ae1e42a8_1795539626.webp', 'icon' => 'fa-solid fa-memory', 'sort_order' => 4],
        ['id' => 5, 'component' => 'Storage', 'category' => 'High-Speed Storage', 'spec_value' => 'Fikwot MARS PCIe 3.0 NVMe SSD', 'image' => 'assets/uploads/components/1fdd5bd97a574814433a_1795539626.jpg', 'icon' => 'fa-solid fa-hard-drive', 'sort_order' => 5],
        ['id' => 6, 'component' => 'Power Supply (PSU)', 'category' => 'Power Delivery', 'spec_value' => 'MSI MAG A650BN 650W 80 Plus Bronze', 'image' => 'assets/uploads/components/b3cd7c1327c47d995b43_1795539657.jpg', 'icon' => 'fa-solid fa-bolt', 'sort_order' => 6],
        ['id' => 7, 'component' => 'PC Case', 'category' => 'Chassis & Enclosure', 'spec_value' => 'DB330M Mesh M-ATX PC Case', 'image' => 'assets/uploads/components/8135998613a68cadeeb5_1795539685.webp', 'icon' => 'fa-solid fa-box', 'sort_order' => 7],
        ['id' => 8, 'component' => 'CPU Cooler', 'category' => 'Thermal Cooling', 'spec_value' => 'MSI MAG CORELIQUID 240R ARGB AIO Liquid Cooler', 'image' => 'assets/uploads/components/ab3506c9ce3488d4d1bf_1795539685.webp', 'icon' => 'fa-solid fa-fan', 'sort_order' => 8],
        ['id' => 9, 'component' => 'Monitor', 'category' => 'Visual Display', 'spec_value' => 'MSI Gaming Monitor 100hz', 'image' => 'assets/uploads/components/beb7bd1520aea9e68951_1795539685.png', 'icon' => 'fa-solid fa-display', 'sort_order' => 9],
        ['id' => 10, 'component' => 'Keyboard', 'category' => 'Input Device', 'spec_value' => 'ATTACK SHARK X68 HE', 'image' => 'assets/uploads/components/98a9e4dda7c155fa89a5_1795539685.webp', 'icon' => 'fa-solid fa-keyboard', 'sort_order' => 10],
        ['id' => 11, 'component' => 'Mouse', 'category' => 'Input Device', 'spec_value' => 'Attack Shark Wireless Gaming Mouse with RGB Dock', 'image' => 'assets/uploads/components/bc12feef31de8141eceb_1795539685.jpg', 'icon' => 'fa-solid fa-computer-mouse', 'sort_order' => 11],
    ];

    $imageMap = [
        'Processor (CPU)' => 'assets/uploads/components/0adbbb11db5cbacb6ece_1795539352.jpg',
        'Motherboard' => 'assets/uploads/components/d5a3aaf4dd9292816240_1795539412.webp',
        'Graphics Card (GPU)' => 'assets/uploads/components/81700a94fd4140363caa_1795539626.jpg',
        'RAM' => 'assets/uploads/components/d562311860a1ae1e42a8_1795539626.webp',
        'Storage' => 'assets/uploads/components/1fdd5bd97a574814433a_1795539626.jpg',
        'Power Supply (PSU)' => 'assets/uploads/components/b3cd7c1327c47d995b43_1795539657.jpg', //EDIT KO PA
        'PC Case' => 'assets/uploads/components/8135998613a68cadeeb5_1795539685.webp',
        'CPU Cooler' => 'assets/uploads/components/ab3506c9ce3488d4d1bf_1795539685.webp',
        'Monitor' => 'assets/uploads/components/beb7bd1520aea9e68951_1795539685.png',
        'Keyboard' => 'assets/uploads/components/98a9e4dda7c155fa89a5_1795539685.webp',
        'Mouse' => 'assets/uploads/components/bc12feef31de8141eceb_1795539685.jpg',
    ];

    $categoryMap = [
        'Processor (CPU)' => 'Core Processing',
        'Motherboard' => 'System Board',
        'Graphics Card (GPU)' => 'Dedicated Graphics',
        'RAM' => 'System Memory',
        'Storage' => 'High-Speed Storage',
        'Power Supply (PSU)' => 'Power Delivery',
        'PC Case' => 'Chassis & Enclosure',
        'CPU Cooler' => 'Thermal Cooling',
        'Monitor' => 'Visual Display',
        'Keyboard' => 'Input Device',
        'Mouse' => 'Input Device',
    ];

    try {
        if (!$pdo) {
            return $fallbackSpecs;
        }
        $stmt = $pdo->query("SELECT * FROM pc_setup ORDER BY sort_order ASC, id ASC");
        $results = $stmt->fetchAll();
        if (empty($results)) {
            return $fallbackSpecs;
        }
        // Ensure image and category are populated even if older table schema without those columns
        foreach ($results as &$item) {
            $compName = $item['component'] ?? '';
            if (empty($item['image']) || strpos($item['image'], 'placeholder') !== false) {
                $item['image'] = $imageMap[$compName] ?? 'assets/images/components/cpu.jpg';
            }
            if (empty($item['category'])) {
                $item['category'] = $categoryMap[$compName] ?? 'Core Hardware';
            }
            // If spec_value is still '[EDIT HERE]', recover known actual spec
            if ($item['spec_value'] === '[EDIT HERE]' || empty($item['spec_value'])) {
                foreach ($fallbackSpecs as $fb) {
                    if ($fb['component'] === $compName) {
                        $item['spec_value'] = $fb['spec_value'];
                        break;
                    }
                }
            }
        }
        unset($item);
        return $results;
    } catch (Exception $e) {
        return $fallbackSpecs;
    }
}

/**
 * Fetch Photos of Actual Computer Setup Gallery
 */
function get_pc_gallery($pdo) {
    $fallbackGallery = [
        [
            'id' => 1,
            'title' => "Arnold's Battlestation & Gaming Rig",
            'caption' => 'Dual-monitor workspace with custom desktop tower, MSI GeForce RTX GPU, Attack Shark peripherals, and ambient lighting.',
            'image' => 'assets/uploads/setup/bad2e8164f21145cbcd7_1795540292.jpg',
            'is_primary' => 1
        ],
        [
            'id' => 2,
            'title' => 'Rig Chassis & Interior Hardware',
            'caption' => 'Close-up of motherboard, MSI MAG Coreliquid A13 240mm AIO cooler, RTX graphics card, and clean cable management.',
            'image' => 'assets/images/setup/rig-chassis.jpg',
            'is_primary' => 0
        ],
        [
            'id' => 3,
            'title' => 'Peripherals & Battlestation Audio',
            'caption' => 'Attack Shark mechanical keyboard, wireless gaming mouse with RGB charging dock, and desk setup.',
            'image' => 'assets/images/setup/peripherals.jpg',
            'is_primary' => 0
        ]
    ];

    try {
        if (!$pdo) {
            return $fallbackGallery;
        }
        $stmt = $pdo->query("SELECT * FROM pc_gallery ORDER BY sort_order ASC, id ASC");
        $results = $stmt->fetchAll();
        if (empty($results)) {
            return $fallbackGallery;
        }
        // If primary image is placeholder, use actual uploaded battlestation photo
        foreach ($results as &$photo) {
            if (!empty($photo['is_primary']) && (empty($photo['image']) || strpos($photo['image'], 'placeholder') !== false || strpos($photo['image'], 'battlestation-main.jpg') !== false)) {
                $photo['image'] = 'assets/uploads/setup/bad2e8164f21145cbcd7_1795540292.jpg';
            }
        }
        unset($photo);
        return $results;
    } catch (Exception $e) {
        return $fallbackGallery;
    }
}

/**
 * Fetch Streamer & Developer Social Media Accounts
 */
function get_social_links($pdo = null) {
    return [
        [
            'platform' => 'Kick',
            'username' => 'ramplays',
            'url' => 'https://kick.com/ramplays',
            'icon' => 'fa-solid fa-gamepad',
            'badge' => 'Live Streaming',
            'color' => '#53fc18'
        ],
        [
            'platform' => 'TikTok',
            'username' => '@ramlovesall',
            'url' => 'https://tiktok.com/@ramlovesall',
            'icon' => 'fa-brands fa-tiktok',
            'badge' => 'Shorts & Clips',
            'color' => '#ff0050'
        ],
        [
            'platform' => 'Discord',
            'username' => 'ramlovesall',
            'url' => 'https://discord.com/users/ramlovesall',
            'icon' => 'fa-brands fa-discord',
            'badge' => 'Gaming Community',
            'color' => '#5865f2'
        ],
        [
            'platform' => 'GitHub',
            'username' => 'arnoldxclue',
            'url' => 'https://github.com/arnoldxclue',
            'icon' => 'fa-brands fa-github',
            'badge' => 'Code Repositories',
            'color' => '#ffffff'
        ]
    ];
}

/**
 * Fetch Dean's List Achievements
 */
function get_dean_list_achievements($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM achievements ORDER BY sort_order ASC, id ASC");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get count of unread contact messages
 */
function get_unread_message_count($pdo) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}
