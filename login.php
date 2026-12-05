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
    <title>CyberShield — Admin Login</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="index.php" class="brand">
            <div class="brand-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9.5 12l2 2 4-4"/>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-name">CyberShield SOC</span>
                <span class="brand-sub">Threat Reporting Portal</span>
            </div>
        </a>

        <nav class="nav-links" aria-label="Primary Navigation">
            <a class="nav-link" href="index.php">Report Threat</a>
            <a class="nav-link" href="track.php">Track Report</a>
            <a class="nav-link active" href="login.php">Admin Login</a>
        </nav>
    </div>
</header>

<main class="auth-wrap">
    <section class="auth-card">
        <div class="auth-header">
            <div class="auth-emblem" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h1>SOC Admin Portal</h1>
            <p>Sign in to review, triage, and resolve incident reports</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert error" role="alert">
                <div class="alert-body">
                    <span>!</span>
                    <span><?= htmlspecialchars($message) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" type="text" name="username" placeholder="Enter admin username" autocomplete="username" required>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" for="password">Password</label>
                <div class="password-field">
                    <input class="form-control" id="password" type="password" name="password" placeholder="Enter password" autocomplete="current-password" required style="padding-right: 60px;">
                    <button type="button" class="password-toggle" id="toggle-pw" aria-label="Show password">Show</button>
                </div>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Sign In to Dashboard</button>
        </form>

        <div class="auth-footer">
            <a href="index.php">&larr; Back to Public Threat Portal</a>
        </div>
    </section>
</main>

<script>
    const pwInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-pw');
    if (pwInput && toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
        });
    }
</script>
</body>
</html>
