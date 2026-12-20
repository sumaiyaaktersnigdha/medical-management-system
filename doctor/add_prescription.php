<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php");
    exit;
}

$appointment_id = $_GET['appointment_id'];

/* get doctor + patient */
$app = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT a.patient_id, d.id AS doctor_id
    FROM appointments a
    JOIN doctors d ON d.user_id='{$_SESSION['user_id']}'
    WHERE a.id='$appointment_id'
"));

$medicines = mysqli_query($conn,"SELECT id, name FROM medicines");

if (isset($_POST['save'])) {

    mysqli_query($conn,"
        INSERT INTO prescriptions (appointment_id, doctor_id, patient_id)
        VALUES ('$appointment_id','{$app['doctor_id']}','{$app['patient_id']}')
    ");

    $prescription_id = mysqli_insert_id($conn);

    foreach ($_POST['medicine_id'] as $i => $mid) {
        $qty = $_POST['quantity'][$i];
        mysqli_query($conn,"
            INSERT INTO prescription_medicines
            (prescription_id, medicine_id, quantity)
            VALUES ('$prescription_id','$mid','$qty')
        ");
    }

    header("Location: my_appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Prescription</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Add Prescription</h3>

<form method="post">

<div class="row mb-2">
    <div class="col">
        <select name="medicine_id[]" class="form-control" required>
            <option value="">Select Medicine</option>
            <?php while($m=mysqli_fetch_assoc($medicines)){ ?>
                <option value="<?= $m['id'] ?>"><?= $m['name'] ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col">
        <input type="number" name="quantity[]" class="form-control" placeholder="Qty" required>
    </div>
</div>

<button name="save" class="btn btn-primary">Save Prescription</button>
<a href="my_appointments.php" class="btn btn-secondary">Back</a>

</form>
</div>
</body>
</html>
