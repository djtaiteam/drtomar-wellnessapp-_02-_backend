<?php

include "db.php";
$sql = "SELECT * FROM reviews ORDER BY id DESC";

$result = $conn->query($sql);

$reviews = [];

while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

echo json_encode($reviews);
?>