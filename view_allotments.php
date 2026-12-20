<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$sql = "
    SELECT 
        ra.allotment_id,
        p.name AS patient_name,
        r.room_number,
        ra.status
    FROM room_allotments ra
    JOIN patients p ON ra.patient_id = p.id
    JOIN rooms r ON ra.room_id = r.id
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die('SQL Error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Room Allotments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Room Allotments</h3>

<table class="table table-bordered">
<tr>
    <th>Allotment ID</th>
    <th>Patient</th>
    <th>Room</th>
    <th>Status</th>
</tr>

<?php if (mysqli_num_rows($result) > 0) { ?>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['allotment_id'] ?></td>
    <td><?= htmlspecialchars($row['patient_name']) ?></td>
    <td><?= htmlspecialchars($row['room_number']) ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
    <td colspan="4" class="text-center text-danger">No allotments found</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
