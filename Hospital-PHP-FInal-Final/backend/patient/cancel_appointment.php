<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];
    $patient_id = $_SESSION['patient_id'];

    // Update appointment status to "canceled by patient"
    $stmt = $conn->prepare("UPDATE appointments SET app_status = 'canceled by patient' WHERE appointment_id = ? AND patient_id = ?");
    $stmt->bind_param("ii", $appointment_id, $patient_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Appointment canceled successfully.";
    } else {
        $_SESSION['error_msg'] = "Failed to cancel appointment.";
    }
    
    $stmt->close();
    $conn->close();

    header("Location: dashboard.php");
    exit;
}
?>
