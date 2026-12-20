<?php
session_start();
include __DIR__ . '/../includes/config.php';

/*
role_id mapping:
1 = Admin
5 = Reception
*/

// 🔐 Allow only Admin & Reception
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id'])) {
    die("Session expired. Please login again.");
}

if (!in_array($_SESSION['role_id'], [1, 5])) {
    die("Access denied. Admin or Reception only.");
}

// ✅ CONFIRM appointment (ADMIN ONLY)
if (isset($_GET['confirm']) && $_SESSION['role_id'] == 1) {
    $id = intval($_GET['confirm']);
    mysqli_query($conn, "UPDATE appointments SET status='Confirmed' WHERE id=$id");
    header("Location: view_appointments.php");
    exit;
}

// ❌ CANCEL appointment (ADMIN ONLY)
if (isset($_GET['cancel']) && $_SESSION['role_id'] == 1) {
    $id = intval($_GET['cancel']);
    mysqli_query($conn, "UPDATE appointments SET status='Cancelled' WHERE id=$id");
    header("Location: view_appointments.php");
    exit;
}

// 🗑 DELETE appointment (ADMIN ONLY)
if (isset($_GET['delete']) && $_SESSION['role_id'] == 1) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM appointments WHERE id=$id");
    header("Location: view_appointments.php");
    exit;
}

// 📥 Fetch appointments
$sql = "
    SELECT 
        a.id,
        p.name AS patient_name,
        d.name AS doctor_name,
        d.specialization,
        a.appointment_date,
        a.appointment_time,
        a.status
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Appointments</h2>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if ($_SESSION['role_id'] == 1 || $_SESSION['role_id'] == 5): ?>
        <a href="add_appointment.php" class="btn btn-success mb-3">Add Appointment</a>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <?php if ($_SESSION['role_id'] == 1): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['patient_name']); ?></td>
                    <td>
                        <?= htmlspecialchars($row['doctor_name']); ?>
                        (<?= htmlspecialchars($row['specialization']); ?>)
                    </td>
                    <td><?= $row['appointment_date']; ?></td>
                    <td><?= $row['appointment_time']; ?></td>
                    <td>
                        <span class="badge bg-<?=
                            $row['status'] == 'Confirmed' ? 'success' :
                            ($row['status'] == 'Cancelled' ? 'danger' :
                            ($row['status'] == 'Completed' ? 'secondary' : 'warning'))
                        ?>">
                            <?= $row['status']; ?>
                        </span>
                    </td>

                    <?php if ($_SESSION['role_id'] == 1): ?>
                        <td>
                            <?php if ($row['status'] == 'Pending'): ?>
                                <a href="?confirm=<?= $row['id']; ?>"
                                   class="btn btn-success btn-sm">
                                   Confirm
                                </a>

                                <a href="?cancel=<?= $row['id']; ?>"
                                   class="btn btn-warning btn-sm">
                                   Cancel
                                </a>
                            <?php endif; ?>

                            <a href="?delete=<?= $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this appointment?')">
                               Delete
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= ($_SESSION['role_id'] == 1) ? 7 : 6 ?>" class="text-center">
                    No appointments found
                </td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
