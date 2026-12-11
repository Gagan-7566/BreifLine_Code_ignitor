<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>BriefLine</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include "includes/navbar.php"; ?>

<!-- Main Content -->

<main class="container my-5" style="max-width: 900px;">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<p class='text-secondary mb-3'>Welcome, "
             . htmlspecialchars($_SESSION["user_name"])
             . "</p>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<p class='text-secondary mb-3'>Welcome, "
             . htmlspecialchars($_SESSION["admin_name"])
             . "</p>";
    }
    ?>

    <div class="mb-4">
        <h1 class="fw-bold mb-1">Science &amp; Space</h1>
        <p class="text-secondary mb-0">
            Clear updates on space discovery and clean energy.
        </p>
    </div>

    <!-- Story 1 -->

    <div class="story-row mb-4">
        <div class="row g-0 align-items-center">
            <div class="col-md-4">
                <img src="images/space_observatory.jpg"
                     class="story-row-img"
                     alt="Astronomical Observatory Under Night Sky">
            </div>

            <div class="col-md-8">
                <div class="p-4">
                    <h2 class="h5 fw-bold mb-2">
                        New Telescopes Capture Clearer Deep-Space Views
                    </h2>
                    <p class="text-secondary mb-0">
                        Modern observatories combine sharper sensors and radio
                        dishes to study distant stars and galaxies, helping
                        astronomers map cosmic light with greater detail.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Story 2 -->

    <div class="story-row">
        <div class="row g-0 align-items-center">
            <div class="col-md-4">
                <img src="images/clean_wind_energy.jpg"
                     class="story-row-img"
                     alt="Wind Turbine Against Clear Blue Sky">
            </div>

            <div class="col-md-8">
                <div class="p-4">
                    <h2 class="h5 fw-bold mb-2">
                        Clean Wind Power Expands Across Regional Grids
                    </h2>
                    <p class="text-secondary mb-0">
                        Taller wind turbines and smarter grid storage are
                        delivering steadier renewable electricity, cutting
                        emissions while powering homes and local communities.
                    </p>
                </div>
            </div>
        </div>
    </div>

</main>

<?php include "includes/footer.php"; ?>

</body>

</html>
