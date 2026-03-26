<?php
session_start();
require_once 'C:/xampp/htdocs/Hospital-PHP-FInal-Final/tcpdf/tcpdf.php';




include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Get patient details
$pat_query = $conn->prepare("SELECT pat_number FROM his_patients WHERE pat_id = ?");
$pat_query->bind_param("i", $patient_id);
$pat_query->execute();
$pat_result = $pat_query->get_result();
$patient_data = $pat_result->fetch_assoc();
$pat_query->close();

if (!$patient_data) {
    die("Patient not found.");
}

$patient_number = $patient_data['pat_number'];

// Fetch medical history
$stmt = $conn->prepare("SELECT pres_number, pres_pat_ailment, pres_ins, pres_date FROM his_prescriptions WHERE pres_pat_number = ?");
$stmt->bind_param("s", $patient_number);
$stmt->execute();
$medical_history = $stmt->get_result();
$stmt->close();

// Create new PDF instance
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Grace Care Hospital');
$pdf->SetTitle('Medical History');
$pdf->SetSubject('Patient Medical Records');
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Add Title
$pdf->Cell(0, 10, 'Patient Medical History', 0, 1, 'C');
$pdf->Ln(5);

// Table Header
$html = '<table border="1" cellspacing="3" cellpadding="4">
            <tr>
                <th><b>Prescription No</b></th>
                <th><b>Ailment</b></th>
                <th><b>Prescription</b></th>
                <th><b>Date</b></th>
            </tr>';

// Table Data
while ($row = $medical_history->fetch_assoc()) {
    $html .= '<tr>
                <td>' . htmlspecialchars($row['pres_number']) . '</td>
                <td>' . htmlspecialchars($row['pres_pat_ailment']) . '</td>
                <td>' . strip_tags($row['pres_ins']) . '</td>
                <td>' . date("d M Y", strtotime($row['pres_date'])) . '</td>
              </tr>';
}

$html .= '</table>';

// Write to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Output PDF
$pdf->Output('Medical_History.pdf', 'D'); // 'D' forces download
?>
