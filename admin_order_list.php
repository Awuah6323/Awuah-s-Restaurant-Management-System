<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

include 'db_connect.php'; // Assuming db_connect.php sets up $conn

// Pagination variables
$limit = 10; // Number of orders per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search functionality
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Prepared statement to search and paginate orders
$sql = "SELECT o.order_id, o.order_date, o.total, o.status, c.name as customer_name
        FROM Orders o
        JOIN Customers c ON o.customer_id = c.customer_id
        WHERE c.name LIKE ? OR o.status LIKE ? 
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$search_term = "%$search_query%";
$stmt->bind_param("ssii", $search_term, $search_term, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();

// Count total orders for pagination
$total_orders_sql = "SELECT COUNT(*) as total
                     FROM Orders o
                     JOIN Customers c ON o.customer_id = c.customer_id
                     WHERE c.name LIKE ? OR o.status LIKE ?";
$count_stmt = $conn->prepare($total_orders_sql);
$count_stmt->bind_param("ss", $search_term, $search_term);
$count_stmt->execute();
$total_result = $count_stmt->get_result();
$total_orders = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_orders / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Order List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>All Customer Orders</h2>

        <!-- Search Form -->
        <form class="form-inline mb-4" method="GET" action="">
            <input class="form-control mr-sm-2" type="search" name="search" placeholder="Search orders" value="<?php echo htmlspecialchars($search_query); ?>" aria-label="Search">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Order Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></td>
                        <td><?php echo htmlspecialchars($order['total']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo ($order['status'] == 'completed') ? 'success' : (($order['status'] == 'approved') ? 'primary' : (($order['status'] == 'pending') ? 'warning' : 'danger')); ?>">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="approve_order.php?id=<?php echo $order['order_id']; ?>&action=approve" class="btn btn-primary btn-sm">Approve</a>
                            <a href="approve_order.php?id=<?php echo $order['order_id']; ?>&action=complete" class="btn btn-success btn-sm">Complete</a>
                            <a href="approve_order.php?id=<?php echo $order['order_id']; ?>&action=cancel" class="btn btn-danger btn-sm">Cancel</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>

    <div class="container mt-3">
        <a href="admin_dashboard.php" class="btn btn-primary mb-4">Back to Dashboard</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>
