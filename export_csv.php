<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Check if report results exist
if (isset($_SESSION['report_results'])) {
    $report_data = $_SESSION['report_results'];
    
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report.csv"');
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Insert column headings (adjust according to your report structure)
    fputcsv($output, ['Column 1', 'Column 2', 'Column 3']); 
    
    // Assuming the report data is in array format. If not, adjust accordingly.
    foreach ($report_data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
} else {
    echo "No report data to export.";
}
?>
