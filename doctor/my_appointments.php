<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php");
    exit;
}

$uid = $_SESSION['user_id'];

/* Get doctor */
$dq = mysqli_query($conn, "SELECT id, name FROM doctors WHERE user_id = $uid");
$doctor = mysqli_fetch_assoc($dq);

if (!$doctor) {
    die("Doctor profile not found.");
}

$doctor_id = $doctor['id'];

/* Complete appointment */
if (isset($_GET['complete'])) {
    $appid = intval($_GET['complete']);

    mysqli_query($conn, "
        UPDATE appointments
        SET status='Completed'
        WHERE id='$appid' AND doctor_id='$doctor_id'
    ");

    header("Location: my_appointments.php");
    exit;
}

/* 🔹 FETCH ALL APPOINTMENTS */
$apps = mysqli_query($conn, "
    SELECT id, appointment_date, appointment_time, status, patient_id
    FROM appointments
    WHERE doctor_id = $doctor_id
    ORDER BY appointment_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>My Appointments</h3>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th width="32%">Action</th>
            </tr>
        </thead>
        <tbody>

        <?php if ($apps && mysqli_num_rows($apps) > 0): ?>
            <?php while ($a = mysqli_fetch_assoc($apps)): ?>

            <?php
                $pid = $a['patient_id'];
                $pq = mysqli_query($conn, "SELECT name FROM patients WHERE id = $pid");
                $p = mysqli_fetch_assoc($pq);
            ?>

            <tr>
                <td><?= htmlspecialchars($p['name']); ?></td>
                <td><?= $a['appointment_date']; ?></td>
                <td><?= $a['appointment_time']; ?></td>
                <td>
                    <?php if ($a['status'] == 'Pending'): ?>
                        <span class="badge bg-warning">Pending</span>
                    <?php elseif ($a['status'] == 'Confirmed'): ?>
                        <span class="badge bg-success">Confirmed</span>
                    <?php elseif ($a['status'] == 'Completed'): ?>
                        <span class="badge bg-secondary">Completed</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><?= $a['status'] ?></span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if ($a['status'] == 'Confirmed'): ?>

                        <!-- Give Test -->
                        <a href="give_test.php?appointment_id=<?= $a['id']; ?>"
                           class="btn btn-warning btn-sm">
                            Give Test
                        </a>

                        <!-- Prescription -->
                        <a href="give_prescription.php?appointment_id=<?= $a['id']; ?>"
                           class="btn btn-info btn-sm">
                            Prescription
                        </a>

                        <!-- Complete -->
                        <a href="?complete=<?= $a['id']; ?>"
                           class="btn btn-primary btn-sm"
                           onclick="return confirm('Mark appointment completed?');">
                            Complete
                        </a>

                    <?php else: ?>
                        <span class="text-muted">No action</span>
                    <?php endif; ?>
                </td>
            </tr>

            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No appointments found</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
