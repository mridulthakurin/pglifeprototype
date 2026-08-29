
<?php

require_once("../include/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $college_name = $_POST["college_name"] ?? "";

    if (
        empty($full_name) ||
        empty($email) ||
        empty($password) ||
        empty($phone) ||
        empty($gender) ||
        empty($college_name)
    ) {

        echo "All fields are required.";
        exit;

    }

    $full_name = mysqli_real_escape_string($conn, $full_name);
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);
    $phone = mysqli_real_escape_string($conn, $phone);
    $gender = mysqli_real_escape_string($conn, $gender);
    $college_name = mysqli_real_escape_string($conn, $college_name);

    $check_sql = "SELECT id FROM users WHERE email = '$email'";

    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {

        echo "An account with this email already exists.";
        exit;

    }

    $sql = "INSERT INTO users
            (email, password, full_name, phone, gender, college_name)
            VALUES
            ('$email', '$password', '$full_name', '$phone', '$gender', '$college_name')";

    if (mysqli_query($conn, $sql)) {

        echo "Signup successful!";

    } else {

        echo "Signup failed: " . mysqli_error($conn);

    }

} else {

    echo "Please submit the signup form.";

}

?>
