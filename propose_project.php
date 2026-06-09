<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title === '') {
        $message = 'Title is required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO proposals (student_id, title, description) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $description]);
        $message = 'Proposal submitted successfully.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Proposal</title>
    <link href="../css/style.css" rel="stylesheet">
    <style>body{padding:2rem;font-family:Inter,Arial} .card{max-width:800px;margin:auto;background:#fff;padding:1.5rem;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,0.08)}</style>
</head>
<body>
<div class="card">
    <h2>Submit Project Proposal</h2>
    <?php if ($message): ?>
        <p style="color:green"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <div>
            <label>Title</label><br>
            <input type="text" name="title" style="width:100%;padding:8px;margin:6px 0;" required>
        </div>
        <div>
            <label>Description</label><br>
            <textarea name="description" rows="6" style="width:100%;padding:8px;margin:6px 0;"></textarea>
        </div>
        <div>
            <button class="btn" type="submit">Submit Proposal</button>
            <a href="dashboard.php" style="margin-left:12px;">Back</a>
        </div>
    </form>
</div>
</body>
</html>
