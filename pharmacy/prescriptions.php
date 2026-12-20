<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../index.php");
    exit;
}

$result = mysqli_query($conn,"
    SELECT pr.prescription_id, p.name AS patient, pr.notes
    FROM prescriptions pr
    JOIN patients p ON pr.patient_id = p.id
    ORDER BY pr.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Prescriptions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Prescriptions</h3>

<table class="table table-bordered">
<tr>
    <th>Patient</th>
    <th>Prescription</th>
    <th>Action</th>
</tr>

<?php while($r=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= htmlspecialchars($r['patient']) ?></td>
<td><?= nl2br(htmlspecialchars($r['notes'])) ?></td>
<td>
    <a href="issue_medicine.php?pid=<?= $r['prescription_id'] ?>"
       class="btn btn-success btn-sm">
       Issue Medicine
    </a>
</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
