<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch patient number safely
$pat_query = $conn->prepare("SELECT pat_number FROM his_patients WHERE pat_id = ?");
if (!$pat_query) {
    die("Prepare failed: " . $conn->error); // Debugging output
}
$pat_query->bind_param("i", $patient_id);
$pat_query->execute();
$pat_result = $pat_query->get_result();
$patient_data = $pat_result->fetch_assoc();
$pat_query->close();

if (!$patient_data) {
    die("Patient not found.");
}

$patient_number = $patient_data['pat_number'];

// Fetch patient medical history (fix column name)
$stmt = $conn->prepare("SELECT pres_number, pres_pat_ailment, pres_ins, pres_date FROM his_prescriptions WHERE pres_pat_number = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error); // Debugging output
}
$stmt->bind_param("s", $patient_number);
$stmt->execute();
$medical_history = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
</head>
<body>
    <div id="wrapper">
        <?php include('assets/inc/nav.php'); ?>
        <?php include('assets/inc/sidebar.php'); ?>
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Medical History</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                        <a href="generate_pdf.php" class="btn btn-danger mb-3">Download PDF</a>

                            <h4 class="header-title">Your Medical Records</h4>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Prescription Number</th>
                                            <th>Ailment</th>
                                            <th>Prescription</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($row = $medical_history->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['pres_number']) ?></td>
        <td><?= htmlspecialchars($row['pres_pat_ailment']) ?></td>
        <td><?= strip_tags($row['pres_ins']) ?></td> <!-- Removes HTML tags -->
        <td><?= date("d M Y", strtotime($row['pres_date'])) ?></td>
    </tr>
<?php endwhile; ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('assets/inc/footer.php'); ?>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.min.js"></script>
</body>
</html>
