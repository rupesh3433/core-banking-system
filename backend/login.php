<?php
require "db.php";

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows === 0) {
    header("Location: ../frontend/login.html?error=not_found");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    header("Location: ../frontend/login.html?error=wrong_password");
    exit;
}

session_start();
$_SESSION['user'] = $user;

header("Location: ../frontend/dashboard.php");
exit;
