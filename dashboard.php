<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Fetch student's projects with feedback
$stmt = $pdo->prepare("
    SELECT p.*, f.grade, f.comment 
    FROM projects p 
    LEFT JOIN feedback f ON p.id = f.project_id 
    WHERE p.student_id = ? 
    ORDER BY p.uploaded_at DESC
");
$stmt->execute([$user_id]);
$projects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; padding: 2rem; }
        .container { max-width: 1200px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 1rem 2rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn { background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; }
        .btn-outline { background: #ef4444; }
        table { width: 100%; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; }
        .grade { font-weight: bold; color: #10b981; }
        .comment { max-width: 300px; white-space: pre-wrap; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📚 Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <div>
            <a href="propose_project.php" class="btn">+ Submit Proposal</a>
            <a href="track_progress.php" class="btn" style="background:#06b6d4; margin-left:8px;">Track Progress</a>
            <a href="submit_final_report.php" class="btn" style="background:#7c3aed; margin-left:8px;">Submit Final Report</a>
            <a href="upload_project.php" class="btn" style="margin-left:8px;">+ Upload Project</a>
            <a href="../auth/logout.php" class="btn btn-outline" style="background:#ef4444; margin-left:10px;">Logout</a>
        </div>
    </div>
    <h3>My Submissions</h3>
    <table>
        <thead>
            <tr><th>Title</th><th>Description</th><th>File</th><th>Uploaded</th><th>Grade</th><th>Comment (Corrections)</th></tr>
        </thead>
        <tbody>
            <?php if (count($projects) === 0): ?>
                <tr><td colspan="6" style="text-align:center;">No projects uploaded yet.</td></tr>
            <?php else: foreach ($projects as $proj): ?>
            <tr>
                <td><?= htmlspecialchars($proj['title']) ?></td>
                <td><?= htmlspecialchars($proj['description']) ?></td>
                <td><a href="../<?= $proj['file_path'] ?>" target="_blank">📄 View</a></td>
                <td><?= date('d M Y', strtotime($proj['uploaded_at'])) ?></td>
                <td class="grade"><?= $proj['grade'] ? htmlspecialchars($proj['grade']) : '—' ?></td>
                <td class="comment"><?= $proj['comment'] ? nl2br(htmlspecialchars($proj['comment'])) : '—' ?></td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>