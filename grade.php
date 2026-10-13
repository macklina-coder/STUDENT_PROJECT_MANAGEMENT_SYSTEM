<?php
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['student', 'supervisor', 'admin'], true)) {
    header('Location: auth/login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$userRole = $_SESSION['role'];

if ($userRole === 'student') {
    $stmt = $pdo->prepare(
        "SELECT p.*, f.grade, f.comment
         FROM projects p
         LEFT JOIN feedback f ON p.id = f.project_id
         WHERE p.student_id = ?
         ORDER BY p.uploaded_at DESC"
    );
    $stmt->execute([$userId]);
    $projects = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare(
        "SELECT p.*, u.name AS student_name, f.grade, f.comment
         FROM projects p
         INNER JOIN users u ON u.id = p.student_id
         LEFT JOIN feedback f ON f.project_id = p.id
         ORDER BY p.uploaded_at DESC"
    );
    $stmt->execute();
    $projects = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $userRole === 'student' ? 'Student Dashboard' : 'Supervisor Dashboard' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827; }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        .topbar { display: flex; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 24px; background: #fff; padding: 18px 20px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn { display: inline-block; background: #2563eb; color: white; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; }
        .logout { background: #dc2626; }
        .secondary { background: #10b981; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
        th, td { padding: 14px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
        th { background: #f9fafb; }
        .muted { color: #6b7280; }
        .grade { font-weight: bold; color: #15803d; }
        .comment { white-space: pre-wrap; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
            <div class="muted"><?= ucfirst(htmlspecialchars($userRole)) ?> dashboard</div>
        </div>
        <div class="actions">
            <?php if ($userRole === 'student'): ?>
                <a class="btn" href="upload_project.php">Upload Project</a>
            <?php else: ?>
                <a class="btn secondary" href="index.php">Home</a>
            <?php endif; ?>
            <a class="btn logout" href="auth/logout.php">Logout</a>
        </div>
    </div>

    <h3><?= $userRole === 'student' ? 'My Submitted Projects' : 'All Student Projects' ?></h3>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Project</th>
                <th>Description</th>
                <th>File</th>
                <th>Uploaded</th>
                <th>Grade</th>
                <th>Feedback</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projects)): ?>
                <tr><td colspan="8" style="text-align:center; padding: 20px;">No projects uploaded yet.</td></tr>
            <?php else: foreach ($projects as $proj): ?>
                <tr>
                    <td><?= htmlspecialchars($proj['student_name'] ?? $_SESSION['user_name']) ?></td>
                    <td><?= htmlspecialchars($proj['title']) ?></td>
                    <td><?= htmlspecialchars($proj['description'] ?? '—') ?></td>
                    <td>
                        <?php if (!empty($proj['file_path'])): ?>
                            <a href="<?= htmlspecialchars($proj['file_path']) ?>" target="_blank">View</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($proj['uploaded_at']) ? date('d M Y', strtotime($proj['uploaded_at'])) : '—' ?></td>
                    <td class="grade"><?= !empty($proj['grade']) ? htmlspecialchars($proj['grade']) : '—' ?></td>
                    <td class="comment"><?= !empty($proj['comment']) ? nl2br(htmlspecialchars($proj['comment'])) : '—' ?></td>
                    <td>
                        <?php if ($userRole !== 'student'): ?>
                            <a class="btn" href="grade.php?id=<?= (int)$proj['id'] ?>">Review</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
