<?php
session_start();
require 'db_connect.php'; // Ensure this file contains the correct database connection setup

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login page if not logged in
    exit();
}

// Pagination
$limit = 10; // Number of entries per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search and Filter
$searchQuery = "";
$params = [];
$types = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = "%" . $_GET['search'] . "%";
    $searchQuery = "WHERE customer_id LIKE ? OR review_text LIKE ? OR review_date LIKE ?";
    $params = [$searchTerm, $searchTerm, $searchTerm];
    $types = "sss";
}

// Prepare SQL with search and pagination
$sql = "SELECT * FROM Reviews $searchQuery LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

if ($searchQuery) {
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reviews</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Customer Reviews</h2>

        <!-- Search Form -->
        <form method="GET" action="admin_reviews.php" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" placeholder="Search by Customer ID, Review Text, or Date" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <!-- Reviews Table -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Review ID</th>
                    <th>Customer ID</th>
                    <th>Rating</th>
                    <th>Review Text</th>
                    <th>Review Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results->num_rows > 0): ?>
                    <?php while ($row = $results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['review_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['rating']); ?></td>
                            <td><?php echo htmlspecialchars($row['review_text']); ?></td>
                            <td><?php echo htmlspecialchars($row['review_date']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No reviews found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination Links -->
        <?php
        $countQuery = "SELECT COUNT(*) AS total FROM Reviews";
        $countResult = $conn->query($countQuery);
        $totalReviews = $countResult->fetch_assoc()['total'];
        $totalPages = ceil($totalReviews / $limit);

        if ($totalPages > 1) {
            echo "<nav>";
            echo "<ul class='pagination'>";
            for ($i = 1; $i <= $totalPages; $i++) {
                echo "<li class='page-item " . ($i == $page ? "active" : "") . "'><a class='page-link' href='admin_reviews.php?page=$i'>" . $i . "</a></li>";
            }
            echo "</ul>";
            echo "</nav>";
        }
        ?>
    </div>

    <!-- Include this snippet on all admin pages -->
    <div class="container mt-3">
        <a href="admin_dashboard.php" class="btn btn-primary mb-4">Back to Dashboard</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
