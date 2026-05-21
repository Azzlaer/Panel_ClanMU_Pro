<?php
require_once __DIR__ . '/common.php';

if (isset($_GET['ajax'])) {
    $payload = make_payload(false);
    $news = get_news_items();

    if (!empty($payload['ok'])) {
        $players = $payload['players'];

        $activity = [];
        foreach ($players as $player) {
            foreach (($player['events'] ?? []) as $event) {
                $activity[] = [
                    'kind' => 'event',
                    'emoji' => '🎯',
                    'character' => $player['name'],
                    'class' => $player['class'],
                    'class_image' => $player['class_image'],
                    'class_emoji' => $player['class_emoji'],
                    'mmr' => $player['mmr'],
                    'title' => $event['type'] ?? $event['event'] ?? 'Evento',
                    'date' => $event['date'] ?? '',
                ];
            }

            foreach (($player['duels'] ?? []) as $duel) {
                $activity[] = [
                    'kind' => 'duel',
                    'emoji' => strtolower((string)($duel['result'] ?? '')) === 'win' ? '✅' : '❌',
                    'character' => $player['name'],
                    'class' => $player['class'],
                    'class_image' => $player['class_image'],
                    'class_emoji' => $player['class_emoji'],
                    'mmr' => $player['mmr'],
                    'title' => 'Duelo vs ' . ($duel['vs'] ?? '-'),
                    'result' => $duel['result'] ?? '',
                    'mmr_change' => $duel['mmr_change'] ?? '',
                    'date' => $duel['date'] ?? '',
                ];
            }

            foreach (($player['wins'] ?? []) as $win) {
                $activity[] = [
                    'kind' => 'win',
                    'emoji' => '🏆',
                    'character' => $player['name'],
                    'class' => $player['class'],
                    'class_image' => $player['class_image'],
                    'class_emoji' => $player['class_emoji'],
                    'mmr' => $player['mmr'],
                    'title' => 'Win: ' . ($win['event'] ?? 'Evento'),
                    'date' => $win['date'] ?? '',
                ];
            }
        }

        usort($activity, static fn($a, $b) => strcmp((string)($b['date'] ?? ''), (string)($a['date'] ?? '')));

        $topMmr = $players;
        usort($topMmr, static fn($a, $b) => $b['mmr'] <=> $a['mmr']);

        $online = array_values(array_filter($players, static fn($p) => (int)$p['online'] === 1));
        usort($online, static fn($a, $b) => $b['mmr'] <=> $a['mmr']);

        $duels = [];
        foreach ($players as $player) {
            foreach (($player['duels'] ?? []) as $duel) {
                $duels[] = [
                    'character' => $player['name'],
                    'class' => $player['class'],
                    'class_image' => $player['class_image'],
                    'class_emoji' => $player['class_emoji'],
                    'mmr' => $player['mmr'],
                    'event' => 'PVP Event',
                    'result' => $duel['result'] ?? '',
                    'vs' => $duel['vs'] ?? '-',
                    'mmr_after' => $duel['mmr_after'] ?? '',
                    'mmr_change' => $duel['mmr_change'] ?? '',
                    'date' => $duel['date'] ?? '',
                ];
            }
        }
        usort($duels, static fn($a, $b) => strcmp((string)($b['date'] ?? ''), (string)($a['date'] ?? '')));

        $payload['portal_data'] = [
            'recent_activity' => array_slice($activity, 0, (int)cfg('portal.recent_activity_limit', 10)),
            'top_mmr' => array_slice($topMmr, 0, (int)cfg('portal.top_mmr_limit', 10)),
            'online_players' => array_slice($online, 0, (int)cfg('portal.online_players_limit', 50)),
            'last_duels' => array_slice($duels, 0, (int)cfg('portal.last_duels_limit', 10)),
            'news' => $news,
            'event_schedule' => event_schedule_payload(),
            'countdown_target' => get_countdown_target(),
        ];
    } else {
        $payload['portal_data'] = [
            'recent_activity' => [],
            'top_mmr' => [],
            'online_players' => [],
            'last_duels' => [],
            'news' => $news,
            'event_schedule' => event_schedule_payload(),
            'countdown_target' => get_countdown_target(),
        ];
    }

    respond_json($payload, !empty($payload['ok']) ? 200 : 502);
}

$site = cfg('site', []);
$ui = cfg('ui', []);
$portal = cfg('portal', []);
$countdown = cfg('countdown', []);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= h($site['title'] ?? 'Doom Portal') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        window.PORTAL_CONFIG = <?= json_encode([
            'site' => $site,
            'ui' => $ui,
            'portal' => $portal,
            'countdown' => $countdown,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>

    <style>
        <?= base_styles() ?>

        .portal-hero {
            margin-bottom: 16px;
            padding: 24px;
            border: 1px solid var(--border-strong);
            border-radius: 30px;
            background:
                linear-gradient(135deg, rgba(27,16,10,.94), rgba(76,29,29,.52)),
                radial-gradient(circle at top right, rgba(250,204,21,.18), transparent 22rem);
            box-shadow: var(--shadow), inset 0 0 40px rgba(250,204,21,.04);
            overflow: hidden;
            position: relative;
        }

        .portal-hero::after {
            content: "🏰";
            position: absolute;
            right: 28px;
            bottom: -46px;
            font-size: 170px;
            opacity: .06;
            pointer-events: none;
            transform: rotate(-10deg);
        }

        .hero-kicker {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0;
            font-size: clamp(32px, 4vw, 58px);
            letter-spacing: -1.5px;
            line-height: 1;
            text-shadow: 0 4px 30px rgba(250,204,21,.22);
        }

        .subtitle {
            margin: 12px 0 0;
            color: var(--muted);
            max-width: 980px;
            line-height: 1.55;
            font-size: 15px;
        }

        .portal-layout {
            display: grid;
            grid-template-columns: .78fr 1.28fr .78fr;
            gap: 14px;
            align-items: start;
        }

        .stack {
            display: grid;
            gap: 14px;
        }

        .compact-list {
            display: grid;
            gap: 10px;
        }

        .list-item {
            display: grid;
            grid-template-columns: 42px 1fr auto;
            gap: 10px;
            align-items: center;
            padding: 10px;
            border: 1px solid rgba(250,204,21,.10);
            border-radius: 16px;
            background: rgba(255,255,255,.035);
            transition: .16s ease;
        }

        .list-item:hover {
            background: rgba(250,204,21,.07);
            border-color: rgba(250,204,21,.22);
            transform: translateY(-1px);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(250,204,21,.08);
            overflow: hidden;
            font-size: 20px;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-title {
            font-weight: 950;
            color: #fff7ed;
            line-height: 1.2;
        }

        .item-sub {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .metric {
            text-align: right;
            font-weight: 950;
            color: #fde68a;
        }

        .countdown-card {
            text-align: center;
            border-color: var(--count-border, rgba(250, 204, 21, .35));
            background: var(--count-bg, linear-gradient(135deg, rgba(55,20,13,.95), rgba(127,29,29,.62)));
            overflow: hidden;
            min-height: 250px;
            isolation: isolate;
        }

        .countdown-card.has-bg-image .count-bg-image {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-image: var(--count-bg-image);
            background-size: var(--count-bg-size, cover);
            background-position: var(--count-bg-position, center center);
            background-repeat: var(--count-bg-repeat, no-repeat);
            background-attachment: var(--count-bg-attachment, scroll);
            opacity: var(--count-bg-opacity, .42);
            filter:
                blur(var(--count-bg-blur, 0px))
                brightness(var(--count-bg-brightness, .82));
            mix-blend-mode: var(--count-bg-blend, normal);
            transform: scale(var(--count-bg-scale, 1.02));
            pointer-events: none;
        }

        .countdown-card.has-bg-image .count-bg-overlay {
            position: absolute;
            inset: 0;
            z-index: 0;
            background: var(--count-overlay-color, rgba(0, 0, 0, .55));
            opacity: var(--count-overlay-opacity, .65);
            pointer-events: none;
        }

        .countdown-card.glow {
            box-shadow:
                var(--shadow),
                0 0 50px var(--count-glow, rgba(250, 204, 21, .35)),
                inset 0 0 70px rgba(250,204,21,.04);
        }

        .countdown-card.led .count-led-effect {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(90deg, transparent, rgba(250,204,21,.14), transparent);
            transform: translateX(-100%);
            animation: ledSweep 3.5s infinite;
            pointer-events: none;
        }

        .countdown-card.rain .count-rain-effect {
            position: absolute;
            inset: -40px 0;
            z-index: 1;
            background-image:
                radial-gradient(circle, rgba(250,204,21,.34) 0 1px, transparent 2px),
                radial-gradient(circle, rgba(255,255,255,.20) 0 1px, transparent 2px);
            background-size: 80px 120px, 120px 160px;
            animation: magicRain 8s linear infinite;
            opacity: .28;
            pointer-events: none;
        }

        @keyframes ledSweep {
            to { transform: translateX(100%); }
        }

        @keyframes magicRain {
            to { transform: translateY(120px); }
        }

        .count-title {
            position: relative;
            z-index: 1;
            font-family: var(--count-font, Georgia, serif);
            color: var(--count-title-color, #fde68a);
            font-size: clamp(28px, 4vw, 46px);
            font-weight: 950;
            margin: 8px 0 2px;
            text-shadow: 0 0 24px var(--count-glow, rgba(250,204,21,.45));
        }

        .count-subtitle {
            position: relative;
            z-index: 1;
            font-family: var(--count-font, Georgia, serif);
            color: var(--count-subtitle-color, #ffedd5);
            font-size: clamp(20px, 2.4vw, 34px);
            font-weight: 950;
            margin-bottom: 18px;
        }

        .count-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .count-box {
            border: 1px solid rgba(250,204,21,.18);
            border-radius: 20px;
            padding: 16px 10px;
            background: rgba(0,0,0,.25);
            transition: transform .2s ease, border-color .2s ease;
        }

        .count-box.tick {
            transform: scale(1.04);
            border-color: rgba(250,204,21,.55);
        }

        .count-number {
            display: block;
            color: var(--count-number-color, #facc15);
            font-size: clamp(30px, 4.5vw, 58px);
            font-weight: 1000;
            line-height: 1;
            text-shadow: 0 0 24px var(--count-glow, rgba(250,204,21,.45));
        }

        .count-label {
            display: block;
            margin-top: 8px;
            color: var(--count-label-color, #d6b28a);
            font-size: 12px;
            font-weight: 950;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .news-card {
            display: grid;
            gap: 12px;
        }

        .news-item {
            padding: 15px;
            border: 1px solid rgba(250,204,21,.12);
            border-radius: 20px;
            background: rgba(255,255,255,.04);
        }

        .news-top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: start;
            margin-bottom: 8px;
        }

        .news-title {
            margin: 0;
            font-size: 18px;
            color: #fff7ed;
        }

        .news-content {
            color: var(--muted);
            line-height: 1.55;
            margin: 8px 0 0;
        }

        .empty {
            color: var(--muted);
            border: 1px dashed rgba(250,204,21,.16);
            border-radius: 18px;
            padding: 16px;
            text-align: center;
        }


        .scroll-list {
            max-height: 430px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 6px;
        }

        .scroll-list .compact-list {
            padding-right: 2px;
        }

        .events-schedule {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .event-category {
            border: 1px solid rgba(250,204,21,.12);
            border-radius: 20px;
            background: rgba(255,255,255,.04);
            padding: 14px;
            min-height: 160px;
        }

        .event-category h3 {
            margin: 0;
            font-size: 18px;
        }

        .event-category .cat-sub {
            color: var(--muted);
            font-size: 12px;
            margin: 4px 0 12px;
        }

        .event-line {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding: 9px 0;
            border-bottom: 1px solid rgba(250,204,21,.10);
        }

        .event-line:last-child {
            border-bottom: 0;
        }

        .event-name {
            font-weight: 950;
            color: #fff7ed;
        }

        .event-meta {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .event-time {
            color: #fde68a;
            font-weight: 950;
            text-align: right;
            white-space: nowrap;
        }

        @media (max-width: 1280px) {
            .portal-layout {
                grid-template-columns: 1fr;
            }

            .events-schedule { grid-template-columns: 1fr; }

            .left-col {
                grid-row: 2;
            }

            .center-col {
                grid-row: 1;
            }

            .right-col {
                grid-row: 3;
            }
        }

        @media (max-width: 720px) {
            .count-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .list-item {
                grid-template-columns: 42px 1fr;
            }

            .metric {
                grid-column: 2;
                text-align: left;
            }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand">
            <div class="brand-icon">🔥</div>
            <div>
                <div class="brand-title"><?= h($site['title'] ?? 'Doom Portal') ?></div>
                <div class="brand-subtitle"><?= h($site['server_name'] ?? 'MU Online') ?></div>
            </div>
        </div>
        <?= render_menu('INICIO') ?>
    </header>

    <section class="portal-hero">
        <div class="hero-kicker">
            <span class="badge">🏰 <?= h($site['server_name'] ?? 'MU Online') ?></span>
            <span class="badge">🔥 <?= h($site['season_badge'] ?? 'Season 6 EP3') ?></span>
            <span class="badge">⚔️ Castle Siege</span>
            <span id="cacheBadge" class="badge">⏳ Cargando API</span>
        </div>
        <h1>🏰 <?= h($site['title'] ?? 'Doom Portal') ?></h1>
        <p class="subtitle"><?= h($site['subtitle'] ?? '') ?></p>
    </section>

    <section class="portal-layout">
        <aside class="stack left-col">
            <?php if (!empty($portal['show_recent_activity'])): ?>
                <article class="card">
                    <div class="section-title">
                        <h2>🕒 Actividad Reciente</h2>
                        <span class="badge">TOP <?= (int)cfg('portal.recent_activity_limit', 10) ?></span>
                    </div>
                    <div class="scroll-list"><div id="recentActivity" class="compact-list"><div class="empty">Cargando actividad...</div></div></div>
                </article>
            <?php endif; ?>

            <?php if (!empty($portal['show_top_mmr'])): ?>
                <article class="card">
                    <div class="section-title">
                        <h2>💎 Top MMR · ELO</h2>
                        <span class="badge">TOP <?= (int)cfg('portal.top_mmr_limit', 10) ?></span>
                    </div>
                    <div class="scroll-list"><div id="topMmr" class="compact-list"><div class="empty">Cargando TOP MMR...</div></div></div>
                </article>
            <?php endif; ?>
        </aside>

        <main class="stack center-col">
            <?php if (!empty($portal['show_countdown'])): ?>
                <article id="countdownCard" class="card countdown-card">
                    <div class="count-bg-image"></div>
                    <div class="count-bg-overlay"></div>
                    <div class="count-led-effect"></div>
                    <div class="count-rain-effect"></div>
                    <h2 id="countTitle" class="count-title"><?= h(cfg('countdown.title', '⚔️ Próxima Batalla')) ?></h2>
                    <div id="countSubtitle" class="count-subtitle"><?= h(cfg('countdown.subtitle', 'Castle Siege')) ?></div>

                    <div class="count-grid">
                        <div class="count-box"><span id="days" class="count-number">00</span><span class="count-label">Días</span></div>
                        <div class="count-box"><span id="hours" class="count-number">00</span><span class="count-label">Horas</span></div>
                        <div class="count-box"><span id="minutes" class="count-number">00</span><span class="count-label">Minutos</span></div>
                        <div class="count-box"><span id="seconds" class="count-number">00</span><span class="count-label">Segundos</span></div>
                    </div>
                </article>
            <?php endif; ?>


            <?php if (!empty(cfg('event_schedule.enabled', true))): ?>
                <article class="card" id="eventScheduleCard">
                    <div class="section-title">
                        <h2><?= h(cfg('event_schedule.title', '📅 Horarios del Servidor')) ?></h2>
                        <span class="badge"><?= h(cfg('event_schedule.server_timezone', 'UTC-3')) ?></span>
                    </div>
                    <p class="muted" style="margin-top:-6px;"><?= h(cfg('event_schedule.subtitle', 'Eventos e invasiones del servidor.')) ?></p>
                    <div id="eventSchedule" class="events-schedule">
                        <div class="empty">Cargando horarios...</div>
                    </div>
                    <?php if (!empty(cfg('event_schedule.show_source_link', true))): ?>
                        <p class="tiny" style="margin-top:12px;">
                            Fuente oficial:
                            <a class="badge" href="<?= h(cfg('event_schedule.source_url', 'https://s6.jewelmu.com/horarios')) ?>" target="_blank" rel="noopener">🌐 Ver horarios</a>
                        </p>
                    <?php endif; ?>
                </article>
            <?php endif; ?>

            <?php if (!empty($portal['show_news'])): ?>
                <article class="card">
                    <div class="section-title">
                        <h2>📰 Noticias del Servidor</h2>
                        <span class="badge">SQLite/MySQL</span>
                    </div>
                    <div id="newsList" class="news-card"><div class="empty">Cargando noticias...</div></div>
                </article>
            <?php endif; ?>
        </main>

        <aside class="stack right-col">
            <?php if (!empty($portal['show_online_players'])): ?>
                <article class="card">
                    <div class="section-title">
                        <h2>🟢 Jugadores en Línea</h2>
                        <span id="onlineCountBadge" class="badge">0 online</span>
                    </div>
                    <div class="scroll-list"><div id="onlinePlayers" class="compact-list"><div class="empty">Buscando jugadores online...</div></div></div>
                </article>
            <?php endif; ?>

            <?php if (!empty($portal['show_last_duels'])): ?>
                <article class="card">
                    <div class="section-title">
                        <h2>⚔️ Últimos Duelos</h2>
                        <span class="badge">PVP Event</span>
                    </div>
                    <div class="scroll-list"><div id="lastDuels" class="compact-list"><div class="empty">Cargando duelos...</div></div></div>
                </article>
            <?php endif; ?>
        </aside>
    </section>

    <?php if (!empty($ui['show_footer_credit'])): ?>
        <div class="footer"><?= h($site['footer_credit'] ?? '') ?></div>
    <?php endif; ?>
</div>

<script>
    const config = window.PORTAL_CONFIG || {};
    let countdownTarget = null;
    let lastCountdownValues = {};

    const $ = (selector) => document.querySelector(selector);

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function numberFormat(value) {
        const number = Number(value || 0);
        return new Intl.NumberFormat('es-CL', {
            maximumFractionDigits: number % 1 === 0 ? 0 : 2
        }).format(number);
    }

    function avatarHtml(item) {
        const image = item.class_image || '';
        const emoji = item.class_emoji || '✨';
        const label = item.class || '-';

        if (image) {
            return `<div class="avatar"><img src="${escapeHtml(image)}" alt="${escapeHtml(label)}" onerror="this.outerHTML='<div class=&quot;avatar&quot;>${escapeHtml(emoji)}</div>'"></div>`;
        }
        return `<div class="avatar">${escapeHtml(emoji)}</div>`;
    }

    function itemHtml(item, title, subtitle, metric) {
        return `
            <div class="list-item">
                ${avatarHtml(item)}
                <div>
                    <div class="item-title">${title}</div>
                    <div class="item-sub">${subtitle}</div>
                </div>
                <div class="metric">${metric}</div>
            </div>
        `;
    }

    function renderRecentActivity(items) {
        const el = $('#recentActivity');
        if (!el) return;

        if (!items.length) {
            el.innerHTML = '<div class="empty">No hay actividad reciente.</div>';
            return;
        }

        el.innerHTML = items.map(item => itemHtml(
            item,
            `${escapeHtml(item.emoji || '✨')} ${escapeHtml(item.character)}`,
            `${escapeHtml(item.title)} · ${escapeHtml(item.class)}<br>${escapeHtml(item.date || '-')}`,
            `💎 ${numberFormat(item.mmr)}`
        )).join('');
    }

    function renderTopMmr(items) {
        const el = $('#topMmr');
        if (!el) return;

        if (!items.length) {
            el.innerHTML = '<div class="empty">No hay datos de MMR.</div>';
            return;
        }

        el.innerHTML = items.map((item, index) => itemHtml(
            item,
            `#${index + 1} ${escapeHtml(item.name)}`,
            `${escapeHtml(item.class)} · ${escapeHtml(item.rank_title || '-')}`,
            `💎 ${numberFormat(item.mmr)}`
        )).join('');
    }

    function renderOnlinePlayers(items) {
        const el = $('#onlinePlayers');
        const badge = $('#onlineCountBadge');
        if (badge) badge.textContent = `${items.length} online`;
        if (!el) return;

        if (!items.length) {
            el.innerHTML = '<div class="empty">No hay jugadores online en este momento.</div>';
            return;
        }

        el.innerHTML = items.map(item => itemHtml(
            item,
            `🟢 ${escapeHtml(item.name)}`,
            `${escapeHtml(item.class)} · ${escapeHtml(item.rank_title || '-')}`,
            `💎 ${numberFormat(item.mmr)}`
        )).join('');
    }

    function renderLastDuels(items) {
        const el = $('#lastDuels');
        if (!el) return;

        if (!items.length) {
            el.innerHTML = '<div class="empty">No hay duelos recientes.</div>';
            return;
        }

        el.innerHTML = items.map(item => {
            const result = String(item.result || '').toLowerCase();
            const icon = result === 'win' ? '✅' : '❌';
            const cls = result === 'win' ? 'win' : 'lose';

            return itemHtml(
                item,
                `<span class="${cls}">${icon} ${escapeHtml(item.character)}</span>`,
                `${escapeHtml(item.class)} · PVP Event vs ${escapeHtml(item.vs || '-')}<br>${escapeHtml(item.date || '-')}`,
                `💎 ${numberFormat(item.mmr)}`
            );
        }).join('');
    }


    function renderEventSchedule(schedule) {
        const el = $('#eventSchedule');
        if (!el) return;

        const categories = (schedule && schedule.categories) ? schedule.categories : [];
        if (!categories.length) {
            el.innerHTML = '<div class="empty">No hay categorías de horarios activas.</div>';
            return;
        }

        el.innerHTML = categories.map(cat => {
            const items = cat.items || [];
            const itemHtml = items.length ? items.map(item => `
                <div class="event-line">
                    <div>
                        <div class="event-name">${escapeHtml(item.name || 'Evento')}</div>
                        <div class="event-meta">${escapeHtml(item.map || '')}${item.note ? ' · ' + escapeHtml(item.note) : ''}</div>
                    </div>
                    <div class="event-time">${escapeHtml(item.time || '-')}</div>
                </div>
            `).join('') : '<div class="event-meta">Sin horarios configurados.</div>';

            return `
                <article class="event-category">
                    <h3>${escapeHtml(cat.emoji || '✨')} ${escapeHtml(cat.title || 'Categoría')}</h3>
                    <div class="cat-sub">${escapeHtml(cat.subtitle || '')}</div>
                    ${itemHtml}
                </article>
            `;
        }).join('');
    }

    function renderNews(items) {
        const el = $('#newsList');
        if (!el) return;

        if (!items.length) {
            el.innerHTML = '<div class="empty">No hay noticias publicadas.</div>';
            return;
        }

        el.innerHTML = items.map(item => `
            <article class="news-item">
                <div class="news-top">
                    <div>
                        <h3 class="news-title">${escapeHtml(item.emoji || '📰')} ${escapeHtml(item.title)}</h3>
                        <div class="tiny">📌 ${escapeHtml(item.category || 'General')} · ✍️ ${escapeHtml(item.author || 'Staff')} · ${escapeHtml(item.created_at || '-')}</div>
                    </div>
                    <span class="badge">${escapeHtml(item.category || 'General')}</span>
                </div>
                <p class="news-content">${escapeHtml(item.content || '')}</p>
            </article>
        `).join('');
    }

    function applyCountdownStyle() {
        const c = config.countdown || {};
        const card = $('#countdownCard');
        if (!card) return;

        card.style.setProperty('--count-font', c.font_family || 'Georgia, serif');
        card.style.setProperty('--count-title-color', c.title_color || '#fde68a');
        card.style.setProperty('--count-subtitle-color', c.subtitle_color || '#ffedd5');
        card.style.setProperty('--count-number-color', c.number_color || '#facc15');
        card.style.setProperty('--count-label-color', c.label_color || '#d6b28a');
        card.style.setProperty('--count-glow', c.glow_color || 'rgba(250, 204, 21, .55)');
        card.style.setProperty('--count-bg', c.background || 'linear-gradient(135deg, rgba(55,20,13,.95), rgba(127,29,29,.62))');
        card.style.setProperty('--count-border', c.border_color || 'rgba(250, 204, 21, .35)');

        const bgImage = String(c.background_image || '').trim();
        card.classList.toggle('has-bg-image', !!bgImage);

        if (bgImage) {
            const size = c.background_size === 'stretch' ? '100% 100%' : (c.background_size || 'cover');
            card.style.setProperty('--count-bg-image', `url("${bgImage.replaceAll('"', '\\"')}")`);
            card.style.setProperty('--count-bg-size', size);
            card.style.setProperty('--count-bg-position', c.background_position || 'center center');
            card.style.setProperty('--count-bg-repeat', c.background_repeat || 'no-repeat');
            card.style.setProperty('--count-bg-attachment', c.background_attachment || 'scroll');
            card.style.setProperty('--count-bg-opacity', Number(c.background_opacity ?? .42));
            card.style.setProperty('--count-bg-blur', c.background_blur || '0px');
            card.style.setProperty('--count-bg-brightness', Number(c.background_brightness ?? .82));
            card.style.setProperty('--count-overlay-color', c.overlay_color || 'rgba(0, 0, 0, .55)');
            card.style.setProperty('--count-overlay-opacity', Number(c.overlay_opacity ?? .65));
            card.style.setProperty('--count-bg-blend', c.blend_mode || 'normal');
            card.style.setProperty('--count-bg-scale', c.background_blur && c.background_blur !== '0px' ? '1.06' : '1.02');
        }

        const effects = c.effects || {};
        card.classList.toggle('glow', !!effects.glow);
        card.classList.toggle('led', !!effects.led);
        card.classList.toggle('rain', !!effects.rain);
    }

    function setCountdownValue(id, value) {
        const el = $('#' + id);
        if (!el) return;

        const text = String(value).padStart(2, '0');
        if (lastCountdownValues[id] !== text) {
            el.textContent = text;
            const box = el.closest('.count-box');
            if (box && (config.countdown?.effects || {}).pulse) {
                box.classList.remove('tick');
                void box.offsetWidth;
                box.classList.add('tick');
                setTimeout(() => box.classList.remove('tick'), 220);
            }
            lastCountdownValues[id] = text;
        }
    }

    function updateCountdown() {
        if (!countdownTarget) return;
        const now = new Date();
        const diff = countdownTarget.getTime() - now.getTime();

        if (diff <= 0) {
            const title = $('#countTitle');
            if (title) title.textContent = config.countdown?.finished_text || '🔥 Castle Siege ha comenzado';
            setCountdownValue('days', 0);
            setCountdownValue('hours', 0);
            setCountdownValue('minutes', 0);
            setCountdownValue('seconds', 0);
            return;
        }

        const totalSeconds = Math.floor(diff / 1000);
        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        setCountdownValue('days', days);
        setCountdownValue('hours', hours);
        setCountdownValue('minutes', minutes);
        setCountdownValue('seconds', seconds);
    }

    async function loadPortal() {
        try {
            const response = await fetch('?ajax=1&_=' + Date.now(), {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });

            const data = await response.json();

            if (!data.ok) {
                throw new Error(data.error || 'No se pudo cargar la API.');
            }

            if (data.client_config) {
                Object.assign(config, data.client_config);
            }

            const portal = data.portal_data || {};
            countdownTarget = portal.countdown_target ? new Date(portal.countdown_target) : null;

            $('#cacheBadge').textContent = data.from_cache ? '⚡ Cache API activo' : '🔥 Datos frescos API';

            renderRecentActivity(portal.recent_activity || []);
            renderTopMmr(portal.top_mmr || []);
            renderOnlinePlayers(portal.online_players || []);
            renderLastDuels(portal.last_duels || []);
            renderNews(portal.news || []);
            renderEventSchedule(portal.event_schedule || {});

            applyCountdownStyle();
            updateCountdown();
        } catch (error) {
            $('#cacheBadge').textContent = '❌ Error API';

            ['recentActivity', 'topMmr', 'onlinePlayers', 'lastDuels'].forEach(id => {
                const el = $('#' + id);
                if (el) el.innerHTML = `<div class="empty">Error: ${escapeHtml(error.message)}</div>`;
            });

            renderNews([]);
        }
    }

    applyCountdownStyle();
    loadPortal();
    setInterval(updateCountdown, 1000);

    const refreshSeconds = Number((config.ui || {}).auto_refresh_seconds || 60);
    if (refreshSeconds > 0) {
        setInterval(loadPortal, refreshSeconds * 1000);
    }
</script>
</body>
</html>
