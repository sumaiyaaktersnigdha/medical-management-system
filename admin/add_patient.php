<?php
session_start();
include("../includes/config.php");

/* Protect page: admin only */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST['add_patient'])) {

    // Patient info
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $age     = mysqli_real_escape_string($conn, $_POST['age']);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Login info
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    /* 1️⃣ Check username uniqueness */
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ Username already exists!";
    } else {

        /* 2️⃣ Insert into users table (login) */
        $user_sql = "INSERT INTO users (username, password, role_id)
                     VALUES ('$username', '$password', 3)";

        if (mysqli_query($conn, $user_sql)) {

            $user_id = mysqli_insert_id($conn); // IMPORTANT

            /* 3️⃣ Insert into patients table (profile) */
            $patient_sql = "INSERT INTO patients
                (user_id, name, age, gender, phone, address)
                VALUES
                ($user_id, '$name', $age, '$gender', '$phone', '$address')";

            if (mysqli_query($conn, $patient_sql)) {
                $message = "✅ Patient added successfully!";
            } else {
                $message = "❌ Error adding patient profile.";
            }

        } else {
            $message = "❌ Error creating login account.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Add Patient</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">

        <h5 class="mb-3">Patient Information</h5>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>

        <hr>

        <h5 class="mb-3">Login Information</h5>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Initial Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="add_patient" class="btn btn-primary">
            Add Patient
        </button>

        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
