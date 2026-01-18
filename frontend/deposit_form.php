<?php
require __DIR__ . "/../backend/auth.php";
require __DIR__ . "/../backend/db.php";

$user_id = (int)$_SESSION['user']['user_id'];

/* Fetch account + KYC info */
$res = $conn->query("
    SELECT 
        a.balance,
        c.kyc_status
    FROM customers c
    LEFT JOIN accounts a ON a.customer_id = c.customer_id
    WHERE c.user_id = $user_id
");

$data = $res ? $res->fetch_assoc() : null;

$balance = $data['balance'] ?? 0;
$kyc     = $data['kyc_status'] ?? 'PENDING';

/* Message handling */
$message = '';
$color   = 'red';

if (isset($_GET['success'])) {
    $message = "Deposit successful.";
    $color = 'green';
} elseif (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'kyc':
            $message = "KYC not verified.";
            break;
        case 'timestamp':
            $message = "Timestamp ordering violation detected.";
            break;
        case 'no_account':
            $message = "No account found. Complete KYC first.";
            break;
        default:
            $message = "Transaction failed.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Deposit Money</title>

    <style>
        body {
            font-family: Arial;
            background: #eef2f5;
            padding: 40px;
        }
        .box {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
        }
        .balance {
            margin: 10px 0;
            font-weight: bold;
        }
        .msg {
            margin-bottom: 15px;
            font-weight: bold;
            color: <?= $color ?>;
            text-align: center;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            background: #2a5298;
            border: none;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }
        button:disabled {
            background: #999;
            cursor: not-allowed;
        }
        .back {
            margin-top: 15px;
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
    <h2>Deposit Money</h2>

    <div class="balance">
        Current Balance: ₹<?= number_format($balance, 2) ?>
    </div>

    <?php if ($message): ?>
        <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($kyc !== 'VERIFIED'): ?>
        <p style="color:red; font-weight:bold; text-align:center;">
            KYC must be verified to deposit money.
        </p>
    <?php endif; ?>

    <form method="post" action="../backend/deposit.php">
        <input 
            type="number" 
            name="amount" 
            min="1" 
            step="0.01"
            placeholder="Enter amount"
            required
        >
        <button <?= $kyc !== 'VERIFIED' ? 'disabled' : '' ?>>
            Deposit
        </button>
    </form>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
