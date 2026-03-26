<?php
    include 'assets/inc/config.php'; // Adjust this according to your database configuration

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_specialization'])) {
        $specialization_id = $_POST['delete_specialization'];

        // SQL to delete specialization
        $query = "DELETE FROM specializations WHERE specialization_id = ?";
        $stmt = $mysqli->prepare($query);

        if (!$stmt) {
            $err = "Error preparing delete statement: " . $mysqli->error;
        } else {
            // Bind parameters and execute the statement
            $stmt->bind_param('i', $specialization_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $success = "Specialization deleted successfully";
            } else {
                $err = "Failed to delete specialization: " . $stmt->error;
            }
        }
    }
?>
