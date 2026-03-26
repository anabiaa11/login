<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form action="auth.php" method="POST">
    Email: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="password" required><br><br>

    <label>
        <input type="checkbox" name="remember"> Lembrar-me
    </label><br><br>

    <button type="submit">Entrar</button>
</form>

</body>
</html>