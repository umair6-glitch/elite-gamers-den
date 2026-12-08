
<?php
session_start();
require_once "db.php";

// Check whether the user is logged in
$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";

// Get products from the database
$sql = "SELECT * FROM products ORDER BY product_id ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving products: " . $conn->error);
}

// Keep the search text after submitting
$searchText = isset($_GET["search"]) ? trim($_GET["search"]) : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products - Elite Gamer's Den</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="products.css">
</head>

<body>

    <!-- Header Section -->
    <header>
        <div class="header">
            <div class="container">

                <div class="navbar">

                    <div class="logo">
                        <a href="index.php">
                            <img src="images/logo.png" width="125px" alt="Elite Gamer's Den">
                        </a>
                    </div>

                    <!-- Search Bar -->
                    <div class="search">
                        <form class="search-bar" id="searchForm" action="products.php" method="GET">

                            <input
                                type="text"
                                id="searchInput"
                                name="search"
                                placeholder="Search products..."
                                value="<?php echo htmlspecialchars($searchText); ?>">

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
                            <li><a href="Contact.php">Contact</a></li>

                            <?php if ($isLoggedIn): ?>

                                <li>
                                    <span style="color: white;">
                                        Welcome, <?php echo htmlspecialchars($username); ?>
                                    </span>
                                </li>

                                <li><a href="logout.php">Logout</a></li>

                            <?php else: ?>

                                <li><a href="login.php">Account</a></li>

                            <?php endif; ?>

                        </ul>
                    </nav>

                    <a href="cart.php">
                        <img src="images/cart.png" width="30px" height="30px" alt="Shopping Cart">
                    </a>

                </div>
            </div>
        </div>
    </header>


    <!-- Products Section -->
    <main>

        <div class="container">

            <h1>Our Products</h1>

            <div class="product-grid">

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($product = $result->fetch_assoc()): ?>

                        <?php
                        $productId = (int) $product["product_id"];

                       // Connect products to their PHP detail pages
                            $detailPages = [
                                1 => "prod1detail.php",
                                2 => "prod2detail.php",
                                3 => "prod3detail.php",
                                4 => "prod4detail.php",
                                5 => "prod5detail.php",
                                6 => "prod6detail.php",
                                7 => "prod7detail.php",
                                8 => "prod8detail.php"
                            ];

                            $detailPage = $detailPages[$productId] ?? "products.php";

                        // Check whether the product matches the search
                        $productName = $product["product_name"];
                        $matchesSearch = (
                            $searchText === "" ||
                            stripos($productName, $searchText) !== false
                        );
                        ?>

                        <?php if ($matchesSearch): ?>

                            <div class="product-item">

                                <img
                                    src="<?php echo htmlspecialchars($product["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($productName); ?>">

                                <h4>
                                    <?php echo htmlspecialchars($productName); ?>
                                </h4>

                                <p>
                                    LKR <?php echo number_format((float) $product["price"], 2); ?>
                                </p>

                                <a href="<?php echo htmlspecialchars($detailPage); ?>" class="btn">
                                    View Details
                                </a>

                            </div>

                        <?php endif; ?>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>No products are currently available.</p>

                <?php endif; ?>

            </div>

            <!-- Search Result Message -->
            <p id="searchMessage">
                <?php
                if ($searchText !== "") {
                    if ($result->num_rows === 0) {
                        echo "No products are currently available.";
                    } else {
                        echo "Search results for: " . htmlspecialchars($searchText);
                    }
                }
                ?>
            </p>

        </div>

    </main>


    <!-- Footer Section -->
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="Contact.html">Contact</a></li>
                </ul>
            </div>

            <!-- Legal Links -->
            <div class="footer-section legal">
                <h3>Legal</h3>

                <ul>
                    <li><a href="/privacy-policy">Privacy Policy</a></li>
                    <li><a href="/terms-and-conditions">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Social Media Links -->
            <div class="footer-section social">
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
            <p>&copy; 2025 Elite Gamer's Den. All rights reserved.</p>
        </div>

    </footer>

</body>
</html>

<?php
$conn->close();
?>
