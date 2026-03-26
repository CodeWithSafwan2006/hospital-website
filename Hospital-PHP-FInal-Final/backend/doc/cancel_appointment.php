<?php
// Start the session and include necessary configuration
session_start();
include('assets/inc/config.php');

// Check if the user is logged in
if (!function_exists('check_login')) {
    // Define the check_login function if not already defined
    function check_login() {
        if(!isset($_SESSION['doc_id'])) {
            // Redirect the user to the login page if they are not logged in
            header("Location: login.php");
            exit;
        }
    }
}

// Check login status
check_login();

// Get the doctor ID from the session
$doc_id = $_SESSION['doc_id'];

// Check if the appointment ID is provided via GET request
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    // Update appointment status to "cancelled" in the database
    $sql = "UPDATE appointments SET app_status = 'cancelled' WHERE appointment_id = ?";
    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) {
        echo "Error: " . $mysqli->error;
        exit;
    }
    $stmt->bind_param("i", $appointment_id);
    if ($stmt->execute()) {
        // Redirect back to doctor dashboard after cancelling appointment
        header("Location: his_doc_dashboard.php");
        exit;
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}
?>
