<?php

error_reporting(E_ALL); ini_set('display_errors',1);
// config.php - Database connection (MySQLi)
$servername = "localhost";
$username   = "u299560388_2568gp22";
$password   = "Gp22@1975";
$dbname     = "u299560388_2568gp22";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
