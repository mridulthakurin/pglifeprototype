<?php

session_start();

require_once __DIR__ . "/../includes/database_connect.php";


/* Allow only POST requests */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../project/login_form.php");
    exit;
}


/* Get form data */

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


/* Validate */

if ($email === "" || $password === "") {
    die("Email and password are required.");
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}


/* Find user */

$query = "SELECT id, full_name, email, phone, college_name, gender, password
          FROM users
          WHERE email = ?";


$statement = mysqli_prepare($conn, $query);

if (!$statement) {
    die("Database error: " . mysqli_error($conn));
}


mysqli_stmt_bind_param(
    $statement,
    "s",
    $email
);


mysqli_stmt_execute($statement);


$result = mysqli_stmt_get_result($statement);


if (!$result || mysqli_num_rows($result) !== 1) {

    mysqli_stmt_close($statement);

    die("Invalid email or password.");
}


$user = mysqli_fetch_assoc($result);


/* Verify hashed password */

if (!password_verify($password, $user["password"])) {

    mysqli_stmt_close($statement);

    die("Invalid email or password.");
}


/* Close statement */

mysqli_stmt_close($statement);


/* Create session */

$_SESSION["user_id"] = $user["id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["phone"] = $user["phone"];
$_SESSION["college_name"] = $user["college_name"];
$_SESSION["gender"] = $user["gender"];


/* Login successful */

header("Location: ../project/dashboard.php");
exit;

?>