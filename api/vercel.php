<?php
// Vercel API endpoint za user registraciju
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Environment variables za Vercel
$db_host = $_ENV['DB_HOST'] ?? 'localhost';
$db_name = $_ENV['DB_NAME'] ?? 'renoviranje';
$db_user = $_ENV['DB_USER'] ?? 'root';
$db_pass = $_ENV['DB_PASSWORD'] ?? '';

try {
    // Konekcija (trebaće biti prilagođeno za bazu koju koristiš)
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    
    if ($conn->connect_error) {
        throw new Exception("Database connection failed");
    }
    
    // API endpointi
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    switch ($path) {
        case '/api/register':
            handleRegister($conn);
            break;
            
        case '/api/login':
            handleLogin($conn);
            break;
            
        case '/api/user-count':
            handleUserCount($conn);
            break;
            
        default:
            echo json_encode(['error' => 'Endpoint not found']);
    }
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

function handleRegister($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validacija
    if (!$data['name'] || !$data['username'] || !$data['email'] || !$data['password']) {
        echo json_encode(['status' => 'error', 'message' => 'Popunite sva polja']);
        return;
    }
    
    // Provera email formata
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Unesite validnu email adresu']);
        return;
    }
    
    // Provera duplikata
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
    $stmt->bind_param("ss", $data['email'], $data['username']);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email ili korisničko ime već postoji']);
        return;
    }
    
    // Kreiranje korisnika
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $verification_code = bin2hex(random_bytes(32));
    
    $stmt = $conn->prepare("INSERT INTO users (name,email,username,password,verification_code,verified) VALUES (?,?,?,?,?,0)");
    $stmt->bind_param("sssss", $data['name'], $data['email'], $data['username'], $hashedPassword, $verification_code);
    
    if ($stmt->execute()) {
        // Slanje emaila (trebaće biti implementirano sa eksternim service)
        echo json_encode(['status' => 'success', 'message' => 'Uspešno registrovan! Proverite email za verifikaciju.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Greška pri registraciji']);
    }
}

function handleLogin($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data['email'] || !$data['password']) {
        echo json_encode(['status' => 'error', 'message' => 'Popunite sva polja']);
        return;
    }
    
    $stmt = $conn->prepare("SELECT id, password, verified FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $data['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Pogrešan email ili lozinka']);
        return;
    }
    
    $user = $result->fetch_assoc();
    
    if ($user['verified'] == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Molimo verifikujte svoj email pre prijave']);
        return;
    }
    
    if (password_verify($data['password'], $user['password'])) {
        echo json_encode(['status' => 'success', 'message' => 'Uspešno ste se prijavili!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Pogrešan email ili lozinka']);
    }
}

function handleUserCount($conn) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    echo json_encode(['count' => $row['total_users']]);
}
?>
