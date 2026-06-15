<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Inventory</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Stock Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'db_connect.php';
                
                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                
                $inventory_items = $conn->query("SELECT * FROM Inventory");
                while ($item = $inventory_items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                    <td><?php echo htmlspecialchars($item['stock_quantity']); ?></td>
                    <td>
                        <a href="update_stock.php?item_id=<?php echo $item['item_id']; ?>" class="btn btn-warning btn-sm">Update</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <h3>Add New Stock</h3>
        <form action="inventory.php" method="post">
            <div class="form-group">
                <label for="item">Item</label>
                <input type="text" class="form-control" id="item" name="item" required>
            </div>
            <div class="form-group">
                <label for="stock_level">Stock Level</label>
                <input type="number" class="form-control" id="stock_level" name="stock_level" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Stock</button>
        </form>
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

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db_connect.php';

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize and validate inputs
    $item_name = trim($_POST['item']);
    $stock_quantity = (int)$_POST['stock_level'];

    if (empty($item_name) || $stock_quantity < 0) {
        echo "<div class='alert alert-danger mt-3'>Invalid input.</div>";
    } else {
        // Prepare and bind the statement
        $stmt = $conn->prepare("INSERT INTO Inventory (item_name, stock_quantity) VALUES (?, ?)");
        $stmt->bind_param("si", $item_name, $stock_quantity);

        // Execute the query and check for success
        if ($stmt->execute()) {
            echo "<div class='alert alert-success mt-3'>Stock added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $stmt->error . "</div>";
        }
    }
}
?>
