<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_db", "root", "");

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .btn-primary {
            background: #4a6cf7;
            border: none;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-sm p-4" style="width: 400px;">

    <h4 class="mb-3 text-center">Edit Student</h4>

    <form method="POST" action="update.php">

        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <input type="text" name="name" class="form-control mb-2"
               value="<?= $data['name'] ?>" required>

        <input type="email" name="email" class="form-control mb-2"
               value="<?= $data['email'] ?>" required>

        <input type="text" name="course" class="form-control mb-3"
               value="<?= $data['course'] ?>" required>

        <button class="btn btn-primary w-100">Update</button>

        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Back</a>

    </form>

</div>

</body>
</html>