<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $student_id = $_SESSION['user_id'];

    if (isset($_FILES['report']) && $_FILES['report']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['pdf', 'doc', 'docx', 'txt'];
        $ext = strtolower(pathinfo($_FILES['report']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $error = "Only PDF, DOC, DOCX, TXT files allowed.";
        } else {
            $filename = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['report']['name']);
            $uploadPath = "../uploads/" . $filename;
            if (move_uploaded_file($_FILES['report']['tmp_name'], $uploadPath)) {
                $stmt = $pdo->prepare("INSERT INTO projects (student_id, title, description, file_path) VALUES (?, ?, ?, ?)");
                $stmt->execute([$student_id, $title, $description, "uploads/$filename"]);
                $success = "Project uploaded successfully!";
            } else {
                $error = "Failed to save file.";
            }
        }
    } else {
        $error = "Please select a file.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Upload Project</title><link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet"><style>body{font-family:'Inter',sans-serif;max-width:600px;margin:2rem auto;padding:1rem;} .card{background:white;padding:2rem;border-radius:1rem;box-shadow:0 2px 10px rgba(0,0,0,0.1);} input,textarea,button{width:100%;margin:0.5rem 0;padding:0.75rem;} button{background:#3b82f6;color:white;border:none;border-radius:0.5rem;}</style></head>
<body><div class="card"><h2>📤 Upload Project Report</h2><?php if($success) echo "<p style='color:green'>$success</p>"; if($error) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Project Title" required>
    <textarea name="description" placeholder="Brief description" rows="3"></textarea>
    <input type="file" name="report" required>
    <button type="submit">Upload</button>
</form><a href="dashboard.php">← Back to Dashboard</a></div></body></html>