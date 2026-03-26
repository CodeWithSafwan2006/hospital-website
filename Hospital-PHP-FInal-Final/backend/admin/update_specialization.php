<?php
    session_start();
    include 'assets/inc/config.php'; // Adjust this according to your database configuration

    // Check if specialization_id is provided
    if(isset($_GET['specialization_id'])) {
        $specialization_id = $_GET['specialization_id'];

        // Fetch specialization details from the database
        $sql_specialization = "SELECT * FROM specializations WHERE specialization_id = ?";
        $stmt_specialization = $mysqli->prepare($sql_specialization);
        $stmt_specialization->bind_param('i', $specialization_id);
        $stmt_specialization->execute();
        $result_specialization = $stmt_specialization->get_result();

        // Check if specialization exists
        if($result_specialization->num_rows == 1) {
            $specialization = $result_specialization->fetch_assoc();
        } else {
            // Redirect to a error page or handle accordingly
            echo "Specialization not found";
            exit;
        }
    } else {
        // Redirect to a error page or handle accordingly
        echo "Specialization ID not provided";
        exit;
    }

    // Handle form submission for updating specialization
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['update_specialization'])) {
            $new_specialization_name = $_POST['specialization_name'];

            // SQL to update specialization
            $query = "UPDATE specializations SET specialization_name = ? WHERE specialization_id = ?";
            $stmt = $mysqli->prepare($query);

            // Bind parameters and execute the statement
            $stmt->bind_param('si', $new_specialization_name, $specialization_id);
            $stmt->execute();

            // Check if the update was successful
            if ($stmt->affected_rows > 0) {
                $success = "Specialization updated successfully";
                // Redirect to a success page or handle accordingly
                header("Location: his_admin_manage_specialization.php");
                exit;
            } else {
                $err = "Failed to update specialization";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    
    <!--Head-->
    <?php include('assets/inc/head.php');?>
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
                                    <h4 class="page-title">Update Specialization</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Update Specialization</h4>
                                        <!--Update Specialization Form-->
                                        <form method="post" enctype="multipart/form-data">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="inputSpecialization" class="col-form-label">Specialization Name</label>
                                                    <input type="text" required="required" name="specialization_name" class="form-control" id="inputSpecialization" value="<?php echo $specialization['specialization_name']; ?>" >
                                                </div>
                                             </div>

                                            <button type="submit" name="update_specialization" class="ladda-button btn btn-success" data-style="expand-right">Update Specialization</button>
                                        </form>
                                        <!--End Specialization Form-->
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
