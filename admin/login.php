<?php
require_once __DIR__ . '/common_admin.php';

admin_bootstrap();

if (admin_is_logged()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if (admin_login($username, $password)) {
        header('Location: index.php');
        exit;
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Admin Login - Doom Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style><?= admin_css() ?></style>
</head>
<body>
<div class="login-wrap">
    <form class="login-card" method="post">
        <div class="login-logo">⚔️</div>
        <h1>Admin Panel</h1>
        <p>Sistema de gestión empresarial para Doom Portal · MU Online Season 6 EP3</p>

        <?php if ($error): ?>
            <div class="flash error"><?= h($error) ?></div>
        <?php endif; ?>

        <div class="field" style="margin-bottom:12px;">
            <label>Usuario</label>
            <input name="username" placeholder="admin" required autofocus>
        </div>

        <div class="field" style="margin-bottom:16px;">
            <label>Contraseña</label>
            <input name="password" type="password" placeholder="admin123" required>
        </div>

        <button class="btn" type="submit" style="width:100%;">🔐 Iniciar sesión</button>

        <p class="tiny" style="margin-top:16px;">
            Usuario inicial: <strong>admin</strong> · Contraseña inicial: <strong>admin123</strong>.
            Cambia esta contraseña desde el panel después del primer ingreso.
        </p>
    </form>
</div>
</body>
</html>
