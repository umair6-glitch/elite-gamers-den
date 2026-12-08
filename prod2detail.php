<?php
session_start();
require_once "db.php";

// Product 2 ID
$productId = 2;

// Check whether the user is logged in
$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";

// Retrieve Product 2 from the database
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

$stmt->close();

if (!$product) {
    die("Product not found.");
}

// Add product to cart
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {

    $quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

    if (!$quantity || $quantity < 1) {
        $message = "Please enter a valid quantity.";
        $messageType = "error";
    } else {

        $currentQuantity = $_SESSION["cart"][$productId] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > (int)$product["stock_quantity"]) {

            $message = "Sorry, the requested quantity is not available in stock.";
            $messageType = "error";

        } else {

            $_SESSION["cart"][$productId] = $newQuantity;

            $message = "Product successfully added to your cart!";
            $messageType = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($product["product_name"]); ?> - Elite Gamer's Den
    </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="proddeatails.css">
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

                    <div class="search">

                        <form class="search-bar" action="products.php" method="get">
                            <input type="text" placeholder="Search..." name="search">

                            <button type="submit">
                                <img src="images/search.png" alt="Search">
                            </button>
                        </form>

                    </div>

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


    <!-- Product Details Section -->
    <main>

        <div class="container">

            <div class="product-details">

                <!-- Product Image -->
                <div class="product-image">

                    <img
                        src="<?php echo htmlspecialchars($product["image"]); ?>"
                        alt="<?php echo htmlspecialchars($product["product_name"]); ?>"
                    >

                </div>


                <!-- Product Information -->
                <div class="product-info">

                    <h1>
                        <?php echo htmlspecialchars($product["product_name"]); ?>
                    </h1>

                    <p class="price">
                        LKR <?php echo number_format((float)$product["price"], 2); ?>
                    </p>

                        <div class="description">
                             <h3>Product Description</h3>
                             <p><?php echo nl2br(htmlspecialchars($product["description"])); ?></p>
                        </div>

                    <p class="stock">
                        Available Stock:
                        <?php echo (int)$product["stock_quantity"]; ?>
                    </p>


                    <!-- Add to Cart Form -->
                    <form class="add-to-cart-form" method="POST" action="">

                        <label for="quantity">Quantity:</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="1"
                            min="1"
                            max="<?php echo (int)$product["stock_quantity"]; ?>"
                            required
                        >

                        <button type="submit" name="add_to_cart" class="btn">
                            Add to Cart
                        </button>

                    </form>


                    <!-- Success or Error Message -->
                    <?php if (!empty($message)): ?>

                        <p style="
                            color: <?php echo $messageType === 'success' ? '#00cc66' : '#ff4444'; ?>;
                            margin-top: 15px;
                            font-weight: bold;
                        ">
                            <?php echo htmlspecialchars($message); ?>
                        </p>

                    <?php endif; ?>

                </div>

            </div>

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

                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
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