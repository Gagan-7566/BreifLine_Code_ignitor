<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>BriefLine</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .brand-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #0284c7;
            margin-right: 8px;
        }

        .nav-link-clean {
            color: #334155;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-link-clean:hover {
            color: #0284c7;
        }

        .section-kicker {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #0369a1;
            background-color: #e0f2fe;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .story-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            background-color: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .story-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .story-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #0369a1;
            margin-bottom: 8px;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navigation Bar -->

<nav class="navbar navbar-light navbar-custom py-3">

    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center mb-0" href="index.php">
            <span class="brand-dot"></span>BriefLine
        </a>

        <div class="d-flex align-items-center gap-3">

            <a href="index.php" class="nav-link-clean">
                Home
            </a>

            <?php if (isset($_SESSION["admin_name"])) { ?>

                <a href="admin.php" class="nav-link-clean">
                    Admin Dashboard
                </a>

                <a href="logout.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    Logout
                </a>

            <?php } elseif (isset($_SESSION["user_name"])) { ?>

                <a href="admin_login.php" class="nav-link-clean">
                    Admin Login
                </a>

                <a href="logout.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.php" class="nav-link-clean">
                    Login
                </a>

                <a href="admin_login.php" class="nav-link-clean">
                    Admin Login
                </a>

                <a href="signup.php" class="btn btn-sm btn-dark rounded-pill px-3">
                    Sign Up
                </a>

            <?php } ?>

        </div>

    </div>

</nav>

<!-- Main Content -->

<main class="container my-5">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<p class='text-center text-secondary mb-3'>Welcome, "
             . htmlspecialchars($_SESSION["user_name"])
             . "</p>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<p class='text-center text-secondary mb-3'>Welcome, "
             . htmlspecialchars($_SESSION["admin_name"])
             . "</p>";
    }
    ?>

    <div class="text-center mb-5">
        <span class="section-kicker">Daily Briefing</span>

        <h1 class="fw-bold mb-2">
            Science &amp; Space
        </h1>

        <p class="text-secondary mb-0">
            Clear updates on space discovery and clean energy.
        </p>
    </div>

    <div class="row justify-content-center g-4">

        <!-- Space Observatory News -->

        <div class="col-md-5">

            <div class="card story-card shadow-sm h-100">

                <img src="images/space_observatory.jpg"
                     class="card-img-top"
                     style="height: 240px; object-fit: cover;"
                     alt="Astronomical Observatory Under Night Sky">

                <div class="card-body p-4">

                    <span class="story-tag">Space</span>

                    <h5 class="card-title fw-semibold mb-2">
                        New Telescopes Capture Clearer Deep-Space Views
                    </h5>

                    <p class="card-text text-secondary mb-0">
                        Modern observatories combine sharper sensors and radio
                        dishes to study distant stars and galaxies, helping
                        astronomers map cosmic light with greater detail.
                    </p>

                </div>

            </div>

        </div>

        <!-- Clean Wind Energy News -->

        <div class="col-md-5">

            <div class="card story-card shadow-sm h-100">

                <img src="images/clean_wind_energy.jpg"
                     class="card-img-top"
                     style="height: 240px; object-fit: cover;"
                     alt="Wind Turbine Against Clear Blue Sky">

                <div class="card-body p-4">

                    <span class="story-tag">Clean Energy</span>

                    <h5 class="card-title fw-semibold mb-2">
                        Clean Wind Power Expands Across Regional Grids
                    </h5>

                    <p class="card-text text-secondary mb-0">
                        Taller wind turbines and smarter grid storage are
                        delivering steadier renewable electricity, cutting
                        emissions while powering homes and local communities.
                    </p>

                </div>

            </div>

        </div>

    </div>

</main>

<!-- Footer -->

<footer class="bg-white border-top text-center text-secondary py-3 mt-auto">

    <p class="mb-0 small">
        BriefLine &middot; Science &amp; Space
    </p>

</footer>

</body>

</html>