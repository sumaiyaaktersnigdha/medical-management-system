<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit;
}

$admitted = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM room_allotments WHERE status='Admitted'")
)['total'];

$discharged = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM room_allotments WHERE status='Discharged'")
)['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reception Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Reception Dashboard</h3>

<div class="row">

<div class="col-md-4">
<div class="card p-3 text-center">
<h4><?= $admitted ?></h4>
<p>Admitted Patients</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h4><?= $discharged ?></h4>
<p>Discharged Patients</p>
</div>
</div>

</div>

<hr>

<a href="admit_patient.php" class="btn btn-primary">Admit Patient</a>
<a href="admitted_patients.php" class="btn btn-success">View Admitted</a>
<a href="discharged_patients.php" class="btn btn-info">Discharged</a>
<a href="../logout.php" class="btn btn-danger">Logout</a>
<a href="final_bill.php?patient_id=<?= $row['id'] ?>"



</div>
</body>
</html>
