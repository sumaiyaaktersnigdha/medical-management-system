<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit;
}

$res = mysqli_query($conn,"
    SELECT ra.allotment_id,
           p.name AS patient_name,
           ra.bill_amount,
           b.id AS bill_id
    FROM room_allotments ra
    JOIN patients p ON ra.patient_id = p.id
    LEFT JOIN bills b ON ra.patient_id = b.patient_id
    WHERE ra.status='Discharged'
    ORDER BY ra.discharge_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Discharged Patients</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Discharged Patients</h3>

<table class="table table-bordered">
<tr>
<th>Allotment ID</th>
<th>Patient</th>
<th>Room Bill</th>
<th>Bill</th>
</tr>

<?php while($r = mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $r['allotment_id'] ?></td>
<td><?= $r['patient_name'] ?></td>
<td>৳<?= $r['bill_amount'] ?></td>
<td>
<?php if($r['bill_id']): ?>
<a href="view_bill.php?bill_id=<?= $r['bill_id'] ?>" class="btn btn-info btn-sm">
View Bill
</a>
<?php else: ?>
N/A
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
