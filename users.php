<?php
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';
$allowedRoles = ['student', 'lecturer', 'admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $userId = intval($_POST['user_id'] ?? 0);

    if ($userId > 0) {
        if ($action === 'update_role') {
            $newRole = $_POST['new_role'] ?? '';
            if (in_array($newRole, $allowedRoles, true)) {
                $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
                $stmt->execute([$newRole, $userId]);
                $message = 'User role updated successfully.';
            } else {
                $message = 'Invalid role selected.';
            }
        } elseif ($action === 'delete_user') {
            if ($userId === $_SESSION['user_id']) {
                $message = 'You cannot delete your own account while logged in.';
            } else {
                $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
                $stmt->execute([$userId]);
                $message = 'User deleted successfully.';
            }
        }
    }
}

$filterRole = $_GET['role'] ?? '';
$validFilters = ['student', 'lecturer', 'admin'];
$query = 'SELECT id, name, email, role, created_at FROM users';
$params = [];
if (in_array($filterRole, $validFilters, true)) {
    $query .= ' WHERE role = ?';
    $params[] = $filterRole;
}
$query .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #f8fafc; margin: 0; padding: 2rem; color: #0f172a; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .btn { display: inline-block; padding: 0.75rem 1rem; border-radius: 0.75rem; text-decoration: none; color: white; background: #2563eb; }
        .message { background: #ecfdf5; color: #166534; padding: 0.9rem 1rem; border-radius: 0.75rem; margin-bottom: 1rem; }
        .filters { margin-bottom: 1rem; }
        .filters a { margin-right: 0.75rem; color: #3b82f6; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(15,23,42,0.08); }
        th, td { padding: 0.9rem 1rem; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; text-align: left; }
        select, button { padding: 0.5rem 0.7rem; border-radius: 0.5rem; border: 1px solid #cbd5e1; }
        button { background: #10b981; color: white; cursor: pointer; border: none; }
        button.delete { background: #ef4444; }
        form.inline { display: inline-block; margin: 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Manage Users</h1>
            <p>List of students, lecturers, and admins. Update roles or delete accounts.</p>
        </div>
        <div>
            <a class="btn" href="dashboard.php">Back to Admin Dashboard</a>
        </div>
    </div>
    <?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <div class="filters">
        <strong>Filter:</strong>
        <a href="users.php">All</a>
        <a href="users.php?role=student">Students</a>
        <a href="users.php?role=lecturer">Lecturers</a>
        <a href="users.php?role=admin">Admins</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($users) === 0): ?>
            <tr><td colspan="5" style="text-align:center; padding:1rem;">No users found.</td></tr>
        <?php else: foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                <td>
                    <form class="inline" method="post">
                        <input type="hidden" name="action" value="update_role">
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <select name="new_role" style="margin-right:0.5rem;">
                            <?php foreach ($allowedRoles as $roleOption): ?>
                                <option value="<?= $roleOption ?>" <?= $user['role'] === $roleOption ? 'selected' : '' ?>><?= ucfirst($roleOption) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Save</button>
                    </form>
                    <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                        <form class="inline" method="post" onsubmit="return confirm('Delete this user?');">
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <button class="delete" type="submit">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
