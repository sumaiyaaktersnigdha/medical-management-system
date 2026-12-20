<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../index.php");
    exit;
}

/* fetch patients */
$patients = mysqli_query($conn, "SELECT id, name FROM patients");

/* fetch medicines */
$meds = mysqli_query($conn, "SELECT * FROM medicines WHERE quantity > 0");

/* issue medicine */
if (isset($_POST['issue'])) {
    $patient_id  = $_POST['patient_id'];
    $medicine_id = $_POST['medicine_id'];
    $qty         = $_POST['quantity'];

    // insert issue
    mysqli_query($conn, "
        INSERT INTO medicine_issues (patient_id, medicine_id, quantity)
        VALUES ('$patient_id','$medicine_id','$qty')
    ");

    // reduce stock
    mysqli_query($conn, "
        UPDATE medicines
        SET quantity = quantity - $qty
        WHERE id = $medicine_id
    ");

    header("Location: issue_medicine.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Medicine</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Issue Medicine</h3>

<form method="POST" class="card p-3">

    <label>Patient</label>
    <select name="patient_id" class="form-control mb-2" required>
        <option value="">Select</option>
        <?php while($p=mysqli_fetch_assoc($patients)): ?>
            <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Medicine</label>
    <select name="medicine_id" class="form-control mb-2" required>
        <option value="">Select</option>
        <?php while($m=mysqli_fetch_assoc($meds)): ?>
            <option value="<?= $m['id'] ?>">
                <?= $m['name'] ?> (<?= $m['quantity'] ?> left)
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="1" class="form-control mb-3" required>

    <button name="issue" class="btn btn-primary">Issue</button>
</form>

</div>
</body>
</html>
