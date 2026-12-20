<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

/* Protect pharmacy */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../login.php");
    exit;
}

/* Correct query – NO issued_at */
$sql = "
    SELECT 
        p.name AS patient_name,
        m.name AS medicine_name,
        mi.quantity,
        m.price,
        (mi.quantity * m.price) AS total
    FROM medicine_issues mi
    JOIN patients p ON mi.patient_id = p.id
    JOIN medicines m ON mi.medicine_id = m.id
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die('SQL Error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicine Billing | Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Medicine Billing</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>Patient</th>
    <th>Medicine</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>

<?php if (mysqli_num_rows($result) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['patient_name']) ?></td>
        <td><?= htmlspecialchars($row['medicine_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><strong>₹<?= $row['total'] ?></strong></td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr>
    <td colspan="5" class="text-center text-danger">
        No medicine billing records found
    </td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
