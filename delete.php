<?php
require_once __DIR__ . '/db.php';
startAppSession();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $pdo = getDB();
    // Optional: remove evidence file if exists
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
