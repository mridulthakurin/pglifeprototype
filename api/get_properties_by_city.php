
<?php

$database_file = dirname(__DIR__) . DIRECTORY_SEPARATOR . "includes" . DIRECTORY_SEPARATOR . "database_connect.php";

if (!file_exists($database_file)) {
    die("Database file not found: " . $database_file);
}

require_once($database_file);

if (isset($_GET["city_id"])) {

    $city_id = intval($_GET["city_id"]);

    $sql = "SELECT * FROM properties WHERE city_id = $city_id";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Database query failed: " . mysqli_error($conn));
    }

    $properties = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $properties[] = $row;
    }

    header("Content-Type: application/json");

    echo json_encode($properties);

} else {

    header("Content-Type: application/json");

    echo json_encode(array(
        "error" => "city_id is required"
    ));
}

?>

