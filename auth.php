<?php
include 'config.php';
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // Sessão
        $_SESSION['user'] = $user['email'];

        // Cookie
        if (isset($_POST['remember'])) {
            setcookie('user', $user['email'], COOKIE_EXPIRATION, "/");
        }

        logMessage("Login sucesso: $email");

        header("Location: dashboard.php");
        exit;

    } else {
        logMessage("Erro login: $email");
        echo "Email ou senha inválidos!";
    }

} catch (Exception $e) {
    logMessage("Erro sistema: " . $e->getMessage());
}
?>