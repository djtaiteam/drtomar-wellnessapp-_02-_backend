<?php
header("Content-Type: application/json");

include 'db.php';

if (!isset($_GET['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Product ID required"
    ]);
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = "SELECT * FROM products WHERE id='$id' LIMIT 1";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    echo json_encode(mysqli_fetch_assoc($result));
}else{
    echo json_encode([
        "success" => false,
        "message" => "Product not found"
    ]);
}
?>