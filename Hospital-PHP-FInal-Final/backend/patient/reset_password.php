
<?php
include 'db_config.php'; // Database connection file

if(!isset($_GET['email'])) {
    echo "<script>alert('Invalid access!'); window.location='forgot_password.php';</script>";
    exit();
}

$email = $_GET['email'];

if(isset($_POST['submit'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
    
    // Update password in database
    $stmt = $conn->prepare("UPDATE his_patients SET pat_password = ? WHERE email = ?");
    $stmt->bind_param("ss", $new_password, $email);
    
    if($stmt->execute()) {
        echo "<script>alert('Password updated successfully!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error updating password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <form method="POST" action="">
        <label>Enter New Password:</label>
        <input type="password" name="new_password" required>
        <button type="submit" name="submit">Reset Password</button>
    </form>
</body>
</html>
