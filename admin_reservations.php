<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

// Include the database connection file
include 'db_connect.php';

// Pagination
$limit = 10; // Number of entries per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search and Filter
$searchQuery = "";
$params = [];
if (isset($_GET['search'])) {
    $searchTerm = "%" . $_GET['search'] . "%";
    $searchQuery = "WHERE name LIKE ? OR email LIKE ? OR reservation_date LIKE ? OR guests LIKE ?";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
}

// Prepare SQL with search and pagination
$sql = "SELECT * FROM Reservations $searchQuery LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

// Bind parameters for search and pagination
if (!empty($searchQuery)) {
    // If search query exists, bind the search terms plus limit and offset
    $stmt->bind_param("ssssii", $params[0], $params[1], $params[2], $params[3], $limit, $offset);
} else {
    // No search, bind only limit and offset
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reservations</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Admin Reservations</h2>
        
        <!-- Search Form -->
        <form method="GET" action="admin_reservations.php" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" placeholder="Search by Name, Email, Date, or Number of Guests" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <!-- Reservations Table -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Reservation ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Number of Guests</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($reservation = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($reservation['reservation_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['reservation_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['time']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['guests']) . "</td>";
                        echo "<td>" . htmlspecialchars($reservation['table_status']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No reservations found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination Links -->
        <?php
        $countQuery = "SELECT COUNT(*) AS total FROM Reservations";
        $countResult = $conn->query($countQuery);
        $totalReservations = $countResult->fetch_assoc()['total'];
        $totalPages = ceil($totalReservations / $limit);

        if ($totalPages > 1) {
            echo "<nav>";
            echo "<ul class='pagination'>";
            for ($i = 1; $i <= $totalPages; $i++) {
                echo "<li class='page-item " . ($i == $page ? "active" : "") . "'><a class='page-link' href='admin_reservations.php?page=$i'>" . $i . "</a></li>";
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>
