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
    $stmt = $pdo->prepare("UPDATE reports SET status = 'Resolved' WHERE id = ?");
    $stmt->execute([$id]);
    setFlash("Report marked as resolved.", "success");
}

header('Location: dashboard.php');
exit;
