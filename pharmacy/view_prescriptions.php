<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../index.php");
    exit;
}

$result = mysqli_query($conn,"
    SELECT p.prescription_id, pa.name AS patient_name
    FROM prescriptions p
    JOIN patients pa ON p.patient_id = pa.id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Prescriptions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Doctor Prescriptions</h3>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['prescription_id'] ?></td>
<td><?= $row['patient_name'] ?></td>
<td>
<a href="issue_medicine.php?pid=<?= $row['prescription_id'] ?>"
   class="btn btn-sm btn-success">Issue Medicine</a>
</td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
