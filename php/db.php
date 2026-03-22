<?php
$servername = "localhost";
$username = "root"; // XAMPP default
$password = "";     // XAMPP default
$dbname = "renoviranje";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Konekcija neuspešna: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
