<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "admin" && $password === "1234") {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .login-card {
            width: 340px;
            border: none;
            border-radius: 12px;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #4a6cf7;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #3b5de7;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card login-card shadow-sm p-4">

    <h4 class="text-center mb-4 text-dark">Login</h4>

    <?php if ($error != ""): ?>
        <div class="text-center mb-3 text-secondary small">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-primary w-100">Login</button>
    </form>

</div>

</body>
</html>