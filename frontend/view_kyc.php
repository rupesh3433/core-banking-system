<?php
require __DIR__ . "/../backend/auth.php";
require __DIR__ . "/../backend/db.php";

$user = $_SESSION['user'];
$user_id = (int)$user['user_id'];

/* Fetch KYC details */
$res = $conn->query("
    SELECT 
        u.email,
        c.full_name,
        c.govt_id,
        c.address,
        c.kyc_status,
        c.kyc_verified_at
    FROM users u
    JOIN customers c ON u.user_id = c.user_id
    WHERE u.user_id = $user_id
");

$data = $res ? $res->fetch_assoc() : null;

/* Flash success message */
$showSuccess = false;
if (isset($_SESSION['kyc_success'])) {
    $showSuccess = true;
    unset($_SESSION['kyc_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KYC Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f5;
            padding: 40px;
        }

        .box {
            max-width: 520px;
            margin: auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .success {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .row {
            margin-bottom: 12px;
            font-size: 14px;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 140px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
        }

        .verified {
            background: #28a745;
            color: white;
        }

        .pending {
            background: #ffc107;
            color: black;
        }

        .back {
            margin-top: 20px;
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

    <?php if ($showSuccess): ?>
        <div class="success">
            KYC verification completed successfully.
        </div>
    <?php endif; ?>

    <h2>KYC Details</h2>

    <?php if (!$data): ?>
        <p style="color:red; text-align:center;">
            KYC information not found.
        </p>
    <?php else: ?>

        <div class="row">
            <span class="label">Email:</span>
            <?= htmlspecialchars($data['email']) ?>
        </div>

        <div class="row">
            <span class="label">Full Name:</span>
            <?= htmlspecialchars($data['full_name']) ?>
        </div>

        <div class="row">
            <span class="label">Government ID:</span>
            <?= htmlspecialchars($data['govt_id']) ?>
        </div>

        <div class="row">
            <span class="label">Address:</span>
            <?= htmlspecialchars($data['address']) ?>
        </div>

        <div class="row">
            <span class="label">KYC Status:</span>
            <span class="status <?= $data['kyc_status'] === 'VERIFIED' ? 'verified' : 'pending' ?>">
                <?= $data['kyc_status'] ?>
            </span>
        </div>

        <div class="row">
            <span class="label">Verified At:</span>
            <?= $data['kyc_verified_at'] ?? '—' ?>
        </div>

    <?php endif; ?>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
