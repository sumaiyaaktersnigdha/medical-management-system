<?php
session_start();
include __DIR__ . '/../includes/config.php';

// Check admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// Check patient ID
if(!isset($_GET['id'])){
    header("Location: view_patient.php");
    exit;
}

$id = intval($_GET['id']);

// Delete patient
$query = "DELETE FROM patients WHERE id='$id'";
mysqli_query($conn, $query);

// Redirect back to view patients
header("Location: view_patient.php");
exit;
?>
