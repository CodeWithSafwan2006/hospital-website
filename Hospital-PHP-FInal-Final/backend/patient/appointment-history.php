<?php
session_start();
error_reporting(0);
include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['cancel']) && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    
    $stmt = $conn->prepare("UPDATE appointments SET app_status='Cancelled by Patient' WHERE appointment_id = ? AND patient_id = ?");
    $stmt->bind_param("ii", $appointment_id, $_SESSION['patient_id']);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Your appointment has been cancelled!";
    }
    $stmt->close();
    header("Location: appointment-history.php");
    exit;
}

$sql = "SELECT a.appointment_id, a.appointment_time, a.app_status, d.doc_fname, d.doc_lname 
        FROM appointments a
        INNER JOIN his_docs d ON a.doctor_id = d.doc_id
        WHERE a.patient_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['patient_id']);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment History</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Appointment History</h2>
        <?php if (isset($_SESSION['msg'])) { echo "<p class='text-success'>" . $_SESSION['msg'] . "</p>"; unset($_SESSION['msg']); } ?>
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
                                <a href="appointment-history.php?id=<?= $appointment['appointment_id'] ?>&cancel=update" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                    Cancel
                                </a>
                            <?php else: ?>
                                Canceled
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>