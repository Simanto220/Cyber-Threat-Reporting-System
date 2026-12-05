<?php
// db.php - Database connection, auto-migration, session, cookie, and CSRF helpers

define('ADMIN_SESSION_TIMEOUT', 1800); // 30 minutes inactivity timeout

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dbPath = __DIR__ . '/cyber_reports.db';
        $pdo = new PDO("sqlite:" . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Auto create table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS reports (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                reporter_name TEXT NOT NULL,
                email TEXT NOT NULL,
                threat_type TEXT NOT NULL,
                threat_level TEXT NOT NULL,
                description TEXT NOT NULL,
                status TEXT NOT NULL,
                report_time TEXT NOT NULL,
                threat_url TEXT DEFAULT '',
                evidence_file TEXT DEFAULT ''
            )
        ");

        // Migrate columns if needed
        $stmt = $pdo->query("PRAGMA table_info(reports)");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);

        if (!in_array('threat_url', $columns)) {
            $pdo->exec("ALTER TABLE reports ADD COLUMN threat_url TEXT DEFAULT ''");
        }
        if (!in_array('evidence_file', $columns)) {
            $pdo->exec("ALTER TABLE reports ADD COLUMN evidence_file TEXT DEFAULT ''");
        }
    }
    return $pdo;
}

// Session helper with secure cookie parameters
function startAppSession() {
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function isAdminLoggedIn() {
    startAppSession();
    if (empty($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        return false;
    }

    if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > ADMIN_SESSION_TIMEOUT) {
        return false;
    }

    return true;
}

function requireAdminSession() {
    startAppSession();

    if (empty($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        header('Location: login.php');
        exit;
    }

    if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > ADMIN_SESSION_TIMEOUT) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();

        startAppSession();
        setFlash("Your admin session expired after 30 minutes of inactivity. Please sign in again.", "error");
        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

function setFlash($message, $type = 'success') {
    startAppSession();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash() {
    startAppSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// CSRF Helpers
function getCsrfToken() {
    startAppSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    startAppSession();
    if (!is_string($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Cookie Helpers
function setAppCookie($name, $value, $days = 30) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie($name, $value, [
        'expires' => time() + ($days * 86400),
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[$name] = $value;
}

function clearAppCookie($name) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie($name, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[$name]);
}

function getRecentReportIds() {
    if (empty($_COOKIE['cybershield_recent_ids'])) {
        return [];
    }
    $decoded = json_decode($_COOKIE['cybershield_recent_ids'], true);
    if (!is_array($decoded)) {
        return [];
    }
    $ids = [];
    foreach ($decoded as $item) {
        $id = filter_var($item, FILTER_VALIDATE_INT);
        if ($id && $id > 0) {
            $ids[] = (int)$id;
        }
    }
    return array_slice(array_values(array_unique($ids)), 0, 5);
}

function addRecentReportId($id) {
    $id = (int)$id;
    if ($id <= 0) {
        return;
    }
    $existing = getRecentReportIds();
    $updated = array_values(array_unique(array_merge([$id], $existing)));
    $updated = array_slice($updated, 0, 5);
    setAppCookie('cybershield_recent_ids', json_encode($updated), 30);
}

function clearRecentReportIds() {
    clearAppCookie('cybershield_recent_ids');
}

function getSavedReporter() {
    if (empty($_COOKIE['cybershield_reporter'])) {
        return ['name' => '', 'email' => '', 'saved' => false];
    }
    $decoded = json_decode($_COOKIE['cybershield_reporter'], true);
    if (!is_array($decoded)) {
        return ['name' => '', 'email' => '', 'saved' => false];
    }
    return [
        'name' => trim((string)($decoded['name'] ?? '')),
        'email' => trim((string)($decoded['email'] ?? '')),
        'saved' => true,
    ];
}

function saveReporterCookie($name, $email) {
    setAppCookie('cybershield_reporter', json_encode([
        'name' => $name,
        'email' => $email,
    ]), 30);
}

function clearReporterCookie() {
    clearAppCookie('cybershield_reporter');
}
