<?php
    session_start();
    include('assets/inc/config.php');
    include('assets/inc/checklogin.php');
    check_login();
	 $doc_number = $_SESSION['doc_number'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<?php include('assets/inc/head.php');?>
<body>
    <div id="wrapper">
        <!-- Topbar Start -->
        <?php include("assets/inc/nav.php");?>
        <!-- end Topbar -->

        <!-- Left Sidebar Start -->
        <?php include("assets/inc/sidebar.php");?>
        <!-- Left Sidebar End -->

        <!-- Start Page Content here -->
        <?php
            $ret = "SELECT hd.*, s.specialization_name 
                    FROM his_docs hd
                    LEFT JOIN specializations s ON hd.specialization_id = s.specialization_id
                    WHERE hd.doc_number=?";
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $doc_number);
            $stmt->execute();
            $res = $stmt->get_result();

            while ($row = $res->fetch_object()) {
        ?>
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Profile</a></li>
                                        <li class="breadcrumb-item active">View My Profile</li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><?php echo $row->doc_fname;?> <?php echo $row->doc_lname;?>'s Profile</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-xl-6">
                            <div class="card-box text-center">
                                <img src="../doc/assets/images/users/<?php echo $row->doc_dpic;?>" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">
                                <div class="text-centre mt-3">
                                    <p class="text-muted mb-2 font-13"><strong>Employee Full Name :</strong> <span class="ml-2"><?php echo $row->doc_fname;?> <?php echo $row->doc_lname;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Employee Department :</strong> <span class="ml-2"><?php echo $row->doc_dept;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Employee Number :</strong> <span class="ml-2"><?php echo $row->doc_number;?></span></p>
                                    <p class="text-muted mb-2 font-13"><strong>Employee Email :</strong> <span class="ml-2"><?php echo $row->doc_email;?></span></p>
                                    <!-- Display Specialization -->
                                    <p class="text-muted mb-2 font-13"><strong>Specialization :</strong> <span class="ml-2"><?php echo $row->specialization_name;?></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Start -->
            <?php include('assets/inc/footer.php');?>
            <!-- Footer End -->
        </div>
        <?php } ?>
        <!-- End Page Content -->
    </div>
    <!-- END wrapper -->
    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>
    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>
    <!-- App js -->
    <script src="assets/js/app.min.js"></script>
</body>
</html>
