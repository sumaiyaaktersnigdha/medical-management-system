<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

/* Protect admin page */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

/* Fetch medicines */
$result = mysqli_query($conn, "SELECT * FROM medicines");

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Medicines | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Medicine List</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Created At</th>
</tr>

<?php if (mysqli_num_rows($result) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>৳<?= $row['price'] ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr>
    <td colspan="6" class="text-center text-danger">
        No medicines found
    </td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
