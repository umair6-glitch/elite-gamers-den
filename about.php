
<?php
session_start();

$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - Elite Gamer's Den</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="about.css">
</head>

<body>

    <!-- ================= HEADER ================= -->

    <header>

        <div class="header">
            <div class="container">

                <div class="navbar">

                    <!-- Logo -->

                    <div class="logo">
                        <a href="index.php">
                            <img src="images/logo.png"
                                width="125px"
                                alt="Elite Gamer's Den Logo">
                        </a>
                    </div>


                    <!-- Search -->

                    <div class="search">

                        <form class="search-bar"
                            action="products.php"
                            method="GET">

                            <input type="text"
                                placeholder="Search..."
                                name="search">

                            <button type="submit">
                                <img src="images/search.png" alt="Search">
                            </button>

                        </form>

                    </div>


                    <!-- Navigation -->

                    <nav>

                        <ul>

                            <li>
                                <a href="index.php">Home</a>
                            </li>

                            <li>
                                <a href="products.php">Products</a>
                            </li>

                            <li>
                                <a href="about.php" class="active">About</a>
                            </li>

                            <li>
                                <a href="contact.php">Contact</a>
                            </li>


                            <?php if ($isLoggedIn): ?>

                                <li>
                                    <span style="color: white;">
                                        Welcome,
                                        <?php echo htmlspecialchars($username); ?>
                                    </span>
                                </li>

                                <li>
                                    <a href="logout.php">Logout</a>
                                </li>

                            <?php else: ?>

                                <li>
                                    <a href="login.php">Account</a>
                                </li>

                            <?php endif; ?>

                        </ul>

                    </nav>


                    <!-- Cart -->

                    <a href="cart.php">
                        <img src="images/cart.png"
                            width="30px"
                            height="30px"
                            alt="Shopping Cart">
                    </a>

                </div>

            </div>
        </div>

    </header>


    <!-- ================= ABOUT US SECTION ================= -->

    <main>

        <div class="container">

            <h1>About Elite Gamer's Den</h1>

            <p>
                Welcome to Elite Gamer's Den, your ultimate destination
                for all things gaming. Founded in 2025, we are passionate
                gamers dedicated to bringing you the latest and greatest
                in gaming technology, accessories, and community events.
            </p>


            <h2>Our Mission</h2>

            <p>
                Our mission is to empower gamers of all levels by providing
                top-quality products and fostering a vibrant community
                where enthusiasts can connect, share, and grow together.
            </p>


            <h2>What We Offer</h2>

            <ul>

                <li>
                    <strong>Premium Products:</strong>
                    A curated selection of gaming consoles, accessories,
                    and merchandise to enhance your gaming experience.
                </li>

                <li>
                    <strong>Community Events:</strong>
                    Regular tournaments, workshops, and meetups to bring
                    gamers together.
                </li>

                <li>
                    <strong>Expert Reviews:</strong>
                    In-depth analyses and reviews of the latest games and gear.
                </li>

            </ul>


            <h2>Join Our Community</h2>

            <p>
                At Elite Gamer's Den, we believe in the power of community.
                Join us on our social media platforms to stay updated on
                events, promotions, and the latest news in the gaming world.
            </p>


            <div class="social-icons">

                <a href="#" aria-label="Facebook">
                    <i class="fa-brands fa-facebook"></i>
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

    </main>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="footer-container">


            <!-- About Section -->

            <div class="footer-section about">

                <h3>Elite Gamer's Den</h3>

                <p>
                    Welcome to Elite Gamer's Den, your ultimate destination
                    for gaming news, reviews, and community events.
                    Join us to stay updated and connect with fellow gamers.
                </p>

            </div>


            <!-- Quick Links -->

            <div class="footer-section links">

                <h3>Quick Links</h3>

                <ul>

                    <li>
                        <a href="index.php">Home</a>
                    </li>

                    <li>
                        <a href="products.php">Products</a>
                    </li>

                    <li>
                        <a href="about.php">About Us</a>
                    </li>

                    <li>
                        <a href="contact.php">Contact</a>
                    </li>

                </ul>

            </div>


            <!-- Legal Links -->

            <div class="footer-section legal">

                <h3>Legal</h3>

                <ul>

                    <li>
                        <a href="privacy.html">Privacy Policy</a>
                    </li>

                    <li>
                        <a href="terms.html">Terms & Conditions</a>
                    </li>

                </ul>

            </div>


            <!-- Social Media -->

            <div class="footer-section social">

                <h3>Follow Us</h3>

                <div class="social-icons">

                    <a href="#">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-youtube"></i>
                    </a>

                </div>

            </div>

        </div>


        <!-- Footer Bottom -->

        <div class="footer-bottom">

            <p>
                &copy; 2025 Elite Gamer's Den. All rights reserved.
            </p>

        </div>

    </footer>

</body>
</html>
