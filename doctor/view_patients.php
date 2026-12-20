<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only doctor
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../index.php");
    exit;
}

$doctor_name = $_SESSION['username'];

// Fetch patients assigned to this doctor
$query = "SELECT p.* FROM patients p 
          JOIN appointments a ON p.id = a.patient_id 
          WHERE a.doctor_name = '$doctor_name'
          ORDER BY p.name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>My Patients</h2>
    <hr>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= $row['age']; ?></td>
                        <td><?= $row['gender']; ?></td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['address']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No patients assigned</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
