<?php
require "db.php";
require "auth.php";

$user_id = (int)$_SESSION['user']['user_id'];
$amount  = floatval($_POST['amount']);
$TS      = date("Y-m-d H:i:s");

/* Fetch account */
$res = $conn->query("
    SELECT a.account_id, a.RTS, a.WTS, c.kyc_status
    FROM accounts a
    JOIN customers c ON a.customer_id = c.customer_id
    WHERE c.user_id = $user_id
");

if ($res->num_rows === 0) {
    header("Location: ../frontend/deposit_form.php?error=no_account");
    exit;
}

$data = $res->fetch_assoc();

if ($data['kyc_status'] !== 'VERIFIED') {
    header("Location: ../frontend/deposit_form.php?error=kyc");
    exit;
}

/* Timestamp ordering check */
if (
    (!empty($data['RTS']) && $TS < $data['RTS']) ||
    (!empty($data['WTS']) && $TS < $data['WTS'])
) {
    header("Location: ../frontend/deposit_form.php?error=timestamp");
    exit;
}

$conn->begin_transaction();

/* Update balance */
$conn->query("
    UPDATE accounts
    SET balance = balance + $amount, WTS = '$TS'
    WHERE account_id = {$data['account_id']}
");

/* Insert transaction */
$conn->query("
    INSERT INTO transactions (account_id, txn_type, amount, TS)
    VALUES ({$data['account_id']}, 'DEPOSIT', $amount, '$TS')
");

$conn->commit();

header("Location: ../frontend/deposit_form.php?success=1");
exit;
