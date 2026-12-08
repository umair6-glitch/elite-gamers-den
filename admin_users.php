
<?php
session_start();
require_once "db.php";

// Protect the page
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Get all registered customers
$sql = "SELECT user_id, username, email, created_at
        FROM users
        WHERE role = 'customer'
        ORDER BY user_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Elite Gamer's Den</title>
    <link rel="stylesheet" href="admin_users.css">
</head>

<body>

<div class="admin-container">

    <aside class="sidebar">
        <h2>Elite Gamer's Den</h2>
        <p>Admin Panel</p>

        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_products.php">Manage Products</a>
            <a href="admin_orders.php">Manage Orders</a>
            <a href="admin_users.php" class="active">Manage Users</a>
            <a href="admin_logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">

        <h1>Manage Users</h1>
        <p class="subtitle">View all registered customer accounts.</p>

        <div class="users-card">

            <h2>Registered Customers</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Email Address</th>
                            <th>Registered Date</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($user = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user["user_id"]); ?></td>

                                <td><?php echo htmlspecialchars($user["username"]); ?></td>

                                <td><?php echo htmlspecialchars($user["email"]); ?></td>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($user["created_at"])
                                    );
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="no-users">
                                No registered customers found.
                            </td>
                        </tr>

                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <p class="total-users">
                Total Registered Customers:
                <strong><?php echo $result ? $result->num_rows : 0; ?></strong>
            </p>

        </div>

    </main>

</div>

</body>
</html>
