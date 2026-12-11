<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>BriefLine</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navigation Bar -->

<nav class="navbar navbar-light py-3">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            BriefLine
        </a>

        <div>

            <a href="index.php" class="text-dark text-decoration-none me-3">
                Home
            </a>

            <?php if (isset($_SESSION["admin_name"])) { ?>

                <a href="admin.php" class="text-dark text-decoration-none me-3">
                    Admin Dashboard
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } elseif (isset($_SESSION["user_name"])) { ?>

                <a href="admin_login.php" class="text-dark text-decoration-none me-3">
                    Admin Login
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.php" class="text-dark text-decoration-none me-3">
                    Login
                </a>

                <a href="signup.php" class="text-dark text-decoration-none me-3">
                    Sign Up
                </a>

                <a href="admin_login.php" class="text-dark text-decoration-none">
                    Admin Login
                </a>

            <?php } ?>

        </div>

    </div>

</nav>

<!-- Main Content -->

<div class="container mt-5">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["user_name"])
             . "</p>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["admin_name"])
             . "</p>";
    }
    ?>

    <h1 class="text-center fw-bold">
        Science &amp; Space
    </h1>

    <p class="text-center text-secondary">
        Clear updates on space discovery and clean energy.
    </p>

    <div class="row justify-content-center mt-4">

        <!-- Space Observatory News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/space_observatory.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover;"
                     alt="Astronomical Observatory Under Night Sky">

                <div class="card-body">

                    <h5 class="card-title">
                        New Telescopes Capture Clearer Deep-Space Views
                    </h5>

                    <p class="card-text">
                        Modern observatories combine sharper sensors and radio
                        dishes to study distant stars and galaxies, helping
                        astronomers map cosmic light with greater detail.
                    </p>

                </div>

            </div>

        </div>

        <!-- Clean Wind Energy News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/clean_wind_energy.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover;"
                     alt="Wind Turbine Against Clear Blue Sky">

                <div class="card-body">

                    <h5 class="card-title">
                        Clean Wind Power Expands Across Regional Grids
                    </h5>

                    <p class="card-text">
                        Taller wind turbines and smarter grid storage are
                        delivering steadier renewable electricity, cutting
                        emissions while powering homes and local communities.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->

<footer class="bg-light text-center py-3 mt-4">

    <p class="mb-0">
        BriefLine
    </p>

</footer>

</body>

</html>