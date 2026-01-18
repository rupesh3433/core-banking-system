<?php
require "db.php";
require "auth.php";

$user_id = (int)$_SESSION['user']['user_id'];

$full_name = trim($_POST['full_name']);
$govt_id   = trim($_POST['govt_id']);
$address   = trim($_POST['address']);

/* Update KYC */
$conn->query("
    UPDATE customers
    SET 
        full_name = '$full_name',
        govt_id = '$govt_id',
        address = '$address',
        kyc_status = 'VERIFIED',
        kyc_verified_at = NOW()
    WHERE user_id = $user_id
");

/* Create account if not exists */
$check = $conn->query("
    SELECT a.account_id
    FROM accounts a
    JOIN customers c ON a.customer_id = c.customer_id
    WHERE c.user_id = $user_id
");

if ($check->num_rows === 0) {
    $conn->query("
        INSERT INTO accounts (customer_id, type_id, branch, balance, status)
        SELECT customer_id, 1, 'Main Branch', 0, 'ACTIVE'
        FROM customers
        WHERE user_id = $user_id
    ");
}

/* Flash success */
$_SESSION['kyc_success'] = true;

header("Location: ../frontend/view_kyc.php");
exit;
