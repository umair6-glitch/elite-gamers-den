
<?php
session_start();
require_once "db.php";

// Check whether an admin is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Dashboard statistics
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()["total"];

$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")->fetch_assoc()["total"];

$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()["total"];

$totalRevenue = $conn->query("SELECT COALESCE(SUM(total), 0) AS revenue FROM orders")->fetch_assoc()["revenue"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Elite Gamer's Den</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="sidebar">

    <h2>Elite Gamer's Den</h2>
    <p class="admin-label">ADMIN PANEL</p>

    <a href="admin_dashboard.php" class="active">Dashboard</a>
    <a href="admin_products.php">Manage Products</a>
    <a href="admin_orders.php">Manage Orders</a>
    <a href="admin_users.php">Manage Users</a>

    <a href="admin_logout.php" class="logout">Logout</a>

</div>

<div class="main-content">

    <div class="topbar">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!</p>
    </div>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $totalProducts; ?></p>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo $totalOrders; ?></p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>LKR <?php echo number_format((float)$totalRevenue, 2); ?></p>
        </div>

    </div>

    <div class="welcome-box">
        <h2>Welcome to the Admin Panel!</h2>
        <p>
            Manage your Elite Gamer's Den website from one place.
            You can manage products, view customer orders and
            monitor registered customers.
        </p>
    </div>

</div>

</body>
</html>
