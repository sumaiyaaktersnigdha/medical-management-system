<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

/* Protect admin page */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$msg = "";

/* Handle form submit */
if (isset($_POST['add'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int) $_POST['quantity'];
    $price    = (int) $_POST['price'];

    $sql = "
        INSERT INTO medicines (name, category, quantity, price)
        VALUES ('$name', '$category', '$quantity', '$price')
    ";

    if (mysqli_query($conn, $sql)) {
        $msg = "Medicine added successfully";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medicine | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Add Medicine</h3>

<?php if ($msg) { ?>
    <div class="alert alert-info"><?= $msg ?></div>
<?php } ?>

<form method="post">

    <div class="mb-3">
        <label class="form-label">Medicine Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price (per unit)</label>
        <input type="number" name="price" class="form-control" min="1" required>
    </div>

    <button type="submit" name="add" class="btn btn-primary">
        Add Medicine
    </button>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>

</form>
</div>

</body>
</html>
