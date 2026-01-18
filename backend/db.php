<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$conn = new mysqli("localhost","root","","core_banking");
if($conn->connect_error) die("DB Error");
?>
