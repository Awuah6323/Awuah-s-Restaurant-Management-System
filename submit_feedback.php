<?php
session_start();

// Initialize feedback messages
$success_msg = "";
$error_msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db_connect.php';

    // Sanitize and validate input
    $feedback = trim($_POST['feedback']);
    if (empty($feedback)) {
        $error_msg = "Feedback cannot be empty.";
    } else {
        // Get customer_id from session
        $customer_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
        if ($customer_id === 0) {
            $error_msg = "You must be logged in to submit feedback.";
        } else {
            // Prepare and execute the query
            $stmt = $conn->prepare("INSERT INTO feedback (customer_id, feedback) VALUES (?, ?)");
            $stmt->bind_param("is", $customer_id, $feedback);

            if ($stmt->execute()) {
                $success_msg = "Feedback submitted successfully!";
            } else {
                $error_msg = "Error: " . $stmt->error;
            }

            $stmt->close();
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Submit Feedback</h2>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form action="submit_feedback.php" method="post">
            <div class="form-group">
                <label for="feedback">Your Feedback</label>
                <textarea class="form-control" id="feedback" name="feedback" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Feedback</button>
        </form>
        <a href="welcome.html" class="btn btn-secondary mt-3">Back to Welcome Page</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>
