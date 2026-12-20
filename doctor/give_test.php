<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php");
    exit;
}

$appointment_id = intval($_GET['appointment_id']);

/* get doctor id */
$dq = mysqli_query($conn,"SELECT id FROM doctors WHERE user_id='{$_SESSION['user_id']}'");
$doctor = mysqli_fetch_assoc($dq);

/* get patient id from appointment */
$aq = mysqli_query($conn,"SELECT patient_id FROM appointments WHERE id='$appointment_id'");
$app = mysqli_fetch_assoc($aq);
$patient_id = $app['patient_id'];

/* fetch tests */
$tests = mysqli_query($conn,"SELECT id, test_name FROM tests");

/* insert test */
if (isset($_POST['add_test'])) {
    $test_id = intval($_POST['test_id']);

    mysqli_query($conn,"
        INSERT INTO patient_tests (patient_id, test_id, status, approved)
        VALUES ('$patient_id','$test_id','Pending','No')
    ");

    header("Location: my_appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Give Test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Give Test</h3>

<form method="post">
<select name="test_id" class="form-control mb-3" required>
<option value="">-- Select Test --</option>
<?php while($t=mysqli_fetch_assoc($tests)): ?>
<option value="<?= $t['id'] ?>"><?= $t['test_name'] ?></option>
<?php endwhile; ?>
</select>

<button name="add_test" class="btn btn-primary">Add Test</button>
<a href="my_appointments.php" class="btn btn-secondary">Back</a>
</form>
</div>

</body>
</html>
