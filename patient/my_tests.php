<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

/* get patient id */
$pq = mysqli_query($conn,"
    SELECT id FROM patients WHERE user_id='{$_SESSION['user_id']}'
");
$p = mysqli_fetch_assoc($pq);
$patient_id = $p['id'];

/* approve test */
if (isset($_GET['approve'])) {
    $ptid = intval($_GET['approve']);
    mysqli_query($conn,"
        UPDATE patient_tests
        SET approved='Yes'
        WHERE patient_test_id='$ptid'
        AND patient_id='$patient_id'
    ");
    header("Location: my_tests.php");
    exit;
}

/* fetch tests (UPDATED) */
$tests = mysqli_query($conn,"
    SELECT
        pt.patient_test_id,
        t.test_name,
        t.cost,
        pt.status,
        pt.approved,
        pt.report_date,
        pt.report_collected
    FROM patient_tests pt
    JOIN tests t ON pt.test_id = t.id
    WHERE pt.patient_id = '$patient_id'
    ORDER BY pt.patient_test_id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Tests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>My Tests</h3>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>Test</th>
    <th>Cost</th>
    <th>Status</th>
    <th>Report Date</th>
    <th>Report</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php if (mysqli_num_rows($tests) > 0): ?>
<?php while($t = mysqli_fetch_assoc($tests)): ?>
<tr>
    <td><?= htmlspecialchars($t['test_name']) ?></td>
    <td><?= number_format($t['cost'], 2) ?></td>

    <td>
        <?php if ($t['status'] == 'Completed'): ?>
            <span class="badge bg-success">Completed</span>
        <?php else: ?>
            <span class="badge bg-warning">Pending</span>
        <?php endif; ?>
    </td>

    <td>
        <?= $t['report_date'] ? $t['report_date'] : '<span class="text-muted">Not set</span>' ?>
    </td>

    <td>
        <?php if ($t['report_collected'] == 'Yes'): ?>
            <span class="badge bg-success">Collected</span>
        <?php else: ?>
            <span class="badge bg-secondary">Not Collected</span>
        <?php endif; ?>
    </td>

    <td>
        <?php if ($t['approved'] == 'No'): ?>
            <a href="?approve=<?= $t['patient_test_id'] ?>"
               class="btn btn-success btn-sm">
               Approve
            </a>
        <?php else: ?>
            <span class="badge bg-info">Approved</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="6" class="text-center">No tests assigned</td>
</tr>
<?php endif; ?>

</tbody>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
