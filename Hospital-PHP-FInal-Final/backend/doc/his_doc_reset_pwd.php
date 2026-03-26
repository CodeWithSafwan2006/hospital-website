<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('assets/inc/db_config.php');


$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($conn)) {
        die("Database connection not found. Please check config.php.");
    }

    $doc_number = trim($_POST['doc_number']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validate inputs
    if (empty($doc_number)) {
        $errors[] = "Doctor Number is required.";
    }
    if (empty($new_password) || strlen($new_password) < 8) {
        $errors[] = "New Password must be at least 8 characters long.";
    }
    if ($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        // Check if doctor exists
        $stmt = $conn->prepare("SELECT doc_id FROM his_docs WHERE LOWER(doc_number) = LOWER(?)");
        if ($stmt) {
            $stmt->bind_param("s", $doc_number);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $stmt->close();

                // Hash new password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("UPDATE his_docs SET doc_pwd = ? WHERE LOWER(doc_number) = LOWER(?)");
                if ($stmt) {
                    $stmt->bind_param("ss", $hashed_password, $doc_number);
                    if ($stmt->execute()) {
                        $success = "Password updated successfully! You can now login.";
                    } else {
                        $errors[] = "Error updating password: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $errors[] = "Database error: " . $conn->error;
                }
            } else {
                $errors[] = "Doctor Number not found.";
            }
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Doctor Password Reset</h2>

        <!-- Display Errors -->
        <?php if (!empty($errors)): ?>
            <div class="message error">
                <?php foreach ($errors as $error) { echo "<p>$error</p>"; } ?>
            </div>
        <?php endif; ?>

        <!-- Display Success Message -->
        <?php if (!empty($success)): ?>
            <div class="message success">
                <p><?php echo $success; ?></p>
                <p><a href="login.php">Click here to login</a></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="doc_number" placeholder="Enter Doctor Number" value="<?php echo isset($_POST['doc_number']) ? htmlspecialchars($_POST['doc_number']) : ''; ?>" required>
            <input type="password" name="new_password" placeholder="Enter New Password" required minlength="8">
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Reset Password</button>
        </form>
        <a href="login.php" class="back-link">Back to Login</a>
    </div>

</body>
</html>
