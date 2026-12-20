<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['appointment_id'])) {
    header("Location: my_appointments.php");
    exit;
}

$appointment_id = intval($_GET['appointment_id']);

/* Get doctor id */
$dq = mysqli_query($conn,
    "SELECT id FROM doctors WHERE user_id = '{$_SESSION['user_id']}'"
);
$doctor = mysqli_fetch_assoc($dq);
$doctor_id = $doctor['id'];

/* Get patient id from appointment */
$aq = mysqli_query($conn,
    "SELECT patient_id FROM appointments WHERE id = '$appointment_id'"
);
$app = mysqli_fetch_assoc($aq);

if (!$app) {
    die("Invalid appointment");
}

$patient_id = $app['patient_id'];

/* Save prescription */
if (isset($_POST['save'])) {

    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $insert = mysqli_query($conn,"
        INSERT INTO prescriptions
        (appointment_id, doctor_id, patient_id, notes)
        VALUES
        ('$appointment_id','$doctor_id','$patient_id','$notes')
    ");

    if (!$insert) {
        die("SQL Error: " . mysqli_error($conn));
    }

    header("Location: my_appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Give Prescription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Give Prescription</h3>

    <form method="post">
        <div class="mb-3">
            <label>Prescription Notes</label>
            <textarea name="notes" class="form-control" rows="5" required></textarea>
        </div>

        <button name="save" class="btn btn-primary">Save Prescription</button>
        <a href="my_appointments.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
