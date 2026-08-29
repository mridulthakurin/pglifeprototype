<?php

/**
 * Database connection for PGLife (InfinityFree live server).
 */

$db_host = "sql309.infinityfree.com";
$db_user = "if0_42777290";
$db_pass = "YOUR_PASSWORD_HERE";
$db_name = "if0_42777290_pglife";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}