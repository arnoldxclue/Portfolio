<?php
/**
 * Admin - View & Manage Contact Messages / Inquiries
 * Arnold A. Malon Jr. Portfolio
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDBConnection();
$pageTitle = 'Contact Inquiries';
$activePage = 'messages';

$error = null;
$viewMsg = null;

// Handle Delete via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Security validation failed (invalid CSRF token).');
        header('Location: messages.php');
        exit;
    }
    $delId = (int)($_POST['id'] ?? 0);
    if ($delId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
            $stmt->execute([$delId]);
            set_flash('success', "Message #{$delId} deleted successfully.");
        } catch (Exception $e) {
            set_flash('error', "Delete failed: " . $e->getMessage());
        }
    }
    header('Location: messages.php');
    exit;
}

// Handle Mark As Read / Unread
if (isset($_GET['toggle_read'])) {
    $msgId = (int)$_GET['toggle_read'];
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = IF(is_read = 1, 0, 1) WHERE id = ?");
        $stmt->execute([$msgId]);
        header('Location: messages.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle View Single Message Detail
if (isset($_GET['view'])) {
    $viewId = (int)$_GET['view'];
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->execute([$viewId]);
    $viewMsg = $stmt->fetch();

    if ($viewMsg && !$viewMsg['is_read']) {
        $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$viewId]);
        $viewMsg['is_read'] = 1;
    }
}

$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
$flash = get_flash();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="admin-page-title">
                <i class="fa-solid fa-envelope" style="color: var(--admin-accent);"></i>
                <span>Contact Messages &amp; Inquiries</span>
            </div>
        </div>
        <div class="admin-user-pill">
            <span style="font-size: 0.88rem; color: var(--admin-muted);">
                Total Messages: <strong><?php echo count($messages); ?></strong>
            </span>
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

        <?php if ($viewMsg): ?>
            <!-- Detailed Message Viewer -->
            <div class="card-box" style="border: 2px solid var(--admin-accent);">
                <div class="card-box-header">
                    <div class="card-box-title">
                        <i class="fa-solid fa-envelope-open" style="color: var(--admin-accent);"></i>
                        <span>Message from <?php echo escape($viewMsg['name']); ?></span>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="mailto:<?php echo escape($viewMsg['email']); ?>?subject=Re: <?php echo urlencode($viewMsg['subject']); ?>" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-reply"></i> Reply via Email
                        </a>
                        <a href="messages.php" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-arrow-left"></i> Back to Messages
                        </a>
                    </div>
                </div>

                <div style="background: #060910; border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px; margin-bottom: 20px;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 14px;">
                        <div>
                            <span style="color: var(--admin-muted); font-size: 0.78rem; text-transform: uppercase;">Sender:</span>
                            <div style="font-weight: 700; color: #fff; font-size: 1.05rem;"><?php echo escape($viewMsg['name']); ?></div>
                        </div>
                        <div>
                            <span style="color: var(--admin-muted); font-size: 0.78rem; text-transform: uppercase;">Email:</span>
                            <div>
                                <a href="mailto:<?php echo escape($viewMsg['email']); ?>" style="color: var(--admin-accent);">
                                    <?php echo escape($viewMsg['email']); ?>
                                </a>
                            </div>
                        </div>
                        <div>
                            <span style="color: var(--admin-muted); font-size: 0.78rem; text-transform: uppercase;">Date:</span>
                            <div style="color: #cbd5e1;"><?php echo date('M d, Y h:i A', strtotime($viewMsg['created_at'])); ?></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 12px;">
                        <span style="color: var(--admin-muted); font-size: 0.78rem; text-transform: uppercase;">Subject:</span>
                        <div style="font-size: 1.1rem; font-weight: 700; color: #fff;"><?php echo escape($viewMsg['subject']); ?></div>
                    </div>

                    <div style="margin-top: 14px;">
                        <span style="color: var(--admin-muted); font-size: 0.78rem; text-transform: uppercase; display: block; margin-bottom: 8px;">Message Content:</span>
                        <div style="background: #0f1522; border-radius: 8px; padding: 18px; color: #f1f5f9; line-height: 1.8; white-space: pre-wrap; font-size: 0.95rem;"><?php echo escape($viewMsg['message']); ?></div>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="messages.php?toggle_read=<?php echo (int)$viewMsg['id']; ?>" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-envelope"></i> Mark as Unread
                    </a>

                    <form method="POST" action="messages.php" onsubmit="return confirm('Delete this message permanently?');">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int)$viewMsg['id']; ?>">
                        <button type="submit" class="btn btn-outline btn-sm" style="color: #f87171; border-color: #f87171;">
                            <i class="fa-solid fa-trash"></i> Delete Message
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Messages Table Card -->
        <div class="card-box">
            <div class="card-box-header">
                <div class="card-box-title">
                    <i class="fa-solid fa-inbox" style="color: var(--admin-accent);"></i>
                    <span>Inbox Messages</span>
                </div>
            </div>

            <?php if (empty($messages)): ?>
                <div style="text-align: center; padding: 50px 20px; color: var(--admin-muted);">
                    <i class="fa-regular fa-envelope-open fa-3x" style="margin-bottom: 14px; opacity: 0.4;"></i>
                    <p style="font-size: 1rem;">No contact messages received yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Status</th>
                                <th>Sender</th>
                                <th>Subject</th>
                                <th style="width: 140px;">Date</th>
                                <th style="width: 100px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $m): ?>
                                <tr style="<?php echo !$m['is_read'] ? 'background: rgba(59, 130, 246, 0.08); font-weight: 600;' : ''; ?>">
                                    <td>
                                        <?php if ($m['is_read']): ?>
                                            <span class="table-badge" style="background: rgba(148,163,184,0.15); color: #94a3b8;">Read</span>
                                        <?php else: ?>
                                            <span class="table-badge" style="background: rgba(239,68,68,0.25); color: #f87171;">New</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong style="color: #fff;"><?php echo escape($m['name']); ?></strong><br>
                                        <small style="color: var(--admin-muted);"><?php echo escape($m['email']); ?></small>
                                    </td>
                                    <td>
                                        <a href="messages.php?view=<?php echo (int)$m['id']; ?>" style="color: <?php echo !$m['is_read'] ? 'var(--admin-accent)' : '#cbd5e1'; ?>;">
                                            <?php echo escape($m['subject']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <small style="color: var(--admin-muted);"><?php echo date('M d, Y h:i A', strtotime($m['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <div class="table-actions" style="justify-content: center;">
                                            <a href="messages.php?view=<?php echo (int)$m['id']; ?>" class="btn-action edit" title="Read Message">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="messages.php?toggle_read=<?php echo (int)$m['id']; ?>" class="btn-action edit" title="Toggle Read/Unread">
                                                <i class="fa-solid <?php echo $m['is_read'] ? 'fa-envelope' : 'fa-envelope-open'; ?>"></i>
                                            </a>
                                            <form method="POST" action="messages.php" style="display:inline;" onsubmit="return confirm('Delete message from <?php echo escape($m['name']); ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo (int)$m['id']; ?>">
                                                <button type="submit" class="btn-action delete" title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
