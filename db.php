<?php
$mysqli = new mysqli("localhost","root","","drweb_wallet");
if($mysqli->connect_error){
    die("DB connection failed");
}
session_start();
?>