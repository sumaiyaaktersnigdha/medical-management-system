<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Check patient ID
if (!isset($_GET['id'])) {
    header("Location: view_patient.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch patient data
$query = "SELECT * FROM patients WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Patient not found";
    exit;
}

$patient = mysqli_fetch_assoc($result);

// Handle update
if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $age     = intval($_POST['age']);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update = "
        UPDATE patients 
        SET name='$name',
            age='$age',
            gender='$gender',
            phone='$phone',
            address='$address'
        WHERE id=$id
    ";

    if (mysqli_query($conn, $update)) {
        $msg = "Patient updated successfully!";
        $result = mysqli_query($conn, "SELECT * FROM patients WHERE id = $id");
        $patient = mysqli_fetch_assoc($result);
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Patient</h2>
    <hr>

    <?php if (isset($msg)) { ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($patient['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control"
                   value="<?= $patient['age'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?= ($patient['gender']=='Male')?'selected':'' ?>>Male</option>
                <option value="Female" <?= ($patient['gender']=='Female')?'selected':'' ?>>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($patient['phone']) ?>">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control"><?= htmlspecialchars($patient['address']) ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Update</button>
        <a href="view_patient.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
