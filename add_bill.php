<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only Admin & Reception
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','reception'])){
    header("Location: ../index.php");
    exit;
}

// Fetch patients for dropdown
$patients = mysqli_query($conn, "SELECT id, name FROM patients ORDER BY name ASC");

// Fetch appointments
$appointments = mysqli_query($conn, "SELECT a.id, p.name AS patient_name, a.appointment_date, a.appointment_time 
                                    FROM appointments a 
                                    JOIN patients p ON a.patient_id = p.id
                                    ORDER BY a.appointment_date ASC");

// Handle form submission
if(isset($_POST['submit'])){
    $patient_id = intval($_POST['patient_id']);
    $appointment_id = intval($_POST['appointment_id']);
    $consultation_fee = floatval($_POST['consultation_fee']);
    $medicine_cost = floatval($_POST['medicine_cost']);
    $test_cost = floatval($_POST['test_cost']);

    $total = $consultation_fee + $medicine_cost + $test_cost;

    $query = "INSERT INTO bills (patient_id, appointment_id, total_amount, created_at)
              VALUES ('$patient_id','$appointment_id','$total',NOW())";

    if(mysqli_query($conn, $query)){
        $msg = "Bill generated successfully! Total: $total";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Generate Bill</h2>
    <hr>

    <?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">Select Patient</option>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Appointment (Optional)</label>
            <select name="appointment_id" class="form-control">
                <option value="">Select Appointment</option>
                <?php while($a = mysqli_fetch_assoc($appointments)): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['patient_name']) ?> - <?= $a['appointment_date'] ?> <?= $a['appointment_time'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Consultation Fee</label>
            <input type="number" step="0.01" name="consultation_fee" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Medicine Cost</label>
            <input type="number" step="0.01" name="medicine_cost" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Test Cost</label>
            <input type="number" step="0.01" name="test_cost" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Generate Bill</button>
        <a href="view_bills.php" class="btn btn-secondary">View Bills</a>
    </form>
</div>
</body>
</html>
