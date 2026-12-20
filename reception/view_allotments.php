<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($conn,"
    SELECT ra.*, p.name AS patient_name, r.room_number
    FROM room_allotments ra
    JOIN patients p ON ra.patient_id = p.id
    JOIN rooms r ON ra.room_id = r.id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Room Allotments | Reception</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Room Allotments</h3>

<table class="table table-bordered">
<tr>
    <th>Patient</th>
    <th>Room</th>
    <th>Admission</th>
    <th>Discharge</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['room_number'] ?></td>
    <td><?= $row['admission_date'] ?></td>
    <td><?= $row['discharge_date'] ?? '-' ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <?php if ($row['status'] == 'Admitted') { ?>
            <a class="btn btn-danger btn-sm"
               href="discharge_patient.php?id=<?= $row['allotment_id'] ?>">
               Discharge
            </a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>
