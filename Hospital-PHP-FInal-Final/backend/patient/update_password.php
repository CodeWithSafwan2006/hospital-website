/* update_password.php */
<?php
include 'db_config.php'; // Database connection file

if(isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $new_password = trim($_POST['new_password']);
    
    if(empty($email) || empty($new_password)) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
    }
    
    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    
    // Update password in database
    $stmt = $conn->prepare("UPDATE his_patients SET pat_password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashed_password, $email);
    
    if($stmt->execute()) {
        echo "<script>alert('Password updated successfully!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error updating password! Please try again.'); window.history.back();</script>";
    }
}
?>
