    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    session_start();
    include 'db_config.php';

    if (!isset($_SESSION['patient_id'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate and sanitize inputs
        $doctor_id = isset($_POST['doctor_id']) ? intval($_POST['doctor_id']) : 0;
        $appointment_date = isset($_POST['appointment_date']) ? trim($_POST['appointment_date']) : '';
        $appointment_time = isset($_POST['appointment_time']) ? trim($_POST['appointment_time']) : '';

        if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: book_appointment.php");
            exit;
        }

        // Combine date and time into a single datetime format
        $appointment_datetime = $appointment_date . ' ' . $appointment_time;
        $patient_id = $_SESSION['patient_id'];

        // Insert into the database
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_time, app_status) 
                VALUES (?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $_SESSION['error'] = "Database error: " . $conn->error;
            header("Location: book_appointment.php");
            exit;
        }

        $stmt->bind_param("iis", $patient_id, $doctor_id, $appointment_datetime);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Appointment booked successfully!";
            header("Location: appointment_success.php");
            exit;
        } else {
            $_SESSION['error'] = "Error booking appointment. Please try again.";
            header("Location: book_appointment.php");
            exit;
        }

        $stmt->close();
    }

   // Fetch available doctors for booking
$doctor_stmt = $conn->prepare("SELECT doc_id, doc_fname, doc_lname FROM his_docs");

if (!$doctor_stmt) {
    die("Error preparing statement: " . $conn->error);
}

$doctor_stmt->execute();
$doctors = $doctor_stmt->get_result();

if ($doctors->num_rows == 0) {
    echo "<div class='alert alert-warning'>No doctors available for booking.</div>";
}
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Book Appointment</title>
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <link href="assets/css/app.min.css" rel="stylesheet">
        <link href="assets/css/icons.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <h2>Book an Appointment</h2>

            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php } ?>

            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php } ?>

            <form action="book_appointment.php" method="POST">
                <div class="form-group">
                    <label>Doctor:</label>
                    <select name="doctor_id" class="form-control" required>
                        <?php while ($doctor = $doctors->fetch_assoc()) { ?>
                            <option value="<?= $doctor['doc_id'] ?>">
                                <?= htmlspecialchars($doctor['doc_fname'] . ' ' . $doctor['doc_lname']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date:</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Time:</label>
                    <input type="time" name="appointment_time" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success mt-3">Confirm Booking</button>
                <a href="dashboard.php" class="btn btn-secondary mt-3">Cancel</a>
            </form>
        </div>
    </body>
    </html>
