<?php

header("Content-Type: application/json");

// Database Connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "drtomarwellness"
);

// Check Connection
if (!$conn) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}

// Get JSON Data
$data = json_decode(file_get_contents("php://input"), true);

// Get Values
$first_name = trim($data['first_name'] ?? '');
$last_name  = trim($data['last_name'] ?? '');
$mobile     = trim($data['mobile'] ?? '');
$email      = trim($data['email'] ?? '');
$address    = trim($data['address'] ?? '');
$pincode    = trim($data['pincode'] ?? '');
$gst_number = trim($data['gst_number'] ?? '');

// Validation
if (
    empty($first_name) ||
    empty($last_name) ||
    empty($mobile) ||
    empty($email) ||
    empty($address) ||
    empty($pincode) ||
    empty($gst_number)
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// Check Duplicate Mobile
$check_mobile = mysqli_query(
    $conn,
    "SELECT id FROM distributor_applications WHERE mobile='$mobile'"
);

if (mysqli_num_rows($check_mobile) > 0) {

    echo json_encode([
        "success" => false,
        "message" => "Mobile number already exists"
    ]);
    exit;
}

// Check Duplicate Email
$check_email = mysqli_query(
    $conn,
    "SELECT id FROM distributor_applications WHERE email='$email'"
);

if (mysqli_num_rows($check_email) > 0) {

    echo json_encode([
        "success" => false,
        "message" => "Email already exists"
    ]);
    exit;
}

// Insert Data
$insert = mysqli_query(
    $conn,
    "INSERT INTO distributor_applications 
    (
        first_name,
        last_name,
        mobile,
        email,
        address,
        pincode,
        gst_number
    )
    
    VALUES
    (
        '$first_name',
        '$last_name',
        '$mobile',
        '$email',
        '$address',
        '$pincode',
        '$gst_number'
    )"
);

// Response
if ($insert) {

    echo json_encode([
        "success" => true,
        "message" => "Distributor application submitted successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Something went wrong"
    ]);

}

?>