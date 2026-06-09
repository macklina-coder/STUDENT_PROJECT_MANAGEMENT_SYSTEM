<?php
require_once '../config/db.php';

$name = '';
$email = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $allowedRoles = ['student', 'lecturer', 'admin'];
    $role = isset($_POST['role']) && in_array($_POST['role'], $allowedRoles) ? $_POST['role'] : 'student';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            header("Location: login.php?registered=1");
            exit;
        } catch (PDOException $e) {
            $error = "Email already exists or registration failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 2rem; border-radius: 1rem; width: 100%; max-width: 420px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 1rem; }
        label { display:block; margin-bottom:0.25rem; font-weight:600; color:#334155; }
        input, select, button { width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem; border: 1px solid #ccc; }
        button { background: #10b981; color: white; font-weight: bold; border: none; cursor: pointer; }
        select { background: white; }
        .error { color: red; text-align: center; }
        .note { color: #475569; text-align: center; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h2>📝 Register</h2>
    <p class="note">Pick your role below: Student, Lecturer, or Admin.</p>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <label for="name">Full Name</label>
        <input id="name" type="text" name="name" placeholder="Full Name" required value="<?= htmlspecialchars($name) ?>">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email) ?>">

        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="Password" required>

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>Student</option>
            <option value="lecturer" <?= $role === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <button type="submit">Register</button>
    </form>
    <div style="text-align:center; margin-top:1rem;"><a href="login.php">Back to Login</a></div>
</div>
</body>
</html>