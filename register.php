
<?php

require_once "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Validate empty fields
    if (empty($username) || empty($email) ||
        empty($password) || empty($confirmPassword)) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";
        $messageType = "error";

    } else {

        // Check whether username or email already exists
        $checkSql = "SELECT user_id FROM users
                     WHERE username = ? OR email = ?";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();

        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {

            $message = "Username or email already exists.";
            $messageType = "error";

        } else {

            // Securely hash the password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user into database
            $insertSql = "INSERT INTO users
                          (username, email, password)
                          VALUES (?, ?, ?)";

            $insertStmt = $conn->prepare($insertSql);

            $insertStmt->bind_param(
                "sss",
                $username,
                $email,
                $hashedPassword
            );

            if ($insertStmt->execute()) {

                $message = "Registration successful! You can now log in.";
                $messageType = "success";

            } else {

                $message = "Registration failed. Please try again.";
                $messageType = "error";

            }

            $insertStmt->close();
        }

        $checkStmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Elite Gamer's Den</title>

    <link rel="stylesheet" href="login.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <main>

        <div class="login-container">

            <h2>Create Your Account</h2>

            <?php if (!empty($message)): ?>

                <p style="color: <?php echo $messageType === 'success' ? 'green' : 'red'; ?>;
                          margin-bottom: 15px;">

                    <?php echo htmlspecialchars($message); ?>

                </p>

            <?php endif; ?>

            <form action="register.php" method="POST">

                <div class="input-group">

                    <i class="fas fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Username"
                        value="<?php echo htmlspecialchars($username ?? ''); ?>"
                        maxlength="100"
                        required>

                </div>

                <div class="input-group">

                    <i class="fas fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        value="<?php echo htmlspecialchars($email ?? ''); ?>"
                        maxlength="150"
                        required>

                </div>

                <div class="input-group">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password (minimum 8 characters)"
                        minlength="8"
                        required>

                </div>

                <div class="input-group">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm Password"
                        minlength="8"
                        required>

                </div>

                <button type="submit" class="btn">
                    Register
                </button>

                <p class="signup-link">

                    Already have an account?

                    <a href="login.html">Login</a>

                </p>

            </form>

        </div>

    </main>

</body>
</html>
