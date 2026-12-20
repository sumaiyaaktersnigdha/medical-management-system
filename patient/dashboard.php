<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

$uid = $_SESSION['user_id'];
$q = mysqli_query($conn, "SELECT name FROM patients WHERE user_id = $uid");
$patient = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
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
        <h3>Welcome, <?= htmlspecialchars($patient['name']); ?></h3>
        <div>
            <a href="change_password.php" class="btn btn-warning btn-sm me-2">
                <i class="bi bi-key"></i> Change Password
            </a>
            <a href="../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>

    <div class="row g-4">

        <!-- Book Appointment -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-calendar-plus icon text-primary"></i>
                <h5 class="mt-3">Book Appointment</h5>
                <p class="text-muted">Schedule a doctor visit</p>
                <a href="book_appointment.php" class="btn btn-primary w-100">Book</a>
            </div>
        </div>

        <!-- My Appointments -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-calendar-check icon text-success"></i>
                <h5 class="mt-3">My Appointments</h5>
                <p class="text-muted">View your appointments</p>
                <a href="my_appointments.php" class="btn btn-success w-100">View</a>
            </div>
        </div>

        <!-- Available Rooms -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-door-open icon text-secondary"></i>
                <h5 class="mt-3">Available Rooms</h5>
                <p class="text-muted">View available rooms</p>
                <a href="available_rooms.php" class="btn btn-secondary w-100">View</a>
            </div>
        </div>
        <!-- My Tests -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-flask icon text-warning"></i>
                <h5 class="mt-3">My Tests</h5>
                <p class="text-muted">Approve & track tests</p>
                <a href="my_tests.php" class="btn btn-warning w-100">View</a>
            </div>
        </div>

        <!-- My Prescriptions -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-file-medical icon text-info"></i>
                <h5 class="mt-3">My Prescriptions</h5>
                <p class="text-muted">Doctor instructions</p>
                <a href="my_prescriptions.php" class="btn btn-info w-100">View</a>
          </div>
       </div>

        <!--  MY BILLS (ADDED) -->
        <div class="col-md-4">
            <div class="card shadow text-center p-4">
                <i class="bi bi-receipt icon text-danger"></i>
                <h5 class="mt-3">My Bills</h5>
                <p class="text-muted">View your billing history</p>
                <a href="bill_history.php" class="btn btn-danger w-100">View Bills</a>
            </div>
        </div>
        
        <div class="col-md-4">
    <div class="card shadow text-center p-4">
        <i class="bi bi-clock icon text-info"></i>
        <h5 class="mt-3">Doctor Schedule</h5>
        <p class="text-muted">View doctor availability</p>
        <a href="doctor_schedule.php" class="btn btn-info w-100">
            View Schedule
        </a>
    </div>


    </div>

</div>
</body>
</html>
