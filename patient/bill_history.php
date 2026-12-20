<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ===============================
   GET PATIENT ID
================================ */
$pq = mysqli_query($conn,"
    SELECT id, name
    FROM patients
    WHERE user_id = '{$_SESSION['user_id']}'
");

if (!$pq || mysqli_num_rows($pq) == 0) {
    die("Patient not found");
}

$patient = mysqli_fetch_assoc($pq);
$patient_id = $patient['id'];

/* ===============================
   ROOM BILL (if admitted)
================================ */
$room_bill = 0;
$rq = mysqli_query($conn,"
    SELECT admission_date, discharge_date, r.cost_per_day
    FROM room_allotments ra
    JOIN rooms r ON ra.room_id = r.id
    WHERE ra.patient_id = '$patient_id'
      AND ra.status = 'Discharged'
");

if ($rq && mysqli_num_rows($rq) > 0) {
    $row = mysqli_fetch_assoc($rq);
    $days = max(
        1,
        (strtotime($row['discharge_date']) - strtotime($row['admission_date'])) / 86400
    );
    $room_bill = $days * $row['cost_per_day'];
}

/* ===============================
   TEST BILL
================================ */
$test_bill = 0;
$tq = mysqli_query($conn,"
    SELECT SUM(t.cost) AS total
    FROM patient_tests pt
    JOIN tests t ON pt.test_id = t.id
    WHERE pt.patient_id = '$patient_id'
      AND pt.approved = 'Yes'
      AND pt.status = 'Completed'
");

if ($tq) {
    $test_bill = mysqli_fetch_assoc($tq)['total'] ?? 0;
}

/* ===============================
   MEDICINE BILL
================================ */
$medicine_bill = 0;
$mq = mysqli_query($conn,"
    SELECT SUM(mi.quantity * m.price) AS total
    FROM medicine_issues mi
    JOIN medicines m ON mi.medicine_id = m.id
    WHERE mi.patient_id = '$patient_id'
");

if ($mq) {
    $medicine_bill = mysqli_fetch_assoc($mq)['total'] ?? 0;
}

/* ===============================
   FINAL TOTAL
================================ */
$total = $room_bill + $test_bill + $medicine_bill;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>My Bill</h3>
<p><strong>Patient:</strong> <?= htmlspecialchars($patient['name']) ?></p>

<table class="table table-bordered">
    <tr>
        <th>Room Charges</th>
        <td>৳<?= $room_bill ?></td>
    </tr>
    <tr>
        <th>Test Charges</th>
        <td>৳<?= $test_bill ?></td>
    </tr>
    <tr>
        <th>Medicine Charges</th>
        <td>৳<?= $medicine_bill ?></td>
    </tr>
    <tr class="table-dark">
        <th>Total</th>
        <td>৳<?= $total ?></td>
    </tr>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
