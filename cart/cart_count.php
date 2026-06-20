<?php

header("Content-Type: application/json");

include '../db.php';

$query = "
SELECT COALESCE(SUM(quantity), 0) AS total
FROM cart
";

$result = mysqli_query($conn, $query);

if(!$result){

    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);

    exit;
}

$row = mysqli_fetch_assoc($result);

echo json_encode([
    "count" => (int)$row['total']
]);

?>