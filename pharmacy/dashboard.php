<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Pharmacy Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card{border-radius:15px}
.icon{font-size:35px}
</style>
</head>
<body>

<div class="container mt-4">
<h3 class="mb-4">Pharmacy Dashboard</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow text-center p-4">
            <div class="icon text-primary">💊</div>
            <h5 class="mt-2">Prescriptions</h5>
            <p class="text-muted">View & Issue Medicines</p>
            <a href="prescriptions.php" class="btn btn-primary w-100">Open</a>
        </div>
    </div>
</div>

</div>
</body>
</html>
