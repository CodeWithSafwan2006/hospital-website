<?php
    session_start();
    include 'assets/inc/config.php'; // Adjust this according to your database configuration

    // Delete specialization if ID is provided in the URL
    if(isset($_GET['delete'])) {
        $specialization_id = intval($_GET['delete']);
        
        // Prepare and execute the delete query
        $query = "DELETE FROM specializations WHERE specialization_id = ?";
        $stmt = $mysqli->prepare($query);
        
        if($stmt) {
            $stmt->bind_param('i', $specialization_id);
            $stmt->execute();
            
            // Check if deletion was successful
            if ($stmt->affected_rows > 0) {
                $success = "Specialization deleted successfully";
            } else {
                $err = "Failed to delete specialization";
            }
            
            $stmt->close();
        } else {
            $err = "Error preparing delete statement: " . $mysqli->error;
        }
    }

    // Fetch specializations from the database
    $sql_specializations = "SELECT * FROM specializations";
    $result_specializations = $mysqli->query($sql_specializations);
    $specializations = [];

    // Check if specializations are found
    if ($result_specializations) {
        while ($row = $result_specializations->fetch_assoc()) {
            $specializations[] = $row;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!--Head-->
    <?php include('assets/inc/head.php');?>
</head>
<body>
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Topbar Start -->
        <?php include("assets/inc/nav.php");?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <?php include("assets/inc/sidebar.php");?>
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
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="his_admin_dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Employee</a></li>
                                        <li class="breadcrumb-item active">Assign Department</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Add Specialization</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title --> 
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Add New Specialization</h4>
                                    <!--Add Specialization Form-->
                                    <form method="post" enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="inputSpecialiazation" class="col-form-label">Specialization Name</label>
                                                <input type="text" required="required" name="specialization_name" class="form-control" id="inputSpecialiazation" >
                                            </div>
                                        </div>
                                        <button type="submit" name="add_specialization" class="ladda-button btn btn-success" data-style="expand-right">Add Specialization</button>
                                    </form>
                                    <!--End Specialization Form-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Specializations</h4>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Specialization Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($specializations as $key => $specialization): ?>
                                                    <tr>
                                                        <td><?php echo $key + 1; ?></td>
                                                        <td><?php echo $specialization['specialization_name']; ?></td>
                                                        <td>
                                                            <a href="?delete=<?php echo $specialization['specialization_id'];?>" class="badge badge-danger"><i class="mdi mdi-trash-can-outline "></i> Delete</a>
                                                            <a href="update_specialization.php?specialization_id=<?php echo $specialization['specialization_id'];?>" class="badge badge-primary"><i class="mdi mdi-check-box-outline "></i> Update</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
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
    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>
    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>
    <!-- App js-->
    <script src="assets/js/app.min.js"></script>
    <!-- Loading buttons js -->
    <script src="assets/libs/ladda/spin.js"></script>
    <script src="assets/libs/ladda/ladda.js"></script>
    <!-- Buttons init js-->
    <script src="assets/js/pages/loading-btn.init.js"></script>
</body>
</html>
