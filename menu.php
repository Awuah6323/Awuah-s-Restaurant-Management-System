<?php
include 'db_connect.php';

// Check if a search query is submitted
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// If search query exists, fetch only items that match the search query using prepared statements
if (!empty($search_query)) {
    $search_param = "%" . $search_query . "%";

    $breakfast_stmt = $conn->prepare("SELECT * FROM menu_items WHERE category = 'breakfast' AND (name LIKE ? OR description LIKE ?)");
    $breakfast_stmt->bind_param("ss", $search_param, $search_param);
    $breakfast_stmt->execute();
    $breakfast_items = $breakfast_stmt->get_result();

    $lunch_stmt = $conn->prepare("SELECT * FROM menu_items WHERE category = 'lunch' AND (name LIKE ? OR description LIKE ?)");
    $lunch_stmt->bind_param("ss", $search_param, $search_param);
    $lunch_stmt->execute();
    $lunch_items = $lunch_stmt->get_result();

    $dinner_stmt = $conn->prepare("SELECT * FROM menu_items WHERE category = 'dinner' AND (name LIKE ? OR description LIKE ?)");
    $dinner_stmt->bind_param("ss", $search_param, $search_param);
    $dinner_stmt->execute();
    $dinner_items = $dinner_stmt->get_result();
} else {
    // If no search query, fetch all items categorized by meal type
    $breakfast_items = $conn->query("SELECT * FROM menu_items WHERE category = 'breakfast'");
    $lunch_items = $conn->query("SELECT * FROM menu_items WHERE category = 'lunch'");
    $dinner_items = $conn->query("SELECT * FROM menu_items WHERE category = 'dinner'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .order-button-spacing {
            margin-bottom: 30px; /* Adjust the value as needed */
        }
    </style>
</head>
<body>
    <!-- Navbar with black background -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Awuah Restaurant</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="welcome.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="reservation.php">Reservations</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center">Our Menu</h2>

        <!-- Button to Place Order -->
        <div class="text-center order-button-spacing">
            <a href="place_order.php" class="btn btn-primary">Place Your Order</a>
        </div>

        <!-- Search Form -->
        <form action="menu.php" method="get" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search for items..." value="<?php echo htmlspecialchars($search_query); ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-outline-secondary">Search</button>
                </div>
            </div>
        </form>

        <!-- Breakfast Menu Section -->
        <?php if ($breakfast_items->num_rows > 0): ?>
            <h3>Breakfast</h3>
            <div class="row">
                <?php while ($item = $breakfast_items->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <img src="default-image.jpg" class="card-img-top" alt="Default Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                <p class="card-text"><strong>Price: </strong>$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <!-- Lunch Menu Section -->
        <?php if ($lunch_items->num_rows > 0): ?>
            <h3>Lunch</h3>
            <div class="row">
                <?php while ($item = $lunch_items->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <img src="default-image.jpg" class="card-img-top" alt="Default Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                <p class="card-text"><strong>Price: </strong>$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <!-- Dinner Menu Section -->
        <?php if ($dinner_items->num_rows > 0): ?>
            <h3>Dinner</h3>
            <div class="row">
                <?php while ($item = $dinner_items->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <img src="default-image.jpg" class="card-img-top" alt="Default Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                <p class="card-text"><strong>Price: </strong>$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
        
        <!-- If no items are found in any category -->
        <?php if ($breakfast_items->num_rows == 0 && $lunch_items->num_rows == 0 && $dinner_items->num_rows == 0): ?>
            <p class="text-center">No items match your search.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
