<?php
// =====================================
// THE NIQUE EFFECT - USER REGISTRATION
// =====================================

// Start the session only if it has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database.
require_once 'includes/db.php';

// Variables used to display messages.
$error = "";
$success = "";

// Keep the name and email if validation fails.
$fullname = "";
$email = "";

// Process the registration form when submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and clean the submitted information.
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Check that all fields are completed.
    if (
        empty($fullname) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {
        $error = "Please complete all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Your password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {
        $error = "Your passwords do not match.";

    } else {

        try {
            // Check whether the email is already registered.
            $checkEmail = $pdo->prepare(
                "SELECT user_id FROM users WHERE email = ?"
            );

            $checkEmail->execute([$email]);

            if ($checkEmail->fetch()) {
                $error = "This email address is already registered.";

            } else {

                // Securely hash the password before storing it.
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert the new account using a prepared statement.
                $insertUser = $pdo->prepare(
                    "INSERT INTO users (full_name, email, password)
                     VALUES (?, ?, ?)"
                );

                $insertUser->execute([
                    $fullname,
                    $email,
                    $hashedPassword
                ]);

                $success = "Your account has been created successfully! You can now sign in.";

                // Clear the form fields after successful registration.
                $fullname = "";
                $email = "";
            }

        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $error = "Something went wrong while creating your account. Please try again.";
        }
    }
}

// Load the website header after session handling.
include 'includes/header.php';
?>

<!-- CREATE ACCOUNT PAGE -->
<section class="login-page">

    <!-- WELCOME SECTION -->
    <div class="login-welcome">

        <p class="eyebrow">JOIN THE NIQUE EFFECT</p>

        <h1>Your Beauty Journey Starts <span>Here.</span></h1>

        <p>
            Create an account to become part of The Nique Effect.
            Register to explore our services and enjoy a more
            personalised experience.
        </p>

        <div class="login-decoration">
            <span>THE NIQUE EFFECT</span>
            <div class="decoration-line"></div>
            <span>YOUR STYLE. YOUR CONFIDENCE.</span>
        </div>

    </div>

    <!-- REGISTRATION FORM -->
    <div class="login-form-container">

        <div class="login-form-heading">
            <p class="eyebrow">CREATE YOUR ACCOUNT</p>

            <h2>Sign Up</h2>

            <p>Enter your details to get started.</p>
        </div>

        <!-- Display registration messages -->
        <?php if (!empty($error)): ?>
            <p class="form-message error-message">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="form-message success-message">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <form class="login-form" action="register.php" method="POST">

            <!-- Full Name -->
            <div class="form-group">
                <label for="fullname">Full Name</label>

                <input
                    type="text"
                    id="fullname"
                    name="fullname"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($fullname); ?>"
                    autocomplete="name"
                    maxlength="100"
                    required
                >
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($email); ?>"
                    autocomplete="email"
                    maxlength="150"
                    required
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Enter your password again"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <!-- Submit Button -->
            <button type="submit" class="login-submit">
                Create Account
            </button>

        </form>

        <!-- Link Back to Login -->
        <div class="login-register">
            <p>
                Already have an account?
                <a href="login.php">Sign In</a>
            </p>
        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
1