<?php
require_once __DIR__ . '/common.php';
social_require_login();

$user = social_user();
$error = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        social_update_profile($_POST, $_FILES['avatar'] ?? null);
        $user = social_user();
        $ok = 'Perfil actualizado correctamente.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$site = cfg('site', []);
$avatar = $user['avatar'] ?: cfg('multimedia.default_avatar', './assets/default-avatar.png');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Mi Perfil - <?= h($site['title'] ?? 'Doom Portal') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        <?= base_styles() ?>
        .profile{display:grid;grid-template-columns:300px 1fr;gap:14px}.avatar-big{width:150px;height:150px;border-radius:32px;object-fit:cover;border:1px solid var(--border-strong);background:rgba(250,204,21,.08)}.field{display:grid;gap:7px;margin-bottom:12px}.flash{padding:12px;border-radius:14px;margin-bottom:12px}.flash.ok{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.25);color:#bbf7d0}.flash.err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#fecaca}input,textarea{width:100%;border:1px solid var(--border);background:rgba(12,8,7,.86);color:var(--text);border-radius:14px;padding:11px}textarea{min-height:130px}@media(max-width:900px){.profile{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand"><div class="brand-icon">👤</div><div><div class="brand-title">Mi Perfil</div><div class="brand-subtitle"><?= h($user['username']) ?></div></div></div>
        <?= render_menu('MULTIMEDIA') ?>
    </header>

    <?php if ($ok): ?><div class="flash ok"><?= h($ok) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash err"><?= h($error) ?></div><?php endif; ?>

    <section class="profile">
        <aside class="card" style="text-align:center;">
            <img class="avatar-big" src="<?= h($avatar) ?>" alt="">
            <h2><?= h($user['display_name']) ?></h2>
            <p class="muted">@<?= h($user['username']) ?></p>
            <a class="badge" href="multimedia.php">🎬 Ir a Multimedia</a>
            <a class="badge" href="user_logout.php">🚪 Salir</a>
        </aside>

        <form class="card" method="post" enctype="multipart/form-data">
            <div class="section-title"><h2>⚙️ Configuración de usuario</h2><button>💾 Guardar</button></div>

            <div class="field">
                <label>Nombre visible</label>
                <input name="display_name" value="<?= h($user['display_name']) ?>">
            </div>

            <div class="field">
                <label>Avatar / Foto de perfil</label>
                <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp,image/gif">
                <span class="tiny">Formatos: PNG, JPG, WEBP, GIF.</span>
            </div>

            <div class="field">
                <label>Biografía</label>
                <textarea name="bio" placeholder="Cuéntale algo a la comunidad..."></textarea>
            </div>

            <div class="field">
                <label>Firma</label>
                <textarea name="signature" placeholder="[b]Mi firma[/b] - Guild DOOM"><?= h($user['signature'] ?? '') ?></textarea>
                <span class="tiny">Puedes usar BBCode simple: [b], [i], [u], [url], [img]. La firma aparecerá bajo tus comentarios.</span>
            </div>
        </form>
    </section>
</div>
</body>
</html>