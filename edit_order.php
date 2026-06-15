<?php
include 'db_connect.php';

// Initialize variables
$order_id = null;
$order_items = [];

// Handle update order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $items_to_update = $_POST['items'];

    // Update each item individually
    foreach ($items_to_update as $item) {
        $item_id = $item['item_id'];
        $quantity = $item['quantity'];

        $update_stmt = $conn->prepare("UPDATE Order_Items SET quantity = ? WHERE order_id = ? AND item_id = ?");
        $update_stmt->bind_param("iii", $quantity, $order_id, $item_id);
        $update_stmt->execute();
        $update_stmt->close();
    }

    header('Location: manage_orders.php');
    exit();
}

// Fetch order details
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $order_stmt = $conn->prepare("SELECT oi.item_id, oi.quantity, mi.name
                                  FROM Order_Items oi
                                  JOIN Menu_Items mi ON oi.item_id = mi.item_id
                                  WHERE oi.order_id = ?");
    $order_stmt->bind_param("i", $order_id);
    $order_stmt->execute();
    $order_items = $order_stmt->get_result();
    $order_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #000000;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .navbar-nav {
            margin-left: auto;
        }
        .content {
            margin-top: 80px;
            padding-bottom: 100px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 1rem;
            text-align: center;
            width: 100%;
            position: static;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <a class="navbar-brand" href="#">Awuah Restaurant</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="place_order.php">Place Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_orders.php">Manage Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.html">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container content">
        <h2>Edit Order</h2>
        <?php if ($order_id): ?>
            <form method="POST" action="edit_order.php?order_id=<?php echo urlencode($order_id); ?>">
                <?php while ($item = $order_items->fetch_assoc()): ?>
                    <div class="form-group">
                        <label for="item_<?php echo htmlspecialchars($item['item_id']); ?>"><?php echo htmlspecialchars($item['name']); ?></label>
                        <input type="hidden" name="items[<?php echo htmlspecialchars($item['item_id']); ?>][item_id]" value="<?php echo htmlspecialchars($item['item_id']); ?>">
                        <input type="number" class="form-control" id="item_<?php echo htmlspecialchars($item['item_id']); ?>" name="items[<?php echo htmlspecialchars($item['item_id']); ?>][quantity]" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" required>
                    </div>
                <?php endwhile; ?>
                <button type="submit" class="btn btn-primary">Update Order</button>
            </form>
        <?php else: ?>
            <p>No order ID provided.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Restaurant. All Rights Reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
