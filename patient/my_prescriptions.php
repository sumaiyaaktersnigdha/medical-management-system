<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

$p = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT id FROM patients WHERE user_id='{$_SESSION['user_id']}'
"));
$patient_id = $p['id'];

$pres = mysqli_query($conn,"
    SELECT pr.notes, pr.created_at, d.name AS doctor
    FROM prescriptions pr
    JOIN doctors d ON pr.doctor_id = d.id
    WHERE pr.patient_id='$patient_id'
    ORDER BY pr.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Prescriptions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>My Prescriptions</h3>

<table class="table table-bordered">
<tr class="table-dark">
    <th>Doctor</th>
    <th>Prescription</th>
    <th>Date</th>
</tr>

<?php if(mysqli_num_rows($pres)>0){ ?>
<?php while($r=mysqli_fetch_assoc($pres)){ ?>
<tr>
<td><?= htmlspecialchars($r['doctor']) ?></td>
<td><?= nl2br(htmlspecialchars($r['notes'])) ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr><td colspan="3" class="text-center">No prescriptions</td></tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
