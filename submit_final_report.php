<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $msg = 'Please select a file to upload.';
    } else {
        $f = $_FILES['file'];
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $safe = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($f['name'], PATHINFO_FILENAME));
        $targetDir = dirname(__DIR__) . '/uploads';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $filename = 'final_' . time() . '_' . $safe . '.' . $ext;
        $target = $targetDir . '/' . $filename;
        if (move_uploaded_file($f['tmp_name'], $target)) {
            $filepath = 'uploads/' . $filename;
            $stmt = $pdo->prepare("INSERT INTO final_reports (student_id, title, description, file_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $title, $description, $filepath]);
            $msg = 'Final report submitted successfully.';
        } else {
            $msg = 'Failed to move uploaded file.';
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM final_reports WHERE student_id = ? ORDER BY submitted_at DESC");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Final Report</title>
    <link href="../css/style.css" rel="stylesheet">
    <style>body{padding:2rem;font-family:Inter,Arial} .card{max-width:900px;margin:auto;background:#fff;padding:1.5rem;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,0.08)} table{width:100%;border-collapse:collapse} th,td{padding:8px;border-bottom:1px solid #eee}</style>
</head>
<body>
<div class="card">
    <h2>Submit Final Report</h2>
    <?php if ($msg): ?><p style="color:green"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div>
            <label>Title</label><br>
            <input type="text" name="title" style="width:100%;padding:8px;margin:6px 0;">
        </div>
        <div>
            <label>Description</label><br>
            <textarea name="description" rows="4" style="width:100%;padding:8px;margin:6px 0;"></textarea>
        </div>
        <div>
            <label>File</label><br>
            <input type="file" name="file" required>
        </div>
        <div style="margin-top:8px;">
            <button class="btn" type="submit">Upload Final Report</button>
            <a href="dashboard.php" style="margin-left:12px;">Back</a>
        </div>
    </form>

    <h3 style="margin-top:18px;">My Final Reports</h3>
    <table>
        <thead><tr><th>When</th><th>Title</th><th>File</th></tr></thead>
        <tbody>
        <?php if (count($reports) === 0): ?>
            <tr><td colspan="3" style="text-align:center;">No final reports submitted yet.</td></tr>
        <?php else: foreach ($reports as $r): ?>
            <tr>
                <td><?= date('d M Y H:i', strtotime($r['submitted_at'])) ?></td>
                <td><?= htmlspecialchars($r['title']) ?: '—' ?></td>
                <td><a href="../<?= htmlspecialchars($r['file_path']) ?>" target="_blank">Download</a></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
