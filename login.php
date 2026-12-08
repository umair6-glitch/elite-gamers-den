
<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {
        $message = "Please enter your username and password.";
    } else {

        $sql = "SELECT user_id, username, email, password
                FROM users
                WHERE username = ? OR email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();

        $stmt->bind_result(
            $userId,
            $dbUsername,
            $dbEmail,
            $dbPassword
        );

        if ($stmt->fetch()) {

            if (password_verify($password, $dbPassword)) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["username"] = $dbUsername;
                $_SESSION["email"] = $dbEmail;

                $stmt->close();

                header("Location: index.php");
                exit();

            } else {
                $message = "Invalid username or password.";
            }

        } else {
            $message = "Invalid username or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Elite Gamer's Den</title>

    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
<main>
    <div class="login-container">

        <h2>Login to Elite Gamer's Den</h2>

        <?php if (!empty($message)): ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username"
                       placeholder="Username or Email" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password"
                       placeholder="Password" required>
            </div>

            <button type="submit" class="btn">Login</button>

            <p class="signup-link">
                Don't have an account?
                <a href="register.php">Sign up</a>
            </p>

        </form>
    </div>
</main>
</body>
</html>
