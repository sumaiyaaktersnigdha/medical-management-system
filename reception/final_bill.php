<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../index.php");
    exit;
}

$patient_id = intval($_GET['patient_id']);

/* ---------------- ROOM BILL ---------------- */
$room_bill = 0;
$rb = mysqli_query($conn,"
    SELECT room_bill
    FROM room_allotments
    WHERE patient_id='$patient_id'
      AND status='Discharged'
    ORDER BY allotment_id DESC
    LIMIT 1
");
if ($r = mysqli_fetch_assoc($rb)) {
    $room_bill = $r['room_bill'];
}

/* ---------------- TEST BILL ---------------- */
$test_bill = 0;
$tq = mysqli_query($conn,"
    SELECT SUM(t.cost) AS total
    FROM patient_tests pt
    JOIN tests t ON pt.test_id=t.id
    WHERE pt.patient_id='$patient_id'
      AND pt.approved='Yes'
      AND pt.status='Completed'
");
$test_bill = mysqli_fetch_assoc($tq)['total'] ?? 0;

/* ---------------- MEDICINE BILL ---------------- */
$med_bill = 0;
$mq = mysqli_query($conn,"
    SELECT SUM(mi.quantity * m.price) AS total
    FROM medicine_issues mi
    JOIN medicines m ON mi.medicine_id=m.id
    JOIN prescriptions p ON mi.prescription_id=p.prescription_id
    WHERE p.patient_id='$patient_id'
");
$med_bill = mysqli_fetch_assoc($mq)['total'] ?? 0;

/* ---------------- TOTAL ---------------- */
$total = $room_bill + $test_bill + $med_bill;

/* ---------------- FINALIZE ---------------- */
if (isset($_POST['finalize'])) {
    mysqli_query($conn,"
        INSERT INTO bills (patient_id, total_amount)
        VALUES ('$patient_id','$total')
    ");
    header("Location: discharged_patients.php");
    exit;
}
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

<table class="table table-bordered">
<tr><th>Room Bill</th><td><?= $room_bill ?></td></tr>
<tr><th>Test Bill</th><td><?= $test_bill ?></td></tr>
<tr><th>Medicine Bill</th><td><?= $med_bill ?></td></tr>
<tr class="table-dark"><th>Total</th><td><?= $total ?></td></tr>
</table>

<form method="post">
<button name="finalize" class="btn btn-success">Finalize Bill</button>
<a href="discharged_patients.php" class="btn btn-secondary">Back</a>
</form>

</div>
</body>
</html>
