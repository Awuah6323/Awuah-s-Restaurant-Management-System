<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

include 'db_connect.php';

$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($customer_id === 0) {
    header('Location: admin_customers.php');
    exit();
}

// Delete customer
$sql = "DELETE FROM Customers WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);

if ($stmt->execute()) {
    header('Location: admin_customers.php');
    exit();
} else {
    echo "Error deleting customer.";
}
?>
