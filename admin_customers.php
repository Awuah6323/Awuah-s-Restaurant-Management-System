<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

include 'db_connect.php';

// Set the number of customers to display per page
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_param = "%$search%";

// Fetch customer data with search functionality
$sql = "SELECT * FROM Customers WHERE name LIKE ? OR email LIKE ? LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $search_param, $search_param, $start, $limit);

if (!$stmt->execute()) {
    die('Error executing query: ' . $stmt->error);
}

$result = $stmt->get_result();

// Get total number of customers for pagination
$count_sql = "SELECT COUNT(*) AS total FROM Customers WHERE name LIKE ? OR email LIKE ?";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ss", $search_param, $search_param);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_customers = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_customers / $limit);

// Block/unblock customer functionality
if (isset($_GET['block'])) {
    $customer_id = $_GET['block'];
    $block_sql = "UPDATE Customers SET blocked = IF(blocked = 0, 1, 0) WHERE customer_id = ?";
    $block_stmt = $conn->prepare($block_sql);
    $block_stmt->bind_param("i", $customer_id);

    if ($block_stmt->execute()) {
        header('Location: admin_customers.php');
        exit();
    } else {
        echo "Error updating block status.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Customer Information</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Customer Information</h2>
        
        <!-- Search Form -->
        <form method="GET" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($customer = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($customer['customer_id']); ?></td>
                        <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone_number']); ?></td>
                        <td>
                            <a href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_customer.php?id=<?php echo $customer['customer_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            <?php if ($customer['blocked'] == 0): ?>
                                <a href="admin_customers.php?block=<?php echo $customer['customer_id']; ?>" class="btn btn-dark btn-sm">Block</a>
                            <?php else: ?>
                                <a href="admin_customers.php?block=<?php echo $customer['customer_id']; ?>" class="btn btn-success btn-sm">Unblock</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No customers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <!-- Include this snippet on all admin pages -->
    <div class="container mt-3">
        <a href="admin_dashboard.php" class="btn btn-primary mb-4">Back to Dashboard</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>
