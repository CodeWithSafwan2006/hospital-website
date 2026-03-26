<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $number = trim($_POST['number']);
    $password = trim($_POST['password']);

    // Prepared statement to prevent SQL injection
    $sql = "SELECT pat_id, pat_password FROM his_patients WHERE pat_number = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['pat_password'])) {
                $_SESSION['patient_id'] = $row['pat_id'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid number or password.";
            }
        } else {
            $error = "Invalid number or password.";
        }
        $stmt->close();
    } else {
        $error = "Database error: Unable to prepare statement.";
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - Grace Care HMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: url('imagesbg.jpeg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(3px);
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 1s ease-in-out;
        }
        .login-container img {
            width: 150px;
            margin-bottom: 10px;
        }
        .login-container h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .login-container input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
        }
        .login-container input:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background-color:rgb(52, 57, 159);
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        
        .links {
            margin-top: 15px;
        }
        .links a {
            text-decoration: none;
            color: #007bff;
            font-size: 14px;
            margin: 5px;
            display: inline-block;
        }
        .links a:hover {
            text-decoration: underline;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="assets/images/logo-dark.png" alt="Grace Care HMS Logo">
        <h2>Patient Login</h2>

        <form method="post">
            <div class="form-group">
                <label for="number"><i class="fas fa-user"></i> Patient Number:</label>
                <input type="text" id="number" name="number" required>
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>

        <div class="links">
            <a href="register.php"><i class="fas fa-user-plus"></i> Create Account</a>
            <a href="forget.php"><i class="fas fa-key"></i> Forgot Password?</a>
            <a href="http://localhost/Hospital-PHP-Final-Final/"><i class="fas fa-home"></i>  back to Homepage</a>
        </div>
    </div>

</body>
</html>
