<?php
session_start();
include("../includes/config.php");

/* Admin protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST['add_doctor'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    /* Check username uniqueness */
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Username already exists!";
    } else {

        /* 1️⃣ Insert into users table */
        $user_sql = "INSERT INTO users (username, password, role_id)
                     VALUES ('$username', '$password', 2)";

        if (mysqli_query($conn, $user_sql)) {

            $user_id = mysqli_insert_id($conn);

            /* 2️⃣ Insert into doctors table */
            $doctor_sql = "INSERT INTO doctors (user_id, name, specialization, phone)
                           VALUES ($user_id, '$name', '$specialization', '$phone')";
            mysqli_query($conn, $doctor_sql);

            $message = "Doctor added successfully!";
        } else {
            $message = "Error adding doctor.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Add Doctor</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">

        <div class="mb-3">
            <label>Doctor Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <hr>

        <div class="mb-3">
            <label>Username (for login)</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Initial Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="add_doctor" class="btn btn-primary">
            Add Doctor
        </button>

        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
