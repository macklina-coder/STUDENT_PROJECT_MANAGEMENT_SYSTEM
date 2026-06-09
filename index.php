<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Project Management System</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
	<style>
		body{font-family:Inter,Arial,Helvetica Neue,Helvetica,sans-serif;margin:0;background:#f8fafc;color:#0f172a}
		.wrap{max-width:900px;margin:6vh auto;padding:2rem;text-align:center}
		.card{background:#fff;border-radius:12px;padding:2rem;box-shadow:0 8px 30px rgba(2,6,23,0.08)}
		h1{margin:0 0 0.5rem;font-size:1.75rem}
		p.lead{color:#475569;margin:0 0 1.25rem}
		.actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
		.btn{display:inline-block;padding:0.75rem 1.25rem;border-radius:8px;text-decoration:none;color:#fff;font-weight:600}
		.btn-login{background:#3b82f6}
		.btn-register{background:#10b981}
		.note{margin-top:1rem;color:#64748b}
		ul.features{text-align:left;display:inline-block;margin-top:1.25rem}
		ul.features li{margin:6px 0}
	</style>
</head>
<body>
<div class="wrap">
	<div class="card">
		<h1>Student Project Management System</h1>
		<p class="lead">Welcome — sign in to continue or create an account. Choose a role when registering.</p>

		<div class="actions">
			<a class="btn btn-login" href="auth/login.php">Login</a>
			<a class="btn btn-register" href="auth/register.php">Register</a>
		</div>

		<p class="note">Register as a <strong>Student</strong>, <strong>Lecturer</strong>, or <strong>Admin</strong>. The registration form will ask for your role.</p>

		<ul class="features">
			<li>• Students: submit proposals, upload projects, view feedback</li>
			<li>• Lecturers: review proposals, give feedback and grades</li>
			<li>• Admins: manage users and oversee projects</li>
		</ul>
	</div>
</div>
</body>
</html>
