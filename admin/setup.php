<?php
/**
 * 1-Click Database Setup & Migrator
 * Automatically creates the personal_portfolio database and seeds tables for Arnold A. Malon Jr.
 */

define('SETUP_DB_HOST', 'localhost');
define('SETUP_DB_PORT', '3306');
define('SETUP_DB_NAME', 'personal_portfolio');
define('SETUP_DB_USER', 'root');
define('SETUP_DB_PASS', '');

$success = false;
$error = null;
$log = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'install') {
    try {
        $dsn = "mysql:host=" . SETUP_DB_HOST . ";port=" . SETUP_DB_PORT . ";charset=utf8mb4";
        $pdo = new PDO($dsn, SETUP_DB_USER, SETUP_DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $log[] = "Connected to MySQL server on " . SETUP_DB_HOST . ":" . SETUP_DB_PORT;

        $sqlPath = __DIR__ . '/../database/personal_portfolio.sql';
        if (!file_exists($sqlPath)) {
            throw new Exception("SQL file not found at " . $sqlPath);
        }

        $sql = file_get_contents($sqlPath);
        $log[] = "Loaded SQL schema file from database/personal_portfolio.sql";

        $pdo->exec($sql);
        $log[] = "Successfully created personal_portfolio database and seeded all tables!";
        $success = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1-Click Database Setup - Arnold A. Malon Jr. Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0a0d14;
            --bg-card: #101522;
            --accent: #38bdf8;
            --accent-blue: #3b82f6;
            --text-primary: #f8fafc;
            --text-muted: #94a3b8;
            --border: #1e293b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }
        .setup-container {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            max-width: 650px;
            width: 100%;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .header-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.15);
            border: 2px solid var(--accent-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--accent-blue);
            margin-bottom: 16px;
        }
        h1 { font-size: 24px; font-weight: 700; color: #fff; margin-bottom: 8px; }
        p.subtitle { color: var(--text-muted); font-size: 14px; }
        .info-box {
            background: #060910;
            border: 1px solid #1a2333;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 12px;
            font-size: 14px;
        }
        .info-item {
            color: var(--text-muted);
        }
        .info-item strong {
            color: #e2e8f0;
            display: block;
            margin-bottom: 2px;
        }
        .btn-install {
            width: 100%;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent));
            color: #fff;
            border: none;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.25s ease;
        }
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
        }
        .alert {
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #34d399;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171;
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        .btn-link {
            flex: 1;
            text-align: center;
            padding: 12px;
            background: #1e293b;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-link.primary {
            background: var(--accent-blue);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="header">
            <div class="header-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <h1>Database Initializer</h1>
            <p class="subtitle">Arnold A. Malon Jr. – Personal Portfolio Website</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check fa-lg"></i>
                <div>
                    <strong>Setup Completed Successfully!</strong><br>
                    Database <code>personal_portfolio</code> has been created with the <code>users</code>, <code>portfolio</code>, <code>pc_setup</code>, <code>achievements</code>, and <code>contact_messages</code> tables.
                </div>
            </div>

            <div class="info-box">
                <strong style="color:var(--accent); display:block; margin-bottom:10px;">Admin Credentials:</strong>
                <div class="info-grid">
                    <div class="info-item"><strong>Username:</strong> admin</div>
                    <div class="info-item"><strong>Password:</strong> admin123</div>
                    <div class="info-item"><strong>Database:</strong> personal_portfolio</div>
                    <div class="info-item"><strong>Host:</strong> localhost:3306</div>
                </div>
            </div>

            <div class="btn-group">
                <a href="../index.php" class="btn-link primary"><i class="fa-solid fa-globe"></i> View Website</a>
                <a href="login.php" class="btn-link"><i class="fa-solid fa-lock"></i> Go to Admin Login</a>
            </div>

        <?php else: ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-triangle-exclamation fa-lg"></i>
                    <div>
                        <strong>Installation Error:</strong><br>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <strong style="color:var(--accent);">Database Setup Configuration:</strong>
                <div class="info-grid">
                    <div class="info-item"><strong>Host:</strong> <?php echo SETUP_DB_HOST; ?>:<?php echo SETUP_DB_PORT; ?></div>
                    <div class="info-item"><strong>Database Name:</strong> <?php echo SETUP_DB_NAME; ?></div>
                    <div class="info-item"><strong>Admin User:</strong> admin</div>
                    <div class="info-item"><strong>Default Password:</strong> admin123</div>
                </div>
            </div>

            <p style="color: #94a3b8; font-size: 14px; margin-bottom: 20px; line-height: 1.6;">
                Click below to initialize the database tables and seed genuine portfolio content for Arnold A. Malon Jr. (BSCS 4-B).
            </p>

            <form method="POST">
                <input type="hidden" name="action" value="install">
                <button type="submit" class="btn-install">
                    <i class="fa-solid fa-bolt"></i> Run 1-Click Database Setup
                </button>
            </form>

            <div style="text-align: center; margin-top: 18px;">
                <a href="../index.php" style="color: #64748b; font-size: 13px; text-decoration: none;">
                    <i class="fa-solid fa-arrow-left"></i> Return to Homepage
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
