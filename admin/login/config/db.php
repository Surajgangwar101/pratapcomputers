<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pratap_computers"; // 👈 Update this if your DB name is different

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
