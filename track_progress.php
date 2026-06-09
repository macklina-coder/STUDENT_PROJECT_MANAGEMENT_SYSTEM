<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = trim($_POST['status'] ?? '');
    $percent = intval($_POST['percent'] ?? 0);
    $project_id = $_POST['project_id'] ?: null;
    $stmt = $pdo->prepare("INSERT INTO progress_updates (student_id, project_id, status_update, percent_complete) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $project_id, $status, $percent]);
    $msg = 'Progress update saved.';
}

$stmt = $pdo->prepare("SELECT * FROM progress_updates WHERE student_id = ? ORDER BY updated_at DESC");
$stmt->execute([$user_id]);
$updates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Progress</title>
    <link href="../css/style.css" rel="stylesheet">
    <style>body{padding:2rem;font-family:Inter,Arial} .card{max-width:900px;margin:auto;background:#fff;padding:1.5rem;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,0.08)} table{width:100%;border-collapse:collapse} th,td{padding:8px;border-bottom:1px solid #eee}</style>
</head>
<body>
<div class="card">
    <h2>Track Project Progress</h2>
    <?php if ($msg): ?><p style="color:green"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form method="post">
        <div>
            <label>Project ID (optional)</label><br>
            <input type="text" name="project_id" style="padding:6px;width:150px;">
        </div>
        <div>
            <label>Progress update</label><br>
            <textarea name="status" rows="4" style="width:100%;padding:6px;margin:6px 0;" required></textarea>
        </div>
        <div>
            <label>Percent complete</label><br>
            <input type="number" name="percent" min="0" max="100" value="0" style="padding:6px;width:120px;">
        </div>
        <div style="margin-top:8px;">
            <button class="btn" type="submit">Save Update</button>
            <a href="dashboard.php" style="margin-left:12px;">Back</a>
        </div>
    </form>

    <h3 style="margin-top:18px;">My Updates</h3>
    <table>
        <thead><tr><th>When</th><th>Project ID</th><th>Percent</th><th>Update</th></tr></thead>
        <tbody>
        <?php if (count($updates) === 0): ?>
            <tr><td colspan="4" style="text-align:center;">No updates yet.</td></tr>
        <?php else: foreach ($updates as $u): ?>
            <tr>
                <td><?= date('d M Y H:i', strtotime($u['updated_at'])) ?></td>
                <td><?= $u['project_id'] ?: '—' ?></td>
                <td><?= intval($u['percent_complete']) ?>%</td>
                <td><?= nl2br(htmlspecialchars($u['status_update'])) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
