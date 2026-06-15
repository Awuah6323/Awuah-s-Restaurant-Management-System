<?php
session_start();
include 'db_connect.php'; // Ensure this file contains the database connection setup

// Check if form is submitted
if (isset($_POST['place_order'])) {
    // Retrieve form data
    $category = $_POST['category'];
    $meal_id = $_POST['meal'];
    $price = $_POST['meal_price'];
    $description = $_POST['meal_description'];
    $delivery_address = $_POST['delivery_address'];
    $customer_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

    // Insert order into Orders table
    $insert_order_sql = "INSERT INTO Orders (customer_id, order_date, total, status) VALUES (?, NOW(), ?, 'pending')";
    $stmt = $conn->prepare($insert_order_sql);
    $stmt->bind_param("id", $customer_id, $price);
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert order item into Order_Items table
        $insert_order_item_sql = "INSERT INTO Order_Items (order_id, item_id, quantity, price) VALUES (?, ?, 1, ?)";
        $item_stmt = $conn->prepare($insert_order_item_sql);
        $item_stmt->bind_param("iid", $order_id, $meal_id, $price);
        if ($item_stmt->execute()) {
            // Redirect to confirmation page or display success message
            header("Location: order_confirmation.php"); // Make sure to create this confirmation page
            exit();
        } else {
            echo "Failed to place order item.";
        }

        $item_stmt->close();
    } else {
        echo "Failed to place order.";
    }

    $stmt->close();
}
?>
