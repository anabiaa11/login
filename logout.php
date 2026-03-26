<?php
include 'config.php';

logMessage("Logout: " . $_SESSION['user']);

session_destroy();

// Remove cookie
setcookie('user', '', time() - 3600, "/");

header("Location: login.php");
exit;
?>