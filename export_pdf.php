<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once('tcpdf/tcpdf.php');

// Check if report results exist
if (isset($_SESSION['report_results'])) {
    $report_data = $_SESSION['report_results'];

    // Create new PDF document
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('Helvetica', '', 12);

    // Add a title
    $pdf->Cell(0, 10, 'Report', 0, 1, 'C');

    // Assuming the report data is in array format, adjust to match your data structure
    foreach ($report_data as $row) {
        $pdf->Cell(0, 10, implode(' ', $row), 0, 1);
    }

    // Output PDF to browser
    $pdf->Output('report.pdf', 'D');
} else {
    echo "No report data to export.";
}
?>
