<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit;
}

$res = mysqli_query($conn,"
    SELECT 
        ra.allotment_id,
        p.name AS patient_name,
        r.room_number,
        ra.admission_date
    FROM room_allotments ra
    JOIN patients p ON p.id = ra.patient_id
    JOIN rooms r ON r.id = ra.room_id
    WHERE ra.status = 'Admitted'
");

if (!$res) {
    die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admitted Patients</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Admitted Patients</h3>

<table class="table table-bordered">
<tr>
<th>Allotment ID</th>
<th>Patient</th>
<th>Room</th>
<th>Admit Date</th>
<th>Action</th>
</tr>

<?php if(mysqli_num_rows($res) > 0): ?>
<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $row['allotment_id'] ?></td>
<td><?= htmlspecialchars($row['patient_name']) ?></td>
<td><?= $row['room_number'] ?></td>
<td><?= $row['admission_date'] ?></td>
<td>
<a href="discharge_patient.php?allotment_id=<?= $row['allotment_id'] ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Discharge this patient?')">
   Discharge
</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5">No admitted patients</td></tr>
<?php endif; ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
