<?php
require __DIR__ . "/../backend/auth.php";
require __DIR__ . "/../backend/db.php";

$user = $_SESSION['user'];
$user_id = (int)$user['user_id'];

/* Fetch customer + account info */
$query = "
    SELECT 
        c.kyc_status,
        a.balance,
        a.status AS account_status
    FROM customers c
    LEFT JOIN accounts a ON c.customer_id = a.customer_id
    WHERE c.user_id = $user_id
";

$result = $conn->query($query);
$data = $result ? $result->fetch_assoc() : null;

$kyc_status     = $data['kyc_status'] ?? 'PENDING';
$balance        = $data['balance'] ?? 0;
$account_status = $data['account_status'] ?? 'NOT_CREATED';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bank Dashboard</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .atm {
            width: 400px;
            background: #111;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 18px 45px rgba(0,0,0,0.7);
            color: #fff;
        }

        .screen {
            background: #eaf7ff;
            color: #000;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .screen h2 {
            margin: 0 0 5px;
            font-size: 18px;
        }

        .screen p {
            margin: 4px 0;
            font-size: 14px;
        }

        .status {
            margin-top: 8px;
            font-weight: bold;
            padding: 6px;
            border-radius: 5px;
            text-align: center;
        }

        .verified { background: #28a745; color: #fff; }
        .pending  { background: #ffc107; color: #000; }
        .inactive { background: #dc3545; color: #fff; }

        .balance {
            margin-top: 10px;
            font-size: 15px;
            font-weight: bold;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .btn {
            background: #2a5298;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            background: #1e3c72;
            transform: translateY(-2px);
        }

        .btn.red {
            background: #dc3545;
        }

        .btn.red:hover {
            background: #b52a37;
        }

        .btn.disabled {
            background: #555;
            pointer-events: none;
            opacity: 0.6;
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #aaa;
        }
    </style>
</head>
<body>

<div class="atm">

    <!-- SCREEN -->
    <div class="screen">
        <h2>Welcome</h2>
        <p><?= htmlspecialchars($user['email']) ?></p>

        <?php if ($kyc_status === 'VERIFIED'): ?>
            <div class="status verified">KYC VERIFIED</div>
        <?php else: ?>
            <div class="status pending">KYC PENDING</div>
        <?php endif; ?>

        <?php if ($account_status === 'ACTIVE'): ?>
            <div class="balance">
                Balance: ₹<?= number_format($balance, 2) ?>
            </div>
        <?php elseif ($account_status === 'INACTIVE'): ?>
            <div class="status inactive">ACCOUNT INACTIVE</div>
        <?php else: ?>
            <div class="status pending">ACCOUNT NOT CREATED</div>
        <?php endif; ?>
    </div>

    <!-- BUTTONS -->
    <div class="buttons">

        <?php if ($kyc_status !== 'VERIFIED'): ?>
            <a class="btn" href="kyc.html">Complete KYC</a>
        <?php else: ?>
            <a class="btn" href="view_kyc.php">View KYC</a>
        <?php endif; ?>

        <a class="btn <?= $kyc_status !== 'VERIFIED' ? 'disabled' : '' ?>" href="deposit_form.php">
            Deposit
        </a>

        <a class="btn <?= ($kyc_status !== 'VERIFIED' || $account_status !== 'ACTIVE') ? 'disabled' : '' ?>"
           href="withdraw_form.php">
            Withdraw
        </a>

        <a class="btn red" href="../backend/logout.php">Logout</a>

    </div>

    <div class="footer">
        Secure Core Banking System
    </div>

</div>

</body>
</html>
