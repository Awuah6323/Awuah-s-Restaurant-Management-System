<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

include 'db_connect.php'; // Assuming db_connect.php sets up $conn

// Check if 'id' and 'action' are set in the query string and if 'id' is numeric
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['action'])) {
    die("Invalid request.");
}

$order_id = (int)$_GET['id']; // Ensure order_id is an integer
$action = $_GET['action']; // Get the action (approve, complete, cancel)

// Validate the action
$valid_actions = ['approve', 'complete', 'cancel'];
if (!in_array($action, $valid_actions)) {
    die("Invalid action.");
}

// Map the action to the appropriate status
$status_map = [
    'approve' => 'approved',
    'complete' => 'completed',
    'cancel' => 'cancelled'
];
$status = $status_map[$action];

// Update the order status in the database
$sql = "UPDATE Orders SET status = ? WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $order_id);

if ($stmt->execute()) {
    header('Location: admin_order_list.php?message=Order+status+updated');
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
