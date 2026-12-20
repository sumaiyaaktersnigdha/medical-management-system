<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

$rooms = mysqli_query(
    $conn,
    "SELECT room_number, type FROM rooms WHERE status='available'"
);

if (!$rooms) {
    die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Available Rooms</h3>

    <?php if (mysqli_num_rows($rooms) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Room Number</th>
                <th>Type</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($rooms)): ?>
            <tr>
                <td><?= htmlspecialchars($r['room_number']) ?></td>
                <td><?= htmlspecialchars($r['type']) ?></td>
                <td><span class="badge bg-success">Available</span></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No rooms available.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
