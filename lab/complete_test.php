<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 6) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: pending_tests.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE patient_tests
    SET status = 'Completed'
    WHERE patient_test_id = '$id'
");

header("Location: pending_tests.php");
exit;
