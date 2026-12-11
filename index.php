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

<main class="container my-5">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<div class='alert alert-light border mb-4'>Welcome back, <strong>"
             . htmlspecialchars($_SESSION["user_name"])
             . "</strong>.</div>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<div class='alert alert-light border mb-4'>Welcome back, <strong>"
             . htmlspecialchars($_SESSION["admin_name"])
             . "</strong>.</div>";
    }
    ?>

    <!-- Editorial Header Strip -->

    <div class="hero-band d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="section-kicker mb-2">Daily Briefing</span>
            <h1 class="fw-bold mb-1">Science &amp; Space</h1>
            <p class="text-secondary mb-0">
                Clear updates on space discovery and clean energy.
            </p>
        </div>

        <div class="text-md-end text-secondary small">
            <div class="fw-semibold text-dark">Today's Edition</div>
            <div>2 Curated Stories</div>
        </div>
    </div>

    <!-- Lead Horizontal Story -->

    <section class="card lead-story-card shadow-sm mb-4">
        <div class="row g-0 align-items-stretch">
            <div class="col-md-6">
                <img src="images/space_observatory.jpg"
                     class="lead-story-img"
                     alt="Astronomical Observatory Under Night Sky">
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <div class="card-body p-4 p-lg-5">
                    <span class="story-tag mb-2">Space &middot; Lead Story</span>

                    <h2 class="h3 fw-bold mb-3">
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
    </section>

    <!-- Lower Asymmetric Grid: Secondary Story + Coverage Focus -->

    <section class="row g-4">
        <div class="col-lg-7">
            <div class="card compact-story-card shadow-sm h-100">
                <div class="row g-0 h-100 align-items-stretch">
                    <div class="col-sm-5">
                        <img src="images/clean_wind_energy.jpg"
                             class="compact-story-img"
                             alt="Wind Turbine Against Clear Blue Sky">
                    </div>

                    <div class="col-sm-7 d-flex align-items-center">
                        <div class="card-body p-4">
                            <span class="story-tag mb-2">Clean Energy</span>

                            <h3 class="h5 fw-bold mb-2">
                                Clean Wind Power Expands Across Regional Grids
                            </h3>

                            <p class="text-secondary small mb-0">
                                Taller wind turbines and smarter grid storage are
                                delivering steadier renewable electricity, cutting
                                emissions while powering homes and local communities.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="topics-panel shadow-sm p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="story-tag mb-2">Coverage Focus</span>
                    <h3 class="h5 fw-bold mb-3">What We Track</h3>

                    <div class="topic-row">
                        <div class="fw-semibold small">Deep-Space Observatories</div>
                        <div class="text-secondary small">Telescopes, sky surveys, and radio astronomy.</div>
                    </div>

                    <div class="topic-row">
                        <div class="fw-semibold small">Renewable Grids</div>
                        <div class="text-secondary small">Wind power, battery storage, and clean energy.</div>
                    </div>

                    <div class="topic-row">
                        <div class="fw-semibold small">Science Briefs</div>
                        <div class="text-secondary small">Concise updates without clutter or noise.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include "includes/footer.php"; ?>

</body>

</html>
