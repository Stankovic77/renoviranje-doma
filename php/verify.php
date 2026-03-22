<?php
require_once "db.php";

if(isset($_GET['code'])){
    $code = $_GET['code'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE verification_code=? AND verified=0");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt = $conn->prepare("UPDATE users SET verified=1, verification_code=NULL WHERE verification_code=?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        
        // Preusmeri na stranicu sa success porukom
        header("Location: ../verify_success.html");
        exit;
    } else {
        // Preusmeri na stranicu sa error porukom
        header("Location: ../verify_error.html");
        exit;
    }
} else {
    header("Location: ../verify_error.html");
    exit;
}
?>
