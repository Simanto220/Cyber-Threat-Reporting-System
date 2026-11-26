<?php
require_once __DIR__ . '/db.php';

$query = trim($_GET['query'] ?? '');
$reports = [];

if ($query !== '') {
    $pdo = getDB();
    $cleanId = ltrim($query, '#');
    if (ctype_digit($cleanId)) {
        $stmt = $pdo->prepare("
            SELECT id, reporter_name, email, threat_type, threat_level, description, status, report_time, threat_url, evidence_file
            FROM reports WHERE id = ?
        ");
        $stmt->execute([(int)$cleanId]);
    } else {
        $stmt = $pdo->prepare("
            SELECT id, reporter_name, email, threat_type, threat_level, description, status, report_time, threat_url, evidence_file
            FROM reports WHERE email LIKE ? OR threat_url LIKE ? ORDER BY id DESC
        ");
        $stmt->execute(["%$query%", "%$query%"]);
    }
    $reports = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Threat Report Status</title>
    <style>
        body { margin:0; font-family:Arial, sans-serif; background:#0f172a; color:white; }
        .container { width:80%; max-width:900px; margin:auto; padding:30px; }
        .box { background:#1e293b; padding:25px; border-radius:12px; margin-bottom:25px; box-shadow:0 5px 20px #000; }
        h1, h2 { color:#38bdf8; }
        input {
            width:70%; box-sizing:border-box; padding:12px; margin:8px 0 15px;
            border-radius:8px; border:none; background:#334155; color:white; font-size:15px;
        }
        button, .btn {
            background:#2563eb; color:white; padding:12px 20px;
            border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-size:15px;
            display:inline-block;
        }
        button:hover, .btn:hover { background:#1d4ed8; }
        .nav { text-align:right; margin-bottom:15px; }
        .report-card {
            background:#0f172a; border:1px solid #334155; border-radius:10px; padding:20px; margin-top:15px;
        }
        .badge {
            display:inline-block; padding:6px 14px; border-radius:6px; font-weight:bold; font-size:13px;
        }
        .badge-pending { background:#854d0e; color:#fef08a; }
        .badge-resolved { background:#166534; color:#bbf7d0; }
        .meta { color:#94a3b8; font-size:13px; margin:8px 0; }
        .info { color:#cbd5e1; line-height:1.6; }
    </style>
</head>
<body>
<div class="container">

    <div class="nav">
        <a class="btn" href="index.php">🏠 Home</a>
        <a class="btn" href="login.php">Admin Login</a>
    </div>

    <div class="box">
        <h1>🔍 Track Threat Report Status</h1>
        <p class="info">
            Enter your <b>Email Address</b> or <b>Report ID</b> to check if your submitted cyber threat report has been reviewed and resolved by our security response team.
        </p>

        <form method="GET" action="track.php" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="text" name="query" placeholder="Enter Email Address (e.g. user@gmail.com) or Report ID (e.g. 1)" value="<?= htmlspecialchars($query) ?>" required style="flex:1;">
            <button type="submit">Check Status</button>
        </form>
    </div>

    <?php if ($query !== ''): ?>
        <div class="box">
            <h2>Tracking Results for "<?= htmlspecialchars($query) ?>"</h2>

            <?php if (count($reports) === 0): ?>
                <p style="color:#f87171;">⚠️ No report found matching this Email or Report ID. Please check the information and try again.</p>
            <?php else: ?>
                <?php foreach ($reports as $r): ?>
                <div class="report-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                        <h3 style="margin:0; color:#38bdf8;">Report #<?= htmlspecialchars($r['id']) ?> - <?= htmlspecialchars($r['threat_type']) ?></h3>
                        <?php if ($r['status'] === 'Resolved'): ?>
                            <span class="badge badge-resolved">✅ Resolved - Threat Mitigated</span>
                        <?php else: ?>
                            <span class="badge badge-pending">⏳ Pending - Under Security Investigation</span>
                        <?php endif; ?>
                    </div>
                    <div class="meta">
                        <span><b>Reporter:</b> <?= htmlspecialchars($r['reporter_name']) ?></span> |
                        <span><b>Email:</b> <?= htmlspecialchars($r['email']) ?></span> |
                        <span><b>Threat Level:</b> <?= htmlspecialchars($r['threat_level']) ?></span> |
                        <span><b>Reported At:</b> <?= htmlspecialchars($r['report_time']) ?></span>
                    </div>
                    <?php if (!empty($r['threat_url'])): ?>
                        <div class="meta"><b>Reported Link:</b> <span style="color:#38bdf8;"><?= htmlspecialchars($r['threat_url']) ?></span></div>
                    <?php endif; ?>
                    <p style="margin:10px 0 0; color:#e2e8f0; font-size:14px; background:#1e293b; padding:12px; border-radius:6px; line-height:1.5;">
                        <b>Description:</b> <?= htmlspecialchars($r['description']) ?>
                    </p>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
