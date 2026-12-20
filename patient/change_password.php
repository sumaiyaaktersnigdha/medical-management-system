<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

$msg = "";

if (isset($_POST['change'])) {
    $new = $_POST['new_password'];

    mysqli_query(
        $conn,
        "UPDATE users SET password='$new' WHERE id=".$_SESSION['user_id']
    );

    $msg = "Password changed successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
</head>
<body>

<h3>Change Password</h3>

<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST">
    <input type="password" name="new_password" placeholder="New Password" required>
    <br><br>
    <button name="change">Change</button>
</form>

<a href="dashboard.php">Back</a>

</body>
</html>
