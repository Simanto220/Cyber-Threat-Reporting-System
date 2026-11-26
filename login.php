<?php
require_once __DIR__ . '/db.php';
startAppSession();

if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === '12345') {
        $_SESSION['admin'] = true;
        setFlash("Admin logged in successfully.", "success");
        header('Location: dashboard.php');
        exit;
    } else {
        $message = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { background:#0f172a; font-family:Arial, sans-serif; color:white; margin:0; }
        .box { width:420px; box-sizing:border-box; margin:100px auto; background:#1e293b; padding:30px; border-radius:12px; box-shadow:0 5px 20px #000; }
        h2 { color:#38bdf8; margin-top:0; }
        input { width:100%; box-sizing:border-box; padding:12px; margin:10px 0; border:none; border-radius:8px; background:#334155; color:white; font-size:14px; }
        button, .btn { background:#2563eb; color:white; padding:10px 18px; border:none; border-radius:8px; text-decoration:none; cursor:pointer; font-size:14px; }
        button:hover { background:#1d4ed8; }
        .error { color:#f87171; margin-top:10px; }
        a { color:#38bdf8; text-decoration:none; font-size:14px; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="box">
    <h2>Admin Login</h2>

    <form method="POST" action="login.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($message !== ''): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <div style="margin-top:15px;">
        <a href="index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
