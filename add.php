<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_db", "root", "");

$sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['name'],
    $_POST['email'],
    $_POST['course']
]);

header("Location: index.php");
exit();
?>