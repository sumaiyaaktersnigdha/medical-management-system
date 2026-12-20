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

/* fetch doctors */
$doctors = mysqli_query($conn, "SELECT id, name FROM doctors");

$msg = "";

if (isset($_POST['book'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    mysqli_query(
        $conn,
        "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time)
         VALUES ($patient_id, $doctor_id, '$date', '$time')"
    );

    $msg = "Appointment booked successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Book Appointment</h3>

    <?php if($msg): ?>
        <div class="alert alert-success"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">

        <label>Doctor</label>
        <select name="doctor_id" class="form-control mb-2" required>
            <option value="">Select Doctor</option>
            <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Date</label>
        <input type="date" name="date" class="form-control mb-2" required>

        <label>Time</label>
        <input type="text" name="time" class="form-control mb-2" placeholder="10:00 AM" required>

        <button name="book" class="btn btn-primary">Book</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
