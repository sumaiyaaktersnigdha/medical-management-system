<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

/* get patient id */
$uid = $_SESSION['user_id'];
$pq = mysqli_query($conn, "SELECT id FROM patients WHERE user_id=$uid");
$patient = mysqli_fetch_assoc($pq);
$patient_id = $patient['id'];

/* fetch appointments */
$apps = mysqli_query(
    $conn,
    "SELECT a.appointment_date, a.appointment_time, a.status, d.name AS doctor
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.id
     WHERE a.patient_id = $patient_id
     ORDER BY a.appointment_date DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>My Appointments</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($apps) > 0): ?>
            <?php while($a = mysqli_fetch_assoc($apps)): ?>
                <tr>
                    <td><?= htmlspecialchars($a['doctor']) ?></td>
                    <td><?= $a['appointment_date'] ?></td>
                    <td><?= $a['appointment_time'] ?></td>
                    <td><?= ucfirst($a['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No appointments found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
