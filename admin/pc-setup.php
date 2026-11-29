<?php
/**
 * Admin - Manage PC Setup & Hardware Components
 * Arnold A. Malon Jr. Custom PC Build & Battlestation Showcase
 * Branding: Arnold.exe
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDBConnection();
$pageTitle = 'Manage PC Setup & Hardware';
$activePage = 'pc-setup';

$error = null;

// Default image mappings for components
$defaultCompImages = [
    'Processor (CPU)' => 'assets/images/components/cpu.jpg',
    'Motherboard' => 'assets/images/components/motherboard.jpg',
    'Graphics Card (GPU)' => 'assets/images/components/gpu.jpg',
    'RAM' => 'assets/images/components/ram.jpg',
    'Storage' => 'assets/images/components/storage.jpg',
    'Power Supply (PSU)' => 'assets/images/components/psu.jpg',
    'PC Case' => 'assets/images/components/case.jpg',
    'CPU Cooler' => 'assets/images/components/cooler.jpg',
    'Monitor' => 'assets/images/components/monitor.png',
    'Keyboard' => 'assets/images/components/keyboard.jpg',
    'Mouse' => 'assets/images/components/mouse.jpg',
];

$defaultCompCategories = [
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

// -------------------------------------------------------------
// Auto-Migration Check for database resilience
// -------------------------------------------------------------
if ($pdo) {
    try {
        $cols = $pdo->query("DESCRIBE pc_setup")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('image', $cols)) {
            $pdo->exec("ALTER TABLE pc_setup ADD COLUMN image VARCHAR(255) NOT NULL DEFAULT 'assets/images/components/cpu.jpg'");
            // Populate defaults
            foreach ($defaultCompImages as $name => $img) {
                $stmt = $pdo->prepare("UPDATE pc_setup SET image = ? WHERE component = ?");
                $stmt->execute([$img, $name]);
            }
        }
        if (!in_array('category', $cols)) {
            $pdo->exec("ALTER TABLE pc_setup ADD COLUMN category VARCHAR(50) DEFAULT 'Core Hardware'");
            foreach ($defaultCompCategories as $name => $cat) {
                $stmt = $pdo->prepare("UPDATE pc_setup SET category = ? WHERE component = ?");
                $stmt->execute([$cat, $name]);
            }
        }

        // Ensure pc_gallery table exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS pc_gallery (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            caption VARCHAR(255) DEFAULT '',
            image VARCHAR(255) NOT NULL,
            is_primary TINYINT(1) DEFAULT 0,
            sort_order INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Seed gallery if empty
        $galleryCount = (int)$pdo->query("SELECT COUNT(*) FROM pc_gallery")->fetchColumn();
        if ($galleryCount === 0) {
            $pdo->exec("INSERT INTO pc_gallery (id, title, caption, image, is_primary, sort_order) VALUES
                (1, 'Main Battlestation & Desk Setup', 'Dual-monitor workspace with desktop tower, peripheral layout, and ambient lighting.', 'assets/images/setup/battlestation-main.jpg', 1, 1)");
        }
    } catch (Exception $e) {
        // Log silently
    }
}

// -------------------------------------------------------------
// 1. Handle Adding a New Hardware Component (CREATE)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_component'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: pc-setup.php');
        exit;
    }

    $componentName = clean_input($_POST['new_comp_name'] ?? '');
    $category      = clean_input($_POST['new_comp_category'] ?? 'Core Hardware');
    $specValue     = clean_input($_POST['new_comp_spec'] ?? '');
    $icon          = clean_input($_POST['new_comp_icon'] ?? 'fa-solid fa-microchip');
    $imagePath     = 'assets/images/components/cpu.jpg';

    if (empty($componentName)) {
        $error = 'Please provide a component name.';
    } elseif (empty($specValue)) {
        $error = 'Please provide a specification / model value.';
    } else {
        if (isset($_FILES['new_comp_image']) && $_FILES['new_comp_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = upload_secure_file($_FILES['new_comp_image'], 'assets/uploads/components');
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $error = 'Component image upload error: ' . $uploadResult['error'];
            }
        }

        if (!$error && $pdo) {
            try {
                $nextSort = (int)$pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM pc_setup")->fetchColumn();
                $stmt = $pdo->prepare("INSERT INTO pc_setup (component, category, spec_value, image, icon, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$componentName, $category, $specValue, $imagePath, $icon, $nextSort]);
                set_flash('success', "New hardware component '{$componentName}' added successfully.");
                header('Location: pc-setup.php');
                exit;
            } catch (Exception $e) {
                $error = 'Failed to add component: ' . $e->getMessage();
            }
        }
    }
}

// -------------------------------------------------------------
// 2. Handle Deleting a Hardware Component (DELETE via POST)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_component'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: pc-setup.php');
        exit;
    }

    $deleteCompId = (int)($_POST['comp_id'] ?? 0);
    if ($deleteCompId > 0 && $pdo) {
        try {
            $stmt = $pdo->prepare("DELETE FROM pc_setup WHERE id = ?");
            $stmt->execute([$deleteCompId]);
            set_flash('success', "Hardware component #{$deleteCompId} deleted successfully.");
        } catch (Exception $e) {
            set_flash('error', "Failed to delete component: " . $e->getMessage());
        }
    }
    header('Location: pc-setup.php');
    exit;
}

// -------------------------------------------------------------
// 3. Handle Saving Component Specs & Images (UPDATE)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_specs'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: pc-setup.php');
        exit;
    }
    $specs = $_POST['specs'] ?? [];
    $updatedCount = 0;
    $uploadedCount = 0;

    try {
        if ($pdo) {
            $updateSpecStmt = $pdo->prepare("UPDATE pc_setup SET spec_value = ? WHERE id = ?");
            $updateImgStmt  = $pdo->prepare("UPDATE pc_setup SET image = ? WHERE id = ?");

            foreach ($specs as $id => $val) {
                $cleanVal = clean_input($val);
                $compDbId = (int)$id;
                $updateSpecStmt->execute([$cleanVal, $compDbId]);
                $updatedCount++;

                // Check if a new component image was uploaded
                $fileKey = "comp_image_{$compDbId}";
                if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = upload_secure_file($_FILES[$fileKey], 'assets/uploads/components');
                    if ($uploadResult['success']) {
                        $updateImgStmt->execute([$uploadResult['path'], $compDbId]);
                        $uploadedCount++;
                    } else {
                        $error = "Image upload failed for component #{$compDbId}: " . $uploadResult['error'];
                    }
                }
            }
        }
        if (!$error) {
            $msg = "Successfully updated {$updatedCount} hardware specifications.";
            if ($uploadedCount > 0) {
                $msg .= " Uploaded {$uploadedCount} new component image(s).";
            }
            set_flash('success', $msg);
            header('Location: pc-setup.php');
            exit;
        }
    } catch (Exception $e) {
        $error = 'Failed to update hardware specifications: ' . $e->getMessage();
    }
}

// -------------------------------------------------------------
// 4. Handle Setup Gallery Photo (Create / Update)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_gallery_photo'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: pc-setup.php');
        exit;
    }

    $photoId   = (int)($_POST['photo_id'] ?? 0);
    $title     = clean_input($_POST['photo_title'] ?? '');
    $caption   = clean_input($_POST['photo_caption'] ?? '');
    $isPrimary = isset($_POST['is_primary']) ? 1 : 0;
    $currentImg= clean_input($_POST['current_image'] ?? '');
    $imgPath   = $currentImg;

    if (empty($title)) {
        $error = 'Please provide a title for the setup photo.';
    } else {
        // Process image upload if provided
        if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = upload_secure_file($_FILES['gallery_image'], 'assets/uploads/setup');
            if ($uploadResult['success']) {
                $imgPath = $uploadResult['path'];
            } else {
                $error = 'Setup photo upload error: ' . $uploadResult['error'];
            }
        }

        if (!$error) {
            try {
                if ($pdo) {
                    // If setting as primary, reset all other primary flags
                    if ($isPrimary === 1) {
                        $pdo->exec("UPDATE pc_gallery SET is_primary = 0");
                    }

                    if ($photoId > 0) {
                        $stmt = $pdo->prepare("UPDATE pc_gallery SET title = ?, caption = ?, image = ?, is_primary = ? WHERE id = ?");
                        $stmt->execute([$title, $caption, $imgPath, $isPrimary, $photoId]);
                        set_flash('success', "Setup photo '{$title}' updated successfully.");
                    } else {
                        // Max sort order + 1
                        $nextOrder = (int)$pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM pc_gallery")->fetchColumn();
                        $stmt = $pdo->prepare("INSERT INTO pc_gallery (title, caption, image, is_primary, sort_order) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$title, $caption, $imgPath ?: 'assets/images/setup/battlestation-main.jpg', $isPrimary, $nextOrder]);
                        set_flash('success', "New setup photo '{$title}' added successfully.");
                    }
                }
                header('Location: pc-setup.php');
                exit;
            } catch (Exception $e) {
                $error = 'Failed to save setup photo: ' . $e->getMessage();
            }
        }
    }
}

// -------------------------------------------------------------
// 5. Handle Setup Gallery Photo Deletion (POST-protected)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_gallery_photo'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: pc-setup.php');
        exit;
    }
    $deleteId = (int)($_POST['photo_id'] ?? 0);
    try {
        if ($pdo && $deleteId > 0) {
            // Check if photo is primary
            $stmt = $pdo->prepare("SELECT is_primary FROM pc_gallery WHERE id = ?");
            $stmt->execute([$deleteId]);
            $isPrim = (int)$stmt->fetchColumn();

            if ($isPrim === 1) {
                set_flash('error', 'Cannot delete the Primary Battlestation photo. Set another photo as primary first.');
            } else {
                $delStmt = $pdo->prepare("DELETE FROM pc_gallery WHERE id = ?");
                $delStmt->execute([$deleteId]);
                set_flash('success', "Setup photo #{$deleteId} deleted successfully.");
            }
        }
        header('Location: pc-setup.php');
        exit;
    } catch (Exception $e) {
        $error = 'Failed to delete photo: ' . $e->getMessage();
    }
}

// Fetch current components and gallery
$components = get_pc_setup($pdo);
$gallery = get_pc_gallery($pdo);
$flash = get_flash();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="admin-page-title">
                <i class="fa-solid fa-microchip" style="color: var(--admin-accent);"></i>
                <span>PC Setup &amp; Hardware Components</span>
            </div>
        </div>
        <div class="admin-user-pill">
            <a href="../my-setup.php" target="_blank" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-eye"></i> View on Live Site &rarr;
            </a>
        </div>
    </header>

    <div class="admin-content">
        <?php if ($flash): ?>
            <div class="admin-alert admin-alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
                <i class="fa-solid <?php echo $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                <span><?php echo escape($flash['message']); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo escape($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- ==============================================================
             SECTION 1: COMPUTER SETUP & BATTLESTATION PHOTO SHOWCASE
             ============================================================== -->
        <div class="card-box" style="margin-bottom: 30px;">
            <div class="card-box-header" style="flex-wrap: wrap; gap: 12px;">
                <div>
                    <div class="card-box-title">
                        <i class="fa-solid fa-camera" style="color: var(--admin-accent);"></i>
                        <span>Actual Computer Setup &amp; Battlestation Photos</span>
                    </div>
                    <small style="color: var(--admin-muted);">
                        Showcase photos of your physical desk, dual-monitor workstation, and interior desktop chassis.
                    </small>
                </div>
                <div>
                    <button type="button" class="btn btn-outline btn-sm" onclick="toggleAddPhotoForm()">
                        <i class="fa-solid fa-plus"></i> Add New Setup Photo
                    </button>
                </div>
            </div>

            <!-- Existing Setup Photos Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
                <?php foreach ($gallery as $photo): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: var(--radius-md); overflow: hidden; display: flex; flex-direction: column;">
                        <div style="height: 180px; position: relative; background: #060910; overflow: hidden;">
                            <?php if (is_video_file($photo['image'])): ?>
                                <video src="../<?php echo escape($photo['image']); ?>" controls muted playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                            <?php else: ?>
                                <img src="../<?php echo escape($photo['image']); ?>" 
                                     alt="<?php echo escape($photo['title']); ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                            <?php if (!empty($photo['is_primary'])): ?>
                                <span style="position: absolute; top: 10px; left: 10px; background: #3b82f6; color: #fff; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">
                                    <i class="fa-solid fa-star"></i> Primary Setup
                                </span>
                            <?php endif; ?>
                        </div>
                        <div style="padding: 16px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 6px;"><?php echo escape($photo['title']); ?></h4>
                                <p style="color: var(--admin-muted); font-size: 0.86rem; line-height: 1.5; margin-bottom: 12px;">
                                    <?php echo escape($photo['caption'] ?: 'No caption provided.'); ?>
                                </p>
                            </div>

                            <!-- Photo Edit Form Accordion -->
                            <details style="margin-top: 10px; background: rgba(15, 23, 42, 0.6); border: 1px solid var(--admin-border); border-radius: 6px; padding: 10px;">
                                <summary style="cursor: pointer; font-size: 0.85rem; color: var(--admin-accent); font-weight: 600;">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit Photo &amp; Details
                                </summary>
                                <form method="POST" action="pc-setup.php" enctype="multipart/form-data" style="margin-top: 12px; display: flex; flex-direction: column; gap: 10px;">
                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                    <input type="hidden" name="save_gallery_photo" value="1">
                                    <input type="hidden" name="photo_id" value="<?php echo (int)$photo['id']; ?>">
                                    <input type="hidden" name="current_image" value="<?php echo escape($photo['image']); ?>">

                                    <div>
                                        <label style="font-size: 0.78rem; color: #94a3b8; display: block; margin-bottom: 4px;">Photo Title</label>
                                        <input type="text" name="photo_title" class="admin-form-control" value="<?php echo escape($photo['title']); ?>" required style="font-size: 0.88rem; padding: 6px 10px;">
                                    </div>
                                    <div>
                                        <label style="font-size: 0.78rem; color: #94a3b8; display: block; margin-bottom: 4px;">Caption / Description</label>
                                        <textarea name="photo_caption" class="admin-form-control" rows="2" style="font-size: 0.86rem; padding: 6px 10px;"><?php echo escape($photo['caption']); ?></textarea>
                                    </div>
                                    <div>
                                        <label style="font-size: 0.78rem; color: #94a3b8; display: block; margin-bottom: 4px;">Replace Setup Image</label>
                                        <input type="file" name="gallery_image" accept="image/*,video/*" class="admin-form-control" style="font-size: 0.82rem; padding: 6px;">
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="checkbox" name="is_primary" id="primary_<?php echo $photo['id']; ?>" value="1" <?php echo !empty($photo['is_primary']) ? 'checked' : ''; ?>>
                                        <label for="primary_<?php echo $photo['id']; ?>" style="font-size: 0.82rem; color: #cbd5e1; cursor: pointer;">Set as Primary Workspace Photo</label>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-floppy-disk"></i> Update Photo
                                        </button>
                                </form>
                                        <?php if (empty($photo['is_primary'])): ?>
                                            <form method="POST" action="pc-setup.php" onsubmit="return confirm('Delete this setup photo?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                <input type="hidden" name="delete_gallery_photo" value="1">
                                                <input type="hidden" name="photo_id" value="<?php echo (int)$photo['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 10px; font-size: 0.8rem;">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                            </details>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Add New Setup Photo Form (Collapsible) -->
            <div id="addPhotoFormCard" style="display: none; background: rgba(30, 41, 59, 0.4); border: 1px dashed var(--admin-border); border-radius: var(--radius-md); padding: 20px; margin-top: 16px;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 12px;">
                    <i class="fa-solid fa-cloud-arrow-up" style="color: var(--admin-accent); margin-right: 6px;"></i>
                    Add New Setup / Battlestation Photo
                </h4>
                <form method="POST" action="pc-setup.php" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="save_gallery_photo" value="1">
                    <input type="hidden" name="photo_id" value="0">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Photo Title *</label>
                            <input type="text" name="photo_title" class="admin-form-control" placeholder="e.g. Night View Setup / Cable Management" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-form-label">Upload Image File *</label>
                            <input type="file" name="gallery_image" accept="image/*,video/*" class="admin-form-control" required>
                        </div>
                    </div>
                    <div class="admin-form-group" style="margin-top: 10px;">
                        <label class="admin-form-label">Caption / Description</label>
                        <input type="text" name="photo_caption" class="admin-form-control" placeholder="Short description of the photo">
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin: 12px 0;">
                        <input type="checkbox" name="is_primary" id="new_is_primary" value="1">
                        <label for="new_is_primary" style="font-size: 0.85rem; color: #cbd5e1; cursor: pointer;">Set as Primary Workspace Photo</label>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Upload &amp; Add Photo
                        </button>
                        <button type="button" class="btn btn-outline btn-sm" onclick="toggleAddPhotoForm()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==============================================================
             SECTION 2: HARDWARE COMPONENTS & SPECIFICATIONS (FULL CRUD)
             ============================================================== -->
        <div class="card-box">
            <div class="card-box-header" style="flex-wrap: wrap; gap: 12px;">
                <div>
                    <div class="card-box-title">
                        <i class="fa-solid fa-list-check" style="color: var(--admin-accent);"></i>
                        <span>Hardware Components &amp; Images</span>
                    </div>
                    <small style="color: var(--admin-muted);">
                        Create, read, update, or delete hardware components, specifications, and individual hardware component pictures.
                    </small>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="color: var(--admin-muted); font-size: 0.85rem;">
                        Total: <strong style="color: #3b82f6;"><?php echo count($components); ?> Components</strong>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="toggleAddCompForm()">
                        <i class="fa-solid fa-plus"></i> Add Hardware Component
                    </button>
                </div>
            </div>

            <!-- Add New Hardware Component Form (Collapsible) -->
            <div id="addCompFormCard" style="display: none; background: rgba(30, 41, 59, 0.45); border: 1px dashed var(--admin-border); border-radius: var(--radius-md); padding: 22px; margin-bottom: 24px;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-microchip" style="color: var(--admin-accent);"></i>
                    <span>Add New Hardware Component</span>
                </h4>
                <form method="POST" action="pc-setup.php" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="add_component" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Component Name *</label>
                            <input type="text" name="new_comp_name" class="admin-form-control" placeholder="e.g. Stream Deck / Capture Card / Audio DAC" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-form-label">Category</label>
                            <select name="new_comp_category" class="admin-form-control">
                                <option value="Core Processing">Core Processing</option>
                                <option value="System Board">System Board</option>
                                <option value="Dedicated Graphics">Dedicated Graphics</option>
                                <option value="System Memory">System Memory</option>
                                <option value="High-Speed Storage">High-Speed Storage</option>
                                <option value="Power Delivery">Power Delivery</option>
                                <option value="Chassis &amp; Enclosure">Chassis &amp; Enclosure</option>
                                <option value="Thermal Cooling">Thermal Cooling</option>
                                <option value="Visual Display">Visual Display</option>
                                <option value="Input Device">Input Device</option>
                                <option value="Audio &amp; Streaming">Audio &amp; Streaming</option>
                                <option value="Core Hardware" selected>Core Hardware</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 16px; margin-top: 12px;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Specification / Model *</label>
                            <input type="text" name="new_comp_spec" class="admin-form-control" placeholder="e.g. Elgato Stream Deck MK.2 15 LCD Keys" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-form-label">FontAwesome Icon Class</label>
                            <input type="text" name="new_comp_icon" class="admin-form-control" value="fa-solid fa-microchip" placeholder="fa-solid fa-microchip">
                        </div>
                    </div>
                    <div class="admin-form-group" style="margin-top: 12px;">
                        <label class="admin-form-label">Component Image / Media (Images or Videos)</label>
                        <input type="file" name="new_comp_image" accept="image/*,video/*" class="admin-form-control">
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: 16px;">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Save Component
                        </button>
                        <button type="button" class="btn btn-outline btn-sm" onclick="toggleAddCompForm()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Single Comprehensive Form for All Specs and Component Images -->
            <form method="POST" action="pc-setup.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="save_specs" value="1">

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php foreach ($components as $index => $c): 
                        $compId = (int)$c['id'];
                        $compName = $c['component'];
                        $compVal = $c['spec_value'];
                        $compImg = $c['image'] ?? 'assets/images/components/cpu.jpg';
                        $compCategory = $c['category'] ?? 'Core Hardware';
                        $isEditPlaceholder = ($compVal === '[EDIT HERE]' || empty($compVal));
                    ?>
                        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: var(--radius-md); padding: 18px 20px; display: grid; grid-template-columns: 80px 1.3fr 1.8fr 1.4fr 48px; gap: 16px; align-items: center;" class="comp-row">
                            <!-- Thumbnail Preview -->
                            <div style="width: 80px; height: 60px; border-radius: 8px; overflow: hidden; background: #060910; border: 1px solid var(--admin-border); position: relative; flex-shrink: 0;">
                                <?php if (is_video_file($compImg)): ?>
                                    <video src="../<?php echo escape($compImg); ?>" controls muted playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                                <?php else: ?>
                                    <img src="../<?php echo escape($compImg); ?>" 
                                         alt="<?php echo escape($compName); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                <?php endif; ?>
                            </div>

                            <!-- Component Name & Category -->
                            <div>
                                <div style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--admin-accent); margin-bottom: 2px;">
                                    <?php echo escape($compCategory); ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class="<?php echo escape($c['icon']); ?>" style="color: var(--admin-accent); font-size: 1rem;"></i>
                                    <strong style="color: #fff; font-size: 0.98rem;"><?php echo escape($compName); ?></strong>
                                </div>
                            </div>

                            <!-- Specification Text Input -->
                            <div>
                                <label style="font-size: 0.76rem; color: #94a3b8; display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <span>Model / Specification Value</span>
                                    <?php if ($isEditPlaceholder): ?>
                                        <span style="color: #f59e0b; font-weight: 600;">[Needs Input]</span>
                                    <?php else: ?>
                                        <span style="color: var(--admin-success);"><i class="fa-solid fa-check"></i> Configured</span>
                                    <?php endif; ?>
                                </label>
                                <input type="text" 
                                       name="specs[<?php echo $compId; ?>]" 
                                       class="admin-form-control" 
                                       value="<?php echo escape($compVal); ?>" 
                                       placeholder="e.g. Ryzen 7 5700X / 16GB DDR4 3200MHz" 
                                       required 
                                       style="font-family: 'JetBrains Mono', monospace; font-size: 0.9rem;">
                            </div>

                            <!-- Component Image Upload Input -->
                            <div>
                                <label style="font-size: 0.76rem; color: #94a3b8; display: block; margin-bottom: 4px;">
                                    <i class="fa-solid fa-image"></i> Replace Photo
                                </label>
                                <input type="file" 
                                       name="comp_image_<?php echo $compId; ?>" 
                                       accept="image/*,video/*" 
                                       class="admin-form-control" 
                                       style="font-size: 0.8rem; padding: 5px;">
                            </div>

                            <!-- Delete Action Button -->
                            <div style="text-align: right;">
                                <button type="button" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="deleteComponent(<?php echo $compId; ?>, '<?php echo addslashes(escape($compName)); ?>')" 
                                        title="Delete Component" 
                                        style="padding: 8px 10px; border-radius: 6px;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Sticky / Bottom Action Bar -->
                <div style="position: sticky; bottom: 16px; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(12px); border: 1px solid var(--admin-accent); border-radius: var(--radius-md); padding: 16px 24px; margin-top: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4); z-index: 10;">
                    <div style="display: flex; align-items: center; gap: 10px; color: #cbd5e1; font-size: 0.9rem;">
                        <i class="fa-solid fa-circle-check" style="color: var(--admin-accent); font-size: 1.1rem;"></i>
                        <span>Changes made here update live on <strong>my-setup.php</strong> and <strong>index.php</strong>.</span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-weight: 700;">
                        <i class="fa-solid fa-floppy-disk"></i> Save All Specifications &amp; Images
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Hidden POST form for component deletion -->
<form id="deleteCompForm" method="POST" action="pc-setup.php" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <input type="hidden" name="delete_component" value="1">
    <input type="hidden" name="comp_id" id="deleteCompIdInput" value="">
</form>

<script>
function toggleAddPhotoForm() {
    const el = document.getElementById('addPhotoFormCard');
    if (el.style.display === 'none' || el.style.display === '') {
        el.style.display = 'block';
        el.scrollIntoView({ behavior: 'smooth' });
    } else {
        el.style.display = 'none';
    }
}

function toggleAddCompForm() {
    const el = document.getElementById('addCompFormCard');
    if (el.style.display === 'none' || el.style.display === '') {
        el.style.display = 'block';
        el.scrollIntoView({ behavior: 'smooth' });
    } else {
        el.style.display = 'none';
    }
}

function deleteComponent(id, name) {
    if (confirm('Are you sure you want to delete hardware component "' + name + '"?')) {
        document.getElementById('deleteCompIdInput').value = id;
        document.getElementById('deleteCompForm').submit();
    }
}
</script>

<style>
@media (max-width: 900px) {
    .comp-row {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
