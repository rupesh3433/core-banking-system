<?php
require "../backend/db.php";
for($i=0;$i<400000;$i++){
    $conn->query("INSERT INTO transactions(account_id,txn_type,amount)
                  VALUES (1,'DEPOSIT',10)");
}
echo "4 Lakh Transactions Inserted";
?>
