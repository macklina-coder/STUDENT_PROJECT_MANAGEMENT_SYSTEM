<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') die("Access denied");
// Show detailed feedback for a specific project if ID given, else list
header("Location: dashboard.php");
exit;
?>