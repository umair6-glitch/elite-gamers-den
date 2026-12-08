
<?php
session_start();

// Clear admin session data
unset($_SESSION["admin_id"]);
unset($_SESSION["admin_username"]);

// Destroy the session
session_destroy();

// Redirect to admin login
header("Location: admin_login.php");
exit();
?>
