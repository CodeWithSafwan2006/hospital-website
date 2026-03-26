<?php
session_start();
include('assets/inc/config.php');
include('assets/inc/checklogin.php');
check_login();

$doc_id = $_SESSION['doc_id'];

// Fetch appointments for the current doctor
$stmt = $mysqli->prepare("SELECT a.appointment_time, a.app_status, a.appointment_id, p.pat_fname, p.pat_lname FROM appointments a INNER JOIN his_patients p ON a.patient_id = p.pat_id WHERE a.doctor_id = ?");
if ($stmt === false) {
    die("Error: " . $mysqli->error);
}
$stmt->bind_param("i", $doc_id);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!--Head Code-->
    <?php include("assets/inc/head.php");?>
</head>
<body>

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <?php include('assets/inc/nav.php');?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php include('assets/inc/sidebar.php');?>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Hospital Management Information System Dashboard</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <div class="row">
                        <!-- Display appointments -->
                        <div class="col-md-12">
                            <div class="card-box">
                                <h4 class="header-title mb-3">Appointments</h4>
                                <div class="table-responsive">
                                    <table class="table table-borderless table-hover table-centered m-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Patient Name</th>
                                                <th>Appointment Time</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($appointments as $appointment): ?>
                                                <tr>
                                                    <td><?php echo $appointment['pat_fname']; ?></td>
                                                    <td><?php echo $appointment['appointment_time']; ?></td>
                                                    <td><?php echo ucfirst($appointment['app_status']); ?></td>
                                                    <td>
                                                        <?php if ($appointment['app_status'] == 'pending'): ?>
                                                            <a href="accept_appointment.php?id=<?php echo $appointment['appointment_id']; ?>">Accept</a> | 
                                                            <a href="cancel_appointment.php?id=<?php echo $appointment['appointment_id']; ?>">Cancel</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- End Display appointments -->
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->
            <!-- Footer Start -->
            <?php include('assets/inc/footer.php');?>
            <!-- end Footer -->
        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>
    <!-- Plugins js-->
    <script src="assets/libs/flatpickr/flatpickr.min.js"></script>
    <!-- Dashboar 1 init js-->
    <script src="assets/js/pages/dashboard-1.init.js"></script>
    <!-- App js-->
    <script src="assets/js/app.min.js"></script>

</body>
</html>
