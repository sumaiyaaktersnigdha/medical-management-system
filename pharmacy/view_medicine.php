<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only pharmacy
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'pharmacy'){
    header("Location: ../index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Medicines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Medicine List</h2>
    <hr>

    <a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['category']); ?></td>
                <td><?= $row['price']; ?></td>
                <td><?= $row['quantity']; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No medicines found</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

</body>
</html>
