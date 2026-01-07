<?php
require 'db.php';
require 'helpers.php';
require_login();

$uid = $_SESSION['user_id'];
$w = $mysqli->query("SELECT balance FROM wallets WHERE user_id=$uid");
$bal = $w->fetch_assoc()['balance'];
?>
<!DOCTYPE html>
<html><head><title>Dashboard</title></head>
<body style="background:#0b0b0b;color:#fff;font-family:Arial;padding:20px;">
<h2>Wallet Dashboard</h2>
<p>Balance: ₦<?= number_format($bal,2) ?></p>
<a href="deposit.php">Deposit</a> |
<a href="transfer.php">Transfer</a> |
<a href="history.php">History</a> |
<a href="logout.php">Logout</a>
</body></html>