<?php

header("Content-Type: application/json");

include '../db.php';
include '../config.php';

$query = "
SELECT 
id,
product_id,
product_name AS name,
category,
price,
image,
CAST(quantity AS UNSIGNED) AS qty
FROM cart
ORDER BY id DESC
";

$result = mysqli_query($conn, $query);

$cart = [];

while($row = mysqli_fetch_assoc($result)){

    $row['image'] = BASE_URL . "images/" . trim($row['image']);

    $cart[] = $row;
}

echo json_encode($cart);

?>