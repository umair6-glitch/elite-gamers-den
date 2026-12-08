
<?php
session_start();
require_once "db.php";

// Protect admin page
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Update order or payment status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";
    $orderId = (int)($_POST["order_id"] ?? 0);

    if ($action === "update_status" && $orderId > 0) {

        $orderStatus = $_POST["order_status"] ?? "";
        $paymentStatus = $_POST["payment_status"] ?? "";

        $allowedOrderStatuses = [
            "Pending",
            "Processing",
            "Shipped",
            "Delivered",
            "Cancelled"
        ];

        $allowedPaymentStatuses = [
            "Pending",
            "Paid",
            "Failed",
            "Refunded"
        ];

        if (
            in_array($orderStatus, $allowedOrderStatuses, true) &&
            in_array($paymentStatus, $allowedPaymentStatuses, true)
        ) {

            $stmt = $conn->prepare(
                "UPDATE orders
                 SET order_status = ?, payment_status = ?
                 WHERE order_id = ?"
            );

            $stmt->bind_param(
                "ssi",
                $orderStatus,
                $paymentStatus,
                $orderId
            );

            if ($stmt->execute() && $stmt->affected_rows >= 0) {
                header("Location: admin_orders.php?message=updated");
                exit();
            } else {
                $message = "Unable to update the order.";
            }

            $stmt->close();

        } else {
            $message = "Invalid order or payment status.";
        }
    }
}

// Display notification
if (isset($_GET["message"]) && $_GET["message"] === "updated") {
    $message = "Order status updated successfully!";
}

// Retrieve all orders
$orders = $conn->query(
    "SELECT * FROM orders ORDER BY order_date DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Orders - Elite Gamer's Den</title>

    <link rel="stylesheet" href="admin_orders.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>Elite Gamer's Den</h2>

    <p class="admin-label">ADMIN PANEL</p>

    <a href="admin_dashboard.php">Dashboard</a>

    <a href="admin_products.php">Manage Products</a>

    <a href="admin_orders.php" class="active">Manage Orders</a>

    <a href="admin_users.php">Manage Users</a>

    <a href="admin_logout.php" class="logout">Logout</a>

</div>


<!-- MAIN CONTENT -->

<div class="main-content">

    <div class="topbar">

        <h1>Manage Orders</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!
        </p>

    </div>


    <?php if ($message !== ""): ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>


    <!-- ORDERS TABLE -->

    <div class="orders-container">

        <h2>Customer Orders</h2>

        <?php if ($orders && $orders->num_rows > 0): ?>

            <?php while ($order = $orders->fetch_assoc()): ?>

                <div class="order-card">

                    <div class="order-header">

                        <div>

                            <h3>
                                Order #<?php echo (int)$order["order_id"]; ?>
                            </h3>

                            <p>
                                Date:
                                <?php echo htmlspecialchars($order["order_date"]); ?>
                            </p>

                        </div>

                        <div class="order-total">

                            <span>Total Amount</span>

                            <strong>
                                LKR
                                <?php echo number_format((float)$order["total"], 2); ?>
                            </strong>

                        </div>

                    </div>


                    <!-- CUSTOMER DETAILS -->

                    <div class="order-details">

                        <h4>Customer Details</h4>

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

                    </div>


                    <!-- ORDERED PRODUCTS -->

                    <div class="ordered-products">

                        <h4>Ordered Products</h4>

                        <div class="table-scroll">

                            <table>

                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Unit Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php

                                $itemStmt = $conn->prepare(
                                    "SELECT product_name, unit_price, quantity, line_total
                                     FROM order_items
                                     WHERE order_id = ?"
                                );

                                $itemStmt->bind_param("i", $order["order_id"]);
                                $itemStmt->execute();

                                $items = $itemStmt->get_result();

                                ?>

                                <?php if ($items->num_rows > 0): ?>

                                    <?php while ($item = $items->fetch_assoc()): ?>

                                        <tr>

                                            <td>
                                                <?php echo htmlspecialchars($item["product_name"]); ?>
                                            </td>

                                            <td>
                                                LKR
                                                <?php echo number_format((float)$item["unit_price"], 2); ?>
                                            </td>

                                            <td>
                                                <?php echo (int)$item["quantity"]; ?>
                                            </td>

                                            <td>
                                                LKR
                                                <?php echo number_format((float)$item["line_total"], 2); ?>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="4">No order items found.</td>
                                    </tr>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                        <?php $itemStmt->close(); ?>

                    </div>


                    <!-- ORDER SUMMARY -->

                    <div class="order-summary">

                        <p>
                            <strong>Subtotal:</strong>
                            LKR
                            <?php echo number_format((float)$order["subtotal"], 2); ?>
                        </p>

                        <p>
                            <strong>Delivery Fee:</strong>
                            LKR
                            <?php echo number_format((float)$order["delivery_fee"], 2); ?>
                        </p>

                    </div>


                    <!-- UPDATE ORDER STATUS -->

                    <div class="status-section">

                        <h4>Update Order Status</h4>

                        <form method="POST" action="admin_orders.php">

                            <input type="hidden" name="action" value="update_status">

                            <input type="hidden"
                                   name="order_id"
                                   value="<?php echo (int)$order["order_id"]; ?>">

                            <div class="status-fields">

                                <div class="status-group">

                                    <label>Order Status</label>

                                    <select name="order_status" required>

                                        <?php

                                        $orderStatuses = [
                                            "Pending",
                                            "Processing",
                                            "Shipped",
                                            "Delivered",
                                            "Cancelled"
                                        ];

                                        foreach ($orderStatuses as $status):

                                        ?>

                                            <option
                                                value="<?php echo $status; ?>"
                                                <?php echo ($order["order_status"] === $status) ? "selected" : ""; ?>>

                                                <?php echo $status; ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <div class="status-group">

                                    <label>Payment Status</label>

                                    <select name="payment_status" required>

                                        <?php

                                        $paymentStatuses = [
                                            "Pending",
                                            "Paid",
                                            "Failed",
                                            "Refunded"
                                        ];

                                        foreach ($paymentStatuses as $status):

                                        ?>

                                            <option
                                                value="<?php echo $status; ?>"
                                                <?php echo ($order["payment_status"] === $status) ? "selected" : ""; ?>>

                                                <?php echo $status; ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <button type="submit" class="update-btn">
                                    Update Order
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="empty-message">No customer orders found.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
