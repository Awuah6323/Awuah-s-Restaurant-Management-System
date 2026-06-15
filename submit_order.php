<?php
session_start();
include 'db_connect.php';

// Check if form is submitted
if (isset($_POST['place_order'])) {
    // Retrieve form data
    $category = $_POST['category'];
    $meal_id = $_POST['meal'];
    $price = $_POST['meal_price'];
    $description = $_POST['meal_description'];
    $delivery_address = $_POST['delivery_address'];
    $customer_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

    // Prepare and execute the order insertion
    $insert_order_sql = "INSERT INTO Orders (customer_id, order_date, total, status) VALUES (?, NOW(), ?, 'pending')";
    $stmt = $conn->prepare($insert_order_sql);
    $stmt->bind_param("id", $customer_id, $price);
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert order items
        $insert_order_item_sql = "INSERT INTO Order_Items (order_id, item_id, quantity, price) VALUES (?, ?, 1, ?)";
        $item_stmt = $conn->prepare($insert_order_item_sql);
        $item_stmt->bind_param("iid", $order_id, $meal_id, $price);
        if ($item_stmt->execute()) {
            echo "Order placed successfully.";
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Order Confirmation</h2>
        <p>Your order has been placed successfully.</p>
        <a href="place_order.php" class="btn btn-primary">Place Another Order</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
