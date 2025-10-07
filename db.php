<?php
$host = "localhost";
$user = "root";
$pass = ""; // Your MySQL password (if any)
$db = "pharmacy_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
