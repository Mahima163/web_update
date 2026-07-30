<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "student5th";

$conn = new mysqli($servername, $username, $password, student5th_);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>