<?php
session_start();
include("../includes/config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ===============================
   DETERMINE PATIENT AUTOMATICALLY
================================ */

/* Case 1: Reception opened bill from discharged list */
if ($_SESSION['role_id'] == 5 && isset($_SESSION['selected_patient_id'])) {
    $patient_id = intval($_SESSION['selected_patient_id']);
}

/* Case 2: Patient viewing own bill */
elseif ($_SESSION['role_id'] == 3) {
    $q = mysqli_query($conn,"
        SELECT id FROM patients WHERE user_id='{$_SESSION['user_id']}'
    ");
    $p = mysqli_fetch_assoc($q);
    $patient_id = $p['id'];
}

/* Case 3: Admin or fallback */
elseif (isset($_GET['patient_id'])) {
    $patient_id = intval($_GET['patient_id']);
}

/* If still not found */
else {
    die("Patient not identified");
}

/* ===============================
   FETCH PATIENT INFO
================================ */
$pinfo = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT name FROM patients WHERE id=$patient_id
"));

/* ===============================
   ROOM BILL
================================ */
$room_bill = 0;
$r = mysqli_query($conn,"
    SELECT admission_date, discharge_date, r.cost_per_day
    FROM room_allotments ra
    JOIN rooms r ON ra.room_id = r.id
    WHERE ra.patient_id=$patient_id
      AND ra.status='Discharged'
");

if ($r && mysqli_num_rows($r) > 0) {
    $row = mysqli_fetch_assoc($r);
    $days = max(1, (strtotime($row['discharge_date']) - strtotime($row['admission_date'])) / 86400);
    $room_bill = $days * $row['cost_per_day'];
}

/* ===============================
   TEST BILL
================================ */
$test_bill = 0;
$t = mysqli_query($conn,"
    SELECT SUM(t.cost) AS total
    FROM patient_tests pt
    JOIN tests t ON pt.test_id=t.id
    WHERE pt.patient_id=$patient_id
      AND pt.approved='Yes'
");
$test_bill = mysqli_fetch_assoc($t)['total'] ?? 0;

/* ===============================
   MEDICINE BILL
================================ */
$med_bill = 0;
$m = mysqli_query($conn,"
    SELECT SUM(mi.quantity * m.price) AS total
    FROM medicine_issues mi
    JOIN medicines m ON mi.medicine_id=m.id
    WHERE mi.patient_id=$patient_id
");
$med_bill = mysqli_fetch_assoc($m)['total'] ?? 0;

$total = $room_bill + $test_bill + $med_bill;
?>
<!DOCTYPE html>
<html>
<head>
<title>Final Bill</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Final Bill</h3>
<p><strong>Patient:</strong> <?= htmlspecialchars($pinfo['name']) ?></p>

<table class="table table-bordered">
<tr><th>Room Bill</th><td>৳<?= $room_bill ?></td></tr>
<tr><th>Test Bill</th><td>৳<?= $test_bill ?></td></tr>
<tr><th>Medicine Bill</th><td>৳<?= $med_bill ?></td></tr>
<tr class="table-dark"><th>Total</th><td>৳<?= $total ?></td></tr>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
