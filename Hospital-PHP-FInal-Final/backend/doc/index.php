<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
session_start();
include('assets/inc/config.php'); // Get configuration file with $mysqli

if (isset($_POST['doc_login'])) {
    $doc_number = trim($_POST['doc_number']);
    $entered_pwd = $_POST['doc_pwd']; // Raw password entered by doctor

    // Retrieve doctor record by doctor number
    $stmt = $mysqli->prepare("SELECT doc_number, doc_pwd, doc_id FROM his_docs WHERE doc_number = ?");
    if (!$stmt) {
        die("Database Error: " . $mysqli->error);
    }
    $stmt->bind_param('s', $doc_number);
    $stmt->execute();
    $stmt->bind_result($db_doc_number, $db_doc_pwd, $doc_id);

    if ($stmt->fetch()) {
        // Check if the stored password hash is in the new format (bcrypt) by its prefix
        if (substr($db_doc_pwd, 0, 4) === '$2y$' || substr($db_doc_pwd, 0, 4) === '$2a$') {
            // Use password_verify for bcrypt hash
            if (password_verify($entered_pwd, $db_doc_pwd)) {
                $_SESSION['doc_id'] = $doc_id;
                $_SESSION['doc_number'] = $db_doc_number;
                header("Location: his_doc_dashboard.php");
                exit();
            } else {
                $err = "Access Denied! Please check your credentials.";
            }
        } else {
            // Fallback: assume old encryption using sha1(md5()) was used
            $hashed_pwd = sha1(md5($entered_pwd));
            if ($hashed_pwd === $db_doc_pwd) {
                $_SESSION['doc_id'] = $doc_id;
                $_SESSION['doc_number'] = $db_doc_number;
                header("Location: his_doc_dashboard.php");
                exit();
            } else {
                $err = "Access Denied! Please check your credentials.";
            }
        }
    } else {
        $err = "Access Denied! Please check your credentials.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login - Grace Care HMS</title>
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
            background-color: rgb(52, 57, 159);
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
        <h2>Doctor Login</h2>

        <form method="post">
            <div class="form-group">
                <label for="doc_number"><i class="fas fa-user-md"></i> Doctor Number:</label>
                <input type="text" id="doc_number" name="doc_number" required>
            </div>
            <div class="form-group">
                <label for="doc_pwd"><i class="fas fa-lock"></i> Password:</label>
                <input type="password" id="doc_pwd" name="doc_pwd" required>
            </div>
            <button type="submit" name="doc_login"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>

        <?php if (isset($err)) { ?>
            <p style="color: red; margin-top: 10px;"><?php echo $err; ?></p>
        <?php } ?>

        <div class="links">
            <a href="his_doc_reset_pwd.php"><i class="fas fa-key"></i> Forgot Password?</a>
            <a href="http://localhost/Hospital-PHP-Final-Final/"><i class="fas fa-home"></i> Back to Homepage</a>
        </div>
    </div>

</body>
</html>
