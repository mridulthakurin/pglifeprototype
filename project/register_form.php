<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Form</title>
</head>

<body>

    <h1>Registration Form</h1>

    <form action="register_submit.php" method="POST">

        <label for="full_name">Full Name:</label>
        <br>
        <input type="text" id="full_name" name="full_name" required>

        <br><br>

        <label for="phone">Phone Number:</label>
        <br>
        <input type="text" id="phone" name="phone" required>

        <br><br>

        <label for="email">Email:</label>
        <br>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Password:</label>
        <br>
        <input type="password" id="password" name="password" minlength="6" required>

        <br><br>

        <label for="college_name">College Name:</label>
        <br>
        <input type="text" id="college_name" name="college_name" required>

        <br><br>

        <label>Gender:</label>
        <br>
        <input type="radio" id="gender-male" name="gender" value="male" required>
        <label for="gender-male">Male</label>

        <input type="radio" id="gender-female" name="gender" value="female">
        <label for="gender-female">Female</label>

        <input type="radio" id="gender-other" name="gender" value="other">
        <label for="gender-other">Other</label>

        <br><br>

        <button type="submit">Register</button>

    </form>

</body>

</html>