
<?php
session_start();
require_once "db.php";

// Verify that this order was placed in the current session
$orderId = filter_input(INPUT_GET, "order_id", FILTER_VALIDATE_INT);

if (
    !$orderId ||
    !isset($_SESSION["last_order_id"]) ||
    (int)$_SESSION["last_order_id"] !== (int)$orderId
) {
    header("Location: index.php");
    exit();
}

// Retrieve order details
$stmt = $conn->prepare(
    "SELECT order_id, customer_name, email, phone, address,
            city, postal_code, payment_method, subtotal,
            delivery_fee, total, order_status, payment_status,
            order_date
     FROM orders
     WHERE order_id = ?"
);

$stmt->bind_param("i", $orderId);
$stmt->execute();

$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: index.php");
    exit();
}

// Retrieve purchased products
$itemStmt = $conn->prepare(
    "SELECT product_name, unit_price, quantity, line_total
     FROM order_items
     WHERE order_id = ?"
);

$itemStmt->bind_param("i", $orderId);
$itemStmt->execute();

$itemsResult = $itemStmt->get_result();

$items = [];

while ($item = $itemsResult->fetch_assoc()) {
    $items[] = $item;
}

$itemStmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful - Elite Gamer's Den</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        .header {
            background: grey;
            padding: 15px 25px;
        }

        .header img {
            width: 125px;
        }

        .success-container {
            max-width: 850px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .success-icon {
            text-align: center;
            color: #2ecc71;
            font-size: 65px;
            margin-bottom: 15px;
        }

        h1 {
            text-align: center;
            color: #222;
            margin-bottom: 10px;
        }

        .success-message {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .order-number {
            background: #fff8e6;
            border: 1px solid #e3b23c;
            padding: 18px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .order-number strong {
            color: #b8860b;
            font-size: 22px;
        }

        h2 {
            font-size: 20px;
            margin: 25px 0 15px;
            border-left: 4px solid #e3b23c;
            padding-left: 12px;
        }

        .details p {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .product-item strong {
            white-space: nowrap;
        }

        .total-section {
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            margin: 12px 0;
        }

        .grand-total {
            font-size: 20px;
            font-weight: 700;
            color: #b8860b;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .home-btn {
            display: block;
            width: fit-content;
            margin: 35px auto 0;
            padding: 13px 25px;
            background: #e3b23c;
            color: #000;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: 0.3s;
        }

        .home-btn:hover {
            background: #d19f25;
        }

        @media (max-width: 600px) {
            .success-container {
                margin: 25px 15px;
                padding: 22px;
            }

            .product-item {
                flex-direction: column;
            }
        }
    </style>

</head>

<body>

    <header class="header">
        <a href="index.php">
            <img src="images/logo.png" alt="Elite Gamer's Den">
        </a>
    </header>

    <main class="success-container">

        <div class="success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h1>Order Placed Successfully!</h1>

        <p class="success-message">
            Thank you for shopping with Elite Gamer's Den.
            Your order has been received.
        </p>

        <div class="order-number">
            <p>Your Order Number</p>
            <strong>#<?php echo (int)$order["order_id"]; ?></strong>
        </div>

        <h2>Customer Information</h2>

        <div class="details">

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($order["customer_name"]); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($order["email"]); ?>
            </p>

            <p>
                <strong>Phone:</strong>
                <?php echo htmlspecialchars($order["phone"]); ?>
            </p>

            <p>
                <strong>Address:</strong>
                <?php echo htmlspecialchars($order["address"]); ?>,
                <?php echo htmlspecialchars($order["city"]); ?>,
                <?php echo htmlspecialchars($order["postal_code"]); ?>
            </p>

            <p>
                <strong>Payment Method:</strong>
                <?php echo htmlspecialchars($order["payment_method"]); ?>
            </p>

            <p>
                <strong>Order Status:</strong>
                <span class="status">
                    <?php echo htmlspecialchars($order["order_status"]); ?>
                </span>
            </p>

            <p>
                <strong>Payment Status:</strong>
                <?php echo htmlspecialchars($order["payment_status"]); ?>
            </p>

        </div>

        <h2>Purchased Products</h2>

        <?php foreach ($items as $item): ?>

            <div class="product-item">

                <div>
                    <strong>
                        <?php echo htmlspecialchars($item["product_name"]); ?>
                    </strong>

                    <p>
                        Quantity: <?php echo (int)$item["quantity"]; ?>
                    </p>

                    <p>
                        Unit Price: LKR
                        <?php echo number_format((float)$item["unit_price"], 2); ?>
                    </p>
                </div>

                <strong>
                    LKR <?php echo number_format((float)$item["line_total"], 2); ?>
                </strong>

            </div>

        <?php endforeach; ?>

        <div class="total-section">

            <div class="total-line">
                <span>Subtotal</span>

                <strong>
                    LKR <?php echo number_format((float)$order["subtotal"], 2); ?>
                </strong>
            </div>

            <div class="total-line">
                <span>Delivery</span>

                <strong>
                    LKR <?php echo number_format((float)$order["delivery_fee"], 2); ?>
                </strong>
            </div>

            <div class="total-line grand-total">
                <span>Total</span>

                <span>
                    LKR <?php echo number_format((float)$order["total"], 2); ?>
                </span>
            </div>

        </div>

        <a href="index.php" class="home-btn">
            <i class="fa-solid fa-house"></i>
            Continue Shopping
        </a>

    </main>

</body>
</html>
