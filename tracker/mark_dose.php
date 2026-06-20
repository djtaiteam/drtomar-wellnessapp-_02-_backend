<?php

header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$id = $data['id'] ?? '';

if (!$id) {

    echo json_encode([
        "success" => false,
        "message" => "Missing dose id"
    ]);

    exit;
}

//
// UPDATE DOSE
//

mysqli_query(

    $conn,

    "UPDATE tracker_doses
    SET status='taken'
    WHERE id='$id'"
);

//
// GET USER ID
//

$userQuery = mysqli_query(

    $conn,

    "SELECT user_id
    FROM tracker_doses
    WHERE id='$id'"
);

$userData = mysqli_fetch_assoc(
    $userQuery
);

$user_id = $userData['user_id'];

//
// TOTAL DOSES
//

$totalDoseQuery = mysqli_query(

    $conn,

    "SELECT COUNT(*) as total
    FROM tracker_doses
    WHERE user_id='$user_id'"
);

$totalDoseData = mysqli_fetch_assoc(
    $totalDoseQuery
);

$total = $totalDoseData['total'];

//
// TAKEN DOSES
//

$takenDoseQuery = mysqli_query(

    $conn,

    "SELECT COUNT(*) as taken
    FROM tracker_doses
    WHERE user_id='$user_id'
    AND status='taken'"
);

$takenDoseData = mysqli_fetch_assoc(
    $takenDoseQuery
);

$taken = $takenDoseData['taken'];

//
// CALCULATE COMPLIANCE
//

$compliance = 0;

if ($total > 0) {

    $compliance = round(
        ($taken / $total) * 100
    );
}

//
// UPDATE TRACKER
//

mysqli_query(

    $conn,

    "UPDATE tracker_users
    SET compliance='$compliance'
    WHERE user_id='$user_id'"
);

//
// RESPONSE
//

echo json_encode([

    "success" => true,

    "message" => "Dose marked as taken",

    "compliance" => $compliance
]);

?>