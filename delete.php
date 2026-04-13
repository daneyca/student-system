<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_db", "root", "");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit();
?>