<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only Admin & Reception
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','reception'])) {
    header("Location: ../index.php");
    exit;
}

// Fetch patients for dropdown
$patients = mysqli_query($conn, "SELECT p.id, p.name, u.username 
                                 FROM patients p 
                                 LEFT JOIN users u ON p.user_id = u.id
                                 ORDER BY p.name ASC");

// Fetch doctors for dropdown (join with users table to get username)
$doctors = mysqli_query($conn, "SELECT d.id, d.name, d.specialization, u.username 
                                FROM doctors d 
                                LEFT JOIN users u ON d.user_id = u.id
                                ORDER BY d.name ASC");

// Handle form submission
if (isset($_POST['submit'])) {

    $patient_id = intval($_POST['patient_id']);
    $doctor_id  = intval($_POST['doctor_id']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);

    // Prevent double booking
    $check = mysqli_query($conn, "SELECT * FROM appointments 
                                  WHERE doctor_id='$doctor_id' 
                                  AND appointment_date='$appointment_date' 
                                  AND appointment_time='$appointment_time'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "This doctor already has an appointment at this time!";
    } else {
        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, created_at)
                  VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', NOW())";

        if (mysqli_query($conn, $query)) {
            $msg = "Appointment added successfully!";
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add Appointment</h2>
    <hr>

    <?php if (isset($msg)) { ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">Select Patient</option>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['username']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Doctor</label>
            <select name="doctor_id" class="form-control" required>
                <option value="">Select Doctor</option>
                <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                    <option value="<?= $d['id'] ?>">
                        <?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['username']) ?>) - <?= htmlspecialchars($d['specialization']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d'); ?>">
        </div>

        <div class="mb-3">
            <label>Time</label>
            <input type="time" name="appointment_time" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Book Appointment</button>
        <a href="view_appointments.php" class="btn btn-secondary">View Appointments</a>
    </form>
</div>
</body>
</html>
