<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$reporter_name = trim($_POST['reporter_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$threat_type = trim($_POST['threat_type'] ?? '');
$threat_level = trim($_POST['threat_level'] ?? '');
$threat_url = trim($_POST['threat_url'] ?? '');
$description = trim($_POST['description'] ?? '');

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

    if (in_array($ext, $allowed) && $file['size'] <= 16 * 1024 * 1024) {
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

    $newId = $pdo->lastInsertId();
    setFlash("Report submitted successfully! Your Tracking ID is #{$newId}. You can track status anytime using 'Track Report'.", "success");
} catch (Exception $e) {
    setFlash("Failed to submit report. Error: " . $e->getMessage(), "error");
}

header('Location: index.php');
exit;
