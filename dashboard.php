<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$patients = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM patients"))['total'];
$doctors = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM doctors"))['total'];
$appointments = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments"))['total'];
$medicines = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM medicines"))['total'];
$rooms = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM rooms"))['total'];
$room_allotments = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM room_allotments"))['total'];
$tests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM tests"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | MMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }
.card { border:none; border-radius:15px; }
.icon { font-size:35px; }
.sidebar { min-height:100vh; background:#212529; }
.sidebar a {
    color:#fff;
    text-decoration:none;
    padding:12px;
    display:block;
}
.sidebar a:hover { background:#343a40; }
</style>
</head>
<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <h4 class="text-white text-center mt-3">MMS Admin</h4>
    <hr class="text-secondary">

    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

    <a href="add_patient.php"><i class="bi bi-person-plus"></i> Add Patient</a>
    <a href="view_patient.php"><i class="bi bi-people"></i> View Patients</a>

    <a href="add_doctor.php"><i class="bi bi-person-badge"></i> Add Doctor</a>
    <a href="view_doctors.php"><i class="bi bi-person-lines-fill"></i> View Doctors</a>

    <a href="view_appointments.php"><i class="bi bi-calendar-check"></i> Appointments</a>

    <!-- MEDICINES -->
    <a href="add_medicine.php"><i class="bi bi-plus-circle"></i> Add Medicine</a>
    <a href="view_medicine.php"><i class="bi bi-capsule"></i> View Medicines</a>

    <!-- TEST MASTER (NEW) -->
    <a href="add_test.php"><i class="bi bi-plus-circle"></i> Add Test</a>
    <a href="view_tests.php"><i class="bi bi-list-check"></i> View Tests</a>

    <!-- ROOMS -->
    <a href="add_room.php"><i class="bi bi-plus-square"></i> Add Room</a>
    <a href="view_rooms.php"><i class="bi bi-building"></i> Rooms</a>
    <a href="allot_room.php"><i class="bi bi-door-open"></i> Room Allotment</a>
    <a href="view_allotments.php"><i class="bi bi-list-check"></i> View Allotments</a>

    <a href="../logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- MAIN -->
<div class="col-md-10 p-4">
<h3 class="mb-4">Admin Dashboard</h3>

<div class="row g-4">

<!-- Patients -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-people icon text-primary"></i>
<h5><?= $patients ?></h5>
<p class="text-muted">Patients</p>
</div>
</div>

<!-- Doctors -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-person-badge icon text-success"></i>
<h5><?= $doctors ?></h5>
<p class="text-muted">Doctors</p>
</div>
</div>

<!-- Appointments -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-calendar-check icon text-warning"></i>
<h5><?= $appointments ?></h5>
<p class="text-muted">Appointments</p>
</div>
</div>

<!-- Medicines -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-capsule icon text-danger"></i>
<h5><?= $medicines ?></h5>
<p class="text-muted">Medicines</p>
</div>
</div>

<!-- Tests -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-flask icon text-info"></i>
<h5><?= $tests ?></h5>
<p class="text-muted">Tests</p>
</div>
</div>

<!-- Rooms -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-building icon text-secondary"></i>
<h5><?= $rooms ?></h5>
<p class="text-muted">Rooms</p>
</div>
</div>

<!-- Room Allotments -->
<div class="col-md-3">
<div class="card shadow p-3 text-center">
<i class="bi bi-door-open icon text-info"></i>
<h5><?= $room_allotments ?></h5>
<p class="text-muted">Room Allotments</p>
</div>
</div>

</div>
</div>

</div>
</div>

</body>
</html>
