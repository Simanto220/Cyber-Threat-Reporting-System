<?php
require_once __DIR__ . '/db.php';
startAppSession();

if (isset($_GET['clear_reporter']) && $_GET['clear_reporter'] === '1') {
    clearReporterCookie();
    setFlash("Saved reporter details cleared from cookie.", "success");
    header('Location: index.php');
    exit;
}

$flash = getFlash();
$savedReporter = getSavedReporter();
$recentIds = getRecentReportIds();
$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberShield — Cyber Threat Reporting System</title>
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
            <a class="nav-link active" href="index.php">Report Threat</a>
            <a class="nav-link" href="track.php">Track Report</a>
            <a class="nav-link nav-cta" href="login.php">Admin Login</a>
        </nav>
    </div>
</header>

<main class="page-wrap">

    <?php if ($flash): ?>
        <div class="alert <?= htmlspecialchars($flash['type']) ?>" role="alert">
            <div class="alert-body">
                <span><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
        </div>
    <?php endif; ?>

    <div class="hero-grid">
        <section class="hero-panel">
            <div class="eyebrow">
                <span class="pulse-dot"></span>
                24/7 Incident Intake Active
            </div>

            <h1 class="hero-title">
                Report <span>Cyber Threats</span> Before They Spread
            </h1>

            <p class="hero-desc">
                Submit suspicious URLs, phishing campaigns, malware links, or spoofed login portals directly to our security operations team without creating an account.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">🎣</div>
                    <div>
                        <h3>Phishing &amp; Spoofed Portals</h3>
                        <p>Report deceptive banking, login, or verification links targeting users.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">🦠</div>
                    <div>
                        <h3>Malware &amp; Fraudulent Emails</h3>
                        <p>Flag malicious downloads, scam attachments, and suspicious senders.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" aria-hidden="true">📎</div>
                    <div>
                        <h3>Direct Evidence &amp; Live Tracking</h3>
                        <p>Attach screenshots or PDFs and receive an instant Tracking ID to follow resolution.</p>
                    </div>
                </div>
            </div>

            <div class="quick-track-banner">
                <div style="flex:1; min-width:200px;">
                    <p><strong>Already submitted a report?</strong><br>Check live investigation status with your ID or email.</p>
                    <?php if (!empty($recentIds)): ?>
                        <div class="recent-chips" style="margin-top: 10px;">
                            <span class="recent-label">Recent:</span>
                            <?php foreach ($recentIds as $rid): ?>
                                <a class="chip-link" href="track.php?query=<?= urlencode((string)$rid) ?>">#<?= htmlspecialchars((string)$rid) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <a class="btn btn-secondary btn-sm" href="track.php">Track Status &rarr;</a>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Submit Cyber Threat Report</h2>
                    <p class="card-subtitle">Provide accurate incident details so analysts can triage and mitigate faster.</p>
                </div>
                <span class="badge badge-type">Public Intake</span>
            </div>

            <form method="POST" action="submit.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="reporter_name">Reporter Name</label>
                        <input
                            class="form-control"
                            id="reporter_name"
                            type="text"
                            name="reporter_name"
                            placeholder="Enter your full name"
                            value="<?= htmlspecialchars($savedReporter['name']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input
                            class="form-control"
                            id="email"
                            type="email"
                            name="email"
                            placeholder="example@gmail.com"
                            value="<?= htmlspecialchars($savedReporter['email']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <div class="checkbox-row">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember_reporter" value="1" <?= $savedReporter['saved'] ? 'checked' : '' ?>>
                                <span>Remember my name &amp; email on this device (Cookie)</span>
                            </label>
                            <?php if ($savedReporter['saved']): ?>
                                <a class="text-link" href="index.php?clear_reporter=1">Clear saved info</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="threat_type">Threat Type</label>
                        <select class="form-control" id="threat_type" name="threat_type" required>
                            <option value="">Select Threat Type</option>
                            <option value="Phishing Website">Phishing Website</option>
                            <option value="Malware Link">Malware Link</option>
                            <option value="Suspicious Email">Suspicious Email</option>
                            <option value="Fake Login Page">Fake Login Page</option>
                            <option value="Unknown Threat">Unknown Threat</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="threat_level">Threat Severity</label>
                        <select class="form-control" id="threat_level" name="threat_level" required>
                            <option value="">Select Threat Level</option>
                            <option value="Low">Low — Minor / Informational</option>
                            <option value="Medium">Medium — Suspicious Activity</option>
                            <option value="High">High — Active Attack / Critical</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="threat_url">
                            <span>Threat / Suspicious Link</span>
                            <span class="form-hint">Optional</span>
                        </label>
                        <input class="form-control" id="threat_url" type="text" name="threat_url" placeholder="e.g. http://fake-login-bank.xyz">
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="evidence_file">
                            <span>Evidence Screenshot / File</span>
                            <span class="form-hint">PNG, JPG, GIF, WEBP or PDF (max 16 MB)</span>
                        </label>
                        <label class="file-dropzone" for="evidence_file">
                            <div class="file-drop-info">
                                <span class="file-drop-badge">Choose File</span>
                                <span class="file-drop-name" id="file-name-display">No file selected — click or drop evidence here</span>
                            </div>
                            <input id="evidence_file" type="file" name="evidence_file" accept="image/*,.pdf">
                        </label>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="description">
                            <span>Incident Description</span>
                            <span class="form-hint" id="desc-counter">Min 10 characters</span>
                        </label>
                        <textarea class="form-control" id="description" name="description" minlength="10" placeholder="Describe what happened, where you encountered the threat, and any indicators observed..." required></textarea>
                    </div>

                    <div class="form-group full">
                        <button class="btn btn-primary btn-block" type="submit">Submit Threat Report</button>
                    </div>
                </div>
            </form>
        </section>
    </div>

</main>

<script>
    const fileInput = document.getElementById('evidence_file');
    const fileNameDisplay = document.getElementById('file-name-display');
    if (fileInput && fileNameDisplay) {
        fileInput.addEventListener('change', () => {
            fileNameDisplay.textContent = fileInput.files.length > 0
                ? fileInput.files[0].name
                : 'No file selected — click or drop evidence here';
        });
    }

    const descInput = document.getElementById('description');
    const descCounter = document.getElementById('desc-counter');
    if (descInput && descCounter) {
        descInput.addEventListener('input', () => {
            const len = descInput.value.trim().length;
            descCounter.textContent = len >= 10
                ? len + ' characters'
                : len + ' / 10 min characters';
        });
    }
</script>
</body>
</html>
