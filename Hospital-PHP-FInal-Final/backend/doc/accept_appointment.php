<?php
session_start();
include('assets/inc/db_config.php');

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

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    // Update appointment status to "approved"
    $sql = "UPDATE appointments SET app_status = 'approved' WHERE appointment_id = '$appointment_id'";
    if ($conn->query($sql) === TRUE) {
        // Redirect back to doctor dashboard after accepting appointment
        header("Location: his_doc_dashboard.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
