<?php

session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Check email in database
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Check password
        if ($password === $user["password"]) {

            // Store user details in session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_email"] = $user["email"];

            // Login successful
            header("Location: index.php");
            exit();

        } else {

            $error = "Incorrect password!";

        }

    } else {

        $error = "Email address not found!";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart - Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Login CSS -->
    <link rel="stylesheet" href="css/login.css">

</head>

<body>

    <div class="login-page">

        <!-- Left Side -->
        <div class="login-left">

            <div class="brand">

                <div class="brand-icon">
                    <i class="fa-solid fa-fish-fins"></i>
                </div>

                <span>Fresh<span>Mart</span></span>

            </div>


            <div class="welcome-content">

                <span class="small-title">WELCOME BACK</span>

                <h1>
                    Freshness<br>
                    <span>Starts Here.</span>
                </h1>

                <p>
                    Login to your FreshMart account and enjoy
                    fresh meat, seafood and delicious recipes
                    delivered with quality.
                </p>


                <div class="features">

                    <div class="feature">

                        <i class="fa-solid fa-fish"></i>

                        <div>
                            <strong>Fresh Seafood</strong>
                            <small>Premium quality seafood</small>
                        </div>

                    </div>


                    <div class="feature">

                        <i class="fa-solid fa-drumstick-bite"></i>

                        <div>
                            <strong>Fresh Meat</strong>
                            <small>Quality cuts delivered fresh</small>
                        </div>

                    </div>


                    <div class="feature">

                        <i class="fa-solid fa-utensils"></i>

                        <div>
                            <strong>Easy Recipes</strong>
                            <small>Learn how to cook delicious meals</small>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Right Side -->
        <div class="login-right">

            <div class="login-box">


                <!-- Mobile Logo -->
                <div class="mobile-logo">

                    <div class="brand-icon">
                        <i class="fa-solid fa-fish-fins"></i>
                    </div>

                    <span>Fresh<span>Mart</span></span>

                </div>


                <!-- Login Heading -->
                <div class="login-heading">

                    <span class="heading-label">ACCOUNT LOGIN</span>

                    <h2>Welcome Back!</h2>

                    <p>
                        Please enter your details to continue.
                    </p>

                </div>


                <!-- Error Message -->
                <?php if (!empty($error)): ?>

                    <div class="login-error">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <span>
                            <?php echo htmlspecialchars($error); ?>
                        </span>

                    </div>

                <?php endif; ?>


                <!-- Login Form -->
                <form action="" method="POST">


                    <!-- Email -->
                    <div class="input-group">

                        <label for="email">
                            Email Address
                        </label>

                        <div class="input-box">

                            <i class="fa-regular fa-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                required>

                        </div>

                    </div>


                    <!-- Password -->
                    <div class="input-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-box">

                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required>

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword()">

                                <i
                                    class="fa-regular fa-eye"
                                    id="eyeIcon">
                                </i>

                            </button>

                        </div>

                    </div>


                    <!-- Options -->
                    <div class="login-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember">

                            <span>Remember me</span>

                        </label>


                        <a href="#" class="forgot">
                            Forgot Password?
                        </a>

                    </div>


                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="login-btn">

                        <span>Login</span>

                        <i class="fa-solid fa-arrow-right"></i>

                    </button>

                </form>


                <!-- Divider -->
                <div class="divider">
                    <span>OR</span>
                </div>


                <!-- Register -->
                <div class="register-text">

                    <p>

                        Don't have an account?

                        <a href="register.php">
                            Create Account
                        </a>

                    </p>

                </div>


                <!-- Back Home -->
                <a
                    href="index.php"
                    class="back-home">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Home

                </a>

            </div>

        </div>

    </div>


    <!-- Password Toggle Script -->
    <script>

        function togglePassword() {

            const password =
                document.getElementById("password");

            const eyeIcon =
                document.getElementById("eyeIcon");


            if (password.type === "password") {

                password.type = "text";

                eyeIcon.classList.remove("fa-eye");

                eyeIcon.classList.add("fa-eye-slash");

            } else {

                password.type = "password";

                eyeIcon.classList.remove("fa-eye-slash");

                eyeIcon.classList.add("fa-eye");

            }

        }

    </script>

</body>

</html>