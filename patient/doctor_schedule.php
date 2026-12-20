<?php
session_start();
include("../includes/config.php");

/* Protect patient */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

/* Fetch doctors */
$result = mysqli_query($conn,"
    SELECT name, specialization
    FROM doctors
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Doctor Schedule</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>Doctor Name</th>
    <th>Specialization</th>
    <th>Availability</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['specialization']) ?></td>
    <td>Available (9:00 AM – 5:00 PM)</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
