<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_db", "root", "");

$sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    $_POST['name'],
    $_POST['email'],
    $_POST['course'],
    $_POST['id']
]);

header("Location: index.php");
exit();
?>