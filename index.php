<?php
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['supervisor', 'admin'], true)) {
    header('Location: auth/login.php');
    exit;
}

$projectId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    "SELECT p.*, u.name AS student_name
     FROM projects p
     INNER JOIN users u ON u.id = p.student_id
     WHERE p.id = ?"
);
$stmt->execute([$projectId]);
$project = $stmt->fetch();

if (!$project) {
    die('Project not found.');
}

$feedback = null;
$fbStmt = $pdo->prepare('SELECT * FROM feedback WHERE project_id = ?');
$fbStmt->execute([$projectId]);
$feedback = $fbStmt->fetch();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = trim($_POST['grade'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($grade === '' || $comment === '') {
        $message = 'Grade and corrective feedback are required.';
    } else {
        $upsert = $pdo->prepare(
            "INSERT INTO feedback (project_id, lecturer_id, grade, comment)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE grade = VALUES(grade), comment = VALUES(comment), lecturer_id = VALUES(lecturer_id), given_at = CURRENT_TIMESTAMP"
        );
        $upsert->execute([$projectId, $_SESSION['user_id'], $grade, $comment]);
        $message = 'Feedback sent successfully.';

        $fbStmt = $pdo->prepare('SELECT * FROM feedback WHERE project_id = ?');
        $fbStmt->execute([$projectId]);
        $feedback = $fbStmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Project</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 32px; }
        .card { max-width: 800px; margin: 0 auto; background: white; border-radius: 12px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; }
        .meta { margin-bottom: 18px; color: #374151; }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; }
        input, textarea, button { width: 100%; padding: 10px 12px; border-radius: 8px; box-sizing: border-box; border: 1px solid #d1d5db; }
        textarea { min-height: 120px; resize: vertical; }
        button { background: #2563eb; color: white; border: none; cursor: pointer; }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 18px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Project Review</h2>
    <div class="meta">
        <strong>Student:</strong> <?= htmlspecialchars($project['student_name']) ?><br>
        <strong>Project:</strong> <?= htmlspecialchars($project['title']) ?>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="field">
        <strong>Description:</strong><br>
        <?= !empty($project['description']) ? nl2br(htmlspecialchars($project['description'])) : 'No description provided.' ?>
    </div>

    <div class="field">
        <strong>Uploaded file:</strong>
        <a href="<?= htmlspecialchars($project['file_path']) ?>" target="_blank">Open / Download</a>
    </div>

    <form method="POST">
        <div class="field">
            <label for="grade">Grade</label>
            <input id="grade" type="text" name="grade" value="<?= htmlspecialchars($feedback['grade'] ?? '') ?>" placeholder="e.g. A, B+, 85%" required>
        </div>

        <div class="field">
            <label for="comment">Corrective feedback</label>
            <textarea id="comment" name="comment" placeholder="Give helpful corrections and guidance to the student..." required><?= htmlspecialchars($feedback['comment'] ?? '') ?></textarea>
        </div>

        <button type="submit">Save Feedback</button>
    </form>

    <p><a href="dashboard.php">← Back to dashboard</a></p>
</div>
</body>
</html>
