
<?php
session_start();
require_once "db.php";

// Check login status
$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";

// Create cart if it does not exist
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$cartMessage = "";
$errorMessage = "";

// Handle cart actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";
    $productId = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

    if (!$productId || $productId < 1) {

        $errorMessage = "Invalid product.";

    } else {

        // Remove product
        if ($action === "remove") {

            unset($_SESSION["cart"][$productId]);

            $_SESSION["cart_message"] = "Product removed from your cart.";

        }

        // Update quantity
        elseif ($action === "update") {

            $quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

            if ($quantity === false || $quantity === null || $quantity < 1) {

                $errorMessage = "Please enter a valid quantity.";

            } else {

                $stmt = $conn->prepare(
                    "SELECT stock_quantity FROM products WHERE product_id = ?"
                );

                $stmt->bind_param("i", $productId);
                $stmt->execute();

                $result = $stmt->get_result();

                if ($result->num_rows === 0) {

                    unset($_SESSION["cart"][$productId]);
                    $errorMessage = "This product is no longer available.";

                } else {

                    $product = $result->fetch_assoc();
                    $stock = (int)$product["stock_quantity"];

                    if ($quantity > $stock) {

                        $errorMessage = "Only " . $stock . " item(s) are available.";

                    } else {

                        $_SESSION["cart"][$productId] = $quantity;
                        $_SESSION["cart_message"] = "Cart quantity updated successfully.";

                    }
                }

                $stmt->close();
            }

        }

        else {
            $errorMessage = "Invalid cart action.";
        }
    }

    // Redirect to avoid repeating form submissions
    if ($errorMessage !== "") {
        $_SESSION["cart_error"] = $errorMessage;
    }

    header("Location: cart.php");
    exit();
}

// Retrieve messages
$cartMessage = $_SESSION["cart_message"] ?? "";
$errorMessage = $_SESSION["cart_error"] ?? "";

unset($_SESSION["cart_message"]);
unset($_SESSION["cart_error"]);

// Retrieve cart products from database
$cartProducts = [];
$subtotal = 0;

foreach ($_SESSION["cart"] as $id => $quantity) {

    $id = (int)$id;
    $quantity = (int)$quantity;

    if ($id < 1 || $quantity < 1) {
        unset($_SESSION["cart"][$id]);
        continue;
    }

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE product_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $product = $result->fetch_assoc();

        // Remove products that are out of stock
        if ((int)$product["stock_quantity"] < 1) {
            unset($_SESSION["cart"][$id]);
            $stmt->close();
            continue;
        }

        // Keep cart quantity within available stock
        if ($quantity > (int)$product["stock_quantity"]) {
            $quantity = (int)$product["stock_quantity"];
            $_SESSION["cart"][$id] = $quantity;
        }

        $product["cart_quantity"] = $quantity;
        $product["line_total"] = (float)$product["price"] * $quantity;

        $cartProducts[] = $product;

        $subtotal += $product["line_total"];

    } else {

        unset($_SESSION["cart"][$id]);

    }

    $stmt->close();
}

$total = $subtotal;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart - Elite Gamer's Den</title>

    <link rel="stylesheet" href="cart.css">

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
                        <li><a href="about.html">About</a></li>
                        <li><a href="Contact.html">Contact</a></li>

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

                <a href="cart.php">
                    <img src="images/cart.png" width="30px" height="30px" alt="Cart">
                </a>

            </div>

        </div>
    </div>

</header>


<main>

    <div class="cart-container">

        <h1>Shopping Cart</h1>

        <?php if ($cartMessage !== ""): ?>

            <p style="color: green; margin-bottom: 15px;">
                <?php echo htmlspecialchars($cartMessage); ?>
            </p>

        <?php endif; ?>

        <?php if ($errorMessage !== ""): ?>

            <p style="color: red; margin-bottom: 15px;">
                <?php echo htmlspecialchars($errorMessage); ?>
            </p>

        <?php endif; ?>


        <?php if (count($cartProducts) > 0): ?>

            <table class="cart-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($cartProducts as $product): ?>

                        <tr>

                            <td>

                                <div class="cart-product">

                                    <img
                                        src="<?php echo htmlspecialchars($product["image"]); ?>"
                                        alt="<?php echo htmlspecialchars($product["product_name"]); ?>"
                                    >

                                    <div class="product-info">

                                        <h4>
                                            <?php echo htmlspecialchars($product["product_name"]); ?>
                                        </h4>

                                        <p>
                                            <?php
                                            $description = $product["description"];
                                            echo htmlspecialchars(mb_strimwidth($description, 0, 90, "..."));
                                            ?>
                                        </p>

                                        <form method="POST">

                                            <input type="hidden" name="product_id"
                                                   value="<?php echo (int)$product["product_id"]; ?>">

                                            <input type="hidden" name="action" value="remove">

                                            <button type="submit" class="remove-btn">
                                                Remove
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </td>

                            <td>
                                LKR <?php echo number_format((float)$product["price"], 2); ?>
                            </td>

                            <td>

                                <form method="POST" class="quantity-form">

                                    <input type="hidden" name="product_id"
                                           value="<?php echo (int)$product["product_id"]; ?>">

                                    <input type="hidden" name="action" value="update">

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="<?php echo (int)$product["cart_quantity"]; ?>"
                                        min="1"
                                        max="<?php echo (int)$product["stock_quantity"]; ?>"
                                        class="quantity-input"
                                        required
                                    >

                                    <button type="submit" class="update-btn">
                                        Update
                                    </button>

                                </form>

                            </td>

                            <td>
                                LKR <?php echo number_format($product["line_total"], 2); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>


            <div class="cart-summary">

                <p>
                    Subtotal:
                    <span>LKR <?php echo number_format($subtotal, 2); ?></span>
                </p>

                <p>
                    <strong>
                        Total:
                        <span>LKR <?php echo number_format($total, 2); ?></span>
                    </strong>
                </p>

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout
                </a>

            </div>


        <?php else: ?>

            <div class="empty-cart">

                <h2>Your cart is empty!</h2>

                <p>You haven't added any products to your shopping cart yet.</p>

                <a href="products.php" class="continue-shopping">
                    Continue Shopping
                </a>

            </div>

        <?php endif; ?>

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
$conn->close();
?>
