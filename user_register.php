<?php
require_once __DIR__ . '/common.php';
social_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        social_register($_POST);
        social_login(trim((string)$_POST['username']), (string)$_POST['password']);
        header('Location: user_panel.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$site = cfg('site', []);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Crear Cuenta - <?= h($site['title'] ?? 'Doom Portal') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        <?= base_styles() ?>
        .auth-wrap{min-height:80vh;display:grid;place-items:center}.auth-card{width:min(540px,100%);padding:24px}.auth-card h1{margin:0 0 8px;font-size:32px}.auth-card p{color:var(--muted)}.field{display:grid;gap:7px;margin-bottom:12px}.flash{padding:12px;border-radius:14px;background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#fecaca;margin-bottom:12px}input{width:100%;border:1px solid var(--border);background:rgba(12,8,7,.86);color:var(--text);border-radius:14px;padding:11px}
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand"><div class="brand-icon">📝</div><div><div class="brand-title">Crear Cuenta</div><div class="brand-subtitle"><?= h($site['server_name'] ?? 'MU Online') ?></div></div></div>
        <?= render_menu('MULTIMEDIA') ?>
    </header>

    <div class="auth-wrap">
        <form class="card auth-card" method="post">
            <h1>📝 Crear cuenta</h1>
            <p>Crea tu perfil social para comentar, puntuar y usar firma personalizada.</p>
            <?php if ($error): ?><div class="flash"><?= h($error) ?></div><?php endif; ?>
            <div class="field"><label>Usuario</label><input name="username" required></div>
            <div class="field"><label>Nombre visible</label><input name="display_name" required></div>
            <div class="field"><label>Email opcional</label><input name="email" type="email"></div>
            <div class="field"><label>Contraseña</label><input name="password" type="password" required></div>
            <button style="width:100%;">Crear cuenta</button>
            <p class="tiny">¿Ya tienes cuenta? <a class="badge" href="user_login.php">Iniciar sesión</a></p>
        </form>
    </div>
</div>
</body>
</html>