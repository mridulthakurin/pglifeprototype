<?php

header("Content-Type: application/json");

require_once __DIR__ . "/includes/database_connect.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "not_logged_in"]);
    exit;
}

$user_id = intval($_SESSION["user_id"]);
$property_id = isset($_POST["property_id"]) ? intval($_POST["property_id"]) : 0;

if ($property_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid property_id"]);
    exit;
}

/* Check if already interested */
$check_query = "
    SELECT id
    FROM interested_users_properties
    WHERE user_id = $user_id
    AND property_id = $property_id
";

$check_result = mysqli_query($conn, $check_query);

if ($check_result === false) {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
    exit;
}

if (mysqli_num_rows($check_result) > 0) {

    /* Already interested -> remove it */
    $delete_query = "
        DELETE FROM interested_users_properties
        WHERE user_id = $user_id
        AND property_id = $property_id
    ";

    mysqli_query($conn, $delete_query);

    echo json_encode(["status" => "ok", "interested" => false]);

} else {

    /* Not interested yet -> add it */
    $insert_query = "
        INSERT INTO interested_users_properties (user_id, property_id)
        VALUES ($user_id, $property_id)
    ";

    $insert_success = mysqli_query($conn, $insert_query);

    if ($insert_success === false) {
        echo json_encode([
            "status" => "error",
            "message" => mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode(["status" => "ok", "interested" => true]);

}