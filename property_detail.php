<?php

require_once __DIR__ . "/includes/database_connect.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Get Property ID
|--------------------------------------------------------------------------
*/

$property_id = isset($_GET["property_id"]) ? intval($_GET["property_id"]) : 1;

if ($property_id <= 0) {
    $property_id = 1;
}


/*
|--------------------------------------------------------------------------
| Get Property Details
|--------------------------------------------------------------------------
*/

$query = "
    SELECT *
    FROM properties
    WHERE id = $property_id
    LIMIT 1
";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Property not found.");
}

$property = mysqli_fetch_assoc($result);


/*
|--------------------------------------------------------------------------
| Property Information
|--------------------------------------------------------------------------
*/

$property_name = $property["name"];
$property_address = $property["address"];
$property_description = $property["description"];
$property_gender = $property["gender"];
$property_rent = $property["rent"];

$rating_clean = $property["rating_clean"];
$rating_food = $property["rating_food"];
$rating_safety = $property["rating_safety"];


/*
|--------------------------------------------------------------------------
| Calculate Overall Rating
|--------------------------------------------------------------------------
*/

$ratings = [];

if ($rating_clean !== null) {
    $ratings[] = (float)$rating_clean;
}

if ($rating_food !== null) {
    $ratings[] = (float)$rating_food;
}

if ($rating_safety !== null) {
    $ratings[] = (float)$rating_safety;
}

if (count($ratings) > 0) {
    $overall_rating = round(array_sum($ratings) / count($ratings), 1);
} else {
    $overall_rating = 0;
}


/*
|--------------------------------------------------------------------------
| Gender Image
|--------------------------------------------------------------------------
*/

if ($property_gender === "male") {
    $gender_image = "img/male.png";
} elseif ($property_gender === "female") {
    $gender_image = "img/female.png";
} else {
    $gender_image = "img/unisex.png";
}


/*
|--------------------------------------------------------------------------
| Find Property Images (falls back to 2 generic room images if none exist)
|--------------------------------------------------------------------------
*/

$image_folder = __DIR__ . "/img/properties/" . $property_id . "/";

$property_images = [];

if (is_dir($image_folder)) {

    $images = glob(
        $image_folder . "*.{jpg,jpeg,png,webp}",
        GLOB_BRACE
    );

    if (!empty($images)) {

        foreach ($images as $image) {

            $property_images[] =
                "img/properties/" .
                $property_id .
                "/" .
                basename($image);
        }
    }
}

/* Fallback: 2 generic illustrative images (used whenever a property
   has no real photos uploaded yet) */
if (empty($property_images)) {
    $property_images[] = "img/pg_room_1.jpg";
    $property_images[] = "img/pg_common_area.jpg";
}


/*
|--------------------------------------------------------------------------
| Interested status + count for this property
|--------------------------------------------------------------------------
*/

$logged_in_user_id = isset($_SESSION["user_id"]) ? intval($_SESSION["user_id"]) : 0;
$is_interested = false;

$count_query = "
    SELECT COUNT(*) AS total
    FROM interested_users_properties
    WHERE property_id = $property_id
";
$count_result = mysqli_query($conn, $count_query);
$interested_count = 0;

if ($count_result) {
    $count_row = mysqli_fetch_assoc($count_result);
    $interested_count = (int) $count_row["total"];
}

if ($logged_in_user_id > 0) {
    $check_query = "
        SELECT id
        FROM interested_users_properties
        WHERE user_id = $logged_in_user_id
        AND property_id = $property_id
    ";
    $check_result = mysqli_query($conn, $check_query);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $is_interested = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?php echo htmlspecialchars($property_name); ?> | PG Life
    </title>

    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <link
        href="https://use.fontawesome.com/releases/v5.11.2/css/all.css"
        rel="stylesheet"
    />

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap"
        rel="stylesheet"
    />

    <link href="css/common.css" rel="stylesheet" />

    <link href="css/property_detail.css" rel="stylesheet" />

    <style>
        .interested-container.is-active i.fa-heart {
            color: #e0245e;
            font-weight: 900;
        }
        .interested-container {
            cursor: pointer;
        }
    </style>

</head>


<body>

<!-- ============================================================
     HEADER
============================================================ -->

<div class="header sticky-top">

    <nav class="navbar navbar-expand-md navbar-light">

        <a class="navbar-brand" href="index.php">

            <img
                src="img/logo.png"
                alt="PG Life"
            />

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#my-navbar"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse justify-content-end"
            id="my-navbar"
        >

            <ul class="navbar-nav">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="modal"
                        data-target="#signup-modal"
                    >

                        <i class="fas fa-user"></i>
                        Signup

                    </a>

                </li>


                <div class="nav-vl"></div>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="modal"
                        data-target="#login-modal"
                    >

                        <i class="fas fa-sign-in-alt"></i>
                        Login

                    </a>

                </li>

            </ul>

        </div>

    </nav>

</div>


<!-- ============================================================
     BREADCRUMB
============================================================ -->

<nav aria-label="breadcrumb">

    <ol class="breadcrumb py-2">

        <li class="breadcrumb-item">

            <a href="index.php">
                Home
            </a>

        </li>


        <li class="breadcrumb-item">

            <a href="property_list.php">
                Properties
            </a>

        </li>


        <li class="breadcrumb-item active">

            <?php echo htmlspecialchars($property_name); ?>

        </li>

    </ol>

</nav>


<!-- ============================================================
     PROPERTY IMAGES
============================================================ -->

<div
    id="property-images"
    class="carousel slide"
    data-ride="carousel"
>


    <ol class="carousel-indicators">

        <?php foreach ($property_images as $index => $image) { ?>

            <li
                data-target="#property-images"
                data-slide-to="<?php echo $index; ?>"
                class="<?php echo ($index === 0) ? 'active' : ''; ?>"
            >
            </li>

        <?php } ?>

    </ol>


    <div class="carousel-inner">

        <?php foreach ($property_images as $index => $image) { ?>

            <div
                class="carousel-item <?php echo ($index === 0) ? 'active' : ''; ?>"
            >

                <img
                    class="d-block w-100"
                    src="<?php echo htmlspecialchars($image); ?>"
                    alt="<?php echo htmlspecialchars($property_name); ?>"
                />

            </div>

        <?php } ?>

    </div>


    <?php if (count($property_images) > 1) { ?>

        <a
            class="carousel-control-prev"
            href="#property-images"
            role="button"
            data-slide="prev"
        >

            <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
            >
            </span>

            <span class="sr-only">
                Previous
            </span>

        </a>


        <a
            class="carousel-control-next"
            href="#property-images"
            role="button"
            data-slide="next"
        >

            <span
                class="carousel-control-next-icon"
                aria-hidden="true"
            >
            </span>

            <span class="sr-only">
                Next
            </span>

        </a>

    <?php } ?>

</div>


<!-- ============================================================
     PROPERTY SUMMARY
============================================================ -->

<div class="property-summary page-container">


    <div class="row no-gutters justify-content-between">


        <div
            class="star-container"
            title="<?php echo $overall_rating; ?>"
        >

            <?php

            $full_stars = floor($overall_rating);

            $decimal = $overall_rating - $full_stars;

            for ($i = 1; $i <= 5; $i++) {

                if ($i <= $full_stars) {

                    echo '<i class="fas fa-star"></i>';

                } elseif (
                    $i == $full_stars + 1 &&
                    $decimal >= 0.5
                ) {

                    echo '<i class="fas fa-star-half-alt"></i>';

                } else {

                    echo '<i class="far fa-star"></i>';

                }

            }

            ?>

        </div>


        <div
            class="interested-container <?php echo $is_interested ? 'is-active' : ''; ?>"
            id="js-interested-toggle"
            data-property-id="<?php echo $property_id; ?>"
        >

            <i class="is-interested-image <?php echo $is_interested ? 'fas' : 'far'; ?> fa-heart"></i>

            <div class="interested-text">

                <span class="interested-user-count" id="js-interested-count">
                    <?php echo $interested_count; ?>
                </span>

                interested

            </div>

        </div>

    </div>


    <div class="detail-container">


        <div class="property-name">

            <?php echo htmlspecialchars($property_name); ?>

        </div>


        <div class="property-address">

            <?php echo htmlspecialchars($property_address); ?>

        </div>


        <div class="property-gender">

            <img
                src="<?php echo htmlspecialchars($gender_image); ?>"
                alt="<?php echo htmlspecialchars($property_gender); ?>"
            />

        </div>

    </div>


    <div class="row no-gutters">


        <div class="rent-container col-6">

            <div class="rent">

                Rs <?php echo number_format($property_rent); ?>/-

            </div>


            <div class="rent-unit">

                per month

            </div>

        </div>


        <div class="button-container col-6">

            <a
                href="#"
                class="btn btn-primary"
            >
                Book Now
            </a>

        </div>

    </div>

</div>


<!-- ============================================================
     AMENITIES
============================================================ -->

<div class="property-amenities">

    <div class="page-container">

        <h1>
            Amenities
        </h1>


        <div class="row justify-content-between">


            <div class="col-md-auto">

                <h5>
                    Building
                </h5>


                <div class="amenity-container">

                    <img src="img/amenities/powerbackup.png">

                    <span>
                        Power backup
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/lift.png">

                    <span>
                        Lift
                    </span>

                </div>

            </div>


            <div class="col-md-auto">

                <h5>
                    Common Area
                </h5>


                <div class="amenity-container">

                    <img src="img/amenities/wifi.png">

                    <span>
                        Wifi
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/tv.png">

                    <span>
                        TV
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/rowater.png">

                    <span>
                        Water Purifier
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/dining.png">

                    <span>
                        Dining
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/washingmachine.png">

                    <span>
                        Washing Machine
                    </span>

                </div>

            </div>


            <div class="col-md-auto">

                <h5>
                    Bedroom
                </h5>


                <div class="amenity-container">

                    <img src="img/amenities/bed.png">

                    <span>
                        Bed with Mattress
                    </span>

                </div>


                <div class="amenity-container">

                    <img src="img/amenities/ac.png">

                    <span>
                        Air Conditioner
                    </span>

                </div>

            </div>


            <div class="col-md-auto">

                <h5>
                    Washroom
                </h5>


                <div class="amenity-container">

                    <img src="img/amenities/geyser.png">

                    <span>
                        Geyser
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ============================================================
     ABOUT PROPERTY
============================================================ -->

<div class="property-about page-container">

    <h1>
        About the Property
    </h1>


    <p>

        <?php

        if (!empty($property_description)) {

            echo htmlspecialchars($property_description);

        } else {

            echo "Comfortable PG accommodation with essential facilities.";

        }

        ?>

    </p>

</div>


<!-- ============================================================
     PROPERTY RATING
============================================================ -->

<div class="property-rating">

    <div class="page-container">

        <h1>
            Property Rating
        </h1>


        <div class="row align-items-center justify-content-between">


            <div class="col-md-6">


                <!-- Cleanliness -->

                <div class="rating-criteria row">

                    <div class="col-6">

                        <i class="rating-criteria-icon fas fa-broom"></i>

                        <span class="rating-criteria-text">
                            Cleanliness
                        </span>

                    </div>


                    <div
                        class="rating-criteria-star-container col-6"
                        title="<?php echo $rating_clean; ?>"
                    >

                        <?php

                        $rating = (float)$rating_clean;

                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= floor($rating)) {

                                echo '<i class="fas fa-star"></i>';

                            } elseif (
                                $i == floor($rating) + 1 &&
                                ($rating - floor($rating)) >= 0.5
                            ) {

                                echo '<i class="fas fa-star-half-alt"></i>';

                            } else {

                                echo '<i class="far fa-star"></i>';

                            }

                        }

                        ?>

                    </div>

                </div>


                <!-- Food -->

                <div class="rating-criteria row">

                    <div class="col-6">

                        <i class="rating-criteria-icon fas fa-utensils"></i>

                        <span class="rating-criteria-text">
                            Food Quality
                        </span>

                    </div>


                    <div
                        class="rating-criteria-star-container col-6"
                        title="<?php echo $rating_food; ?>"
                    >

                        <?php

                        $rating = (float)$rating_food;

                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= floor($rating)) {

                                echo '<i class="fas fa-star"></i>';

                            } elseif (
                                $i == floor($rating) + 1 &&
                                ($rating - floor($rating)) >= 0.5
                            ) {

                                echo '<i class="fas fa-star-half-alt"></i>';

                            } else {

                                echo '<i class="far fa-star"></i>';

                            }

                        }

                        ?>

                    </div>

                </div>


                <!-- Safety -->

                <div class="rating-criteria row">

                    <div class="col-6">

                        <i class="rating-criteria-icon fas fa-lock"></i>

                        <span class="rating-criteria-text">
                            Safety
                        </span>

                    </div>


                    <div
                        class="rating-criteria-star-container col-6"
                        title="<?php echo $rating_safety; ?>"
                    >

                        <?php

                        $rating = (float)$rating_safety;

                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= floor($rating)) {

                                echo '<i class="fas fa-star"></i>';

                            } elseif (
                                $i == floor($rating) + 1 &&
                                ($rating - floor($rating)) >= 0.5
                            ) {

                                echo '<i class="fas fa-star-half-alt"></i>';

                            } else {

                                echo '<i class="far fa-star"></i>';

                            }

                        }

                        ?>

                    </div>

                </div>

            </div>


            <!-- Overall Rating -->

            <div class="col-md-4">

                <div class="rating-circle">

                    <div class="total-rating">

                        <?php echo number_format($overall_rating, 1); ?>

                    </div>


                    <div class="rating-circle-star-container">

                        <?php

                        $rating = $overall_rating;

                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= floor($rating)) {

                                echo '<i class="fas fa-star"></i>';

                            } elseif (
                                $i == floor($rating) + 1 &&
                                ($rating - floor($rating)) >= 0.5
                            ) {

                                echo '<i class="fas fa-star-half-alt"></i>';

                            } else {

                                echo '<i class="far fa-star"></i>';

                            }

                        }

                        ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ============================================================
     TESTIMONIALS
============================================================ -->

<div class="property-testimonials page-container">

    <h1>
        What people say
    </h1>


    <div class="testimonial-block">

        <div class="testimonial-image-container">

            <img
                class="testimonial-img"
                src="img/man.png"
                alt="User"
            />

        </div>


        <div class="testimonial-text">

            <i
                class="fa fa-quote-left"
                aria-hidden="true"
            >
            </i>


            <p>

                Comfortable accommodation with useful facilities
                and a convenient location.

            </p>

        </div>


        <div class="testimonial-name">

            - PG Life User

        </div>

    </div>

</div>


<!-- ============================================================
     SIGNUP MODAL
============================================================ -->

<div class="modal fade" id="signup-modal" tabindex="-1" role="dialog" aria-labelledby="signup-heading" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="signup-heading">Signup with PGLife</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="signup-form" class="form" role="form" action="project/register_submit.php" method="POST">

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" class="form-control" name="full_name" placeholder="Full Name" maxlength="30" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                        </div>
                        <input type="text" class="form-control" name="phone" placeholder="Phone Number" maxlength="10" minlength="10" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" class="form-control" name="password" placeholder="Password" minlength="6" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-university"></i></span>
                        </div>
                        <input type="text" class="form-control" name="college_name" placeholder="College Name" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <span>I'm a</span>
                        <input type="radio" class="ml-3" id="gender-male" name="gender" value="male" required>
                        <label for="gender-male">Male</label>
                        <input type="radio" class="ml-3" id="gender-female" name="gender" value="female">
                        <label for="gender-female">Female</label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-block btn-primary">Create Account</button>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <span>
                    Already have an account?
                    <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#login-modal">Login</a>
                </span>
            </div>

        </div>
    </div>
</div>


<!-- ============================================================
     LOGIN MODAL
============================================================ -->

<div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="login-heading" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="login-heading">Login with PGLife</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="login-form" class="form" role="form" action="project/login_submit.php" method="POST">

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" class="form-control" name="password" placeholder="Password" minlength="6" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-block btn-primary">Login</button>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <span>
                    <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#signup-modal">Click here</a>
                    to register a new account
                </span>
            </div>

        </div>
    </div>
</div>


<!-- ============================================================
     FOOTER
============================================================ -->

<div class="footer">

    <div class="page-container footer-container">


        <div class="footer-cities">


            <div class="footer-city">

                <a href="property_list.php?city_id=1">
                    PG in Delhi
                </a>

            </div>


            <div class="footer-city">

                <a href="property_list.php?city_id=2">
                    PG in Mumbai
                </a>

            </div>


            <div class="footer-city">

                <a href="property_list.php?city_id=3">
                    PG in Bangalore
                </a>

            </div>


            <div class="footer-city">

                <a href="property_list.php?city_id=4">
                    PG in Hyderabad
                </a>

            </div>


        </div>


        <div class="footer-copyright">

            © 2020 Copyright PG Life

        </div>

    </div>

</div>


<!-- ============================================================
     JAVASCRIPT
============================================================ -->

<script
    type="text/javascript"
    src="js/jquery.js"
></script>


<script
    type="text/javascript"
    src="js/bootstrap.min.js"
></script>

<script>
    document.getElementById("js-interested-toggle").addEventListener("click", function () {
        var el = this;
        var propertyId = el.getAttribute("data-property-id");

        fetch("toggle_interested.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "property_id=" + encodeURIComponent(propertyId)
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.status === "not_logged_in") {
                    $("#login-modal").modal("show");
                    return;
                }

                if (data.status === "error") {
                    alert("Something went wrong: " + data.message);
                    return;
                }

                var icon = el.querySelector("i.fa-heart");
                var countEl = document.getElementById("js-interested-count");
                var count = parseInt(countEl.textContent, 10) || 0;

                if (data.interested) {
                    el.classList.add("is-active");
                    icon.classList.remove("far");
                    icon.classList.add("fas");
                    countEl.textContent = count + 1;
                } else {
                    el.classList.remove("is-active");
                    icon.classList.remove("fas");
                    icon.classList.add("far");
                    countEl.textContent = Math.max(0, count - 1);
                }
            })
            .catch(function () {
                alert("Network error, please try again.");
            });
    });
</script>

</body>

</html>