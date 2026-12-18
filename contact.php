
<?php
// ==========================================
// THE NIQUE EFFECT - CONTACT PAGE
// ==========================================

// Protect the page and connect to the database.
require_once 'includes/auth.php';
require_once 'includes/db.php';

// List of hairstyles offered by the business.
$availableStyles = [
    "Boho Braids",
    "Knotless Braids",
    "Box Braids",
    "Cornrows",
    "Stitch Braids",
    "Twists",
    "Sew-ins and Weaves",
    "Other"
];

// Variables for form messages and submitted information.
$error = "";
$success = "";

$name = "";
$email = "";
$phone = "";
$message = "";

// Get the selected hairstyle from the Services page URL.
$selectedStyle = $_GET['style'] ?? '';

// Only accept a hairstyle that exists in the list.
if (!in_array($selectedStyle, $availableStyles, true)) {
    $selectedStyle = '';
}

// ==========================================
// PROCESS CONTACT FORM SUBMISSION
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and clean the submitted form information.
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $service = trim($_POST["service"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Check that all required fields are completed.
    if (empty($name) || empty($email) || empty($service) || empty($message)) {

        $error = "Please complete all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!in_array($service, $availableStyles, true)) {

        $error = "Please select a valid service.";

    } else {

        try {

            // Use a prepared statement to safely save the enquiry.
            $insertMessage = $pdo->prepare(
                "INSERT INTO contact_messages
                (name, email, phone, service, message)
                VALUES (?, ?, ?, ?, ?)"
            );

            $insertMessage->execute([
                $name,
                $email,
                $phone,
                $service,
                $message
            ]);

            // Display a success message after saving.
            $success = "Thank you! Your message has been submitted successfully.";

            // Clear the form fields after successful submission.
            $name = "";
            $email = "";
            $phone = "";
            $message = "";
            $selectedStyle = "";

        } catch (PDOException $e) {

            $error = "Sorry, your message could not be submitted. Please try again.";

        }
    }
}

// Load the website header after processing the form.
include 'includes/header.php';
?>

<!-- CONTACT PAGE INTRODUCTION -->
<section class="contact-hero">

    <p class="eyebrow">WE WOULD LOVE TO HEAR FROM YOU</p>

    <h1>Let's Create Something <span>Beautiful.</span></h1>

    <p>
        Have a question or an idea for your next hairstyle?
        Get in touch with us and let's bring your vision to life.
    </p>

</section>

<!-- MAIN CONTACT PAGE CONTENT -->
<section class="contact-section">

    <!-- CONTACT INFORMATION -->
    <div class="contact-info">

        <p class="eyebrow">GET IN TOUCH</p>

        <h2>Let's Start a Conversation.</h2>

        <p class="contact-description">
            Whether you have questions about our services or
            want to discuss your next look, we are happy to help.
        </p>

        <div class="contact-detail">
            <span class="contact-icon">✉</span>
            <div>
                <h3>Email</h3>
                <p>hello@theniqueeffect.com</p>
            </div>
        </div>

        <div class="contact-detail">
            <span class="contact-icon">☎</span>
            <div>
                <h3>Phone</h3>
                <p>+1 (473) 555-0148</p>
            </div>
        </div>

        <div class="contact-detail">
            <span class="contact-icon">⌖</span>
            <div>
                <h3>Location</h3>
                <p>St. George's, Grenada</p>
            </div>
        </div>

        <div class="contact-detail">
            <span class="contact-icon">◷</span>
            <div>
                <h3>Business Hours</h3>
                <p>Monday – Saturday</p>
                <p>9:00 AM – 5:00 PM</p>
            </div>
        </div>

    </div>

    <!-- CONTACT FORM -->
    <div class="contact-form-container">

        <p class="eyebrow">SEND US A MESSAGE</p>

        <h2>Tell Us What You Have in Mind.</h2>

        <!-- Display success or error messages -->
        <?php if (!empty($success)): ?>
            <div class="form-message success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="form-message error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="contact-form" id="contact-form"
              action="contact.php" method="POST">

            <!-- Name and Email Fields -->
            <div class="form-row">

                <div class="form-group">
                    <label for="name">Your Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($name); ?>"
                        placeholder="Enter your name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        placeholder="Enter your email"
                        required
                    >
                </div>

            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="<?php echo htmlspecialchars($phone); ?>"
                    placeholder="Enter your phone number"
                >
            </div>

            <!-- Hairstyle Selection -->
            <div class="form-group">
                <label for="service">Service Interested In</label>

                <select id="service" name="service" required>

                    <option value="">Choose a service</option>

                    <?php foreach ($availableStyles as $style): ?>

                        <option
                            value="<?php echo htmlspecialchars($style); ?>"
                            <?php echo (
                                ($_POST['service'] ?? $selectedStyle) === $style
                            ) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($style); ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Message Field -->
            <div class="form-group">
                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Tell us a little about the look you want..."
                    required
                ><?php echo htmlspecialchars($message); ?></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="contact-submit">
                Send Message
            </button>

        </form>

    </div>

</section>

<!-- CLOSING SECTION -->
<section class="contact-bottom">

    <p class="eyebrow">THE NIQUE EFFECT</p>

    <h2>Your Next Look Begins With a Conversation.</h2>

    <p>
        Beautiful styles, thoughtful details and a look
        that reflects your individuality.
    </p>

</section>

<?php include 'includes/footer.php'; ?>
