<?php
// db.php - Database connection and auto-migration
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

// Session helper with flash messages
function startAppSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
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
