<?php
require_once "db.php";

// Testiranje da li postoje korisnici
$stmt = $conn->prepare("SELECT id, email, username FROM users");
$stmt->execute();
$result = $stmt->get_result();

echo "Trenutni korisnici u bazi:<br>";
while($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . ", Email: " . $row['email'] . ", Username: " . $row['username'] . "<br>";
}

// Testiranje query-ja za duplikate
echo "<br><br>Testiranje query-ja za proveru duplikata:<br>";
$test_email = "test@example.com";
$test_username = "testuser";

$stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
$stmt->bind_param("ss", $test_email, $test_username);
$stmt->execute();
$stmt->store_result();

echo "Broj rezultata za test@example.com ili testuser: " . $stmt->num_rows;

$conn->close();
?>
