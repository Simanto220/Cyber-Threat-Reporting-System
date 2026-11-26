<?php
require_once __DIR__ . '/db.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Threat Reporting System</title>
    <style>
        body { margin:0; font-family:Arial, sans-serif; background:#0f172a; color:white; }
        .container { width:85%; max-width:900px; margin:auto; padding:30px; }
        .box { background:#1e293b; padding:25px; border-radius:12px; margin-bottom:25px; box-shadow:0 5px 20px #000; }
        h1, h2 { color:#38bdf8; }
        label { display:block; margin-top:12px; font-weight:bold; font-size:14px; color:#cbd5e1; }
        input, select, textarea {
            width:100%; box-sizing:border-box; padding:12px; margin:8px 0 15px;
            border-radius:8px; border:none; background:#334155; color:white; font-size:14px;
        }
        textarea { height:110px; resize:vertical; }
        button, .btn {
            background:#2563eb; color:white; padding:10px 18px;
            border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-size:14px;
            display:inline-block;
        }
        button:hover, .btn:hover { background:#1d4ed8; }
        .nav { text-align:right; margin-bottom:15px; }
        .success { background:#166534; padding:12px; border-radius:8px; margin-bottom:15px; color:#dcfce7; }
        .error { background:#991b1b; padding:12px; border-radius:8px; margin-bottom:15px; color:#fee2e2; }
        .info { color:#cbd5e1; line-height:1.6; }
    </style>
</head>
<body>
<div class="container">

    <div class="nav">
        <a class="btn" href="track.php" style="background:#0284c7; margin-right:8px;">🔍 Track Report</a>
        <a class="btn" href="login.php">Admin Login</a>
    </div>

    <?php if ($flash): ?>
        <div class="<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <div class="box">
        <h1>Cyber Threat Reporting System</h1>
        <p class="info">
            This web application helps users report cyber threats such as phishing websites,
            malware links, suspicious emails, fake login pages, and unknown cyber attacks.
        </p>
    </div>

    <div class="box">
        <h2>Submit Cyber Threat Report</h2>

        <form method="POST" action="submit.php" enctype="multipart/form-data">
            <label>Reporter Name</label>
            <input type="text" name="reporter_name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>

            <label>Threat Type</label>
            <select name="threat_type" required>
                <option value="">Select Threat Type</option>
                <option value="Phishing Website">Phishing Website</option>
                <option value="Malware Link">Malware Link</option>
                <option value="Suspicious Email">Suspicious Email</option>
                <option value="Fake Login Page">Fake Login Page</option>
                <option value="Unknown Threat">Unknown Threat</option>
            </select>

            <label>Threat Level</label>
            <select name="threat_level" required>
                <option value="">Select Threat Level</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>

            <label>Threat / Suspicious Link (Optional)</label>
            <input type="text" name="threat_url" placeholder="e.g. http://fake-login-bank.xyz">

            <label>Evidence Screenshot / File (Optional)</label>
            <input type="file" name="evidence_file" accept="image/*,.pdf" style="background:#334155; padding:10px;">

            <label>Description</label>
            <textarea name="description" minlength="10" placeholder="Write at least 10 characters about the threat..." required></textarea>

            <button type="submit">Submit Report</button>
        </form>
    </div>

</div>
</body>
</html>
