<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$sql = "SELECT a.appointment_id, a.appointment_time, a.app_status, d.doc_fname, d.doc_lname 
        FROM appointments a
        INNER JOIN his_docs d ON a.doctor_id = d.doc_id
        WHERE a.patient_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $sql_cancel = "UPDATE appointments SET app_status = 'Cancelled by Patient' WHERE appointment_id = ? AND patient_id = ?";
    $stmt = $conn->prepare($sql_cancel);
    $stmt->bind_param("ii", $appointment_id, $patient_id);
    if ($stmt->execute()) {
        header("Location: show_appointments.php?message=Appointment cancelled successfully");
        exit;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Appointments</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Your Appointments</h2>
        <?php if (isset($_GET['message'])) echo "<p class='text-success'>" . htmlspecialchars($_GET['message']) . "</p>"; ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Appointment Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                    <tr>
                        <td><?= htmlspecialchars($appointment['doc_fname'] . ' ' . $appointment['doc_lname']) ?></td>
                        <td><?= htmlspecialchars($appointment['appointment_time']) ?></td>
                        <td><?= htmlspecialchars($appointment['app_status']) ?></td>
                        <td>
                            <?php if ($appointment['app_status'] !== 'Cancelled by Patient'): ?>
                                <form method="post">
                                    <input type="hidden" name="appointment_id" value="<?= $appointment['appointment_id'] ?>">
                                    <input class="btn btn-danger btn-sm" type="submit" name="cancel_appointment" value="Cancel" onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                </form>
                            <?php else: ?>
                                Cancelled
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</body>
</html>