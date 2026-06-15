<?php
// Include database connection
include 'db_connect.php';

// Initialize variables
$name = $description = $price = $category = $image_url = "";
$name_err = $description_err = $price_err = $category_err = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $category = trim($_POST["category"]);
    $image_url = trim($_POST["image_url"]);

    // Input validation
    if (empty($name)) {
        $name_err = "Please enter the item name.";
    }

    if (empty($description)) {
        $description_err = "Please enter the item description.";
    }

    if (empty($price) || !is_numeric($price)) {
        $price_err = "Please enter a valid price.";
    }

    if (empty($category)) {
        $category_err = "Please select a category.";
    }

    // If no errors, proceed with insertion
    if (empty($name_err) && empty($description_err) && empty($price_err) && empty($category_err)) {
        $sql = "INSERT INTO menu_items (name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_url);

            if ($stmt->execute()) {
                header("Location: menu.php"); // Redirect to menu page after successful insertion
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        } else {
            echo "Prepare failed: " . $conn->error;
        }

        // Close statement
        $stmt->close();
    }
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Item</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
        }
    </style>
</head>
<body>
    <!-- Navbar with black background -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Restaurant</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center">Add Menu Item</h2>
        <div class="form-container">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
                    <div class="invalid-feedback"><?php echo $name_err; ?></div>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control <?php echo (!empty($description_err)) ? 'is-invalid' : ''; ?>" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                    <div class="invalid-feedback"><?php echo $description_err; ?></div>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="text" class="form-control <?php echo (!empty($price_err)) ? 'is-invalid' : ''; ?>" id="price" name="price" value="<?php echo htmlspecialchars($price); ?>">
                    <div class="invalid-feedback"><?php echo $price_err; ?></div>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select class="form-control <?php echo (!empty($category_err)) ? 'is-invalid' : ''; ?>" id="category" name="category">
                        <option value="">Select Category</option>
                        <option value="breakfast" <?php echo ($category == "breakfast") ? 'selected' : ''; ?>>Breakfast</option>
                        <option value="lunch" <?php echo ($category == "lunch") ? 'selected' : ''; ?>>Lunch</option>
                        <option value="dinner" <?php echo ($category == "dinner") ? 'selected' : ''; ?>>Dinner</option>
                    </select>
                    <div class="invalid-feedback"><?php echo $category_err; ?></div>
                </div>
                <div class="form-group">
                    <label for="image_url">Image URL (optional)</label>
                    <input type="text" class="form-control" id="image_url" name="image_url" value="<?php echo htmlspecialchars($image_url); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Add Item</button>
            </form>
            <div class="container mt-3">
                <a href="admin_dashboard.php" class="btn btn-primary mb-4">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>
