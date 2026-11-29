<?php
/**
 * Admin - Manage Portfolio Content (Complete CRUD)
 * Main Content Table: portfolio
 * Operations: CREATE, READ, UPDATE, DELETE (POST-protected)
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDBConnection();
$pageTitle = 'Manage Portfolio Content';
$activePage = 'portfolio';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editItem = null;
$error = null;

// Categories for Arnold's portfolio
$categories = [
    'About Me',
    'Technical Skills',
    'Projects',
    'My Setup',
    'Career Goals',
    'Other'
];

// -------------------------------------------------------------
// Handle DELETE via POST only (Requirement 14)
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: portfolio.php');
        exit;
    }

    $deleteId = (int)($_POST['id'] ?? 0);
    if ($deleteId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
            $stmt->execute([$deleteId]);
            set_flash('success', "Portfolio item #{$deleteId} deleted successfully.");
        } catch (Exception $e) {
            set_flash('error', "Failed to delete item: " . $e->getMessage());
        }
    } else {
        set_flash('error', "Invalid ID for deletion.");
    }
    header('Location: portfolio.php');
    exit;
}

// -------------------------------------------------------------
// Handle CREATE and UPDATE via POST
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_portfolio'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security validation failed (invalid CSRF token).';
    } else {
        $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $title       = clean_input($_POST['title'] ?? '');
        $category    = clean_input($_POST['category'] ?? '');
        $description = clean_input($_POST['description'] ?? '');
        $currentImage= clean_input($_POST['current_image'] ?? '');
        $imagePath   = $currentImage;

    // Validation
    if (empty($title)) {
        $error = 'Please provide a title.';
    } elseif (empty($category)) {
        $error = 'Please select a category.';
    } elseif (empty($description)) {
        $error = 'Please provide description content.';
    } else {
        // Handle image upload if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = upload_secure_file($_FILES['image'], 'assets/uploads/projects');
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $error = 'Image upload error: ' . $uploadResult['error'];
            }
        }

        if (!$error) {
            try {
                if ($id > 0) {
                    // UPDATE operation with prepared statement and ID condition
                    $stmt = $pdo->prepare("UPDATE portfolio SET title = ?, category = ?, description = ?, image = ? WHERE id = ?");
                    $stmt->execute([$title, $category, $description, $imagePath, $id]);
                    set_flash('success', "Portfolio content '{$title}' updated successfully.");
                } else {
                    // CREATE operation with prepared statement
                    $stmt = $pdo->prepare("INSERT INTO portfolio (title, category, description, image, created_at) VALUES (?, ?, ?, ?, NOW())");
                    $stmt->execute([$title, $category, $description, $imagePath]);
                    set_flash('success', "New portfolio content '{$title}' added successfully.");
                }
                header('Location: portfolio.php');
                exit;
            } catch (Exception $e) {
                $error = 'Database operation failed: ' . $e->getMessage();
            }
        }
    }
}
}

// -------------------------------------------------------------
// Fetch item for EDIT
// -------------------------------------------------------------
if ($action === 'edit' && $editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
    if (!$editItem) {
        set_flash('error', "Portfolio item not found.");
        header('Location: portfolio.php');
        exit;
    }
}

// -------------------------------------------------------------
// Fetch all items for READ
// -------------------------------------------------------------
$portfolioItems = $pdo->query("SELECT * FROM portfolio ORDER BY id ASC")->fetchAll();
$flash = get_flash();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="admin-page-title">
                <i class="fa-solid fa-layer-group" style="color: var(--admin-accent);"></i>
                <span>Portfolio Content Management (CRUD)</span>
            </div>
        </div>
        <div class="admin-user-pill">
            <a href="portfolio.php?action=add" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Add New Content
            </a>
            <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-eye"></i> View Live Site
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

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- ==============================================================
                 CREATE / UPDATE FORM
                 ============================================================== -->
            <div class="card-box">
                <div class="card-box-header">
                    <div class="card-box-title">
                        <i class="fa-solid <?php echo $action === 'edit' ? 'fa-pen-to-square' : 'fa-plus-circle'; ?>" style="color: var(--admin-accent);"></i>
                        <span><?php echo $action === 'edit' ? 'Edit Portfolio Content' : 'Add New Portfolio Content'; ?></span>
                    </div>
                    <a href="portfolio.php" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-arrow-left"></i> Cancel and Return
                    </a>
                </div>

                <form method="POST" action="portfolio.php" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="save_portfolio" value="1">
                    <?php if ($editItem): ?>
                        <input type="hidden" name="id" value="<?php echo (int)$editItem['id']; ?>">
                        <input type="hidden" name="current_image" value="<?php echo escape($editItem['image']); ?>">
                    <?php endif; ?>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Content Title *</label>
                            <input type="text" name="title" class="admin-form-control" placeholder="e.g. PrivARcy Thesis Project" value="<?php echo escape($editItem['title'] ?? ''); ?>" required>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Category *</label>
                            <select name="category" class="admin-form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo escape($cat); ?>" <?php echo (isset($editItem['category']) && $editItem['category'] === $cat) ? 'selected' : ''; ?>>
                                        <?php echo escape($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label">Description Content *</label>
                        <textarea name="description" class="admin-form-control" rows="8" placeholder="Detailed content for this portfolio record..." required><?php echo escape($editItem['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-form-label">Attached Image / Screenshot</label>
                        <div class="image-preview-wrap">
                            <div class="image-preview-thumb" style="width: 65px; height: 80px;">
                                <?php 
                                $previewMedia = $editItem['image'] ?? 'assets/images/placeholder-attachment.jpg';
                                if (is_video_file($previewMedia)): 
                                ?>
                                    <video id="portfolioPreview" src="../<?php echo escape($previewMedia); ?>" style="width: 100%; height: 100%; object-fit: cover;" controls muted playsinline></video>
                                <?php else: ?>
                                    <img id="portfolioPreview" src="../<?php echo escape($previewMedia); ?>" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php endif; ?>
                            </div>
                            <div style="flex-grow: 1;">
                                <input type="file" name="image" class="admin-form-control" accept="image/*,video/*" onchange="previewImageInput(this, 'portfolioPreview')">
                                <small style="color: var(--admin-muted); display: block; margin-top: 6px;">Supported: All image &amp; video formats (JPG, PNG, WEBP, GIF, AVIF, MP4, MOV, etc.). Max file size: 50MB.</small>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                        <a href="portfolio.php" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> <?php echo $action === 'edit' ? 'Save Changes' : 'Create Record'; ?>
                        </button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <!-- ==============================================================
                 READ TABLE (VIEW ALL PORTFOLIO ITEMS)
                 ============================================================== -->
            <div class="card-box">
                <div class="card-box-header">
                    <div class="card-box-title">
                        <i class="fa-solid fa-database" style="color: var(--admin-accent);"></i>
                        <span>Main Content Records: `portfolio` Table (<?php echo count($portfolioItems); ?> items)</span>
                    </div>
                    <a href="portfolio.php?action=add" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus"></i> Add New Record
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th style="width: 90px;">Image</th>
                                <th>Title</th>
                                <th style="width: 140px;">Category</th>
                                <th>Description Snippet</th>
                                <th style="width: 110px;">Date</th>
                                <th style="width: 100px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($portfolioItems)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                                        No portfolio items found. Click "Add New Record" to create one.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($portfolioItems as $item): ?>
                                    <tr>
                                        <td><strong>#<?php echo (int)$item['id']; ?></strong></td>
                                        <td>
                                            <div style="width: 70px; height: 48px; border-radius: 6px; overflow: hidden; border: 1px solid var(--admin-border); background: #060910;">
                                                <img src="../<?php echo escape($item['image'] ?: 'assets/images/placeholder-attachment.jpg'); ?>" alt="Thumbnail" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: #fff; font-size: 0.95rem;"><?php echo escape($item['title']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="table-badge"><?php echo escape($item['category']); ?></span>
                                        </td>
                                        <td>
                                            <div style="max-width: 380px; font-size: 0.86rem; color: var(--admin-muted); overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                                <?php echo escape($item['description']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <small style="color: var(--admin-muted);"><?php echo date('M d, Y', strtotime($item['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="table-actions" style="justify-content: center;">
                                                <!-- Edit Button -->
                                                <a href="portfolio.php?action=edit&id=<?php echo (int)$item['id']; ?>" class="btn-action edit" title="Edit this record">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>

                                                <!-- Delete Form (POST-Protected per Requirement 14) -->
                                                <form method="POST" action="portfolio.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this portfolio record (#<?php echo (int)$item['id']; ?>)?');">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                                    <button type="submit" class="btn-action delete" title="Delete this record">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
