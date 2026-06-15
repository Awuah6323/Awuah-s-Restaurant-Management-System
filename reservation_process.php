<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db_connect.php';

    // Check if customer ID is set in session
    if (!isset($_SESSION['customer_id'])) {
        echo "<div class='alert alert-danger mt-3'>Error: Customer ID not found in session.</div>";
        exit();
    }

    // Get customer ID from session
    $customer_id = $_SESSION['customer_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];

    // Prepare and execute the SQL statement
    $stmt = $conn->prepare("INSERT INTO Reservations (customer_id, reservation_date, time, guests, name, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $customer_id, $date, $time, $guests, $name, $email);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success mt-3'>Reservation made successfully!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $stmt->error . "</div>";
    }
}
?>
