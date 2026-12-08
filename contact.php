
<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";

$successMessage = "";
$errorMessage = "";

$name = "";
$email = "";
$phone = "";
$subject = "";
$message = "";

// Handle contact form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        $name === "" ||
        $email === "" ||
        $subject === "" ||
        $message === ""
    ) {
        $errorMessage = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";
    } else {
        $successMessage = "Thank you! Your message has been received.";

        // Clear the form after successful validation
        $name = "";
        $email = "";
        $phone = "";
        $subject = "";
        $message = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - Elite Gamer's Den</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="contact.css">
</head>

<body>

<!-- ================= HEADER ================= -->

<header>
    <div class="header">
        <div class="container">

            <div class="navbar">

                <div class="logo">
                    <a href="index.php">
                        <img src="images/logo.png"
                            width="125px"
                            alt="Elite Gamer's Den Logo">
                    </a>
                </div>

                <!-- Search -->
                <div class="search">
                    <form class="search-bar" action="products.php" method="GET">
                        <input type="text"
                            placeholder="Search products..."
                            name="search">

                        <button type="submit">
                            <img src="images/search.png" alt="Search">
                        </button>
                    </form>
                </div>

                <!-- Navigation -->
                <nav>
                    <ul>

                        <li><a href="index.php">Home</a></li>

                        <li><a href="products.php">Products</a></li>

                        <li><a href="about.php">About</a></li>

                        <li>
                            <a href="contact.php" class="active">Contact</a>
                        </li>

                        <?php if ($isLoggedIn): ?>

                            <li>
                                <span style="color:white;">
                                    Welcome, <?php echo htmlspecialchars($username); ?>
                                </span>
                            </li>

                            <li><a href="logout.php">Logout</a></li>

                        <?php else: ?>

                            <li><a href="login.php">Account</a></li>

                        <?php endif; ?>

                    </ul>
                </nav>

                <!-- Cart -->
                <a href="cart.php" class="cart-link">
                    <img src="images/cart.png"
                        width="30"
                        height="30"
                        alt="Shopping Cart">
                </a>

            </div>

        </div>
    </div>
</header>


<!-- ================= CONTACT PAGE ================= -->

<main>

    <section class="contact-heading">

        <h1>Contact Us</h1>

        <p>
            Have a question, need help with a product,
            or want to know more about our services?
            Get in touch with us!
        </p>

    </section>


    <section class="contact-section">

        <!-- CONTACT INFORMATION -->

        <div class="contact-info">

            <h2>Get In Touch</h2>

            <p class="info-text">
                Our team at Elite Gamer's Den is always
                ready to help. Contact us using any of
                the information below.
            </p>

            <div class="info-box">

                <div class="info-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div>
                    <h3>Our Location</h3>

                    <p>
                        123 Gaming Street,<br>
                        Colombo, Sri Lanka
                    </p>
                </div>

            </div>


            <div class="info-box">

                <div class="info-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div>
                    <h3>Phone</h3>

                    <p>+94 77 123 4567</p>
                </div>

            </div>


            <div class="info-box">

                <div class="info-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div>
                    <h3>Email</h3>

                    <p>info@elitegamersden.com</p>
                </div>

            </div>


            <div class="info-box">

                <div class="info-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>
                    <h3>Opening Hours</h3>

                    <p>
                        Monday - Saturday: 9:00 AM - 7:00 PM<br>
                        Sunday: 10:00 AM - 5:00 PM
                    </p>
                </div>

            </div>


            <!-- Social Media -->

            <div class="contact-social">

                <h3>Follow Us</h3>

                <div class="social-icons">

                    <a href="#" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#" aria-label="X">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>

                    <a href="#" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>

                </div>

            </div>

        </div>


        <!-- CONTACT FORM -->

        <div class="contact-form-container">

            <h2>Send Us a Message</h2>

            <p>
                Fill out the form below and we'll get
                back to you as soon as possible.
            </p>

            <?php if ($successMessage !== ""): ?>

                <p style="color: green; margin: 15px 0;">
                    <?php echo htmlspecialchars($successMessage); ?>
                </p>

            <?php endif; ?>

            <?php if ($errorMessage !== ""): ?>

                <p style="color: red; margin: 15px 0;">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </p>

            <?php endif; ?>


            <form class="contact-form"
                action="contact.php"
                method="POST">

                <div class="form-group">

                    <label for="name">Full Name</label>

                    <input type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        value="<?php echo htmlspecialchars($name); ?>"
                        required>

                </div>


                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required>

                </div>


                <div class="form-group">

                    <label for="phone">Phone Number</label>

                    <input type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="<?php echo htmlspecialchars($phone); ?>">

                </div>


                <div class="form-group">

                    <label for="subject">Subject</label>

                    <input type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter the subject"
                        value="<?php echo htmlspecialchars($subject); ?>"
                        required>

                </div>


                <div class="form-group">

                    <label for="message">Message</label>

                    <textarea id="message"
                        name="message"
                        rows="6"
                        placeholder="Write your message here..."
                        required><?php echo htmlspecialchars($message); ?></textarea>

                </div>


                <button type="submit" class="submit-btn">

                    <i class="fa-solid fa-paper-plane"></i>

                    Send Message

                </button>

            </form>

        </div>

    </section>

</main>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-container">

        <div class="footer-section">

            <h3>Elite Gamer's Den</h3>

            <p>
                Welcome to Elite Gamer's Den, your ultimate
                destination for gaming products, news,
                reviews, and community events.
            </p>

        </div>


        <div class="footer-section">

            <h3>Quick Links</h3>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>

        </div>


        <div class="footer-section">

            <h3>Legal</h3>

            <ul>
                <li><a href="privacy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>

        </div>


        <div class="footer-section">

            <h3>Follow Us</h3>

            <div class="social-icons">

                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>

                <a href="#"><i class="fa-brands fa-instagram"></i></a>

                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>

                <a href="#"><i class="fa-brands fa-youtube"></i></a>

            </div>

        </div>

    </div>


    <div class="footer-bottom">

        <p>
            &copy; 2025 Elite Gamer's Den.
            All rights reserved.
        </p>

    </div>

</footer>

</body>
</html>
