<?php
require "db.php";
require "auth.php";

$user_id = (int)$_SESSION['user']['user_id'];
$amount  = floatval($_POST['amount']);

/* Fetch account */
$res = $conn->query("
    SELECT a.account_id, a.balance, a.status, c.kyc_status
    FROM accounts a
    JOIN customers c ON a.customer_id = c.customer_id
    WHERE c.user_id = $user_id
");

if ($res->num_rows === 0) {
    header("Location: ../frontend/withdraw_form.php?error=no_account");
    exit;
}

$data = $res->fetch_assoc();

if ($data['kyc_status'] !== 'VERIFIED') {
    header("Location: ../frontend/withdraw_form.php?error=kyc");
    exit;
}

if ($data['status'] !== 'ACTIVE') {
    header("Location: ../frontend/withdraw_form.php?error=inactive");
    exit;
}

if ($data['balance'] < $amount) {
    header("Location: ../frontend/withdraw_form.php?error=balance");
    exit;
}

$conn->begin_transaction();

/* Update balance */
$conn->query("
    UPDATE accounts
    SET balance = balance - $amount
    WHERE account_id = {$data['account_id']}
");

/* Insert transaction */
$conn->query("
    INSERT INTO transactions (account_id, txn_type, amount)
    VALUES ({$data['account_id']}, 'WITHDRAW', $amount)
");

$conn->commit();

header("Location: ../frontend/withdraw_form.php?success=1");
exit;
