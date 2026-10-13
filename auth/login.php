<?php
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Student Project Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827; }
        .wrap { max-width: 900px; margin: 80px auto; text-align: center; }
        .card { background: white; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 32px; }
        h1 { margin-bottom: 12px; }
        .actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 24px; }
        .btn { display: inline-block; padding: 12px 18px; border-radius: 8px; text-decoration: none; color: white; font-weight: 600; }
        .login { background: #2563eb; }
        .register { background: #10b981; }
        ul { text-align: left; display: inline-block; margin-top: 24px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <h1>Student Project Management System</h1>
        <p>Students can upload projects and supervisors can review them, provide corrections, and give feedback.</p>
        <div class="actions">
            <a class="btn login" href="auth/login.php">Login</a>
            <a class="btn register" href="auth/register.php">Register</a>
        </div>
        <ul>
            <li>Student: upload project files and view feedback</li>
            <li>Supervisor: review submissions and give corrections</li>
            <li>Admin: manage users</li>
        </ul>
    </div>
</div>
</body>
</html>
