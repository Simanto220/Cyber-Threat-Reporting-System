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
    $stmt = $pdo->prepare("UPDATE reports SET status = 'Resolved' WHERE id = ?");
    $stmt->execute([$id]);
    setFlash("Report marked as resolved.", "success");
}

header('Location: dashboard.php');
exit;
