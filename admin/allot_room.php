<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

/* Protect admin */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

/* Fetch patients */
$patients = mysqli_query($conn, "SELECT id, name FROM patients");

/* Fetch available rooms */
$rooms = mysqli_query($conn, "
    SELECT id, room_number 
    FROM rooms 
    WHERE status = 'Available'
");

if (isset($_POST['allot'])) {

    $patient_id = $_POST['patient_id'];
    $room_id    = $_POST['room_id'];

    /* Insert allotment */
    mysqli_query($conn, "
        INSERT INTO room_allotments (patient_id, room_id, status)
        VALUES ('$patient_id', '$room_id', 'Admitted')
    ");

    /* Update room status */
    mysqli_query($conn, "
        UPDATE rooms SET status='Occupied'
        WHERE id='$room_id'
    ");

    header("Location: view_allotments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Allot Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Room Allotment</h3>

<form method="post">

<div class="mb-3">
    <label>Patient</label>
    <select name="patient_id" class="form-control" required>
        <option value="">Select Patient</option>
        <?php while ($p = mysqli_fetch_assoc($patients)) { ?>
        <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
        <?php } ?>
    </select>
</div>

<div class="mb-3">
    <label>Room</label>
    <select name="room_id" class="form-control" required>
        <option value="">Select Room</option>
        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
        <option value="<?= $r['id'] ?>">
            <?= $r['room_number'] ?>
        </option>
        <?php } ?>
    </select>
</div>

<button type="submit" name="allot" class="btn btn-primary">
    Allot Room
</button>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</form>
</div>

</body>
</html>
