<?php

header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "drtomarwellness"
);

if (!$conn) {

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}

$user_id = $_GET['user_id'] ?? '';

if (!$user_id) {

    echo json_encode([
        "success" => false,
        "message" => "Missing user_id"
    ]);

    exit;
}

//
// TRACKER DATA
//

$trackerQuery = mysqli_query(

    $conn,

    "SELECT * FROM tracker_users
    WHERE user_id='$user_id'"
);

$tracker = mysqli_fetch_assoc(
    $trackerQuery
);

//
// TODAY DOSES
//

$doseQuery = mysqli_query(

    $conn,

    "SELECT * FROM tracker_doses
    WHERE user_id='$user_id'
    AND dose_date = CURDATE()"
);

$doses = [];

while ($row = mysqli_fetch_assoc($doseQuery)) {

    $doses[] = $row;
}

//
// WEEKLY DATA
//

$week_data = [];

for ($i = 0; $i < 7; $i++) {

    $date = date(
        'Y-m-d',
        strtotime("monday this week +$i days")
    );

    //
    // TOTAL DOSES
    //

    $totalQuery = mysqli_query(

        $conn,

        "SELECT COUNT(*) as total
        FROM tracker_doses
        WHERE user_id='$user_id'
        AND dose_date='$date'"
    );

    $totalData = mysqli_fetch_assoc(
        $totalQuery
    );

    $total = $totalData['total'];

    //
    // TAKEN DOSES
    //

    $takenQuery = mysqli_query(

        $conn,

        "SELECT COUNT(*) as taken
        FROM tracker_doses
        WHERE user_id='$user_id'
        AND dose_date='$date'
        AND status='taken'"
    );

    $takenData = mysqli_fetch_assoc(
        $takenQuery
    );

    $taken = $takenData['taken'];

    //
    // DEFAULT
    //

    $status = 'upcoming';

    $label = '';

    //
    // TODAY
    //

    if ($date == date('Y-m-d')) {

        $status = 'today';

        $label = 'Today';
    }

    //
    // BOTH TAKEN
    //

    if ($total > 0 && $taken == $total) {

        $status = 'both';

        $label = "$taken/$total";
    }

    //
    // PARTIAL
    //

    else if ($taken > 0 && $taken < $total) {

        $status = 'partial';

        $label = "$taken/$total";
    }

    $week_data[] = [
        "status" => $status,
        "label" => $label
    ];
}

//
// FINAL RESPONSE
//

echo json_encode([

    "success" => true,

    "tracker" => $tracker,

    "doses" => $doses,

    "week_data" => $week_data
]);

mysqli_close($conn);

?>