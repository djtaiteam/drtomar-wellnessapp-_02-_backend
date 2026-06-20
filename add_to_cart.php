<?php
header("Content-Type: application/json");
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$product_id = $data['product_id'];
$product_name = $data['product_name'];
$category = $data['category'];
$price = $data['price'];
$image = $data['image'];
$image = basename($image);
$quantity = $data['quantity'];

// Check if already exists
$check = mysqli_query($conn, "SELECT * FROM cart WHERE product_id='$product_id'");

if(mysqli_num_rows($check) > 0){

    // Update quantity
    mysqli_query($conn, "
        UPDATE cart 
            SET quantity = quantity + $quantity
        WHERE product_id='$product_id'
    ");

    echo json_encode([
        "status" => "success",
        "message" => "Quantity updated"
    ]);

} else {

    // Insert new product
    $query = "INSERT INTO cart
    (product_id, product_name, category, price, image, quantity)
    VALUES
    ('$product_id', '$product_name', '$category', '$price', '$image', '$quantity')";

    if(mysqli_query($conn, $query)){
        echo json_encode([
            "status" => "success",
            "message" => "Added to cart"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => mysqli_error($conn)
        ]);
    }
}
?>