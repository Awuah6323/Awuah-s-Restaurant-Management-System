<?php
session_start();
// Include database connection
include 'db_connect.php';

// Fetch customer data using session or GET parameter
$customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

// Fetch customer data using prepared statement
$query = "SELECT name, email, phone_number, address FROM customers WHERE customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

// Check if the customer data exists to avoid warnings
if ($customer) {
    $customer_name = $customer['name'];
    $customer_email = $customer['email'];
    $customer_phone = $customer['phone_number'];
    $customer_address = $customer['address'];
} else {
    $customer_name = '';
    $customer_email = '';
    $customer_phone = '';
    $customer_address = '';
}

// Handle profile update
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $address = trim($_POST['address']);

    // Update query using prepared statement
    $update_stmt = $conn->prepare("UPDATE customers SET name = ?, email = ?, phone_number = ?, address = ? WHERE customer_id = ?");
    $update_stmt->bind_param("ssssi", $name, $email, $phone_number, $address, $customer_id);
    $update_result = $update_stmt->execute();

    if ($update_result) {
        $message = "<div class='alert alert-success mt-3'>Profile updated successfully!</div>";
        // Refresh data
        $customer_name = $name;
        $customer_email = $email;
        $customer_phone = $phone_number;
        $customer_address = $address;
    } else {
        $message = "<div class='alert alert-danger mt-3'>Error: " . htmlspecialchars($update_stmt->error) . "</div>";
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    <style>
        html, body {
            height: 100%;
            background-color: #fff;
            color: #ffffff;
            font-family: 'Poppins';
        }
        .card {
            min-height: calc(90vh - 56px - 56px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.8);
            border-style: solid;
            border-color: #ffffff;
            border-radius: 5px;
            margin: 0 auto;
            max-width: 700px;
        }
        .navbar {
            background-color: #000000;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .card-header {
            background-color: #000000;
            color: white;
        }
        .card-body {
            background-color: #333333;
        }
        .content-wrapper {
            padding-top: 20px;
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
    <nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">Edit Profile</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="welcome.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container content-wrapper">
        <div class="card">
            <div class="card-header">
                <h3>Edit Profile Information</h3>
            </div>
            <div class="card-body">
                <!-- Display success/error message -->
                <?php if (isset($message)) echo $message; ?>
                
                <!-- Profile edit form -->
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($customer_name); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($customer_email); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($customer_phone); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($customer_address); ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
                    <a href="view_profile.php?customer_id=<?php echo $customer_id; ?>" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <span class="text-muted"><strong>Restaurant Management &copy; <?php echo date("Y"); ?></strong></span>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
