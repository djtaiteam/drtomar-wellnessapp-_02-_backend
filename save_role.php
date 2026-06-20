<?php
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "drtomarwellness");

$data = json_decode(file_get_contents("php://input"), true);

$uid = $data['uid'] ?? '';
$role = $data['role'] ?? '';

if (!$uid || !$role) {
    echo json_encode(["success" => false]);
    exit;
}

mysqli_query(
    $conn,
    "UPDATE users SET role='$role' WHERE uid='$uid'"
);

echo json_encode(["success" => true]);
?>