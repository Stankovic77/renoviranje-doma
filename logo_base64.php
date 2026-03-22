<?php
// Ovaj skript će konvertovati logo u base64
$imagePath = 'https://ibb.co/ZRyyBCqq';
$imageData = file_get_contents($imagePath);
if ($imageData === false) {
    echo "Ne mogu da učitam sliku sa URL-a. Probajte sa lokalnom slikom.";
} else {
    $base64 = base64_encode($imageData);
    $mime = 'image/jpeg'; // Promeni ako je drugačiji format
    $base64Image = "data:$mime;base64,$base64";
    echo "<img src='$base64Image' alt='Logo' style='width: 200px; height: auto;'>";
}
?>
