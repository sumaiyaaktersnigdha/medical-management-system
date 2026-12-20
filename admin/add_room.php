<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$msg = "";

/* ADD ROOM */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $room_number = trim($_POST['room_number']);
    $type        = trim($_POST['type']);
    $cost        = intval($_POST['cost_per_day']);

    if ($room_number && $type && $cost > 0) {

        $check = mysqli_query($conn,
            "SELECT id FROM rooms WHERE room_number='$room_number'"
        );

        if (mysqli_num_rows($check) > 0) {
            $msg = "<div class='alert alert-danger'>Room already exists</div>";
        } else {
            mysqli_query($conn,"
                INSERT INTO rooms (room_number, type, cost_per_day, status)
                VALUES ('$room_number','$type','$cost','available')
            ");

            $msg = "<div class='alert alert-success'>Room added successfully</div>";
        }

    } else {
        $msg = "<div class='alert alert-warning'>All fields are required</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Add Room</h3>
        <a href="view_rooms.php" class="btn btn-secondary">Back</a>
    </div>

    <?= $msg ?>

    <form method="POST" class="card p-4 shadow">

        <div class="mb-3">
            <label class="form-label">Room Number</label>
            <input type="text" name="room_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Room Type</label>
            <select name="type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <option value="General">General</option>
                <option value="Cabin">Cabin</option>
                <option value="ICU">ICU</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Cost Per Day (৳)</label>
            <input type="number" name="cost_per_day" class="form-control" required>
        </div>

        <button class="btn btn-primary">Add Room</button>
    </form>

</div>
</body>
</html>

