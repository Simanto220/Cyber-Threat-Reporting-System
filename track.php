<?php
require_once __DIR__ . '/db.php';
startAppSession();

if (isset($_GET['clear_history']) && $_GET['clear_history'] === '1') {
    clearRecentReportIds();
    setFlash("Recent tracking history cleared from cookies.", "success");
    header('Location: track.php');
    exit;
}

$flash = getFlash();
$recentIds = getRecentReportIds();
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
    <title>CyberShield — Track Threat Report Status</title>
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
            <a class="nav-link active" href="track.php">Track Report</a>
            <a class="nav-link nav-cta" href="login.php">Admin Login</a>
        </nav>
    </div>
</header>

<main class="page-wrap narrow">

    <?php if ($flash): ?>
        <div class="alert <?= htmlspecialchars($flash['type']) ?>" role="alert">
            <div class="alert-body">
                <span><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
        </div>
    <?php endif; ?>

    <section class="card" style="margin-bottom: 24px;">
        <div class="eyebrow" style="margin-bottom: 14px;">Live Case Lookup</div>
        <h1 class="card-title" style="font-size: 24px;">Track Threat Report Status</h1>
        <p class="card-subtitle" style="margin-top: 6px;">
            Enter your <strong>Tracking ID</strong> (e.g. <code>#1</code>), <strong>Email Address</strong>, or reported <strong>URL</strong> to inspect real-time mitigation progress.
        </p>

        <form method="GET" action="track.php" class="search-bar-box">
            <input
                class="form-control"
                type="text"
                name="query"
                placeholder="Enter Email (user@gmail.com), URL, or Report ID (#1)"
                value="<?= htmlspecialchars($query) ?>"
                required
            >
            <button class="btn btn-primary" type="submit">Check Status</button>
        </form>

        <?php if (!empty($recentIds)): ?>
            <div class="recent-strip">
                <div class="recent-chips">
                    <span class="recent-label">Your Recent Submissions (Cookie):</span>
                    <?php foreach ($recentIds as $rid): ?>
                        <a class="chip-link" href="track.php?query=<?= urlencode((string)$rid) ?>">#<?= htmlspecialchars((string)$rid) ?></a>
                    <?php endforeach; ?>
                </div>
                <a class="text-link" href="track.php?clear_history=1">Clear history</a>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($query !== ''): ?>
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Tracking Results</h2>
                    <p class="card-subtitle">Query: "<?= htmlspecialchars($query) ?>" &mdash; <?= count($reports) ?> <?= count($reports) === 1 ? 'match' : 'matches' ?> found</p>
                </div>
                <a class="btn btn-secondary btn-sm" href="track.php">Clear Search</a>
            </div>

            <?php if (count($reports) === 0): ?>
                <div class="empty-state">
                    <strong>No matching report found</strong>
                    <span>Double-check your Report ID or Email Address and try again.</span>
                </div>
            <?php else: ?>
                <?php foreach ($reports as $r): ?>
                    <?php
                        $isResolved = ($r['status'] === 'Resolved');
                        $levelClass = match ($r['threat_level']) {
                            'Low' => 'badge-low',
                            'Medium' => 'badge-medium',
                            default => 'badge-high',
                        };
                    ?>
                    <article class="report-card">
                        <div class="report-card-head">
                            <div class="report-card-title">
                                <span class="mono-id">#<?= htmlspecialchars($r['id']) ?></span>
                                <h3><?= htmlspecialchars($r['threat_type']) ?></h3>
                                <span class="badge <?= $levelClass ?>">
                                    <span class="badge-dot"></span>
                                    <?= htmlspecialchars($r['threat_level']) ?> Severity
                                </span>
                            </div>

                            <?php if ($isResolved): ?>
                                <span class="badge badge-resolved">
                                    <span class="badge-dot"></span>
                                    Resolved &mdash; Threat Mitigated
                                </span>
                            <?php else: ?>
                                <span class="badge badge-pending">
                                    <span class="badge-dot"></span>
                                    Pending &mdash; Under Investigation
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="timeline" aria-label="Case progress">
                            <div class="timeline-step done">
                                <span class="timeline-node">✓</span>
                                <span>1. Report Submitted</span>
                            </div>
                            <div class="timeline-step <?= $isResolved ? 'done' : 'active' ?>">
                                <span class="timeline-node"><?= $isResolved ? '✓' : '••' ?></span>
                                <span>2. Security Review</span>
                            </div>
                            <div class="timeline-step <?= $isResolved ? 'done' : '' ?>">
                                <span class="timeline-node"><?= $isResolved ? '✓' : '3' ?></span>
                                <span>3. Threat Mitigated</span>
                            </div>
                        </div>

                        <div class="meta-grid">
                            <div class="meta-cell">
                                <span class="meta-label">Reporter</span>
                                <span class="meta-val"><?= htmlspecialchars($r['reporter_name']) ?></span>
                            </div>
                            <div class="meta-cell">
                                <span class="meta-label">Email</span>
                                <span class="meta-val"><?= htmlspecialchars($r['email']) ?></span>
                            </div>
                            <div class="meta-cell">
                                <span class="meta-label">Reported At</span>
                                <span class="meta-val" style="font-family: var(--font-mono); font-size: 12.5px;"><?= htmlspecialchars($r['report_time']) ?></span>
                            </div>
                            <?php if (!empty($r['threat_url'])): ?>
                                <div class="meta-cell">
                                    <span class="meta-label">Reported Link</span>
                                    <span class="meta-val" style="color: var(--accent-cyan); font-family: var(--font-mono); font-size: 12.5px;"><?= htmlspecialchars($r['threat_url']) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($r['evidence_file'])): ?>
                                <div class="meta-cell">
                                    <span class="meta-label">Evidence Attachment</span>
                                    <span class="meta-val">
                                        <a class="pill-link pill-file" href="static/uploads/<?= htmlspecialchars($r['evidence_file']) ?>" target="_blank" rel="noopener noreferrer">View Uploaded File</a>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="desc-box">
                            <strong style="color: var(--text-primary);">Incident Description:</strong>
                            <?= htmlspecialchars($r['description']) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

</main>
</body>
</html>
