<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

$tests = mysqli_query($conn,"SELECT * FROM tests ORDER BY test_name");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Tests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Test Master List</h3>

<table class="table table-bordered">
<tr class="table-dark">
    <th>ID</th>
    <th>Test Name</th>
    <th>Cost</th>
    <th>Action</th>
</tr>

<?php while($t=mysqli_fetch_assoc($tests)){ ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= htmlspecialchars($t['test_name']) ?></td>
<td><?= number_format($t['cost'],2) ?></td>
<td>
    <a href="edit_test.php?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">
        Edit
    </a>
</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
