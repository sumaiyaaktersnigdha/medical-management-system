<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 6) {
    header("Location: ../index.php");
    exit;
}

/* Default count */
$pending = 0;

/* Run query safely */
$sql = "
    SELECT COUNT(*) AS total
    FROM patient_tests
    WHERE permission='Yes' AND status='Pending'
";

$result = mysqli_query($conn, $sql);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $pending = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Dashboard | MMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f5f7fb; }
        .dashboard-card {
            background:#fff;
            border-radius:20px;
            padding:35px 25px;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }
        .dashboard-card i {
            font-size:48px;
            color:#0d6efd;
            margin-bottom:15px;
        }
        .btn-view {
            background:#0d6efd;
            color:#fff;
            border-radius:10px;
            padding:10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">
        <h3>Lab Dashboard</h3>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="dashboard-card">
                <i class="bi bi-flask"></i>
                <h4>Pending Tests</h4>
                <p><?= $pending ?> tests awaiting processing</p>
                <a href="pending_tests.php" class="btn btn-view w-100">View</a>
            </div>
        </div>
    </div>

</div>

</body>
</html>
