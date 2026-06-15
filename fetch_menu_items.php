<?php
include 'db_connect.php';

$category = $_GET['category'];

$query = "SELECT item_id AS id, name, description, price FROM menu_items WHERE category = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $category);
$stmt->execute();
$result = $stmt->get_result();

$menu_items = [];
while ($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($menu_items);
?>
