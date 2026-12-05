<?php
require_once __DIR__ . '/db.php';
startAppSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash("Invalid or expired form session. Please submit your report again.", "error");
    header('Location: index.php');
    exit;
}

$reporter_name = trim($_POST['reporter_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$threat_type = trim($_POST['threat_type'] ?? '');
$threat_level = trim($_POST['threat_level'] ?? '');
$threat_url = trim($_POST['threat_url'] ?? '');
$description = trim($_POST['description'] ?? '');
$remember_reporter = isset($_POST['remember_reporter']) && $_POST['remember_reporter'] === '1';

if ($reporter_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash("Please enter a valid name and email address.", "error");
    header('Location: index.php');
    exit;
}

$allowedTypes = ['Phishing Website', 'Malware Link', 'Suspicious Email', 'Fake Login Page', 'Unknown Threat'];
$allowedLevels = ['Low', 'Medium', 'High'];
if (!in_array($threat_type, $allowedTypes, true) || !in_array($threat_level, $allowedLevels, true)) {
    setFlash("Please select a valid threat type and severity level.", "error");
    header('Location: index.php');
    exit;
}

if (strlen($description) < 10) {
    setFlash("Description must be at least 10 characters.", "error");
    header('Location: index.php');
    exit;
}

$evidence_filename = '';
if (isset($_FILES['evidence_file']) && $_FILES['evidence_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/static/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $file = $_FILES['evidence_file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'pdf'];

    if (in_array($ext, $allowed, true) && $file['size'] <= 16 * 1024 * 1024) {
        $cleanName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
        $timestamp = date('YmdHis');
        $evidence_filename = $timestamp . '_' . $cleanName . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $uploadDir . $evidence_filename);
    }
}

$status = 'Pending';
$report_time = date('Y-m-d H:i:s');

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO reports
        (reporter_name, email, threat_type, threat_level, description, status, report_time, threat_url, evidence_file)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $reporter_name,
        $email,
        $threat_type,
        $threat_level,
        $description,
        $status,
        $report_time,
        $threat_url,
        $evidence_filename
    ]);

    $newId = (int)$pdo->lastInsertId();

    // Save recent tracking ID in cookie and optionally remember reporter info
    addRecentReportId($newId);
    if ($remember_reporter) {
        saveReporterCookie($reporter_name, $email);
    } else {
        clearReporterCookie();
    }

    setFlash("Report submitted successfully! Your Tracking ID is #{$newId}. You can track status anytime using 'Track Report'.", "success");
} catch (Exception $e) {
    setFlash("Failed to submit report. Error: " . $e->getMessage(), "error");
}

header('Location: index.php');
exit;
