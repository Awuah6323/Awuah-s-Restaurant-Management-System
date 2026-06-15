<?php
session_start();
require 'db_connect.php'; // Ensure this file connects to your database

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reportType = $_POST['reportType'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $reportResults = '';

    // Validate dates
    if (!$startDate || !$endDate) {
        $_SESSION['report_results'] = 'Please select a valid date range.';
        header('Location: admin_reports.php');
        exit();
    }

    // Based on report type, generate the query
    switch ($reportType) {
        case 'sales':
            // Use the correct column 'total' from your Orders table
            $sql = "SELECT order_id, customer_id, total, order_date 
                    FROM Orders 
                    WHERE order_date BETWEEN ? AND ?";
            break;
        case 'customer_activity':
            $sql = "SELECT customer_id, name, email, last_login 
                    FROM Customers 
                    WHERE last_login BETWEEN ? AND ?";
            break;
        case 'feedback':
            $sql = "SELECT review_id, customer_id, rating, review_text, review_date 
                    FROM Reviews 
                    WHERE review_date BETWEEN ? AND ?";
            break;
        default:
            $_SESSION['report_results'] = 'Invalid report type selected.';
            header('Location: admin_reports.php');
            exit();
    }

    // Prepare and execute the query
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();

    // Generate the report output
    if ($result->num_rows > 0) {
        $reportResults .= '<table class="table table-bordered">';
        $reportResults .= '<thead><tr>';

        // Dynamically generate table headers based on report type
        if ($reportType == 'sales') {
            $reportResults .= '<th>Order ID</th><th>Customer ID</th><th>Total Amount</th><th>Order Date</th>';
        } elseif ($reportType == 'customer_activity') {
            $reportResults .= '<th>Customer ID</th><th>Name</th><th>Email</th><th>Last Login</th>';
        } elseif ($reportType == 'feedback') {
            $reportResults .= '<th>Review ID</th><th>Customer ID</th><th>Rating</th><th>Review Text</th><th>Review Date</th>';
        }

        $reportResults .= '</tr></thead><tbody>';

        // Fetch and display report rows
        while ($row = $result->fetch_assoc()) {
            $reportResults .= '<tr>';
            foreach ($row as $column) {
                $reportResults .= '<td>' . htmlspecialchars($column) . '</td>';
            }
            $reportResults .= '</tr>';
        }

        $reportResults .= '</tbody></table>';
    } else {
        $reportResults .= 'No records found for the selected date range.';
    }

    $_SESSION['report_results'] = $reportResults;

    // Redirect back to the reports page
    header('Location: admin_reports.php');
    exit();
}
?>
