<?php
/**
 * Admin Authentication - Login Portal
 * Arnold A. Malon Jr. Portfolio
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already authenticated
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security session expired. Please refresh and try again.';
    } else {
        $username = clean_input($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            try {
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_user'] = $user['username'];

                    set_flash('success', "Welcome back, {$user['username']}!");
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Invalid username or password.';
                }
            } catch (Exception $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Arnold A. Malon Jr. Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        body {
            background-color: #090c13;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Outfit', sans-serif;
        }
        .login-card {
            background: #101522;
            border: 1px solid #1a2333;
            border-radius: 18px;
            max-width: 440px;
            width: 100%;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
        .login-icon-box {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: rgba(59, 130, 246, 0.15);
            border: 2px solid #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #3b82f6;
        }
        .credentials-pill {
            background: #060910;
            border: 1px solid #1a2333;
            border-radius: 10px;
            padding: 12px;
            margin-top: 24px;
            font-size: 13px;
            color: #94a3b8;
            text-align: center;
        }
        .credentials-pill strong {
            color: #38bdf8;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 26px;">
            <div class="login-icon-box">
                <i class="fa-solid fa-terminal"></i>
            </div>
            <h1 style="font-size: 1.55rem; color: #fff; font-weight: 700; margin-bottom: 6px;">Admin Access</h1>
            <p style="color: #94a3b8; font-size: 0.9rem;">Arnold A. Malon Jr. Portfolio</p>
        </div>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-error" style="margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="admin-form-group">
                <label for="username" class="admin-form-label">
                    <i class="fa-solid fa-user" style="color: #38bdf8; margin-right: 6px;"></i> Username
                </label>
                <input type="text" id="username" name="username" class="admin-form-control" placeholder="Enter username" required autofocus>
            </div>

            <div class="admin-form-group" style="margin-bottom: 24px;">
                <label for="password" class="admin-form-label">
                    <i class="fa-solid fa-lock" style="color: #38bdf8; margin-right: 6px;"></i> Password
                </label>
                <input type="password" id="password" name="password" class="admin-form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px; font-weight: 600;">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard
            </button>
        </form>

        <div class="credentials-pill">
            <div><i class="fa-solid fa-key" style="margin-right: 4px;"></i> Demo Credentials:</div>
            <div style="margin-top: 4px;">Username: <strong>admin</strong> &bull; Password: <strong>admin123</strong></div>
        </div>

        <div style="text-align: center; margin-top: 22px;">
            <a href="../index.php" style="color: #64748b; font-size: 0.88rem; text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Return to Public Portfolio
            </a>
        </div>
    </div>
</body>
</html>
