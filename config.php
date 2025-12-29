<?php
$host = 'localhost:3308';
$db   = 'unbundl_assessment';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($con, $charset);

?>
