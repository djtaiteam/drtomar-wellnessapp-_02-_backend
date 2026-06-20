<?php
header("Content-Type: application/json");
include "db.php";
include 'config.php';

$query = "SELECT * FROM specialists WHERE available_status = 1";
$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    

    $row['image'] = BASE_URL . "images/" . $row['image'];

    $data[] = $row;
}

echo json_encode($data);
?>