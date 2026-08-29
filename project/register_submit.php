<?php

require_once __DIR__ . "/../includes/database_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register_form.php");
    exit;
}

$full_name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$college_name = trim($_POST["college_name"] ?? "");
$gender = $_POST["gender"] ?? "";


/* Validate required fields */

if (
    $full_name === "" ||
    $email === "" ||
    $password === "" ||
    $college_name === "" ||
    $gender === ""
) {
    die("Please fill all required fields.");
}


/* Validate email */

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}


/* Validate password */

if (strlen($password) < 6) {
    die("Password must be at least 6 characters long.");
}


/* Validate gender */

if (!in_array($gender, ["male", "female", "other"], true)) {
    die("Invalid gender selected.");
}


/* Check whether email already exists */

$check_query = "SELECT id FROM users WHERE email = ?";
$check_statement = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($check_statement, "s", $email);
mysqli_stmt_execute($check_statement);
$check_result = mysqli_stmt_get_result($check_statement);

if (mysqli_num_rows($check_result) > 0) {
    mysqli_stmt_close($check_statement);
    die("An account with this email already exists.");
}

mysqli_stmt_close($check_statement);


/* Securely hash the password */

$hashed_password = password_hash($password, PASSWORD_DEFAULT);


/* Insert the new user */

$insert_query = "
    INSERT INTO users
    (full_name, email, phone, password, college_name, gender)
    VALUES (?, ?, ?, ?, ?, ?)
";

$insert_statement = mysqli_prepare($conn, $insert_query);

mysqli_stmt_bind_param(
    $insert_statement,
    "ssssss",
    $full_name,
    $email,
    $phone,
    $hashed_password,
    $college_name,
    $gender
);


/* Execute registration */

if (mysqli_stmt_execute($insert_statement)) {
    mysqli_stmt_close($insert_statement);
    echo "<h2>Registration successful!</h2>";
    echo "<p>Your account has been created successfully.</p>";
    echo '<p><a href="login_form.php">Go to Login</a></p>';
} else {
    $error = mysqli_error($conn);
    mysqli_stmt_close($insert_statement);
    die("Registration failed: " . $error);
}

?>