<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lecturer') die("Access denied");
$project_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT p.*, u.name AS student_name FROM projects p JOIN users u ON p.student_id = u.id WHERE p.id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch();
if (!$project) die("Project not found.");

// pre-fill existing feedback
$fb_stmt = $pdo->prepare("SELECT * FROM feedback WHERE project_id = ?");
$fb_stmt->execute([$project_id]);
$feedback = $fb_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = trim($_POST['grade']);
    $comment = trim($_POST['comment']);
    $lecturer_id = $_SESSION['user_id'];
    // upsert
    $upsert = $pdo->prepare("INSERT INTO feedback (project_id, lecturer_id, grade, comment) VALUES (?, ?, ?, ?)
                              ON DUPLICATE KEY UPDATE grade = ?, comment = ?, lecturer_id = ?, given_at = CURRENT_TIMESTAMP");
    $upsert->execute([$project_id, $lecturer_id, $grade, $comment, $grade, $comment, $lecturer_id]);
    header("Location: dashboard.php?graded=1");
    exit;
}
?>
<!DOCTYPE html>
<html><head><title>Grade Project</title><link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet"><style>body{font-family:'Inter',sans-serif;max-width:700px;margin:2rem auto;} .card{background:white;padding:2rem;border-radius:1rem;box-shadow:0 0 10px rgba(0,0,0,0.1);}</style></head>
<body><div class="card"><h2>✍️ Grade & Corrective Feedback</h2><p><strong>Student:</strong> <?=htmlspecialchars($project['student_name'])?><br><strong>Project:</strong> <?=htmlspecialchars($project['title'])?><br><a href="../<?=$project['file_path']?>" target="_blank">📄 Download Report</a></p>
<form method="POST"><label>Grade (e.g., 85%, A, B+)</label><input type="text" name="grade" value="<?=htmlspecialchars($feedback['grade']??'')?>" required><label>Corrective Comment (mention what needs correction)</label><textarea name="comment" rows="5" required><?=htmlspecialchars($feedback['comment']??'')?></textarea><button type="submit" style="background:#10b981;color:white;border:none;padding:0.7rem;width:100%;border-radius:0.5rem;">💾 Save Grade & Comment</button></form><a href="dashboard.php">← Back to Dashboard</a></div></body></html>