
<?php
session_start();
require_once "db.php";

// Protect admin page
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$editProduct = null;

// ADD, UPDATE OR DELETE PRODUCT
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if ($action === "add" || $action === "update") {

        $name = trim($_POST["product_name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = filter_var($_POST["price"] ?? "", FILTER_VALIDATE_FLOAT);
        $category = trim($_POST["category"] ?? "");
        $image = trim($_POST["image"] ?? "");
        $stock = filter_var($_POST["stock_quantity"] ?? "", FILTER_VALIDATE_INT);

        if (
            $name === "" ||
            $price === false || $price <= 0 ||
            $stock === false || $stock < 0
        ) {
            header("Location: admin_products.php?message=invalid");
            exit();
        }

        if ($action === "add") {

            $stmt = $conn->prepare(
                "INSERT INTO products
                (product_name, description, price, category, image, stock_quantity)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssdssi",
                $name,
                $description,
                $price,
                $category,
                $image,
                $stock
            );

            if ($stmt->execute()) {
                header("Location: admin_products.php?message=added");
                exit();
            }

        } else {

            $productId = (int)($_POST["product_id"] ?? 0);

            $stmt = $conn->prepare(
                "UPDATE products SET
                product_name = ?,
                description = ?,
                price = ?,
                category = ?,
                image = ?,
                stock_quantity = ?
                WHERE product_id = ?"
            );

            $stmt->bind_param(
                "ssdssii",
                $name,
                $description,
                $price,
                $category,
                $image,
                $stock,
                $productId
            );

            if ($stmt->execute()) {
                header("Location: admin_products.php?message=updated");
                exit();
            }
        }

        $message = "Something went wrong. Please try again.";
        $stmt->close();
    }

    if ($action === "delete") {

        $productId = (int)($_POST["product_id"] ?? 0);

        $stmt = $conn->prepare(
            "DELETE FROM products WHERE product_id = ?"
        );

        $stmt->bind_param("i", $productId);

        if ($stmt->execute()) {
            header("Location: admin_products.php?message=deleted");
            exit();
        }

        $message = "Unable to delete the product.";
        $stmt->close();
    }
}

// DISPLAY NOTIFICATION
if (isset($_GET["message"])) {
    $messages = [
        "added" => "Product added successfully!",
        "updated" => "Product updated successfully!",
        "deleted" => "Product deleted successfully!",
        "invalid" => "Please enter valid product details."
    ];

    $message = $messages[$_GET["message"]] ?? "";
}

// GET PRODUCT DETAILS FOR EDITING
if (isset($_GET["edit"])) {

    $productId = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE product_id = ?"
    );

    $stmt->bind_param("i", $productId);
    $stmt->execute();

    $result = $stmt->get_result();
    $editProduct = $result->fetch_assoc();

    $stmt->close();
}

// GET ALL PRODUCTS
$products = $conn->query(
    "SELECT * FROM products ORDER BY product_id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products - Elite Gamer's Den</title>

    <link rel="stylesheet" href="admin_products.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="sidebar">

    <h2>Elite Gamer's Den</h2>
    <p class="admin-label">ADMIN PANEL</p>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_products.php" class="active">Manage Products</a>
    <a href="admin_orders.php">Manage Orders</a>
    <a href="admin_users.php">Manage Users</a>

    <a href="admin_logout.php" class="logout">Logout</a>

</div>

<div class="main-content">

    <div class="topbar">
        <h1>Manage Products</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!</p>
    </div>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- ADD / EDIT PRODUCT FORM -->

    <div class="form-container">

        <h2>
            <?php echo $editProduct ? "Edit Product" : "Add New Product"; ?>
        </h2>

        <form method="POST" action="admin_products.php">

            <input type="hidden"
                   name="action"
                   value="<?php echo $editProduct ? "update" : "add"; ?>">

            <?php if ($editProduct): ?>
                <input type="hidden"
                       name="product_id"
                       value="<?php echo (int)$editProduct["product_id"]; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Product Name</label>
                <input type="text"
                       name="product_name"
                       required
                       value="<?php echo htmlspecialchars($editProduct["product_name"] ?? ""); ?>">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"><?php
                    echo htmlspecialchars($editProduct["description"] ?? "");
                ?></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Price (LKR)</label>
                    <input type="number"
                           name="price"
                           step="0.01"
                           min="0.01"
                           required
                           value="<?php echo htmlspecialchars((string)($editProduct["price"] ?? "")); ?>">
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <input type="text"
                           name="category"
                           value="<?php echo htmlspecialchars($editProduct["category"] ?? ""); ?>">
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Image Path</label>
                    <input type="text"
                           name="image"
                           placeholder="images/product.png"
                           value="<?php echo htmlspecialchars($editProduct["image"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number"
                           name="stock_quantity"
                           min="0"
                           required
                           value="<?php echo htmlspecialchars((string)($editProduct["stock_quantity"] ?? "0")); ?>">
                </div>

            </div>

            <button type="submit" class="save-btn">
                <?php echo $editProduct ? "Update Product" : "Add Product"; ?>
            </button>

            <?php if ($editProduct): ?>
                <a href="admin_products.php" class="cancel-btn">Cancel</a>
            <?php endif; ?>

        </form>

    </div>

    <!-- PRODUCT TABLE -->

    <div class="table-container">

        <h2>All Products</h2>

        <div class="table-scroll">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($products && $products->num_rows > 0): ?>

                    <?php while ($product = $products->fetch_assoc()): ?>

                        <tr>

                            <td><?php echo (int)$product["product_id"]; ?></td>

                            <td>
                                <?php if (!empty($product["image"])): ?>
                                    <img
                                        src="<?php echo htmlspecialchars($product["image"]); ?>"
                                        alt="Product"
                                        class="product-image">
                                <?php else: ?>
                                    No image
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product["product_name"]); ?>
                            </td>

                            <td>
                                LKR <?php echo number_format((float)$product["price"], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($product["category"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo (int)$product["stock_quantity"]; ?>
                            </td>

                            <td class="actions">

                                <a
                                    href="admin_products.php?edit=<?php echo (int)$product["product_id"]; ?>"
                                    class="edit-btn">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="admin_products.php"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="product_id"
                                           value="<?php echo (int)$product["product_id"]; ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">No products found.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
