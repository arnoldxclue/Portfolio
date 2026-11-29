<?php
/**
 * Database Configuration & Connection Handler
 * Uses PDO for secure prepared statements and robust error handling.
 */

// Database Credentials (Default XAMPP settings)
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'personal_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get the active PDO Database Connection
 * 
 * @return PDO|null
 */
function getDBConnection() {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // If the database does not exist, provide an actionable friendly screen
        $errorCode = $e->getCode();
        // Check if server is reachable without dbname
        try {
            $rootPdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=" . DB_CHARSET, DB_USER, DB_PASS, $options);
            // MySQL is up, but database is not yet created
            header('Content-Type: text/html; charset=utf-8');
            echo renderSetupNotice("Database 'personal_portfolio' is not yet installed.", true);
            exit;
        } catch (PDOException $rootErr) {
            // MySQL server itself is not running
            header('Content-Type: text/html; charset=utf-8');
            echo renderSetupNotice("Cannot connect to MySQL server at " . DB_HOST . ":" . DB_PORT . ". Please make sure Apache and MySQL are running in your XAMPP Control Panel.", false);
            exit;
        }
    }
}

/**
 * Render a beautiful setup helper message when MySQL/Database needs initialization
 */
function renderSetupNotice($message, $canAutoInstall = false) {
    $setupUrl = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false ? 'setup.php' : 'admin/setup.php');
    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup Required - Personal Portfolio</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                background: #070d19;
                color: #f1f5f9;
                font-family: "Outfit", sans-serif;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .notice-card {
                background: #0d1b2a;
                border: 1px solid #1e3a8a;
                border-radius: 16px;
                padding: 40px;
                max-width: 560px;
                width: 100%;
                box-shadow: 0 20px 40px rgba(0,0,0,0.4);
                text-align: center;
            }
            .icon-box {
                width: 70px;
                height: 70px;
                background: rgba(37, 99, 235, 0.2);
                border: 2px solid #38bdf8;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                font-size: 30px;
            }
            h1 { font-size: 24px; margin-bottom: 12px; color: #38bdf8; }
            p { font-size: 15px; color: #94a3b8; line-height: 1.6; margin-bottom: 24px; }
            .btn {
                display: inline-block;
                background: linear-gradient(135deg, #2563eb, #38bdf8);
                color: #ffffff;
                text-decoration: none;
                font-weight: 600;
                padding: 12px 28px;
                border-radius: 8px;
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(56, 189, 248, 0.3);
            }
            .help-steps {
                background: #08111e;
                border-radius: 8px;
                padding: 16px;
                text-align: left;
                margin-top: 20px;
                font-size: 13px;
                color: #cbd5e1;
            }
            .help-steps ol { padding-left: 20px; margin-top: 8px; }
            .help-steps li { margin-bottom: 6px; }
            code { background: #1e293b; padding: 2px 6px; border-radius: 4px; color: #38bdf8; }
        </style>
    </head>
    <body>
        <div class="notice-card">
            <div class="icon-box">⚡</div>
            <h1>Database Setup Notice</h1>
            <p>' . htmlspecialchars($message) . '</p>
            ' . ($canAutoInstall ? '<a href="' . $setupUrl . '" class="btn">Click Here to Run 1-Click Database Installer</a>' : '') . '
            <div class="help-steps">
                <strong>Quick XAMPP Troubleshooting:</strong>
                <ol>
                    <li>Open <strong>XAMPP Control Panel</strong>.</li>
                    <li>Start both <strong>Apache</strong> and <strong>MySQL</strong>.</li>
                    <li>Open <code>http://localhost/phpmyadmin</code> in your browser.</li>
                    <li>Alternatively, run the 1-Click Installer at <code>' . $setupUrl . '</code>.</li>
                </ol>
            </div>
        </div>
    </body>
    </html>';
}
