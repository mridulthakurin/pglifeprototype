<?php

session_start();


/* Protect dashboard */

if (!isset($_SESSION["user_id"])) {
    header("Location: login_form.php");
    exit;
}


/* Get logged-in user information */

$user_id = $_SESSION["user_id"];
$full_name = $_SESSION["full_name"] ?? "User";
$email = $_SESSION["email"] ?? "";
$phone = $_SESSION["phone"] ?? "";
$college_name = $_SESSION["college_name"] ?? "";
$gender = $_SESSION["gender"] ?? "";


/* Database connection */

require_once __DIR__ . "/../includes/database_connect.php";


/* Count interested properties */

$interested_count = 0;

$count_query = "
    SELECT COUNT(*) AS total
    FROM interested_users_properties
    WHERE user_id = ?
";

try {

    $count_statement = mysqli_prepare($conn, $count_query);

    if ($count_statement) {

        mysqli_stmt_bind_param(
            $count_statement,
            "i",
            $user_id
        );

        mysqli_stmt_execute($count_statement);

        $count_result = mysqli_stmt_get_result($count_statement);

        if ($count_result) {

            $count_row = mysqli_fetch_assoc($count_result);

            $interested_count = (int) $count_row["total"];
        }

        mysqli_stmt_close($count_statement);
    }

} catch (mysqli_sql_exception $e) {

    /*
     * If the table doesn't exist yet (e.g. schema not
     * fully imported), don't crash the whole dashboard.
     * Just show 0 interested properties instead.
     */
    $interested_count = 0;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard - PGLife</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="../css/common.css"
    >

    <link
        rel="stylesheet"
        href="../css/dashboard.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css"
    >

</head>


<body>


<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container">

        <a class="navbar-brand font-weight-bold" href="../index.php">
            PGLife
        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#dashboardNavbar"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="dashboardNavbar"
        >

            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../property_list.php">
                        Properties
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<div class="container mt-5 mb-5">

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i
                            class="fas fa-user-circle"
                            style="font-size: 80px;"
                        ></i>

                    </div>

                    <h4>
                        <?php echo htmlspecialchars($full_name); ?>
                    </h4>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($email); ?>
                    </p>

                </div>

            </div>

        </div>


        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header">

                    <h4 class="mb-0">
                        My Dashboard
                    </h4>

                </div>


                <div class="card-body">

                    <h5 class="mb-4">
                        Welcome,
                        <?php echo htmlspecialchars($full_name); ?>!
                    </h5>


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <strong>Full Name</strong>

                            <p>
                                <?php
                                echo htmlspecialchars($full_name);
                                ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Email</strong>

                            <p>
                                <?php
                                echo htmlspecialchars($email);
                                ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Phone</strong>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $phone !== "" ? $phone : "Not provided"
                                );
                                ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>College</strong>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $college_name !== ""
                                        ? $college_name
                                        : "Not provided"
                                );
                                ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Gender</strong>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    ucfirst($gender)
                                );
                                ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Interested Properties</strong>

                            <p>
                                <?php echo $interested_count; ?>
                            </p>

                        </div>

                    </div>


                    <hr>


                    <div class="mt-3">

                        
                            href="../property_list.php"
                            class="btn btn-primary mr-2"
                        >
                            <i class="fas fa-search"></i>
                            Browse Properties
                        </a>


                        
                            href="logout.php"
                            class="btn btn-outline-danger"
                        >
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script
    src="https://code.jquery.com/jquery-3.6.0.min.js"
></script>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>