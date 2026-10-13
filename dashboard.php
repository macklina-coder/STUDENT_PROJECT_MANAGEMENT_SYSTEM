<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: auth/login.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $message = 'Project title is required.';
    } elseif (!isset($_FILES['report']) || $_FILES['report']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please select a project file to upload.';
    } else {
        $allowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'zip', 'rar', 'ppt', 'pptx'];
        $ext = strtolower(pathinfo($_FILES['report']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions, true)) {
            $message = 'Only PDF, DOC, DOCX, TXT, ZIP, RAR, PPT, and PPTX files are allowed.';
        } else {
            $targetDir = __DIR__ . '/uploads';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES['report']['name']);
            $filename = time() . '_' . $safeName;
            $targetPath = $targetDir . '/' . $filename;

            if (move_uploaded_file($_FILES['report']['tmp_name'], $targetPath)) {
                $dbPath = 'uploads/' . $filename;
                $stmt = $pdo->prepare('INSERT INTO projects (student_id, title, description, file_path) VALUES (?, ?, ?, ?)');
                $stmt->execute([$_SESSION['user_id'], $title, $description, $dbPath]);
                $message = 'Project uploaded successfully.';
            } else {
                $message = 'Failed to store the uploaded file.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Project</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 32px; }
        .card { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; }
        .field { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input, textarea, button { width: 100%; padding: 10px 12px; box-sizing: border-box; border-radius: 8px; border: 1px solid #d1d5db; }
        textarea { min-height: 110px; resize: vertical; }
        button { background: #2563eb; color: white; border: none; cursor: pointer; font-weight: 600; }
        .msg { padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        .link { display: inline-block; margin-top: 16px; color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Upload Project</h2>
        <?php if ($message !== ''): ?>
            <div class="msg <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="field">
                <label for="title">Project title</label>
                <input id="title" type="text" name="title" required>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Describe your project..."></textarea>
            </div>

            <div class="field">
                <label for="report">Project file</label>
                <input id="report" type="file" name="report" required>
            </div>

            <button type="submit">Upload Project</button>
        </form>

        <a class="link" href="dashboard.php">← Back to dashboard</a>
    </div>
</body>
</html>
