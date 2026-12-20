<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only patient
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'patient'){
    header("Location: ../index.php");
    exit;
}

// Fetch all doctors
$doctors = mysqli_query($conn, "SELECT id, name, specialization, phone, email FROM doctors ORDER BY name ASC");

// Optional: Fetch room info if you want to show room numbers
$rooms = mysqli_query($conn, "SELECT room_number, type, status FROM rooms ORDER BY room_number ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Schedule - MMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Doctor Schedule</h2>
    <hr>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <h4>Doctors List</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($doctors) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($doctors)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['specialization']); ?></td>
                    <td><?= htmlspecialchars($row['phone']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No doctors found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <h4 class="mt-5">Room Availability</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Room Number</th>
                <th>Type</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($rooms) > 0): ?>
            <?php while($room = mysqli_fetch_assoc($rooms)): ?>
                <tr>
                    <td><?= htmlspecialchars($room['room_number']); ?></td>
                    <td><?= htmlspecialchars($room['type']); ?></td>
                    <td><?= htmlspecialchars($room['status']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="text-center">No rooms found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
