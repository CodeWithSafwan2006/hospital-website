    <?php
    session_start();
    include 'db_config.php';

    if (!isset($_SESSION['patient_id'])) {
        header("Location: login.php");
        exit;
    }

    $patient_id = $_SESSION['patient_id'];

    // Fetch patient details
    $stmt = $conn->prepare("SELECT pat_fname, pat_lname FROM his_patients WHERE pat_id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $stmt->close();

    // Fetch patient appointments
    $appointments_stmt = $conn->prepare("SELECT appointment_id, doctor_id, appointment_time, app_status FROM appointments WHERE patient_id = ?");
    $appointments_stmt->bind_param("i", $patient_id);
    $appointments_stmt->execute();
    $appointments = $appointments_stmt->get_result();
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Patient Dashboard</title>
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
                                    <h4 class="page-title">Welcome, <?= htmlspecialchars($patient['pat_fname'] . ' ' . $patient['pat_lname']) ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-4">
                                <div class="card widget-rounded-circle">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                                                    <i class="mdi mdi-calendar font-22 avatar-title text-primary"></i>
                                                </div>
                                            </div>
                                            <div class="col-6 text-right">
                                                <h3 class="text-dark">Appointments</h3>
                                                <p class="text-muted">Manage your appointments</p>
                                                <a href="show_appointments.php" class="btn btn-primary btn-sm">View Appointments</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card widget-rounded-circle">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                                    <i class="mdi mdi-plus-circle font-22 avatar-title text-success"></i>
                                                </div>
                                            </div>
                                            <div class="col-6 text-right">
                                                <h3 class="text-dark">Book Appointment</h3>
                                                <p class="text-muted">Schedule a new appointment</p>
                                                <a href="book_appointment.php" class="btn btn-success btn-sm">Book Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h2 class="mt-5">Your Appointments</h2>

    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['message']) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="thead-dark">
                        <tr>
                            <th>Doctor</th>
                            <th>Appointment Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch Appointments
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
                        
                        foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($appointment['doc_fname'] . ' ' . $appointment['doc_lname']) ?></strong></td>
                                <td><i class="bi bi-calendar-check"></i> <?= date("d M Y, h:i A", strtotime($appointment['appointment_time'])) ?></td>
                                <td>
                                    <?php
                                    if ($appointment['app_status'] == 'pending') {
                                        echo "<span class='badge bg-warning text-dark'>Pending</span>";
                                    } elseif ($appointment['app_status'] == 'approved') {
                                        echo "<span class='badge bg-success'>Accepted</span>";
                                    } elseif ($appointment['app_status'] == 'Cancelled by Patient') {
                                        echo "<span class='badge bg-danger'>Cancelled by You</span>";
                                    } elseif ($appointment['app_status'] == 'Cancelled by Doctor') {
                                        echo "<span class='badge bg-secondary'>Cancelled by Doctor</span>";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($appointment['app_status'] == 'pending'): ?>
                                        <form method="post">
                                            <input type="hidden" name="appointment_id" value="<?= $appointment['appointment_id'] ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="submit" name="cancel_appointment" onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                                <i class="bi bi-x-circle"></i> Cancel
                                            </button>
                                        </form>
                                    <?php elseif ($appointment['app_status'] == 'Cancelled by Patient'): ?>
                                        <span class="text-muted">Cancelled</span>
                                    <?php else: ?>
                                        <span class="text-muted"> </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
