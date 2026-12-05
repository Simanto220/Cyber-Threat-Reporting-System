<?php
require_once __DIR__ . '/db.php';
requireAdminSession();

$flash = getFlash();
$csrfToken = getCsrfToken();
$adminUser = (string)($_SESSION['admin_username'] ?? 'admin');
$loginTime = (string)($_SESSION['login_time'] ?? date('Y-m-d H:i:s'));

$search = trim($_GET['search'] ?? '');
$level = trim($_GET['level'] ?? '');
$status = trim($_GET['status'] ?? '');

$pdo = getDB();

$statsRow = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN threat_level = 'High' THEN 1 ELSE 0 END) AS high_severity
    FROM reports
")->fetch();

$totalCount = (int)($statsRow['total'] ?? 0);
$pendingCount = (int)($statsRow['pending'] ?? 0);
$resolvedCount = (int)($statsRow['resolved'] ?? 0);
$highCount = (int)($statsRow['high_severity'] ?? 0);

$query = "SELECT id, reporter_name, email, threat_type, threat_level, description, status, report_time, threat_url, evidence_file FROM reports WHERE 1=1";
$params = [];

if ($search !== '') {
    $query .= " AND (reporter_name LIKE ? OR email LIKE ? OR threat_type LIKE ? OR description LIKE ? OR threat_url LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($level !== '') {
    $query .= " AND threat_level = ?";
    $params[] = $level;
}

if ($status !== '') {
    $query .= " AND status = ?";
    $params[] = $status;
}

$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberShield — SOC Admin Dashboard</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="dashboard.php" class="brand">
            <div class="brand-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9.5 12l2 2 4-4"/>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-name">CyberShield SOC</span>
                <span class="brand-sub">Admin Operations Console</span>
            </div>
        </a>

        <nav class="nav-links" aria-label="Admin Navigation">
            <span class="session-pill" title="Active Admin Session">
                <span class="pulse-dot"></span>
                <?= htmlspecialchars($adminUser) ?> &bull; Since <?= htmlspecialchars(substr($loginTime, 11, 5)) ?>
            </span>
            <a class="nav-link" href="index.php">Public Portal</a>
            <a class="nav-link" href="track.php">Track View</a>
            <a class="nav-link active" href="dashboard.php">Dashboard</a>
            <a class="nav-link nav-danger" href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="page-wrap wide">

    <?php if ($flash): ?>
        <div class="alert <?= htmlspecialchars($flash['type']) ?>" role="alert">
            <div class="alert-body">
                <span><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
        </div>
    <?php endif; ?>

    <section class="stats-grid" aria-label="Threat Summary Metrics">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Reports</div>
                <div class="stat-value"><?= $totalCount ?></div>
            </div>
            <div class="stat-icon cyan" aria-hidden="true">🛡️</div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Pending Review</div>
                <div class="stat-value"><?= $pendingCount ?></div>
            </div>
            <div class="stat-icon amber" aria-hidden="true">⏳</div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Resolved / Mitigated</div>
                <div class="stat-value"><?= $resolvedCount ?></div>
            </div>
            <div class="stat-icon emerald" aria-hidden="true">✅</div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">High Severity</div>
                <div class="stat-value"><?= $highCount ?></div>
            </div>
            <div class="stat-icon red" aria-hidden="true">🚨</div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 22px;">
        <div class="card-header" style="margin-bottom: 16px; padding-bottom: 12px;">
            <div>
                <h1 class="card-title">Search &amp; Filter Incidents</h1>
                <p class="card-subtitle">Filter submitted threat reports by keyword, severity level, or investigation status.</p>
            </div>
            <span class="badge badge-type">Showing <?= count($reports) ?> of <?= $totalCount ?></span>
        </div>

        <form method="GET" action="dashboard.php" class="filter-bar">
            <input
                class="form-control search-input"
                type="text"
                name="search"
                placeholder="Search reporter, email, threat type, URL, or description..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select class="form-control select-input" name="level" aria-label="Threat Level">
                <option value="">All Threat Levels</option>
                <option value="Low" <?= $level === 'Low' ? 'selected' : '' ?>>Low</option>
                <option value="Medium" <?= $level === 'Medium' ? 'selected' : '' ?>>Medium</option>
                <option value="High" <?= $level === 'High' ? 'selected' : '' ?>>High</option>
            </select>

            <select class="form-control select-input" name="status" aria-label="Status">
                <option value="">All Status</option>
                <option value="Pending" <?= $status === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Resolved" <?= $status === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>

            <button class="btn btn-primary" type="submit">Apply Filters</button>
            <a class="btn btn-secondary" href="dashboard.php">Reset</a>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Submitted Cyber Threat Reports</h2>
                <p class="card-subtitle">Review threat URLs safely, inspect uploaded evidence, and update resolution state.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="soc-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reporter</th>
                        <th>Threat Type</th>
                        <th>Severity</th>
                        <th>Evidence / Link</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Reported At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($reports) === 0): ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <strong>No reports found</strong>
                                    <span>Try adjusting your search query or resetting the active filters.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $r): ?>
                            <?php
                                $levelClass = match ($r['threat_level']) {
                                    'Low' => 'badge-low',
                                    'Medium' => 'badge-medium',
                                    default => 'badge-high',
                                };
                                $isResolved = ($r['status'] === 'Resolved');
                            ?>
                            <tr>
                                <td><span class="mono-id">#<?= htmlspecialchars($r['id']) ?></span></td>
                                <td>
                                    <div class="reporter-cell">
                                        <span class="reporter-name"><?= htmlspecialchars($r['reporter_name']) ?></span>
                                        <span class="reporter-email"><?= htmlspecialchars($r['email']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-type"><?= htmlspecialchars($r['threat_type']) ?></span>
                                </td>
                                <td>
                                    <span class="badge <?= $levelClass ?>">
                                        <span class="badge-dot"></span>
                                        <?= htmlspecialchars($r['threat_level']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="evidence-stack">
                                        <?php if (!empty($r['threat_url'])): ?>
                                            <?php
                                            $rawUrl = trim($r['threat_url']);
                                            $candidateUrl = preg_match('#^https?://#i', $rawUrl) ? $rawUrl : ('http://' . $rawUrl);
                                            $parsedScheme = parse_url($candidateUrl, PHP_URL_SCHEME);
                                            $isSafeHttpUrl = in_array(strtolower((string)$parsedScheme), ['http', 'https'], true) && filter_var($candidateUrl, FILTER_VALIDATE_URL);
                                            ?>
                                            <?php if ($isSafeHttpUrl): ?>
                                                <a href="<?= htmlspecialchars($candidateUrl) ?>" target="_blank" rel="noopener noreferrer" class="pill-link pill-url" title="<?= htmlspecialchars($rawUrl) ?>">🔗 Visit Link</a>
                                            <?php else: ?>
                                                <span class="pill-link pill-url" title="<?= htmlspecialchars($rawUrl) ?>"><?= htmlspecialchars($rawUrl) ?></span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if (!empty($r['evidence_file'])): ?>
                                            <a href="static/uploads/<?= htmlspecialchars($r['evidence_file']) ?>" target="_blank" rel="noopener noreferrer" class="pill-link pill-file" title="View Evidence">🖼️ View Evidence</a>
                                        <?php endif; ?>
                                        <?php if (empty($r['threat_url']) && empty($r['evidence_file'])): ?>
                                            <span style="color: var(--text-muted); font-size: 12px;">None</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="desc-cell"><?= htmlspecialchars($r['description']) ?></div>
                                </td>
                                <td>
                                    <?php if ($isResolved): ?>
                                        <span class="badge badge-resolved">
                                            <span class="badge-dot"></span>
                                            Resolved
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-pending">
                                            <span class="badge-dot"></span>
                                            Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="time-cell"><?= htmlspecialchars($r['report_time']) ?></td>
                                <td>
                                    <div class="action-btns">
                                        <?php if (!$isResolved): ?>
                                            <form method="POST" action="resolve.php">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$r['id']) ?>">
                                                <button class="btn btn-success btn-sm" type="submit">Resolve</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this report?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$r['id']) ?>">
                                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>
