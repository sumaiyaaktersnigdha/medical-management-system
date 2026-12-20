<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['test_name']);
    $cost = floatval($_POST['cost']);

    mysqli_query($conn, "
        INSERT INTO tests (test_name, cost)
        VALUES ('$name','$cost')
    ");

    header("Location: view_tests.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Add New Test</h3>

<form method="post">
    <div class="mb-3">
        <label>Test Name</label>
        <input type="text" name="test_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Cost</label>
        <input type="number" name="cost" class="form-control" required>
    </div>

    <button name="add" class="btn btn-primary">Add Test</button>
    <a href="dashboard.php" class="btn btn-secondary">Back</a>
</form>
</div>

</body>
</html>
