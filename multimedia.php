<?php
require_once __DIR__ . '/common.php';
social_start();

$flash = social_flash_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'rate') {
            media_rate((int)$_POST['media_id'], (int)$_POST['stars']);
            social_flash_set('success', 'Gracias por dejar tus estrellas.');
            header('Location: multimedia.php#media-' . (int)$_POST['media_id']);
            exit;
        }

        if ($action === 'comment') {
            media_comment((int)$_POST['media_id'], (string)$_POST['comment'], (string)($_POST['guest_name'] ?? ''));
            social_flash_set('success', 'Comentario publicado correctamente.');
            header('Location: multimedia.php#media-' . (int)$_POST['media_id']);
            exit;
        }
    } catch (Throwable $e) {
        social_flash_set('error', $e->getMessage());
        header('Location: multimedia.php');
        exit;
    }
}

$site = cfg('site', []);
$ui = cfg('ui', []);
$items = media_items();
$user = social_user();
$columns = max(1, min(5, (int)cfg('multimedia.grid_columns', 4)));
$rows = max(1, min(8, (int)cfg('multimedia.grid_rows', 4)));
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= h(cfg('multimedia.title', 'Multimedia')) ?> - <?= h($site['title'] ?? 'Doom Portal') ?></title>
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
            content: "🎬";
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

        .media-grid {
            display: grid;
            grid-template-columns: repeat(<?= $columns ?>, minmax(0, 1fr));
            grid-auto-rows: auto;
            gap: 16px;
        }

        .media-card {
            border: 1px solid var(--border);
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(18,12,10,.92), rgba(42,25,16,.82));
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .media-preview {
            aspect-ratio: 16/10;
            background: rgba(0,0,0,.32);
            overflow: hidden;
            display: grid;
            place-items: center;
        }

        .media-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .embed-wrap {
            width: 100%;
            aspect-ratio: 16/9;
            overflow: hidden;
        }

        .embed-wrap iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .media-body {
            padding: 15px;
        }

        .media-title {
            margin: 0;
            font-size: 18px;
        }

        .media-desc {
            color: var(--muted);
            line-height: 1.5;
            font-size: 13px;
        }

        .stars {
            display: flex;
            gap: 4px;
            align-items: center;
            flex-wrap: wrap;
        }

        .star-btn {
            border: 0;
            background: transparent;
            color: #facc15;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            filter: drop-shadow(0 0 8px rgba(250,204,21,.22));
        }

        .comment-box {
            margin-top: 12px;
            border-top: 1px solid var(--border);
            padding-top: 12px;
        }

        .comment {
            display: grid;
            grid-template-columns: 40px 1fr;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(250,204,21,.10);
        }

        .comment:last-child {
            border-bottom: 0;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(250,204,21,.08);
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        textarea, input {
            width: 100%;
            border: 1px solid var(--border);
            background: rgba(12,8,7,.86);
            color: var(--text);
            border-radius: 14px;
            padding: 10px;
            outline: none;
        }

        textarea {
            min-height: 70px;
            resize: vertical;
        }

        .form-actions {
            margin-top: 8px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            margin-top: 8px;
            color: #fde68a;
            border-left: 3px solid rgba(250,204,21,.35);
            padding-left: 10px;
            font-size: 12px;
        }

        .empty {
            padding: 22px;
            text-align: center;
            color: var(--muted);
            border: 1px dashed var(--border);
            border-radius: 22px;
        }

        @media (max-width: 1280px) {
            .media-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 900px) {
            .media-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 620px) {
            .media-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand">
            <div class="brand-icon">🎬</div>
            <div>
                <div class="brand-title"><?= h(cfg('multimedia.title', 'Multimedia')) ?></div>
                <div class="brand-subtitle"><?= h($site['server_name'] ?? 'MU Online') ?></div>
            </div>
        </div>
        <?= render_menu('MULTIMEDIA') ?>
    </header>

    <section class="hero">
        <h1><?= h(cfg('multimedia.title', '🎬 Multimedia')) ?></h1>
        <p><?= h(cfg('multimedia.subtitle', 'Galería social del servidor.')) ?></p>
    </section>

    <?php if ($flash): ?>
        <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!$items): ?>
        <div class="empty">No hay contenido multimedia todavía.</div>
    <?php endif; ?>

    <section class="media-grid">
        <?php foreach ($items as $item): ?>
            <?php
                $mediaId = (int)($item['id'] ?? 0);
                $type = (string)($item['type'] ?? 'image');
                $comments = $mediaId ? media_comments($mediaId) : [];
                $avg = (float)($item['avg_stars'] ?? 0);
                $ratingCount = (int)($item['rating_count'] ?? 0);
            ?>
            <article class="media-card" id="media-<?= $mediaId ?>">
                <div class="media-preview">
                    <?php if ($type === 'image'): ?>
                        <img src="<?= h($item['url'] ?? '') ?>" alt="<?= h($item['title'] ?? '') ?>" onerror="this.parentElement.innerHTML='🖼️ Imagen no disponible';">
                    <?php else: ?>
                        <?php
                            $embed = (string)($item['embed_code'] ?? '');
                            $yt = youtube_embed_from_url($embed ?: (string)($item['url'] ?? ''));
                            echo $yt ?: render_rich_content($embed, (bool)cfg('multimedia.allow_html_embed', true), (bool)cfg('multimedia.allow_bbcode', true));
                        ?>
                    <?php endif; ?>
                </div>

                <div class="media-body">
                    <h2 class="media-title"><?= h($item['title'] ?? '') ?></h2>
                    <div class="tiny">
                        👤 <?= h($item['display_name'] ?? $item['author_name'] ?? 'Staff') ?> ·
                        <?= h($item['created_at'] ?? '') ?>
                    </div>
                    <p class="media-desc"><?= h($item['description'] ?? '') ?></p>

                    <div class="stars">
                        <strong>⭐ <?= number_format($avg, 1) ?></strong>
                        <span class="tiny">(<?= $ratingCount ?> votos)</span>
                        <?php if ($mediaId && ($user || cfg('multimedia.allow_guest_ratings', false))): ?>
                            <form method="post" class="stars">
                                <input type="hidden" name="action" value="rate">
                                <input type="hidden" name="media_id" value="<?= $mediaId ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <button class="star-btn" name="stars" value="<?= $i ?>" title="<?= $i ?> estrellas">★</button>
                                <?php endfor; ?>
                            </form>
                        <?php else: ?>
                            <span class="tiny">Inicia sesión para puntuar.</span>
                        <?php endif; ?>
                    </div>

                    <?php if (cfg('multimedia.show_comments', true)): ?>
                        <div class="comment-box">
                            <strong>💬 Comentarios</strong>

                            <?php foreach ($comments as $comment): ?>
                                <?php
                                    $avatar = $comment['avatar'] ?: cfg('multimedia.default_avatar', './assets/default-avatar.png');
                                    $name = $comment['display_name'] ?: ($comment['guest_name'] ?: 'Invitado');
                                ?>
                                <div class="comment">
                                    <div class="avatar">
                                        <?php if (cfg('multimedia.show_user_avatar', true)): ?>
                                            <img src="<?= h($avatar) ?>" alt="">
                                        <?php else: ?>
                                            👤
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <strong><?= h($name) ?></strong>
                                        <span class="tiny"> · <?= h($comment['created_at'] ?? '') ?></span>
                                        <div><?= render_rich_content((string)$comment['comment'], false, true) ?></div>
                                        <?php if (cfg('multimedia.show_signatures', true) && trim((string)($comment['signature_snapshot'] ?? '')) !== ''): ?>
                                            <div class="signature"><?= render_rich_content((string)$comment['signature_snapshot'], (bool)cfg('multimedia.allow_html_embed', false), true) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if ($mediaId && ($user || cfg('multimedia.allow_guest_comments', false))): ?>
                                <form method="post" style="margin-top:10px;">
                                    <input type="hidden" name="action" value="comment">
                                    <input type="hidden" name="media_id" value="<?= $mediaId ?>">
                                    <?php if (!$user): ?>
                                        <input name="guest_name" placeholder="Tu nombre" style="margin-bottom:8px;">
                                    <?php endif; ?>
                                    <textarea name="comment" placeholder="Escribe un comentario..." required></textarea>
                                    <div class="form-actions"><button>💬 Comentar</button></div>
                                </form>
                            <?php else: ?>
                                <div class="tiny" style="margin-top:8px;">Inicia sesión para comentar.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if (!empty($ui['show_footer_credit'])): ?>
        <div class="footer"><?= h($site['footer_credit'] ?? '') ?></div>
    <?php endif; ?>
</div>
</body>
</html>
