```php
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PG Life</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <link href="css/common.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
</head>

<body>

    <!-- Header -->
    <div class="header sticky-top">
        <nav class="navbar navbar-expand-md navbar-light">

            <a class="navbar-brand" href="index.php">
                <img src="img/logo.png" alt="PG Life">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#my-navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="my-navbar">

                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="#" data-toggle="modal" data-target="#signup-modal">
                            <i class="fas fa-user"></i> Signup
                        </a>
                    </li>

                    <div class="nav-vl"></div>

                    <li class="nav-item">
                        <a class="nav-link" href="#" data-toggle="modal" data-target="#login-modal">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>

                </ul>

            </div>
        </nav>
    </div>


    <!-- Hero Section -->
    <div class="hero-section">

        <div class="hero-overlay">

            <div class="hero-content">

                <h1>Find Your Perfect PG</h1>

                <p>Comfortable and affordable paying guest accommodation</p>

                <div class="search-container">

                    <form action="property_list.html">

                        <div class="input-group">

                            <input type="text"
                                   class="form-control"
                                   placeholder="Enter your city"
                                   required>

                            <div class="input-group-append">

                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Major Cities -->
    <div class="page-container">

        <h1 class="section-title">
            Major Cities
        </h1>

        <div class="city-container">

            <div class="city-card">

                <a href="property_list.html">
                    <img src="img/delhi.png" alt="Delhi">

                    <div class="city-name">
                        Delhi
                    </div>
                </a>

            </div>


            <div class="city-card">

                <a href="property_list.html">
                    <img src="img/mumbai.png" alt="Mumbai">

                    <div class="city-name">
                        Mumbai
                    </div>
                </a>

            </div>


            <div class="city-card">

                <a href="property_list.html">
                    <img src="img/bangalore.png" alt="Bangalore">

                    <div class="city-name">
                        Bangalore
                    </div>
                </a>

            </div>


            <div class="city-card">

                <a href="property_list.html">
                    <img src="img/hyderabad.png" alt="Hyderabad">

                    <div class="city-name">
                        Hyderabad
                    </div>
                </a>

            </div>

        </div>

    </div>


    <!-- Why PG Life -->
    <div class="why-pglife">

        <div class="page-container">

            <h1 class="section-title">
                Why PG Life?
            </h1>

            <div class="row">

                <div class="col-md-4">

                    <div class="feature">

                        <div class="feature-icon">
                            <i class="fas fa-home"></i>
                        </div>

                        <h3>Comfortable Living</h3>

                        <p>
                            Find comfortable and affordable PG accommodations
                            with all the facilities you need.
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="feature">

                        <div class="feature-icon">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <h3>Affordable Prices</h3>

                        <p>
                            Choose from a wide range of properties that fit
                            your budget and requirements.
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="feature">

                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <h3>Safe & Secure</h3>

                        <p>
                            Discover verified properties in convenient
                            locations for students and working professionals.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Signup Modal -->
    <div class="modal fade" id="signup-modal" tabindex="-1" role="dialog">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Signup with PGLife
                    </h5>

                    <button type="button"
                            class="close"
                            data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>


                <div class="modal-body">

                    <form>

                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Full Name"
                                   required>

                        </div>


                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-phone-alt"></i>
                                </span>
                            </div>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Phone Number"
                                   required>

                        </div>


                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>

                            <input type="email"
                                   class="form-control"
                                   placeholder="Email"
                                   required>

                        </div>


                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input type="password"
                                   class="form-control"
                                   placeholder="Password"
                                   required>

                        </div>


                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-university"></i>
                                </span>
                            </div>

                            <input type="text"
                                   class="form-control"
                                   placeholder="College Name"
                                   required>

                        </div>


                        <div class="form-group">

                            <span>I'm a</span>

                            <label class="ml-3">
                                <input type="radio" name="gender">
                                Male
                            </label>

                            <label class="ml-3">
                                <input type="radio" name="gender">
                                Female
                            </label>

                        </div>


                        <button type="submit"
                                class="btn btn-primary btn-block">

                            Create Account

                        </button>

                    </form>

                </div>


                <div class="modal-footer">

                    <span>
                        Already have an account?

                        <a href="#"
                           data-dismiss="modal"
                           data-toggle="modal"
                           data-target="#login-modal">
                            Login
                        </a>

                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- Login Modal -->
    <div class="modal fade"
         id="login-modal"
         tabindex="-1"
         role="dialog">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Login with PGLife
                    </h5>

                    <button type="button"
                            class="close"
                            data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>


                <div class="modal-body">

                    <form>

                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>

                            <input type="email"
                                   class="form-control"
                                   placeholder="Email"
                                   required>

                        </div>


                        <div class="input-group form-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input type="password"
                                   class="form-control"
                                   placeholder="Password"
                                   required>

                        </div>


                        <button type="submit"
                                class="btn btn-primary btn-block">

                            Login

                        </button>

                    </form>

                </div>


                <div class="modal-footer">

                    <span>

                        <a href="#"
                           data-dismiss="modal"
                           data-toggle="modal"
                           data-target="#signup-modal">
                            Click here
                        </a>

                        to register a new account

                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- Footer -->
    <div class="footer">

        <div class="page-container footer-container">

            <div class="footer-cities">

                <div class="footer-city">
                    <a href="property_list.html">
                        PG in Delhi
                    </a>
                </div>

                <div class="footer-city">
                    <a href="property_list.html">
                        PG in Mumbai
                    </a>
                </div>

                <div class="footer-city">
                    <a href="property_list.html">
                        PG in Bangalore
                    </a>
                </div>

                <div class="footer-city">
                    <a href="property_list.html">
                        PG in Hyderabad
                    </a>
                </div>

            </div>

            <div class="footer-copyright">
                © 2020 Copyright PG Life
            </div>

        </div>

    </div>


    <!-- JavaScript -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>

</body>

</html>
```
