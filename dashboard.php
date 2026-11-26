<?php
require_once __DIR__ . '/db.php';
startAppSession();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$flash = getFlash();

$search = trim($_GET['search'] ?? '');
$level = trim($_GET['level'] ?? '');
$status = trim($_GET['status'] ?? '');

$pdo = getDB();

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
    <title>Admin Dashboard</title>
    <style>
        body { margin:0; font-family:Arial, sans-serif; background:#0f172a; color:white; }
        .container { width:95%; max-width:1300px; margin:auto; padding:25px; }
        .box { background:#1e293b; padding:20px; border-radius:12px; margin-bottom:20px; box-shadow:0 5px 20px #000; }
        h1, h2 { color:#38bdf8; margin-top:0; }
        table { width:100%; border-collapse:collapse; margin-top:15px; font-size:14px; }
        th { background:#2563eb; padding:10px; text-align:center; }
        td { border:1px solid #475569; padding:8px; text-align:center; vertical-align:middle; }
        input, select { padding:10px; border-radius:6px; border:none; margin:5px; background:#334155; color:white; font-size:14px; }
        button, .btn {
            display:inline-block;
            background:#2563eb; color:white; padding:6px 12px;
            border:none; border-radius:6px; text-decoration:none; cursor:pointer;
            font-size:13px;
            white-space:nowrap;
        }
        button:hover, .btn:hover { background:#1d4ed8; }
        .action-btns {
            display:flex;
            gap:6px;
            justify-content:center;
            align-items:center;
            flex-wrap:wrap;
        }
        .danger { background:#dc2626; }
        .danger:hover { background:#b91c1c; }
        .resolve { background:#16a34a; }
        .resolve:hover { background:#15803d; }
        .url-badge {
            display:inline-block;
            background:#0284c7;
            color:white;
            padding:4px 8px;
            border-radius:4px;
            text-decoration:none;
            font-size:12px;
            white-space:nowrap;
        }
        .url-badge:hover { background:#0369a1; }
        .file-badge {
            display:inline-block;
            background:#7c3aed;
            color:white;
            padding:4px 8px;
            border-radius:4px;
            text-decoration:none;
            font-size:12px;
            white-space:nowrap;
        }
        .file-badge:hover { background:#6d28d9; }
        .low { color:#22c55e; font-weight:bold; }
        .medium { color:#facc15; font-weight:bold; }
        .high { color:#ef4444; font-weight:bold; }
        .pending { color:#facc15; font-weight:bold; }
        .resolved { color:#22c55e; font-weight:bold; }
        .success { background:#166534; padding:12px; border-radius:8px; margin-bottom:15px; color:#dcfce7; }
    </style>
</head>
<body>
<div class="container">

    <?php if ($flash): ?>
        <div class="<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <div class="box">
        <h1>Admin Dashboard</h1>
        <a class="btn" href="index.php">Home</a>
        <a class="btn danger" href="logout.php">Logout</a>
    </div>

    <div class="box">
        <h2>Search and Filter Reports</h2>

        <form method="GET" action="dashboard.php">
            <input type="text" name="search" placeholder="Search name/email/type/url" value="<?= htmlspecialchars($search) ?>">
            <select name="level">
                <option value="">All Threat Levels</option>
                <option value="Low" <?= $level === 'Low' ? 'selected' : '' ?>>Low</option>
                <option value="Medium" <?= $level === 'Medium' ? 'selected' : '' ?>>Medium</option>
                <option value="High" <?= $level === 'High' ? 'selected' : '' ?>>High</option>
            </select>

            <select name="status">
                <option value="">All Status</option>
                <option value="Pending" <?= $status === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Resolved" <?= $status === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>

            <button type="submit">Search</button>
            <a class="btn" href="dashboard.php">Reset</a>
        </form>
    </div>

    <div class="box">
        <h2>Submitted Cyber Threat Reports</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Reporter</th>
                <th>Email</th>
                <th>Threat Type</th>
                <th>Level</th>
                <th>Evidence / Link</th>
                <th>Description</th>
                <th>Status</th>
                <th>Time</th>
                <th>Action</th>
            </tr>

            <?php foreach ($reports as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['reporter_name']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['threat_type']) ?></td>

                <?php if ($r['threat_level'] === 'Low'): ?>
                    <td class="low"><?= htmlspecialchars($r['threat_level']) ?></td>
                <?php elseif ($r['threat_level'] === 'Medium'): ?>
                    <td class="medium"><?= htmlspecialchars($r['threat_level']) ?></td>
                <?php else: ?>
                    <td class="high"><?= htmlspecialchars($r['threat_level']) ?></td>
                <?php endif; ?>

                <td>
                    <div style="display:flex; flex-direction:column; gap:5px; align-items:center;">
                        <?php if (!empty($r['threat_url'])): ?>
                            <?php
                            $targetUrl = $r['threat_url'];
                            if (!str_starts_with($targetUrl, 'http://') && !str_starts_with($targetUrl, 'https://')) {
                                $targetUrl = 'http://' . $targetUrl;
                            }
                            ?>
                            <a href="<?= htmlspecialchars($targetUrl) ?>" target="_blank" rel="noopener noreferrer" class="url-badge" title="<?= htmlspecialchars($r['threat_url']) ?>">🔗 Visit Link</a>
                        <?php endif; ?>
                        <?php if (!empty($r['evidence_file'])): ?>
                            <a href="static/uploads/<?= htmlspecialchars($r['evidence_file']) ?>" target="_blank" class="file-badge" title="View Evidence">🖼️ View Evidence</a>
                        <?php endif; ?>
                        <?php if (empty($r['threat_url']) && empty($r['evidence_file'])): ?>
                            <span style="color:#64748b; font-size:12px;">None</span>
                        <?php endif; ?>
                    </div>
                </td>

                <td><?= htmlspecialchars($r['description']) ?></td>

                <?php if ($r['status'] === 'Resolved'): ?>
                    <td class="resolved"><?= htmlspecialchars($r['status']) ?></td>
                <?php else: ?>
                    <td class="pending"><?= htmlspecialchars($r['status']) ?></td>
                <?php endif; ?>

                <td><?= htmlspecialchars($r['report_time']) ?></td>
                <td>
                    <div class="action-btns">
                        <a class="btn resolve" href="resolve.php?id=<?= urlencode($r['id']) ?>">Resolve</a>
                        <a class="btn danger" href="delete.php?id=<?= urlencode($r['id']) ?>" onclick="return confirm('Are you sure you want to delete this report?');">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if (count($reports) === 0): ?>
            <p style="text-align:center; margin-top:20px; color:#94a3b8;">No report found.</p>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
