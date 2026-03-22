<?php
// Production database konekcija za Render/Railway
require_once "db.php";

// Production environment variables
$host = $_ENV['DB_HOST'] ?? 'localhost';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASSWORD'] ?? '';
$dbname = $_ENV['DB_NAME'] ?? 'renoviranje';

// Ako su environment variables postavljeni, koristi ih
if ($host !== 'localhost') {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        die("Database connection failed");
    }
    
    // Postavi globalnu konekciju
    $GLOBALS['conn'] = $conn;
    
    // Zameni mysqli konekciju u svim fajlovima
    function getProductionConnection() {
        return $GLOBALS['conn'];
    }
}
?>
