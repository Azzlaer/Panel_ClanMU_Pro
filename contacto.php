<?php
require_once __DIR__ . '/common.php';
social_start();

$flash = social_flash_get();
$user = social_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        contact_comment((string)$_POST['comment'], (string)($_POST['guest_name'] ?? ''));
        social_flash_set('success', 'Comentario enviado correctamente.');
        header('Location: contacto.php#comentarios');
        exit;
    } catch (Throwable $e) {
        social_flash_set('error', $e->getMessage());
        header('Location: contacto.php');
        exit;
    }
}

$site = cfg('site', []);
$ui = cfg('ui', []);
$comments = contact_comments();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= h(cfg('contact.title', 'Contacto')) ?> - <?= h($site['title'] ?? 'Doom Portal') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        <?= base_styles() ?>

        .hero {
            padding: 26px;
            border: 1px solid var(--border-strong);
            border-radius: 30px;
            background:
                linear-gradient(135deg, rgba(27,16,10,.94), rgba(76,29,29,.52)),
                radial-gradient(circle at top right, rgba(250,204,21,.18), transparent 22rem);
            box-shadow: var(--shadow);
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "📨";
            position: absolute;
            right: 28px;
            bottom: -42px;
            font-size: 170px;
            opacity: .06;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(32px, 4vw, 58px);
        }

        .hero p {
            color: var(--muted);
            max-width: 860px;
            line-height: 1.6;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 14px;
        }

        .rich-content {
            color: var(--text);
            line-height: 1.65;
        }

        .social-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .social-btn {
            border-radius: 16px;
            padding: 12px 14px;
            color: white;
            font-weight: 950;
            box-shadow: 0 12px 28px rgba(0,0,0,.24);
        }

        .flash {
            padding: 13px 14px;
            border-radius: 16px;
            margin-bottom: 14px;
            border: 1px solid var(--border);
        }

        .flash.success {
            color: #bbf7d0;
            background: rgba(34,197,94,.12);
            border-color: rgba(34,197,94,.25);
        }

        .flash.error {
            color: #fecaca;
            background: rgba(239,68,68,.12);
            border-color: rgba(239,68,68,.25);
        }

        .comment {
            display: grid;
            grid-template-columns: 44px 1fr;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(250,204,21,.10);
        }

        .comment:last-child {
            border-bottom: 0;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 15px;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(250,204,21,.08);
            overflow: hidden;
            display: grid;
            place-items: center;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        input, textarea {
            width: 100%;
            border: 1px solid var(--border);
            background: rgba(12,8,7,.86);
            color: var(--text);
            border-radius: 14px;
            padding: 10px;
            outline: none;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .field {
            display: grid;
            gap: 7px;
            margin-bottom: 10px;
        }

        .signature {
            margin-top: 8px;
            color: #fde68a;
            border-left: 3px solid rgba(250,204,21,.35);
            padding-left: 10px;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand">
            <div class="brand-icon">📨</div>
            <div>
                <div class="brand-title"><?= h(cfg('contact.title', 'Contacto')) ?></div>
                <div class="brand-subtitle"><?= h($site['server_name'] ?? 'MU Online') ?></div>
            </div>
        </div>
        <?= render_menu('CONTACTO') ?>
    </header>

    <section class="hero">
        <h1><?= h(cfg('contact.title', '📨 Contacto')) ?></h1>
        <p><?= h(cfg('contact.subtitle', 'Comunícate con el staff.')) ?></p>

        <div class="social-buttons">
            <?php foreach (cfg('contact.social_buttons', []) as $button): ?>
                <a class="social-btn" style="background:<?= h($button['color'] ?? '#444') ?>" href="<?= h($button['url'] ?? '#') ?>" target="_blank" rel="noopener">
                    <?= h(($button['emoji'] ?? '🔗') . ' ' . ($button['label'] ?? 'Link')) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($flash): ?>
        <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <section class="content-grid">
        <article class="card">
            <div class="section-title">
                <h2>📌 Información de contacto</h2>
            </div>
            <div class="rich-content">
                <?= render_rich_content((string)cfg('contact.content', ''), (bool)cfg('contact.allow_html', true), (bool)cfg('contact.allow_bbcode', true)) ?>
            </div>
        </article>

        <article class="card" id="comentarios">
            <div class="section-title">
                <h2>💬 Comentarios</h2>
                <?php if ($user): ?><span class="badge">👤 <?= h($user['display_name']) ?></span><?php endif; ?>
            </div>

            <?php if (cfg('contact.comments_enabled', true)): ?>
                <form method="post" style="margin-bottom:14px;">
                    <?php if (!$user): ?>
                        <div class="field">
                            <label>Nombre</label>
                            <input name="guest_name" placeholder="Tu nombre">
                        </div>
                    <?php endif; ?>
                    <div class="field">
                        <label>Comentario</label>
                        <textarea name="comment" placeholder="Escribe tu consulta o mensaje..." required></textarea>
                    </div>
                    <button>💬 Enviar comentario</button>
                </form>
            <?php endif; ?>

            <?php foreach ($comments as $comment): ?>
                <?php
                    $avatar = $comment['avatar'] ?: cfg('multimedia.default_avatar', './assets/default-avatar.png');
                    $name = $comment['display_name'] ?: ($comment['guest_name'] ?: 'Invitado');
                ?>
                <div class="comment">
                    <div class="avatar"><img src="<?= h($avatar) ?>" alt=""></div>
                    <div>
                        <strong><?= h($name) ?></strong>
                        <span class="tiny"> · <?= h($comment['created_at'] ?? '') ?></span>
                        <div><?= render_rich_content((string)$comment['comment'], false, true) ?></div>
                        <?php if (trim((string)($comment['signature_snapshot'] ?? '')) !== ''): ?>
                            <div class="signature"><?= render_rich_content((string)$comment['signature_snapshot'], false, true) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$comments): ?>
                <p class="muted">Aún no hay comentarios.</p>
            <?php endif; ?>
        </article>
    </section>

    <?php if (!empty($ui['show_footer_credit'])): ?>
        <div class="footer"><?= h($site['footer_credit'] ?? '') ?></div>
    <?php endif; ?>
</div>
</body>
</html>
