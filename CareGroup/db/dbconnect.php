<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'care_group';

$con = mysqli_connect($host, $username, $password, $database);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>