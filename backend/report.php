<?php
require "db.php";
$res=$conn->query("SELECT account_id,SUM(amount) total FROM transactions GROUP BY account_id");
while($r=$res->fetch_assoc())
    echo "Account {$r['account_id']} Total={$r['total']}<br>";
?>
