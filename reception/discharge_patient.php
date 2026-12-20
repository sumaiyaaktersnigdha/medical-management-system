<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['allotment_id'])) {
    die("Invalid request");
}

$allotment_id = intval($_GET['allotment_id']);

/* Get allotment details */
$q = mysqli_query($conn,"
    SELECT ra.patient_id,
           ra.room_id,
           ra.admission_date,
           r.cost_per_day
    FROM room_allotments ra
    JOIN rooms r ON ra.room_id = r.id
    WHERE ra.allotment_id = $allotment_id
      AND ra.status = 'Admitted'
");

if (mysqli_num_rows($q) == 0) {
    die("Invalid or already discharged");
}

$data = mysqli_fetch_assoc($q);

/* Calculate stay days */
$admit_date = new DateTime($data['admission_date']);
$today      = new DateTime();
$days       = $admit_date->diff($today)->days;
$days       = max(1, $days);

/* Room bill */
$room_bill = $days * $data['cost_per_day'];

/* Update room allotment */
mysqli_query($conn,"
    UPDATE room_allotments
    SET status='Discharged',
        discharge_date=CURDATE(),
        bill_amount='$room_bill'
    WHERE allotment_id=$allotment_id
");

/* Make room available */
mysqli_query($conn,"
    UPDATE rooms
    SET status='available',
        patient_id=NULL
    WHERE id={$data['room_id']}
");

/* Insert bill */
mysqli_query($conn,"
    INSERT INTO bills (patient_id, total_amount)
    VALUES ({$data['patient_id']}, '$room_bill')
");

header("Location: discharged_patients.php");
exit;
