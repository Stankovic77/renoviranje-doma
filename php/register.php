<?php
session_start();
require_once "db.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Vendor/PHPMailer-7.0.2/src/Exception.php';
require '../Vendor/PHPMailer-7.0.2/src/PHPMailer.php';
require '../Vendor/PHPMailer-7.0.2/src/SMTP.php';

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(!$name || !$username || !$email || !$password){
        echo json_encode(["status"=>"error","message"=>"Popunite sva polja"]);
        exit;
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode(["status"=>"error","message"=>"Unesite validnu email adresu"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
if(!$stmt) {
    echo json_encode(["status"=>"error","message"=>"Database error: " . $conn->error]);
    exit;
}
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        echo json_encode(["status"=>"error","message"=>"Email ili korisničko ime već postoji"]);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $verification_code = bin2hex(random_bytes(32));

    $stmt = $conn->prepare("INSERT INTO users (name,email,username,password,verification_code,verified) VALUES (?,?,?,?,?,0)");
if(!$stmt) {
    echo json_encode(["status"=>"error","message"=>"Database error: " . $conn->error]);
    exit;
}
    $stmt->bind_param("sssss", $name, $email, $username, $hashedPassword, $verification_code);

    if($stmt->execute()){
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'launchhweb@gmail.com';
            $mail->Password = 'pfrikdgqwjeqvctv';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            
            // Isključi debugging u produkciji
            // $mail->SMTPDebug = 2;
            // $mail->Debugoutput = 'error_log';

            $mail->setFrom('info@renoviranjedoma.rs', 'RenoviranjeDoma.rs');
            $mail->addAddress($email, $name);

            $verification_link = "http://localhost/php/verify.php?code=$verification_code";

            $mail->isHTML(true);
            $mail->Subject = 'Dobrodošli na RenoviranjeDoma.rs!';
            
            // HTML email template
            $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 30px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;'>
                <div style='text-align: center; margin-bottom: 30px;'>
                    <img src='http://localhost/images/logo-email.png' alt='RenoviranjeDoma.rs Logo' style='width: 200px; height: auto; border-radius: 8px;' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='block';\">
                    <div style='background: #ff7a00; color: white; padding: 20px; border-radius: 8px; display: none; font-weight: bold; font-size: 24px;'>
                        🏠 RENOVIRANJEDOMA.RS
                    </div>
                </div>
                
                <div style='background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px;'>
                    <h1 style='color: #0f172a; margin-bottom: 10px; font-size: 24px;'>👋 Dobrodošli, $name!</h1>
                    <p style='color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 20px;'>
                        Hvala vam što ste se registrovali na <strong>RenoviranjeDoma.rs</strong> platformu. 
                        Da biste aktivirali svoj nalog, molimo vas da kliknete na dugme ispod.
                    </p>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$verification_link' 
                           style='background: #ff7a00; color: white; padding: 15px 30px; text-decoration: none; 
                                  border-radius: 5px; font-weight: bold; font-size: 16px; display: inline-block;'>
                            ✅ Verifikujte Nalog
                        </a>
                    </div>
                </div>
                
                <div style='text-align: center; color: #666; font-size: 14px;'>
                    <p style='margin: 0;'>Ovo je automatski email. Molimo ne odgovarajte na ovu poruku.</p>
                    <p style='margin: 10px 0 0 0;'>&copy; 2026 RenoviranjeDoma.rs - Sva prava zadržana.</p>
                </div>
            </div>
            ";

            $mail->send();
            error_log("Email sent successfully to: $email");
        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
            echo json_encode(["status"=>"error","message"=>"Greška pri slanju emaila. Proverite Gmail podešavanja."]);
            exit;
        }

        echo json_encode(["status"=>"success"]);
        exit;
    } else {
        echo json_encode(["status"=>"error","message"=>"Greška pri registraciji"]);
        exit;
    }
}
?>
