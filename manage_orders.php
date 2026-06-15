<?php
include 'db_connect.php';

// Handle cancel order
if (isset($_GET['action']) && $_GET['action'] === 'cancel' && isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $cancel_stmt = $conn->prepare("UPDATE Orders SET status = 'Cancelled' WHERE order_id = ?");
    $cancel_stmt->bind_param("i", $order_id);
    $cancel_stmt->execute();
    $cancel_stmt->close();
    header('Location: manage_orders.php');
    exit();
}

// Fetch orders and their items
$sql = "SELECT o.order_id, o.customer_id, o.order_date, o.total, o.status, oi.item_id, oi.quantity, oi.price, mi.name AS item_name
        FROM Orders o
        JOIN Order_Items oi ON o.order_id = oi.order_id
        JOIN Menu_Items mi ON oi.item_id = mi.item_id
        ORDER BY o.order_id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$orders_result = $stmt->get_result();

// Group orders by order ID
$orders = [];
while ($row = $orders_result->fetch_assoc()) {
    $order_id = $row['order_id'];
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            'order_id' => $order_id,
            'customer_id' => $row['customer_id'],
            'order_date' => $row['order_date'],
            'total' => $row['total'],
            'status' => $row['status'],
            'items' => []
        ];
    }
    $orders[$order_id]['items'][] = [
        'item_id' => $row['item_id'],
        'item_name' => $row['item_name'],
        'quantity' => $row['quantity'],
        'price' => $row['price']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f9;
        }
        .navbar {
            background-color: #343a40;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .content {
            margin-top: 80px;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table {
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
        }
        .table th {
            background-color: #343a40;
            color: #ffffff;
        }
        .btn {
            border-radius: 20px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 1rem;
            text-align: center;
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
        <h2 class="text-center mb-4">Manage Orders</h2>

        <!-- Search Bar -->
        <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Search by Order ID or Customer ID" id="searchInput">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button" onclick="filterOrders()">Search</button>
            </div>
        </div>

        <!-- Orders Table -->
        <table class="table table-hover" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer ID</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($order['customer_id']); ?></td>
                    <td>
                        <?php foreach ($order['items'] as $item): ?>
                            <p><?php echo htmlspecialchars($item['item_name']); ?> (x<?php echo htmlspecialchars($item['quantity']); ?>)</p>
                        <?php endforeach; ?>
                    </td>
                    <td>$<?php echo htmlspecialchars($order['total']); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>
                        <a href="edit_order.php?order_id=<?php echo urlencode($order['order_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="manage_orders.php?action=cancel&order_id=<?php echo urlencode($order['order_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; 2024 Restaurant. All Rights Reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // JavaScript for filtering orders
        function filterOrders() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const table = document.getElementById('ordersTable');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const orderId = rows[i].getElementsByTagName('td')[0].textContent.toLowerCase();
                const customerId = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase();

                if (orderId.includes(input) || customerId.includes(input)) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>
