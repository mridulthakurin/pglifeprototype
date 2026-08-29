<?php

session_start();

/*
 * If the user is already logged in,
 * send them directly to the dashboard.
 */
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PG Life - Login</title>

    <!-- Bootstrap CSS -->
    <link
        href="../css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        href="https://use.fontawesome.com/releases/v5.11.2/css/all.css"
        rel="stylesheet"
    >

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Common CSS -->
    <link
        href="../css/common.css"
        rel="stylesheet"
    >

</head>

<body>

    <!-- Header -->
    <div class="header sticky-top">

        <nav class="navbar navbar-expand-md navbar-light">

            <!-- Logo -->
            
                class="navbar-brand"
                href="../index.php"
            >

                <img
                    src="../img/logo.png"
                    alt="PG Life"
                >

            </a>


            <!-- Mobile Menu Button -->
            <button
                class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#my-navbar"
                aria-controls="my-navbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- Navigation -->
            <div
                class="collapse navbar-collapse justify-content-end"
                id="my-navbar"
            >

                <ul class="navbar-nav">

                    <li class="nav-item">

                        
                            class="nav-link"
                            href="register_form.php"
                        >

                            <i class="fas fa-user-plus"></i>

                            Register

                        </a>

                    </li>

                </ul>

            </div>

        </nav>

    </div>


    <!-- Login Section -->
    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card shadow">

                    <!-- Card Header -->
                    <div class="card-header text-center">

                        <h3 class="mb-0">

                            <i class="fas fa-sign-in-alt"></i>

                            Login to PG Life

                        </h3>

                    </div>


                    <!-- Card Body -->
                    <div class="card-body">


                        <!-- Error Message -->
                        <?php

                        if (isset($_GET["error"]) && $_GET["error"] !== "") {

                            ?>

                            <div class="alert alert-danger">

                                <i class="fas fa-exclamation-circle"></i>

                                <?php

                                echo htmlspecialchars(
                                    $_GET["error"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                );

                                ?>

                            </div>

                            <?php

                        }


                        /*
                         * Success message, if redirected
                         * from another page.
                         */
                        if (isset($_GET["success"]) && $_GET["success"] !== "") {

                            ?>

                            <div class="alert alert-success">

                                <i class="fas fa-check-circle"></i>

                                <?php

                                echo htmlspecialchars(
                                    $_GET["success"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                );

                                ?>

                            </div>

                            <?php

                        }

                        ?>


                        <!-- Login Form -->
                        <form
                            action="login_submit.php"
                            method="POST"
                        >

                            <!-- Email -->
                            <div class="form-group">

                                <label for="email">

                                    <i class="fas fa-envelope"></i>

                                    Email Address

                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    autocomplete="email"
                                    required
                                >

                            </div>


                            <!-- Password -->
                            <div class="form-group">

                                <label for="password">

                                    <i class="fas fa-lock"></i>

                                    Password

                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                            </div>


                            <!-- Login Button -->
                            <button
                                type="submit"
                                class="btn btn-primary btn-block"
                            >

                                <i class="fas fa-sign-in-alt"></i>

                                Login

                            </button>

                        </form>

                    </div>


                    <!-- Card Footer -->
                    <div class="card-footer text-center">

                        Don't have an account?

                        <a href="register_form.php">

                            Register here

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Footer -->
    <div class="footer">

        <div class="page-container footer-container">

            <div class="footer-copyright">

                © 2020 Copyright PG Life

            </div>

        </div>

    </div>


    <!-- jQuery -->
    <script src="../js/jquery.js"></script>

    <!-- Bootstrap JS -->
    <script src="../js/bootstrap.min.js"></script>

</body>

</html>