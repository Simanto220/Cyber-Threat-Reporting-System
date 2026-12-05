<?php
require_once __DIR__ . '/db.php';
requireAdminSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash("Invalid request or expired session token.", "error");
    header('Location: dashboard.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT evidence_file FROM reports WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && !empty($row['evidence_file'])) {
        $filePath = __DIR__ . '/static/uploads/' . $row['evidence_file'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->execute([$id]);
    setFlash("Report deleted successfully.", "success");
}

header('Location: dashboard.php');
exit;
