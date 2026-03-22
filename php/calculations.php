<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM calculations WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Istorija kalkulacija</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<h1>Istorija kalkulacija</h1>
<a href="index.php">← Nazad</a>
<table border="1" cellpadding="5">
<tr>
<th>ID</th>
<th>Tip</th>
<th>Rezultat</th>
<th>Datum</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['type']) ?></td>
<td><?= htmlspecialchars($row['result']) ?></td>
<td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
