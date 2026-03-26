<?php
session_start();
include('assets/inc/config.php'); // Include Database Connection

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient details
$stmt = $conn->prepare("SELECT pat_fname, pat_lname, pat_age, pat_phone, pat_number FROM patients WHERE pat_id=?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle AJAX Requests for Profile Update or Password Change
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header('Content-Type: application/json');

    // Handle Profile Update
    if (isset($_POST['update_profile'])) {
        $new_fname = $_POST['new_fname'];
        $new_lname = $_POST['new_lname'];
        $new_age = $_POST['new_age'];
        $new_phone = $_POST['new_phone'];

        $stmt = $conn->prepare("UPDATE patients SET pat_fname=?, pat_lname=?, pat_age=?, pat_phone=? WHERE pat_id=?");
        $stmt->bind_param("ssisi", $new_fname, $new_lname, $new_age, $new_phone, $patient_id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update profile"]);
        }

        $stmt->close();
        exit;
    }

    // Handle Password Change
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            echo json_encode(["status" => "error", "message" => "New passwords do not match"]);
            exit;
        }

        $stmt = $conn->prepare("SELECT pat_password FROM patients WHERE pat_id=?");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $stmt->bind_result($db_password);
        $stmt->fetch();
        $stmt->close();

        if (!password_verify($old_password, $db_password)) {
            echo json_encode(["status" => "error", "message" => "Old password is incorrect"]);
            exit;
        }

        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE patients SET pat_password=? WHERE pat_id=?");
        $stmt->bind_param("si", $hashed_password, $patient_id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Password updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update password"]);
        }

        $stmt->close();
        exit;
    }

    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/app.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .profile-card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .profile-img { width: 100px; height: 100px; border-radius: 50%; margin-bottom: 10px; }
        .btn-custom { width: 100%; padding: 10px; border-radius: 5px; }
        .d-none { display: none; }
    </style>
</head>
<body class="bg-light">
    <div id="wrapper">
        <?php include('../../assets/inc/nav.php'); ?>
        <?php include('../../assets/inc/sidebar.php'); ?>
        <div class="content-page">
            <div class="content">
                <div class="container">
                    <div id="notification" class="alert d-none"></div>
                    <div class="row mt-4">
                        <div class="col-lg-4">
                            <div class="profile-card text-center">
                                <img src="https://placehold.co/100x100" class="profile-img" alt="Profile Picture">
                                <h5><?= htmlspecialchars($user['pat_fname'] . ' ' . $user['pat_lname']) ?></h5>
                                <p><strong>Patient No:</strong> <?= htmlspecialchars($user['pat_number']) ?></p>
                                <p><strong>Age:</strong> <span id="displayAge"><?= htmlspecialchars($user['pat_age']) ?></span></p>
                                <p><strong>Phone:</strong> <span id="displayPhone"><?= htmlspecialchars($user['pat_phone']) ?></span></p>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="profile-card">
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-custom" onclick="showUpdateProfile()">Update Profile</button>
                                    <button class="btn btn-secondary btn-custom" onclick="showChangePassword()">Change Password</button>
                                </div>
                                <div id="updateProfileForm" class="mt-4">
                                    <h4>Update Profile</h4>
                                    <form id="profileUpdateForm">
                                        <input type="hidden" name="update_profile" value="1">
                                        <div class="mb-3">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control" name="new_fname" value="<?= htmlspecialchars($user['pat_fname']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" name="new_lname" value="<?= htmlspecialchars($user['pat_lname']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Age</label>
                                            <input type="number" class="form-control" name="new_age" value="<?= htmlspecialchars($user['pat_age']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone Number</label>
                                            <input type="text" class="form-control" name="new_phone" value="<?= htmlspecialchars($user['pat_phone']) ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-custom">Save</button>
                                    </form>
                                </div>
                                <div id="changePasswordForm" class="mt-4 d-none">
                                    <h4>Change Password</h4>
                                    <form id="passwordUpdateForm">
                                        <input type="hidden" name="change_password" value="1">
                                        <div class="mb-3">
                                            <label class="form-label">Old Password</label>
                                            <input type="password" class="form-control" name="old_password" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">New Password</label>
                                            <input type="password" class="form-control" name="new_password" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Confirm Password</label>
                                            <input type="password" class="form-control" name="confirm_password" required>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-custom">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include('../../assets/inc/footer.php'); ?>
            </div>
        </div>
    </div>

<script>
    function showUpdateProfile() { $("#updateProfileForm").removeClass("d-none"); $("#changePasswordForm").addClass("d-none"); }
    function showChangePassword() { $("#changePasswordForm").removeClass("d-none"); $("#updateProfileForm").addClass("d-none"); }
</script>

</body>
</html>
