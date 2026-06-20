<?php
header("Content-Type: application/json");
include 'db.php';
include 'config.php';

$query = "SELECT id, name, category, price, image, bestseller FROM home_products";
$result = mysqli_query($conn, $query);

$products = [];

while ($row = mysqli_fetch_assoc($result)) {

    $row['image'] = BASE_URL . "images/" . $row['image'];
    // 🔥 FORCE INTEGER TYPE
    $row['bestseller'] = (int)$row['bestseller'];

    $products[] = $row;
}

echo json_encode($products);
?>