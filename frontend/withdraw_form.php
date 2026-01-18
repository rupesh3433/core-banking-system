<?php
require __DIR__ . "/../backend/auth.php";
require __DIR__ . "/../backend/db.php";

$user_id = (int)$_SESSION['user']['user_id'];

/* Fetch account + customer info */
$res = $conn->query("
    SELECT 
        a.balance,
        a.status AS account_status,
        c.kyc_status
    FROM customers c
    LEFT JOIN accounts a ON a.customer_id = c.customer_id
    WHERE c.user_id = $user_id
");

$data = $res ? $res->fetch_assoc() : null;

$balance        = $data['balance'] ?? 0;
$account_status = $data['account_status'] ?? 'NOT_CREATED';
$kyc_status     = $data['kyc_status'] ?? 'PENDING';

/* Message handling */
$message = '';
$color   = 'red';

if (isset($_GET['success'])) {
    $message = "Withdrawal successful.";
    $color = 'green';
} elseif (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'kyc':
            $message = "KYC not verified.";
            break;
        case 'inactive':
            $message = "Account is not active.";
            break;
        case 'balance':
            $message = "Insufficient balance.";
            break;
        case 'no_account':
            $message = "No account found.";
            break;
        default:
            $message = "Transaction failed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Withdraw Money</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f5;
            padding: 40px;
        }

        .box {
            max-width: 420px;
            margin: auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .balance {
            margin: 10px 0;
            font-weight: bold;
            text-align: center;
        }

        .msg {
            margin-bottom: 15px;
            font-weight: bold;
            text-align: center;
            color: <?= $color ?>;
        }

        .warn {
            text-align: center;
            font-weight: bold;
            color: red;
            margin-bottom: 10px;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            font-size: 14px;
        }

        button {
            background: #dc3545;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .back {
            margin-top: 18px;
            text-align: center;
        }

        .back a {
            text-decoration: none;
            color: #2a5298;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Withdraw Money</h2>

    <div class="balance">
        Current Balance: ₹<?= number_format($balance, 2) ?>
    </div>

    <?php if ($message): ?>
        <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($kyc_status !== 'VERIFIED'): ?>
        <div class="warn">KYC must be verified to withdraw.</div>
    <?php endif; ?>

    <?php if ($account_status !== 'ACTIVE'): ?>
        <div class="warn">Account is not active.</div>
    <?php endif; ?>

    <form method="post" action="../backend/withdraw.php">
        <input 
            type="number" 
            name="amount" 
            min="1" 
            step="0.01"
            placeholder="Enter amount"
            required
        >

        <button <?= ($kyc_status !== 'VERIFIED' || $account_status !== 'ACTIVE') ? 'disabled' : '' ?>>
            Withdraw
        </button>
    </form>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
