<?php

session_start();

require_once __DIR__ . "/../includes/database_connect.php";


/*
 * Only allow POST requests
 */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: login_form.php?error=Please%20use%20the%20login%20form.");
    exit;
}


/*
 * Get form data
 */
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


/*
 * Validate input
 */
if ($email === "" || $password === "") {

    header("Location: login_form.php?error=Email%20and%20password%20are%20required.");
    exit;
}


/*
 * Find the user by email
 */
$sql = "
    SELECT
        id,
        email,
        password,
        full_name,
        phone,
        gender,
        college_name
    FROM users
    WHERE email = ?
    LIMIT 1
";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    header("Location: login_form.php?error=Something%20went%20wrong.%20Please%20try%20again.");
    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


if (!$result) {

    mysqli_stmt_close($stmt);

    header("Location: login_form.php?error=Unable%20to%20process%20login.");
    exit;
}


/*
 * Check whether the user exists
 */
if (mysqli_num_rows($result) !== 1) {

    mysqli_stmt_close($stmt);

    header("Location: login_form.php?error=Invalid%20email%20or%20password.");
    exit;
}


$user = mysqli_fetch_assoc($result);


/*
 * Check password
 *
 * New accounts use password_hash() (bcrypt).
 * Older sample data may still use SHA1, so we
 * accept either format here.
 */
$password_matches = false;

if (password_verify($password, $user["password"])) {
    $password_matches = true;
} elseif (sha1($password) === $user["password"]) {
    $password_matches = true;
}

if (!$password_matches) {

    mysqli_stmt_close($stmt);

    header("Location: login_form.php?error=Invalid%20email%20or%20password.");
    exit;
}


/*
 * Login successful
 *
 * Regenerate the session ID for security.
 */
session_regenerate_id(true);


/*
 * Store user information in session
 */
$_SESSION["user_id"] = (int) $user["id"];

$_SESSION["email"] = $user["email"];

$_SESSION["full_name"] = $user["full_name"];

$_SESSION["phone"] = $user["phone"] ?? "";

$_SESSION["gender"] = $user["gender"] ?? "";

$_SESSION["college_name"] = $user["college_name"] ?? "";


/*
 * Close database statement
 */
mysqli_stmt_close($stmt);


/*
 * Send user to dashboard
 */
header("Location: dashboard.php");
exit;

?>