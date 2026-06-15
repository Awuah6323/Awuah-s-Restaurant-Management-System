<?php
// Include database connection
include 'db_connect.php';

// Check if 'item_id' is set in the query string and is numeric
if (!isset($_GET['item_id']) || !is_numeric($_GET['item_id'])) {
    die("Invalid item ID.");
}

// Get the item ID from the query string
$item_id = (int)$_GET['item_id']; // Ensure item_id is an integer

// Fetch the item from the database using the correct column name
$sql = "SELECT * FROM Inventory WHERE item_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    die("Item not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Stock</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
</head>
<body>
    <div class="container mt-5">
        <h2>Update Stock</h2>
        <form action="update_stock.php" method="post">
            <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item['item_id']); ?>">
            <div class="form-group">
                <label for="item">Item</label>
                <input type="text" class="form-control" id="item" name="item" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="stock_level">Stock Level</label>
                <input type="number" class="form-control" id="stock_level" name="stock_level" value="<?php echo htmlspecialchars($item['stock_quantity']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Stock</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $item_id = $_POST['item_id'];
    $item = $_POST['item'];
    $stock_level = $_POST['stock_level'];

    // Validate the form data
    if (!is_numeric($item_id) || !is_numeric($stock_level)) {
        die("Invalid input.");
    }

    // Prepare the update query with the correct column names
    $stmt = $conn->prepare("UPDATE Inventory SET item_name = ?, stock_quantity = ? WHERE item_id = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sii", $item, $stock_level, $item_id);

    if ($stmt->execute()) {
        header('Location: inventory.php');
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
