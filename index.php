<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student System</title>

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

        .btn-primary:hover {
            background: #3b5de7;
        }

        .table thead {
            background: #eef2ff;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark">Student Record System</h3>
        <a href="logout.php" class="btn btn-outline-primary btn-sm">Logout</a>
    </div>

    <!-- Add Student -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">Add Student</h5>

        <form method="POST" action="add.php" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>

            <div class="col-md-4">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="col-md-3">
                <input type="text" name="course" class="form-control" placeholder="Course" required>
            </div>

            <div class="col-md-1">
                <button class="btn btn-primary w-100">+</button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card shadow-sm p-4">
        <h5 class="mb-3">Student List</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['course'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>

                            <a href="delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this record?')"
                               class="btn btn-sm btn-outline-secondary">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>