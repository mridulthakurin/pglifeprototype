<?php

header("Content-Type: application/json");

require_once __DIR__ . "/includes/database_connect.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$city_id = isset($_GET["city_id"]) ? intval($_GET["city_id"]) : 2;

$allowed_genders = ["unisex", "male", "female"];
$gender_filter = isset($_GET["gender"]) && in_array($_GET["gender"], $allowed_genders, true)
    ? $_GET["gender"]
    : "all";

$max_budget = isset($_GET["max_budget"]) ? intval($_GET["max_budget"]) : 0;

$logged_in_user_id = isset($_SESSION["user_id"]) ? intval($_SESSION["user_id"]) : 0;

$property_query = "SELECT * FROM properties WHERE city_id = $city_id";

if ($gender_filter !== "all") {
    $gender_filter_escaped = mysqli_real_escape_string($conn, $gender_filter);
    $property_query .= " AND gender = '$gender_filter_escaped'";
}

if ($max_budget > 0) {
    $property_query .= " AND rent <= $max_budget";
}

$property_query .= " ORDER BY rent ASC";

$property_result = mysqli_query($conn, $property_query);

if ($property_result === false) {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    exit;
}

/* Interested property ids for this user */
$interested_property_ids = [];

if ($logged_in_user_id > 0) {
    $interested_result = mysqli_query(
        $conn,
        "SELECT property_id FROM interested_users_properties WHERE user_id = $logged_in_user_id"
    );

    if ($interested_result) {
        while ($row = mysqli_fetch_assoc($interested_result)) {
            $interested_property_ids[] = (int) $row["property_id"];
        }
    }
}

function getPropertyImageJson($property_id)
{
    $image_folder = __DIR__ . "/img/properties/" . $property_id . "/";

    if (is_dir($image_folder)) {
        $images = glob($image_folder . "*.{jpg,jpeg,png,webp}", GLOB_BRACE);

        if (!empty($images)) {
            return "img/properties/" . $property_id . "/" . basename($images[0]);
        }
    }

    return "img/logo.png";
}

function getGenderImageJson($gender)
{
    if ($gender === "male") {
        return "img/male.png";
    }
    if ($gender === "female") {
        return "img/female.png";
    }
    return "img/unisex.png";
}

$properties = [];

while ($property = mysqli_fetch_assoc($property_result)) {
    $properties[] = [
        "id" => (int) $property["id"],
        "name" => $property["name"],
        "address" => $property["address"],
        "gender" => $property["gender"],
        "rent" => (int) $property["rent"],
        "rating" => $property["rating_clean"] !== null ? (float) $property["rating_clean"] : 0,
        "image" => getPropertyImageJson($property["id"]),
        "gender_image" => getGenderImageJson($property["gender"]),
        "interested" => in_array((int) $property["id"], $interested_property_ids, true),
    ];
}

echo json_encode([
    "status" => "ok",
    "logged_in" => $logged_in_user_id > 0,
    "properties" => $properties,
]);