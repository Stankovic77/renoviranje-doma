<?php
session_start();
require_once "db.php";

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(!$email || !$password){
        echo json_encode(["status"=>"error","message"=>"Popunite sva polja"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, password, verified FROM users WHERE email=? LIMIT 1");
if(!$stmt) {
    echo json_encode(["status"=>"error","message"=>"Database error: " . $conn->error]);
    exit;
}
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        echo json_encode(["status"=>"error","message"=>"Pogrešan email ili lozinka"]);
        exit;
    }

    $user = $result->fetch_assoc();

    if($user['verified'] == 0){
        echo json_encode(["status"=>"error","message"=>"Molimo verifikujte svoj email pre prijave"]);
        exit;
    }

    if(!password_verify($password, $user['password'])){
        echo json_encode(["status"=>"error","message"=>"Pogrešan email ili lozinka"]);
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    echo json_encode(["status"=>"success"]);
    exit;
}
?>
