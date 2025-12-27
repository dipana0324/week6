<link rel="stylesheet" href="style.css">

<?php
require 'db.php';

if (!isset($_GET['id'])) {
    die("ID not found");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
