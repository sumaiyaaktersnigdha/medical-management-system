<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 6) {
    header("Location: ../index.php");
    exit;
}

/* Set report date */
if (isset($_POST['set_date'])) {
    $ptid = intval($_POST['patient_test_id']);
    $date = $_POST['report_date'];

    mysqli_query($conn,"
        UPDATE patient_tests
        SET report_date='$date'
        WHERE patient_test_id='$ptid'
    ");

    header("Location: pending_tests.php");
    exit;
}

/* Confirm report collected */
if (isset($_GET['collect'])) {
    $ptid = intval($_GET['collect']);

    mysqli_query($conn,"
        UPDATE patient_tests
        SET report_collected='Yes',
            status='Completed'
        WHERE patient_test_id='$ptid'
    ");

    header("Location: pending_tests.php");
    exit;
}

/* Fetch approved tests */
$tests = mysqli_query($conn,"
    SELECT
      pt.patient_test_id,
      p.name,
      t.test_name,
      pt.test_date,
      pt.report_date,
      pt.report_collected
    FROM patient_tests pt
    JOIN patients p ON pt.patient_id=p.id
    JOIN tests t ON pt.test_id=t.id
    WHERE pt.approved='Yes'
      AND pt.status='Pending'
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Lab Tests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Approved Tests</h3>

<table class="table table-bordered">
<tr>
<th>Patient</th>
<th>Test</th>
<th>Test Date</th>
<th>Report Date</th>
<th>Action</th>
</tr>

<?php while($t=mysqli_fetch_assoc($tests)): ?>
<tr>
<td><?= $t['name'] ?></td>
<td><?= $t['test_name'] ?></td>
<td><?= $t['test_date'] ?></td>

<form method="post">
<td>
<input type="date" name="report_date" class="form-control"
       value="<?= $t['report_date'] ?>" required>
<input type="hidden" name="patient_test_id"
       value="<?= $t['patient_test_id'] ?>">
</td>
<td>
<?php if (!$t['report_date']): ?>
<button name="set_date" class="btn btn-primary btn-sm">
Set Date
</button>
<?php else: ?>
<a href="?collect=<?= $t['patient_test_id'] ?>"
   class="btn btn-success btn-sm"
   onclick="return confirm('Confirm report collected?')">
Confirm Collected
</a>
<?php endif; ?>
</td>
</form>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
