
<?php
session_start();
require_once "db.php";

// Check whether the cart is empty
if (empty($_SESSION["cart"])) {
    header("Location: cart.php");
    exit();
}

$error = "";
$customerName = "";
$email = "";
$phone = "";
$address = "";
$city = "";
$postal = "";
$payment = "Cash on Delivery";

$deliveryFee = 0.00;
$subtotal = 0.00;
$cartProducts = [];

// Load cart products from database
function loadCartProducts($conn) {
    $items = [];

    foreach ($_SESSION["cart"] as $productId => $quantity) {
        $productId = (int)$productId;
        $quantity = (int)$quantity;

        if ($productId <= 0 || $quantity <= 0) {
            continue;
        }

        $stmt = $conn->prepare(
            "SELECT product_id, product_name, price, image, stock_quantity
             FROM products WHERE product_id = ?"
        );

        $stmt->bind_param("i", $productId);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($product = $result->fetch_assoc()) {
            $product["quantity"] = $quantity;
            $items[] = $product;
        }

        $stmt->close();
    }

    return $items;
}

// Process order submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customerName = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $postal = trim($_POST["postal"] ?? "");
    $payment = $_POST["payment"] ?? "";

    $allowedPayments = [
        "Cash on Delivery",
        "Credit/Debit Card",
        "Bank Transfer"
    ];

    if (
        $customerName === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === "" ||
        $address === "" ||
        $city === "" ||
        $postal === "" ||
        !in_array($payment, $allowedPayments, true)
    ) {
        $error = "Please complete all fields correctly.";
    } else {

        $cartProducts = loadCartProducts($conn);

        if (empty($cartProducts)) {
            $error = "Your cart is empty or contains unavailable products.";
        } else {

            $subtotal = 0;
            $validCart = true;

            foreach ($cartProducts as $item) {
                if (
                    $item["quantity"] > (int)$item["stock_quantity"] ||
                    (float)$item["price"] < 0
                ) {
                    $validCart = false;
                    break;
                }

                $subtotal +=
                    (float)$item["price"] * (int)$item["quantity"];
            }

            if (!$validCart) {
                $error = "One or more products do not have enough stock. Please update your cart.";
            } else {

                $total = $subtotal + $deliveryFee;
                $userId = $_SESSION["user_id"] ?? null;

                try {
                    $conn->begin_transaction();

                    // Save the main order
                    $stmt = $conn->prepare(
                        "INSERT INTO orders
                        (user_id, customer_name, email, phone, address,
                         city, postal_code, payment_method, subtotal,
                         delivery_fee, total, order_status, payment_status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Pending')"
                    );

                    $stmt->bind_param(
                        "isssssssddd",
                        $userId,
                        $customerName,
                        $email,
                        $phone,
                        $address,
                        $city,
                        $postal,
                        $payment,
                        $subtotal,
                        $deliveryFee,
                        $total
                    );

                    $stmt->execute();
                    $orderId = $conn->insert_id;
                    $stmt->close();

                    // Save individual order items and reduce stock
                    foreach ($cartProducts as $item) {

                        $productId = (int)$item["product_id"];
                        $productName = $item["product_name"];
                        $price = (float)$item["price"];
                        $quantity = (int)$item["quantity"];
                        $lineTotal = $price * $quantity;

                        // Reduce stock only if enough stock remains
                        $stockStmt = $conn->prepare(
                            "UPDATE products
                             SET stock_quantity = stock_quantity - ?
                             WHERE product_id = ?
                             AND stock_quantity >= ?"
                        );

                        $stockStmt->bind_param(
                            "iii",
                            $quantity,
                            $productId,
                            $quantity
                        );

                        $stockStmt->execute();

                        if ($stockStmt->affected_rows !== 1) {
                            throw new Exception(
                                "Insufficient stock for " . $productName
                            );
                        }

                        $stockStmt->close();

                        // Insert order item
                        $itemStmt = $conn->prepare(
                            "INSERT INTO order_items
                            (order_id, product_id, product_name,
                             unit_price, quantity, line_total)
                             VALUES (?, ?, ?, ?, ?, ?)"
                        );

                        $itemStmt->bind_param(
                            "iisdid",
                            $orderId,
                            $productId,
                            $productName,
                            $price,
                            $quantity,
                            $lineTotal
                        );

                        $itemStmt->execute();
                        $itemStmt->close();
                    }

                    // Complete transaction
                    $conn->commit();

                    // Save the last order ID for confirmation
                    $_SESSION["last_order_id"] = $orderId;

                    // Clear cart only after successful order
                    unset($_SESSION["cart"]);

                    header("Location: order_success.php?order_id=" . $orderId);
                    exit();

                } catch (Exception $e) {

                    $conn->rollback();

                    $error = $e->getMessage();

                    if (strpos($error, "Insufficient stock") === false) {
                        $error = "Unable to place your order. Please try again.";
                    }
                }
            }
        }
    }
}

// Load products for displaying the summary
$cartProducts = loadCartProducts($conn);
$subtotal = 0;

foreach ($cartProducts as $item) {
    $subtotal +=
        (float)$item["price"] * (int)$item["quantity"];
}

$total = $subtotal + $deliveryFee;

$isLoggedIn = isset($_SESSION["user_id"]);
$username = $_SESSION["username"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - Elite Gamer's Den</title>

    <link rel="stylesheet" href="checkout.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<!-- HEADER -->

<header>
    <div class="header">
        <div class="container">

            <div class="navbar">

                <div class="logo">
                    <img src="images/logo.png" width="125px"
                         alt="Elite Gamer's Den Logo">
                </div>

                <div class="search">
                    <form class="search-bar" id="searchForm">
                        <input type="text" id="searchInput"
                               placeholder="Search..." name="search">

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
                    <img src="images/cart.png" width="30px"
                         height="30px" alt="Shopping Cart">
                </a>

            </div>
        </div>
    </div>
</header>


<!-- CHECKOUT -->

<main>

    <div class="checkout-container">

        <h1>Checkout</h1>

        <?php if ($error !== ""): ?>
            <div style="background:#ffe5e5;color:#b00020;padding:15px;
                        margin-bottom:20px;border-radius:6px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-content">

            <!-- CUSTOMER INFORMATION -->

            <div class="checkout-form">

                <h2>Billing & Delivery Information</h2>

                <form id="checkoutForm" method="POST" action="checkout.php">

                    <div class="form-group">
                        <label for="fullname">Full Name</label>

                        <input type="text" id="fullname"
                               name="fullname"
                               placeholder="Enter your full name"
                               value="<?php echo htmlspecialchars($customerName); ?>"
                               maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input type="email" id="email"
                               name="email"
                               placeholder="Enter your email"
                               value="<?php echo htmlspecialchars($email); ?>"
                               maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input type="tel" id="phone"
                               name="phone"
                               placeholder="Enter your phone number"
                               value="<?php echo htmlspecialchars($phone); ?>"
                               maxlength="30" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Delivery Address</label>

                        <textarea id="address" name="address"
                                  rows="4"
                                  placeholder="Enter your delivery address"
                                  required><?php echo htmlspecialchars($address); ?></textarea>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="city">City</label>

                            <input type="text" id="city"
                                   name="city"
                                   placeholder="Enter your city"
                                   value="<?php echo htmlspecialchars($city); ?>"
                                   maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="postal">Postal Code</label>

                            <input type="text" id="postal"
                                   name="postal"
                                   placeholder="Postal code"
                                   value="<?php echo htmlspecialchars($postal); ?>"
                                   maxlength="20" required>
                        </div>

                    </div>

                    <!-- PAYMENT -->

                    <h2 class="payment-heading">Payment Method</h2>

                    <div class="payment-options">

                        <label class="payment-option">
                            <input type="radio" name="payment"
                                   value="Cash on Delivery"
                                   <?php echo $payment === "Cash on Delivery" ? "checked" : ""; ?>>
                            <span>Cash on Delivery</span>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment"
                                   value="Credit/Debit Card"
                                   <?php echo $payment === "Credit/Debit Card" ? "checked" : ""; ?>>
                            <span>Credit / Debit Card</span>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment"
                                   value="Bank Transfer"
                                   <?php echo $payment === "Bank Transfer" ? "checked" : ""; ?>>
                            <span>Bank Transfer</span>
                        </label>

                    </div>

                    <div class="checkout-buttons">

                        <a href="cart.php" class="back-btn">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back to Cart
                        </a>

                        <button type="submit" class="place-order-btn">
                            <i class="fa-solid fa-check"></i>
                            Place Order
                        </button>

                    </div>

                </form>

            </div>


            <!-- ORDER SUMMARY -->

            <div class="order-summary">

                <h2>Order Summary</h2>

                <?php foreach ($cartProducts as $item): ?>

                    <div class="summary-item">

                        <div>
                            <h4>
                                <?php echo htmlspecialchars($item["product_name"]); ?>
                            </h4>

                            <p>
                                Quantity: <?php echo (int)$item["quantity"]; ?>
                            </p>
                        </div>

                        <span>
                            LKR <?php
                                echo number_format(
                                    (float)$item["price"] * (int)$item["quantity"],
                                    2
                                );
                            ?>
                        </span>

                    </div>

                <?php endforeach; ?>

                <div class="summary-line">
                    <span>Subtotal</span>
                    <span>LKR <?php echo number_format($subtotal, 2); ?></span>
                </div>

                <div class="summary-line">
                    <span>Delivery</span>
                    <span>LKR <?php echo number_format($deliveryFee, 2); ?></span>
                </div>

                <hr>

                <div class="total-line">
                    <strong>Total</strong>

                    <strong>
                        LKR <?php echo number_format($total, 2); ?>
                    </strong>
                </div>

                <div class="secure-payment">
                    <i class="fa-solid fa-lock"></i>

                    <p>Your order information is secure.</p>
                </div>

            </div>

        </div>
    </div>

</main>


<!-- FOOTER -->

<footer>

    <div class="footer-container">

        <div class="footer-section">

            <img src="images/logo.png" width="125px"
                 alt="Elite Gamer's Den Logo">

            <p>
                Your ultimate one-stop gaming store.
                Power up your play with elite gaming gear.
            </p>

        </div>

        <div class="footer-section">

            <h3>Quick Links</h3>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="Contact.html">Contact</a></li>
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
        <p>&copy; 2026 Elite Gamer's Den. All Rights Reserved.</p>
    </div>

</footer>


<script>
    // Product search
    document.getElementById("searchForm").addEventListener("submit", function(event) {

        event.preventDefault();

        const searchText = document.getElementById("searchInput").value.trim();

        if (searchText !== "") {
            window.location.href =
                "products.php?search=" + encodeURIComponent(searchText);
        }
    });
</script>

</body>
</html>
