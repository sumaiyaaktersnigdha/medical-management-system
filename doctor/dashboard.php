<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php");
    exit;
}

$uid = $_SESSION['user_id'];

/* Fetch doctor profile safely */
$q = mysqli_query($conn, "SELECT name, specialization FROM doctors WHERE user_id = $uid");
$doctor = mysqli_fetch_assoc($q);

if (!$doctor) {
    die("Doctor profile not found. Please contact admin.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9;}
        .card{border-radius:15px;}
        .icon{font-size:35px;}
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Welcome, Dr. <?= htmlspecialchars($doctor['name']); ?></h3>
            <small class="text-muted"><?= htmlspecialchars($doctor['specialization']); ?></small>
        </div>
        <div>
            <a href="change_password.php" class="btn btn-warning btn-sm me-2">
                <i class="bi bi-key"></i> Change Password
            </a>
            <a href="../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>

    <!-- Cards -->
    <div class="row g-4">

        <!-- My Appointments -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-calendar-check icon text-primary"></i>
                <h5 class="mt-3">My Appointments</h5>
                <p class="text-muted">View patient appointments</p>
                <a href="my_appointments.php" class="btn btn-primary w-100">View</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
