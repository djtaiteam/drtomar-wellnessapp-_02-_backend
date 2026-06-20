<?php

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "drtomarwellness"
);

if (!$conn) {

    die(json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]));
}

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$uid = $data['uid'] ?? '';

$phone = $data['phone'] ?? '';

if (empty($uid) || empty($phone)) {

    echo json_encode([
        "success" => false,
        "message" => "Missing uid or phone"
    ]);

    exit;
}

$checkQuery = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE uid='$uid'"
);

if (mysqli_num_rows($checkQuery) == 0) {

    mysqli_query(
        $conn,
        "INSERT INTO users(uid, phone)
        VALUES('$uid','$phone')"
    );
}

$userQuery = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE uid='$uid'"
);

$user = mysqli_fetch_assoc($userQuery);

echo json_encode([
    "success" => true,
    "message" => "User saved successfully",
    "user" => $user
]);

mysqli_close($conn);

?>