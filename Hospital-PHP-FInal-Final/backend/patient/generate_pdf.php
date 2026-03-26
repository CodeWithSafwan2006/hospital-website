<?php
session_start();
require_once 'C:/xampp/htdocs/Hospital-PHP-FInal-Final/TCPDF-main/tcpdf.php';
include 'db_config.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient details
$pat_query = $conn->prepare("SELECT pat_id, pat_fname, pat_lname, pat_number FROM his_patients WHERE pat_id = ?");
$pat_query->bind_param("i", $patient_id);
$pat_query->execute();
$pat_result = $pat_query->get_result();
$patient_data = $pat_result->fetch_assoc();
$pat_query->close();

if (!$patient_data) {
    die("Patient not found.");
}

$patient_number = $patient_data['pat_number'];
$patient_name = $patient_data['pat_fname'] . ' ' . $patient_data['pat_lname'];

// Fetch medical history
$stmt = $conn->prepare("SELECT pres_number, pres_pat_ailment, pres_ins, pres_date FROM his_prescriptions WHERE pres_pat_number = ?");
$stmt->bind_param("s", $patient_number);
$stmt->execute();
$medical_history = $stmt->get_result();
$stmt->close();

// Create PDF instance
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Grace Care Hospital');
$pdf->SetTitle('Patient Medical History');
$pdf->SetSubject('Medical Records');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->AddPage();

// Add hospital logo
$logoPath = 'C:/xampp/htdocs/Hospital-PHP-FInal-Final/assets/image/logo-dark.png';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 10, 10, 30);
}

// Title
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 15, 'Medical History Report', 0, 1, 'C');
$pdf->Ln(5);

// Patient details
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, "Patient Name: " . $patient_name, 0, 1);
$pdf->Cell(0, 10, "Patient ID: " . $patient_id, 0, 1);
$pdf->Cell(0, 10, "Patient Number: " . $patient_number, 0, 1);
$pdf->Ln(5);

// Table header
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 10, 'Prescription No.', 1, 0, 'C');
$pdf->Cell(40, 10, 'Ailment', 1, 0, 'C');
$pdf->Cell(70, 10, 'Prescription', 1, 0, 'C');
$pdf->Cell(30, 10, 'Date', 1, 1, 'C');

// Medical records (Fixing text overflow issue)
$pdf->SetFont('helvetica', '', 10);
while ($row = $medical_history->fetch_assoc()) {
    $prescription = utf8_decode(html_entity_decode(strip_tags($row['pres_ins']))); // ✅ Removes HTML tags

    $pdf->Cell(40, 10, $row['pres_number'], 1, 0, 'C');
    $pdf->Cell(40, 10, $row['pres_pat_ailment'], 1, 0, 'C');
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell(70, 10, $prescription, 1, 'L', false); // ✅ Fix: Text wraps properly
    $pdf->SetXY($x + 70, $y);
    $pdf->Cell(30, 10, date("d M Y", strtotime($row['pres_date'])), 1, 1, 'C');
}

// Output PDF
$pdf->Output('medical_history.pdf', 'D');
?>
