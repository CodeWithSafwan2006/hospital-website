<?php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Success</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/success.css">
</head>
<body>

<div class="container text-center mt-5">
    <div class="success-animation">
        <svg viewBox="0 0 100 100">
            <path class="checkmark" fill="none" stroke="#28a745" stroke-width="8" d="M20 50 L40 70 L80 30"></path>
        </svg>
    </div>
    <h2 class="text-success mt-3">Appointment Booked Successfully!</h2>
    <p class="text-muted">Your appointment has been scheduled. You will receive a confirmation soon.</p>
    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <a href="book_appointment.php" class="btn btn-outline-success">Book Another Appointment</a>
    </div>
</div>

</body>
</html>
