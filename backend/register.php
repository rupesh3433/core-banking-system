<?php
require "db.php";

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header("Location: ../frontend/register.html?error=invalid");
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

/* Check existing user */
$check = $conn->query("SELECT user_id FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    header("Location: ../frontend/register.html?error=exists");
    exit;
}

/* Create user */
$conn->query("
    INSERT INTO users (email, password)
    VALUES ('$email', '$hash')
");

$user_id = $conn->insert_id;

/* Create customer row */
$conn->query("
    INSERT INTO customers (user_id, kyc_status)
    VALUES ($user_id, 'PENDING')
");

header("Location: ../frontend/register.html?success=1");
exit;
