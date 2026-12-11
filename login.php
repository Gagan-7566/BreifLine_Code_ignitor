<?php

session_start();

include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE LOWER(email) = LOWER(?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_name"] = $user["name"];

            header("Location: index.php");
            exit();

        } else {

            $error = "Incorrect password.";

        }

    } else {

        $error = "User not found.";

    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>BriefLine - Login</title>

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

                <h1 class="h3 fw-bold text-center mb-1">Login</h1>

                <p class="text-center text-secondary mb-4">
                    Login to your BriefLine account.
                </p>

                <form action="login.php" method="POST">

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
                           placeholder="Enter your password"
                           required>

                    <button type="submit" class="btn btn-dark rounded-pill px-4 w-100">
                        Login
                    </button>

                </form>

                <?php if ($error != "") { ?>

                    <p class="text-center fw-bold text-danger mt-3 mb-0">
                        <?php echo htmlspecialchars($error); ?>
                    </p>

                <?php } ?>

                <p class="mt-3 mb-1 text-center small">
                    Don't have an account?
                    <a href="signup.php">Sign Up</a>
                </p>

                <p class="text-center mb-0 small">
                    Are you an admin?
                    <a href="admin_login.php">Admin Login</a>
                </p>

            </div>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>

</body>

</html>