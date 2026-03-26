<?php
// Sample data for prescriptions
$prescriptions = [
    ['pres_date' => '2025-01-01', 'pres_ins' => 'Take 1 tablet daily'],
    ['pres_date' => '2025-01-02', 'pres_ins' => 'Apply ointment twice a day']
];

// Set headers for download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="prescriptions.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Write the header row
fputcsv($output, ['Date', 'Instruction']);

// Write data rows
foreach ($prescriptions as $prescription) {
    fputcsv($output, $prescription);
}

// Close output stream
fclose($output);
exit;
?>