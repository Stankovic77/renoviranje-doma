<?php
require_once "db.php";

// Broj svih korisnika
$stmt = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Broj aktivnih (verifikovanih) korisnika
$stmt_active = $conn->prepare("SELECT COUNT(*) as active_users FROM users WHERE verified = 1");
$stmt_active->execute();
$result_active = $stmt_active->get_result();
$row_active = $result_active->fetch_assoc();

header('Content-Type: application/json');
echo json_encode([
    'count' => $row['total_users'],
    'active' => $row_active['active_users']
]);
?>
