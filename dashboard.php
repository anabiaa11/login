<?php
include 'config.php';

// Verifica sessão ou cookie
if (!isset($_SESSION['user'])) {
    if (isset($_COOKIE['user'])) {
        $_SESSION['user'] = $_COOKIE['user'];
    } else {
        header("Location: login.php");
        exit;
    }
}

echo "Bem-vindo, " . $_SESSION['user'];
echo "<br><a href='logout.php'>Sair</a>";
?>
