<?php
// =====================================
// THE NIQUE EFFECT - USER LOGIN
// =====================================

// Start the session only if it has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database.
require_once 'includes/db.php';

$error = "";
$email = "";

// Process the login form when submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check that both fields contain information.
    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Find the account using the submitted email.
        $loginQuery = $pdo->prepare(
            "SELECT user_id, full_name, email, password FROM users WHERE email = ?"
        );

        $loginQuery->execute([$email]);
        $user = $loginQuery->fetch();

        // Verify the entered password against the stored password hash.
        if ($user && password_verify($password, $user["password"])) {

            // Regenerate the session ID after successful login.
            session_regenerate_id(true);

            // Store the user's information in the session.
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            // Redirect the user after successful login.
            header("Location: index.php");
            exit();

        } else {

            $error = "Incorrect email address or password. Please try again.";

        }
    }
}

// Load the website header after session handling.
include 'includes/header.php';
?>

<!-- LOGIN PAGE -->
<section class="login-page">

    <!-- WELCOME SECTION -->
    <div class="login-welcome">

        <p class="eyebrow">WELCOME BACK</p>

        <h1>Beauty Begins With <span>You.</span></h1>

        <p>
            Welcome to The Nique Effect. Sign in to access
            your account and continue exploring styles
            designed to express your individuality.
        </p>

        <div class="login-decoration">
            <span>THE NIQUE EFFECT</span>
            <div class="decoration-line"></div>
            <span>YOUR STYLE. YOUR CONFIDENCE.</span>
        </div>

    </div>

    <!-- LOGIN FORM -->
    <div class="login-form-container">

        <div class="login-form-heading">
            <p class="eyebrow">YOUR ACCOUNT</p>

            <h2>Sign In</h2>

            <p>Enter your details below to access your account.</p>
        </div>

        <!-- Display login errors when necessary -->
        <?php if (!empty($error)): ?>
            <div class="form-message error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="login-form" action="login.php" method="POST">

            <!-- Email Field -->
            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    placeholder="Enter your email address"
                    autocomplete="email"
                    required
                >
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <!-- Submit Button -->
            <button type="submit" class="login-submit">
                Login to Your Account
            </button>

        </form>

        <!-- Registration Link -->
        <div class="login-register">
            <p>
                Don't have an account?
                <a href="register.php">Create an Account</a>
            </p>
        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
