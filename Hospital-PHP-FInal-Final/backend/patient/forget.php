<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
include 'db_config.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pat_number = trim($_POST['pat_number']);
    $new_password = trim($_POST['new_password']);

    // Validate inputs
    if (empty($pat_number)) {
        $errors[] = "Patient Number is required";
    }
    if (empty($new_password) || strlen($new_password) < 8) {
        $errors[] = "New Password must be at least 8 characters long";
    }

    if (empty($errors)) {
        // Check if patient exists in the database
        $stmt = $conn->prepare("SELECT pat_id FROM his_patients WHERE pat_number = ?");
        $stmt->bind_param("s", $pat_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Patient exists, proceed with password update
            $stmt->close();

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE his_patients SET pat_password = ? WHERE pat_number = ?");
            $stmt->bind_param("ss", $hashed_password, $pat_number);

            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Password updated successfully!"]);
                exit;
            } else {
                echo json_encode(["status" => "error", "message" => "Error updating password: " . $conn->error]);
                exit;
            }
            $stmt->close();
        } else {
            // Patient number not found
            echo json_encode(["status" => "error", "message" => "Patient Number not found."]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => implode(", ", $errors)]);
        exit;
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Grace Care</title>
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
        .popup {
            position: fixed;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px;
            width: 50%;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
        .success {
            background: #28a745;
            color: white;
            border: 1px solid #1e7e34;
        }
        .error {
            background: #dc3545;
            color: white;
            border: 1px solid #a71d2a;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        .logo {
            width: 150px;
            margin-bottom: 10px;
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
    </style>
</head>
<body>

    <div id="popup" class="popup"></div> <!-- TOP POPUP MESSAGE -->

    <div class="container">
        <img src="logo-dark.png" alt="HMS Logo" class="logo"> <!-- LOGO -->
        <h2>Reset Password</h2>
        <form id="resetForm">
            <input type="text" name="pat_number" id="pat_number" placeholder="Enter Patient Number" required>
            <input type="password" name="new_password" id="new_password" placeholder="Enter New Password" required minlength="8">
            <button type="submit">Reset Password</button>
        </form>
        <a href="login.php" class="back-link">Back to Login</a>
    </div>

    <script>
        document.getElementById("resetForm").onsubmit = function(event) {
            event.preventDefault();

            let formData = new FormData(this);
            let popup = document.getElementById("popup");

            fetch("forget.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                popup.innerText = data.message;
                popup.style.display = "block";

                if (data.status === "success") {
                    popup.className = "popup success";
                    setTimeout(() => { window.location.href = "login.php"; }, 3000);
                } else {
                    popup.className = "popup error";
                }

                setTimeout(() => { popup.style.display = "none"; }, 3000);
            })
            .catch(error => console.error("Error:", error));
        };
    </script>

</body>
</html>
