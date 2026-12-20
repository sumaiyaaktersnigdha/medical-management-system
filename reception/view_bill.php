<?php
session_start();
include("../includes/config.php");

if (!isset($_GET['bill_id']) || !is_numeric($_GET['bill_id'])) {
    die("Invalid request: Bill ID missing");
}

$bill_id = intval($_GET['bill_id']);

/* Fetch bill */
$bq = mysqli_query($conn,"
    SELECT * FROM bills WHERE id = $bill_id
");

if (!$bq || mysqli_num_rows($bq) === 0) {
    die("Bill not found");
}

$bill = mysqli_fetch_assoc($bq);

if (empty($bill['patient_id'])) {
    die("Patient not identified");
}

$patient_id = $bill['patient_id'];

/* Fetch patient */
$pq = mysqli_query($conn,"
    SELECT name FROM patients WHERE id = $patient_id
");

if (!$pq || mysqli_num_rows($pq) === 0) {
    die("Patient record missing");
}

$patient = mysqli_fetch_assoc($pq);

/* ROOM BILL */
$room = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT IFNULL(SUM(bill_amount),0) AS room_bill
    FROM room_allotments
    WHERE patient_id = $patient_id
"));

/* TEST BILL */
$test = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT IFNULL(SUM(t.cost),0) AS test_bill
    FROM patient_tests pt
    JOIN tests t ON t.id = pt.test_id
    WHERE pt.patient_id = $patient_id
    AND pt.approved = 'Yes'
"));

/* MEDICINE BILL */
$med = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT IFNULL(SUM(m.price * mi.quantity),0) AS medicine_bill
    FROM medicine_issues mi
    JOIN medicines m ON m.id = mi.medicine_id
    WHERE mi.patient_id = $patient_id
"));

$room_bill = $room['room_bill'];
$test_bill = $test['test_bill'];
$medicine_bill = $med['medicine_bill'];

$total = $room_bill + $test_bill + $medicine_bill;
?>
<!DOCTYPE html>
<html>
<head>
<title>View Bill</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Final Bill</h3>

<table class="table table-bordered">
<tr><th>Patient</th><td><?= htmlspecialchars($patient['name']) ?></td></tr>
<tr><th>Room Bill</th><td>৳<?= $room_bill ?></td></tr>
<tr><th>Test Bill</th><td>৳<?= $test_bill ?></td></tr>
<tr><th>Medicine Bill</th><td>৳<?= $medicine_bill ?></td></tr>
<tr class="table-dark"><th>Total</th><th>৳<?= $total ?></th></tr>
</table>

<a href="discharged_patients.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
