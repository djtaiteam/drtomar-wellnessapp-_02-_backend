<?php

header("Content-Type: application/json");

include '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data['id']);

mysqli_query($conn, "
DELETE FROM cart 
WHERE id='$id'
");

echo json_encode([
    "status" => "success"
]);

?>