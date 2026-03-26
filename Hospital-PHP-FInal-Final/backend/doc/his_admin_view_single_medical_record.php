<?php
session_start();
include('assets/inc/config.php');
include('assets/inc/checklogin.php');
check_login();

if (!isset($_GET['mdr_id']) || empty($_GET['mdr_id'])) {
    die("<script>alert('Invalid Medical Record ID!'); window.location='his_doc_dashboard.php';</script>");
}

$mdr_id = intval($_GET['mdr_id']); // Ensures it's an integer

// Prepare SQL query to fetch medical record
$query = "SELECT * FROM his_medical_records WHERE mdr_id = ?";
$stmt = $mysqli->prepare($query);

if (!$stmt) {
    die("<script>alert('Database error: " . $mysqli->error . "'); window.location='his_doc_dashboard.php';</script>");
}

$stmt->bind_param('i', $mdr_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_object();

if (!$row) {
    die("<script>alert('No medical record found!'); window.location='his_doc_dashboard.php';</script>");
}

// Store record details
$mdr_number = $row->mdr_number;
$patient_name = $row->mdr_pat_name;
$patient_age = $row->mdr_pat_age;
$patient_number = $row->mdr_pat_number;
$patient_ailment = $row->mdr_pat_ailment;
$prescription = $row->mdr_pat_prescr;
$date_recorded = date("d/m/Y - h:i:s", strtotime($row->mdr_date_rec));
?>

<!DOCTYPE html>
<html lang="en">
<?php include('../../assets/inc/head.php'); ?>
<body>
    <div id="wrapper">
        <?php include('../../assets/inc/nav.php'); ?>
        <?php include("../../assets/inc/sidebar.php"); ?>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Medical Record #<?php echo htmlspecialchars($mdr_number); ?></h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card-box">
                                <div class="row">
                                    <div class="col-xl-5">
                                        <img src="../../assets/images/medical_record.png" alt="Medical Record" class="img-fluid mx-auto d-block rounded">
                                    </div>
                                    <div class="col-xl-7">
                                        <h2>Name: <?php echo htmlspecialchars($patient_name); ?></h2>
                                        <h3 class="text-danger">Age: <?php echo htmlspecialchars($patient_age); ?> Years</h3>
                                        <h3 class="text-danger">Patient Number: <?php echo htmlspecialchars($patient_number); ?></h3>
                                        <h3 class="text-danger">Patient Ailment: <?php echo htmlspecialchars($patient_ailment); ?></h3>
                                        <h3 class="text-danger">Date Recorded: <?php echo $date_recorded; ?></h3>
                                        <h2 class="align-center">Prescription</h2>
                                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($prescription)); ?></p>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>     
                </div> 
            </div> 

            <?php include('../../assets/inc/footer.php'); ?>
        </div>
    </div>

    <script src="../../assets/js/vendor.min.js"></script>
    <script src="../../assets/js/app.min.js"></script>
</body>
</html>
