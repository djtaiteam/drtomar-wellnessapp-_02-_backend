

<?php
include "db.php";
include 'config.php';

if (!isset($_GET['category_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "category_id is required"
    ]);
    exit;
}

$category_id = intval($_GET['category_id']);

$sql = "SELECT * FROM products WHERE category_id = $category_id ORDER BY id DESC";

$result = $conn->query($sql);

$products = [];

while ($row = $result->fetch_assoc()) {

    
    

$row['image_url'] = BASE_URL . "images/allproducts/" . $row['image_url'];

    $products[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $products
]);
?>