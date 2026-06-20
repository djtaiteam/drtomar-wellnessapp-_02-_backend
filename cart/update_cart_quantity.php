<?php

header("Content-Type: application/json");

include '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data['id']);

$qty = intval($data['qty']);

if($qty < 1){
    $qty = 1;
}

mysqli_query($conn, "
UPDATE cart 
SET quantity='$qty' 
WHERE id='$id'
");

echo json_encode([
   "status" => "success"
]);

?>