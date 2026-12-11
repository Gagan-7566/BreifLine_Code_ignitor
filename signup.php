
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check whether passwords match
    if ($password != $confirm_password) {

        echo "Passwords do not match.";

    } else {

        // Hash the password before saving it
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES ('$name', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {

            echo "Account created successfully!";

        } else {

            echo "Error: " . mysqli_error($conn);

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>BriefLine - Sign Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100">

<?php include "includes/navbar.php"; ?>

<main class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="auth-card shadow-sm p-4">

                <h1 class="h3 fw-bold text-center mb-1">Sign Up</h1>

                <p class="text-center text-secondary mb-4">
                    Create your BriefLine account.
                </p>

                <form action="signup.php" method="POST">

                    <label class="form-label">Name</label>

                    <input type="text"
                           name="name"
                           class="form-control mb-3"
                           placeholder="Enter your name"
                           required>

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control mb-3"
                           placeholder="Enter your email"
                           required>

                    <label class="form-label">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control mb-3"
                           placeholder="Enter password"
                           required>

                    <label class="form-label">Confirm Password</label>

                    <input type="password"
                           name="confirm_password"
                           class="form-control mb-3"
                           placeholder="Confirm password"
                           required>

                    <button type="submit" class="btn btn-dark rounded-pill px-4 w-100">
                        Sign Up
                    </button>

                </form>

                <p class="mt-3 mb-0 text-center small">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </div>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>

</body>

</html>
