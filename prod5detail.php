
<?php
session_start();
require_once "db.php";

// Product 5 ID
$productId = 5;

// Retrieve product details from database
$stmt = $conn->prepare(
    "SELECT * FROM products WHERE product_id = ?"
);

$stmt->bind_param("i", $productId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";

$cartMessage = "";
$errorMessage = "";

// Add product to shopping cart
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $quantity = filter_input(
        INPUT_POST,
        "quantity",
        FILTER_VALIDATE_INT
    );

    if ($quantity === false || $quantity === null || $quantity < 1) {

        $errorMessage = "Please enter a valid quantity.";

    } elseif ($quantity > (int)$product["stock_quantity"]) {

        $errorMessage = "Sorry, the requested quantity is not available.";

    } else {

        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }

        $currentQuantity = $_SESSION["cart"][$productId] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > (int)$product["stock_quantity"]) {

            $errorMessage = "You cannot add more than the available stock.";

        } else {

            $_SESSION["cart"][$productId] = $newQuantity;

            $cartMessage = $quantity . " item(s) added to your cart successfully!";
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

    <link rel="stylesheet" href="proddeatails.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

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

                    <form class="search-bar" action="products.php" method="GET">

                        <input
                            type="text"
                            placeholder="Search products..."
                            name="search">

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
                    <img src="images/cart.png" width="30px" height="30px"
                        alt="Shopping Cart">
                </a>

            </div>

        </div>
    </div>

</header>


<main>

    <div class="container">

        <div class="product-details">

            <div class="product-image">

                <img
                    src="<?php echo htmlspecialchars($product["image"]); ?>"
                    alt="<?php echo htmlspecialchars($product["product_name"]); ?>">

            </div>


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

                <?php if ($cartMessage !== ""): ?>

                    <p style="color: green; margin: 10px 0;">
                        <?php echo htmlspecialchars($cartMessage); ?>
                    </p>

                <?php endif; ?>

                <?php if ($errorMessage !== ""): ?>

                    <p style="color: red; margin: 10px 0;">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </p>

                <?php endif; ?>


                <form class="add-to-cart-form" method="POST" action="">

                    <label for="quantity">Quantity:</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        max="<?php echo (int)$product["stock_quantity"]; ?>"
                        required>

                    <button type="submit" class="btn">
                        Add to Cart
                    </button>

                </form>

            </div>

        </div>

    </div>

</main>


<footer>

    <div class="footer-container">

        <div class="footer-section about">

            <h3>Elite Gamer's Den</h3>

            <p>
                Welcome to Elite Gamer's Den, your ultimate destination
                for gaming news, reviews, and community events.
                Join us to stay updated and connect with fellow gamers.
            </p>

        </div>


        <div class="footer-section links">

            <h3>Quick Links</h3>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="Contact.html">Contact</a></li>
            </ul>

        </div>


        <div class="footer-section legal">

            <h3>Legal</h3>

            <ul>
                <li><a href="/privacy-policy">Privacy Policy</a></li>
                <li><a href="/terms-and-conditions">Terms & Conditions</a></li>
            </ul>

        </div>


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
$stmt->close();
$conn->close();
?>
