<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

$id = intval($_GET['id']);

$test = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT * FROM tests WHERE id='$id'
"));

if (!$test) {
    die("Test not found");
}

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['test_name']);
    $cost = floatval($_POST['cost']);

    mysqli_query($conn,"
        UPDATE tests
        SET test_name='$name', cost='$cost'
        WHERE id='$id'
    ");

    header("Location: view_tests.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Edit Test</h3>

<form method="post">
    <div class="mb-3">
        <label>Test Name</label>
        <input type="text" name="test_name"
               value="<?= htmlspecialchars($test['test_name']) ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Cost</label>
        <input type="number" name="cost"
               value="<?= $test['cost'] ?>"
               class="form-control" required>
    </div>

    <button name="update" class="btn btn-primary">Update</button>
    <a href="view_tests.php" class="btn btn-secondary">Back</a>
</form>
</div>

</body>
</html>
