<?php
require_once __DIR__ . '/common.php';

if (isset($_GET['debug'])) respond_json(make_payload(true));

if (isset($_GET['ajax'])) {
    $payload = make_payload(false);
    respond_json($payload, !empty($payload['ok']) ? 200 : 502);
}

$site = cfg('site', []);
$ui = cfg('ui', []);
$tableColumns = cfg('table_columns', []);
$columnLabels = cfg('column_labels', []);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= h($site['ranking_title'] ?? 'Doom Clasificatorias') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        window.INITIAL_CONFIG = <?= json_encode([
            'site' => $site,
            'ui' => $ui,
            'table_columns' => $tableColumns,
            'column_labels' => $columnLabels,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>

    <style>
        <?= base_styles() ?>

        .hero {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 18px;
            align-items: center;
            padding: 26px;
            border: 1px solid var(--border-strong);
            border-radius: 30px;
            background:
                linear-gradient(135deg, rgba(27,16,10,.94), rgba(76,29,29,.52)),
                radial-gradient(circle at top right, rgba(250,204,21,.18), transparent 22rem);
            box-shadow: var(--shadow), inset 0 0 40px rgba(250,204,21,.04);
            overflow: hidden;
            position: relative;
            margin-bottom: 16px;
        }

        .hero::after {
            content: "⚔️";
            position: absolute;
            right: 24px;
            bottom: -40px;
            font-size: 160px;
            opacity: .06;
            pointer-events: none;
            transform: rotate(-14deg);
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

        .controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
            position: relative;
            z-index: 1;
        }

        a.debug-link {
            color: #fde68a;
            text-decoration: none;
            border: 1px solid rgba(250,204,21,.28);
            background: rgba(250,204,21,.10);
            padding: 11px 14px;
            border-radius: 15px;
            font-weight: 900;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
            margin-top: 16px;
            margin-bottom: 14px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: attr(data-icon);
            position: absolute;
            right: 12px;
            bottom: -12px;
            font-size: 58px;
            opacity: .10;
        }

        .stat-label { color: var(--muted); font-size: 13px; font-weight: 700; }

        .stat-value {
            margin-top: 7px;
            font-size: 27px;
            font-weight: 950;
            letter-spacing: -0.9px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .layout {
            display: grid;
            grid-template-columns: 1.35fr .65fr;
            gap: 14px;
            margin-top: 14px;
        }

        .layout.full { grid-template-columns: 1fr; }

        .side-panels {
            display: grid;
            gap: 14px;
        }

        .chart { display: grid; gap: 10px; }

        .bar-row {
            display: grid;
            grid-template-columns: 132px 1fr 55px;
            gap: 10px;
            align-items: center;
            color: var(--muted);
            font-size: 13px;
        }

        .bar-track {
            height: 16px;
            background: rgba(255,255,255,.07);
            border-radius: 999px;
            overflow: hidden;
            border: 1px solid rgba(250,204,21,.10);
        }

        .bar-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #facc15, #f97316, #dc2626);
            width: 0%;
            transition: width .5s ease;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .toolbar input {
            flex: 1;
            min-width: 240px;
        }

        .table-wrap {
            overflow: auto;
            border-radius: 20px;
            border: 1px solid var(--border);
            max-height: 740px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1180px;
            background: rgba(10,7,6,.55);
        }

        th, td {
            padding: 12px 13px;
            border-bottom: 1px solid rgba(250,204,21,.09);
            text-align: left;
            white-space: nowrap;
            vertical-align: middle;
        }

        th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #fde68a;
            background: rgba(12, 8, 7, .98);
            position: sticky;
            top: 0;
            z-index: 2;
        }

        tr:hover td { background: rgba(250,204,21,.055); }

        .rank { font-weight: 950; color: #fde68a; font-size: 15px; }
        .name-cell { font-weight: 950; color: #fff7ed; }

        .char-cell, .class-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .actions { display: flex; gap: 8px; }

        .mini-btn {
            padding: 7px 10px;
            border-radius: 10px;
            font-size: 12px;
        }

        .status {
            margin-top: 12px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .error {
            color: #fecaca;
            background: rgba(239,68,68,.13);
            border: 1px solid rgba(239,68,68,.25);
            padding: 12px;
            border-radius: 16px;
            margin-top: 12px;
            display: none;
            white-space: pre-wrap;
        }

        .raw-json {
            max-height: 260px;
            overflow: auto;
            background: rgba(0,0,0,.42);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px;
            color: #fef3c7;
            font-size: 12px;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.76);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 18px;
        }

        .modal-backdrop.show { display: flex; }

        .modal {
            width: min(1120px, 100%);
            max-height: 90vh;
            overflow: hidden;
            border: 1px solid var(--border-strong);
            border-radius: 26px;
            background: linear-gradient(135deg, rgba(18,12,10,.98), rgba(42,25,16,.98));
            box-shadow: 0 24px 90px rgba(0,0,0,.72);
            display: grid;
            grid-template-rows: auto 1fr;
        }

        .modal-header {
            padding: 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }

        .modal-title { margin: 0; font-size: 23px; font-weight: 950; }

        .modal-body {
            padding: 18px;
            overflow: auto;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        .detail-box {
            background: rgba(255,255,255,.055);
            border: 1px solid rgba(250,204,21,.12);
            border-radius: 16px;
            padding: 12px;
        }

        .detail-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .detail-value { font-weight: 950; }

        .history-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .history-list {
            background: rgba(0,0,0,.25);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 14px;
        }

        .history-list h3 { margin: 0 0 10px; font-size: 16px; }

        .history-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(250,204,21,.10);
            color: #fff7ed;
        }

        .history-item:last-child { border-bottom: 0; }

        @media (max-width: 1240px) {
            .grid { grid-template-columns: repeat(3, 1fr); }
            .layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 820px) {
            .hero { grid-template-columns: 1fr; }
            .controls { justify-content: flex-start; }
            .grid { grid-template-columns: repeat(2, 1fr); }
            .detail-grid, .history-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 560px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="site-header">
        <div class="brand">
            <div class="brand-icon">🏆</div>
            <div>
                <div class="brand-title"><?= h($site['ranking_title'] ?? 'Doom Clasificatorias') ?></div>
                <div class="brand-subtitle"><?= h($site['server_name'] ?? 'MU Online') ?></div>
            </div>
        </div>
        <?= render_menu('RANKING') ?>
    </header>

    <section class="hero">
        <div>
            <div class="hero-kicker">
                <span class="badge">⚔️ <?= h($site['server_name'] ?? 'MU Online') ?></span>
                <span class="badge">🔥 <?= h($site['season_badge'] ?? 'Season 6 EP3') ?></span>
                <span class="badge">🏆 Clasificatorias DOOM</span>
            </div>
            <h1>🔥 <?= h($site['ranking_title'] ?? 'Doom Clasificatorias') ?></h1>
            <p class="subtitle"><?= h($site['subtitle'] ?? 'Ranking competitivo') ?></p>
        </div>

        <div class="controls">
            <select id="limit">
                <option value="10">Top 10</option>
                <option value="25" selected>Top 25</option>
                <option value="50">Top 50</option>
                <option value="100">Top 100</option>
                <option value="999999">Todos</option>
            </select>
            <button id="reloadBtn">🔄 Actualizar</button>
            <?php if (!empty($ui['show_debug_button'])): ?>
                <a class="debug-link" href="?debug=1" target="_blank">🧪 Debug API</a>
            <?php endif; ?>
        </div>
    </section>

    <div id="errorBox" class="error"></div>

    <section class="grid">
        <article class="card stat-card" data-icon="👥"><div class="stat-label">Jugadores</div><div id="totalPlayers" class="stat-value">-</div></article>
        <article class="card stat-card" data-icon="🟢"><div class="stat-label">Online</div><div id="onlinePlayers" class="stat-value">-</div></article>
        <article class="card stat-card" data-icon="👑"><div class="stat-label">Mejor jugador</div><div id="bestPlayer" class="stat-value">-</div></article>
        <article class="card stat-card" data-icon="💎"><div class="stat-label">Mejor MMR</div><div id="bestScore" class="stat-value">-</div></article>
        <article class="card stat-card" data-icon="🎯"><div class="stat-label">Eventos</div><div id="totalEvents" class="stat-value">-</div></article>
        <article class="card stat-card" data-icon="⚔️"><div class="stat-label">Duelos</div><div id="totalDuels" class="stat-value">-</div></article>
    </section>

    <section id="mainLayout" class="layout">
        <article class="card">
            <div class="section-title">
                <h2>🏆 Tabla clasificatoria</h2>
                <span id="cacheBadge" class="badge">⏳ Esperando datos</span>
            </div>

            <div class="toolbar">
                <input id="searchInput" placeholder="🔍 Buscar personaje, guild, clase, rival o evento...">
                <select id="divisionFilter"><option value="">Todas las divisiones</option></select>
                <select id="onlineFilter"><option value="">Online/Offline</option><option value="1">Solo online</option><option value="0">Solo offline</option></select>
                <select id="guildFilter"><option value="">Todas las guilds</option></select>
            </div>

            <div class="table-wrap">
                <table id="rankingTable">
                    <thead id="rankingHead"></thead>
                    <tbody id="rankingBody"><tr><td>Cargando...</td></tr></tbody>
                </table>
            </div>

            <div id="status" class="status"></div>
        </article>

        <aside id="sidePanels" class="side-panels"></aside>
    </section>

    <?php if (!empty($ui['show_footer_credit'])): ?>
        <div class="footer"><?= h($site['footer_credit'] ?? '') ?></div>
    <?php endif; ?>
</div>

<div id="playerModalBackdrop" class="modal-backdrop">
    <div class="modal">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle" class="modal-title">Detalle</h2>
                <div id="modalSubtitle" class="tiny"></div>
            </div>
            <button id="closeModalBtn" class="secondary">Cerrar</button>
        </div>
        <div id="modalBody" class="modal-body"></div>
    </div>
</div>

<script>
    const state = { players: [], buckets: [], divisions: [], detected: {}, summary: {}, config: window.INITIAL_CONFIG || {} };
    const $ = (selector) => document.querySelector(selector);
    const columnOrder = ['rank', 'character', 'guild', 'guild_status', 'guild_priority', 'class', 'online', 'migration', 'mmr', 'rank_title', 'events_count', 'duels_count', 'wl', 'wins_count', 'monster_kills_count', 'last_event_date', 'last_duel_date', 'division', 'details'];

    function visibleColumns() {
        const columns = state.config.table_columns || {};
        return columnOrder.filter(key => columns[key] === true);
    }

    function columnLabel(key) { return (state.config.column_labels || {})[key] || key; }

    function numberFormat(value) {
        const number = Number(value || 0);
        return new Intl.NumberFormat('es-CL', { maximumFractionDigits: number % 1 === 0 ? 0 : 2 }).format(number);
    }

    function escapeHtml(value) {
        return String(value ?? '').replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;').replaceAll('"', '&quot;').replaceAll("'", '&#039;');
    }

    function safeDate(value) { return value ? escapeHtml(String(value)) : '-'; }

    function onlineBadge(value) {
        return Number(value) === 1 ? '<span class="pill online">🟢 Online</span>' : '<span class="pill offline">🔴 Offline</span>';
    }

    function guildStatusBadge(value) {
        const text = String(value || '-');
        const cls = text.toLowerCase().includes('master') ? ' guild-master' : '';
        return `<span class="pill${cls}">👑 ${escapeHtml(text)}</span>`;
    }

    function migrationBadge(value) { return `<span class="pill migrate">🌐 ${escapeHtml(value || '-')}</span>`; }

    function classHtml(player) {
        const image = player.class_image || '';
        const emoji = player.class_emoji || '✨';
        const label = player.class || '-';
        const img = image
            ? `<img class="class-img" src="${escapeHtml(image)}" alt="${escapeHtml(label)}" onerror="this.outerHTML='<span class=&quot;class-fallback&quot;>${escapeHtml(emoji)}</span>'">`
            : `<span class="class-fallback">${escapeHtml(emoji)}</span>`;

        return `<div class="class-cell">${img}<div><strong>${escapeHtml(label)}</strong><div class="tiny">${escapeHtml(emoji)} Season 6 EP3</div></div></div>`;
    }

    function characterHtml(player) {
        return `<div class="char-cell"><div><div class="name-cell">${escapeHtml(player.name)}</div><div class="tiny">${escapeHtml(player.division_emoji || '✨')} ${escapeHtml(player.bucket?.label || '-')}</div></div></div>`;
    }

    function cellHtml(key, player) {
        switch (key) {
            case 'rank': return `<td class="rank">#${player.rank}</td>`;
            case 'character': return `<td>${characterHtml(player)}</td>`;
            case 'guild': return `<td>🛡️ ${escapeHtml(player.guild)}</td>`;
            case 'guild_status': return `<td>${guildStatusBadge(player.guild_status)}</td>`;
            case 'guild_priority': return `<td>${numberFormat(player.guild_priority)}</td>`;
            case 'class': return `<td>${classHtml(player)}</td>`;
            case 'online': return `<td>${onlineBadge(player.online)}</td>`;
            case 'migration': return `<td>${migrationBadge(player.migration)}</td>`;
            case 'mmr': return `<td class="score">💎 ${numberFormat(player.mmr)}</td>`;
            case 'rank_title': return `<td>🏅 ${escapeHtml(player.rank_title)}</td>`;
            case 'events_count': return `<td>🎯 ${numberFormat(player.events_count)}</td>`;
            case 'duels_count': return `<td>⚔️ ${numberFormat(player.duels_count)}</td>`;
            case 'wl': return `<td><span class="win">✅ ${numberFormat(player.duel_wins)}W</span> / <span class="lose">❌ ${numberFormat(player.duel_loses)}L</span></td>`;
            case 'wins_count': return `<td>🏆 ${numberFormat(player.wins_count)}</td>`;
            case 'monster_kills_count': return `<td>👹 ${numberFormat(player.monster_kills_count)}</td>`;
            case 'last_event_date': return `<td>${safeDate(player.last_event_date)}</td>`;
            case 'last_duel_date': return `<td>${safeDate(player.last_duel_date)}</td>`;
            case 'division': return `<td><span class="pill">${escapeHtml(player.division_emoji || '✨')} ${escapeHtml(player.division)}</span></td>`;
            case 'details': return `<td class="actions"><button class="mini-btn secondary" onclick="openPlayerModal(${player.rank})">📜 Ver</button></td>`;
            default: return '';
        }
    }

    function renderTableHead() {
        const cols = visibleColumns();
        $('#rankingHead').innerHTML = `<tr>${cols.map(key => `<th>${escapeHtml(columnLabel(key))}</th>`).join('')}</tr>`;
    }

    function barChart(container, rows, labelKey, valueKey, emojiKey = null) {
        const target = document.querySelector(container);
        if (!target) return;
        target.innerHTML = '';

        if (!rows.length) {
            target.innerHTML = '<div class="status">Sin datos para graficar.</div>';
            return;
        }

        const max = Math.max(...rows.map(row => Number(row[valueKey] || 0)), 1);
        for (const row of rows) {
            const value = Number(row[valueKey] || 0);
            const pct = Math.max(2, (value / max) * 100);
            const label = `${emojiKey ? (row[emojiKey] || '') + ' ' : ''}${row[labelKey]}`;
            const div = document.createElement('div');
            div.className = 'bar-row';
            div.innerHTML = `<div title="${escapeHtml(label)}">${escapeHtml(label)}</div><div class="bar-track"><div class="bar-fill" style="width:${pct}%"></div></div><strong>${numberFormat(value)}</strong>`;
            target.appendChild(div);
        }
    }

    function renderSidePanels() {
        const ui = state.config.ui || {};
        const side = $('#sidePanels');
        side.innerHTML = '';

        if (ui.show_exponential_group_panel) {
            side.insertAdjacentHTML('beforeend', `<article class="card"><div class="section-title"><h2>📊 Agrupación exponencial</h2><span class="badge">2ⁿ</span></div><div id="bucketChart" class="chart"></div></article>`);
        }

        if (ui.show_divisions_panel) {
            side.insertAdjacentHTML('beforeend', `<article class="card"><div class="section-title"><h2>🎖️ Divisiones</h2><span class="badge">Percentil</span></div><div id="divisionChart" class="chart"></div></article>`);
        }

        if (ui.show_diagnostics_panel) {
            side.insertAdjacentHTML('beforeend', `<article class="card"><div class="section-title"><h2>🧪 Diagnóstico</h2></div><pre id="debugBox" class="raw-json">{}</pre></article>`);
        }

        const hasSide = ui.show_exponential_group_panel || ui.show_divisions_panel || ui.show_diagnostics_panel;
        $('#mainLayout').classList.toggle('full', !hasSide);
    }

    function updateFilters() {
        const divisionSelect = $('#divisionFilter');
        const currentDivision = divisionSelect.value;
        const divisionNames = [...new Set(state.players.map(player => player.division))];

        divisionSelect.innerHTML = '<option value="">Todas las divisiones</option>' + divisionNames.map(name => `<option value="${escapeHtml(name)}">${escapeHtml(name)}</option>`).join('');
        if (divisionNames.includes(currentDivision)) divisionSelect.value = currentDivision;

        const guildSelect = $('#guildFilter');
        const currentGuild = guildSelect.value;
        const guildNames = [...new Set(state.players.map(player => player.guild).filter(guild => guild && guild !== '-'))].sort();

        guildSelect.innerHTML = '<option value="">Todas las guilds</option>' + guildNames.map(name => `<option value="${escapeHtml(name)}">${escapeHtml(name)}</option>`).join('');
        if (guildNames.includes(currentGuild)) guildSelect.value = currentGuild;
    }

    function renderTable() {
        const body = $('#rankingBody');
        const search = $('#searchInput').value.trim().toLowerCase();
        const division = $('#divisionFilter').value;
        const online = $('#onlineFilter').value;
        const guild = $('#guildFilter').value;
        const limit = Number($('#limit').value);
        const cols = visibleColumns();

        let rows = state.players.filter(player => {
            const rawText = JSON.stringify(player.raw || {}).toLowerCase();
            const fullText = [player.name, player.guild, player.guild_status, player.class, player.migration, player.rank_title, rawText].join(' ').toLowerCase();
            return (!search || fullText.includes(search)) && (!division || player.division === division) && (online === '' || String(player.online) === online) && (!guild || player.guild === guild);
        }).slice(0, limit);

        if (!rows.length) {
            body.innerHTML = `<tr><td colspan="${Math.max(cols.length, 1)}">No hay datos para mostrar con estos filtros.</td></tr>`;
            return;
        }

        body.innerHTML = rows.map(player => `<tr>${cols.map(key => cellHtml(key, player)).join('')}</tr>`).join('');
    }

    function eventListHtml(events) {
        if (!events || !events.length) return '<div class="tiny">Sin registros.</div>';
        return events.map(item => `<div class="history-item"><strong>🎯 ${escapeHtml(item.type || item.event || 'Evento')}</strong><br><span class="tiny">${escapeHtml(item.date || '-')}</span></div>`).join('');
    }

    function duelListHtml(duels) {
        if (!duels || !duels.length) return '<div class="tiny">Sin duelos.</div>';
        return duels.map(item => {
            const result = String(item.result || '').toLowerCase();
            const cls = result === 'win' ? 'win' : 'lose';
            const icon = result === 'win' ? '✅' : '❌';
            return `<div class="history-item"><strong class="${cls}">${icon} ${escapeHtml(result || '-')}</strong> vs <strong>${escapeHtml(item.vs || '-')}</strong><br><span class="tiny">MMR after: ${escapeHtml(item.mmr_after || '-')} | Cambio: ${escapeHtml(item.mmr_change ?? '-')} | ${escapeHtml(item.date || '-')}</span></div>`;
        }).join('');
    }

    function winsListHtml(wins) {
        if (!wins || !wins.length) return '<div class="tiny">Sin victorias de eventos.</div>';
        return wins.map(item => `<div class="history-item"><strong class="win">🏆 ${escapeHtml(item.event || 'Win')}</strong><br><span class="tiny">${escapeHtml(item.date || '-')}</span></div>`).join('');
    }

    function monsterListHtml(monsters) {
        if (!monsters || !monsters.length) return '<div class="tiny">Sin monster kills.</div>';
        return monsters.map(item => `<div class="history-item"><strong>👹 ${escapeHtml(item.monster || item.name || item.type || 'Monster')}</strong><br><span class="tiny">${escapeHtml(item.date || JSON.stringify(item))}</span></div>`).join('');
    }

    window.openPlayerModal = function(rank) {
        const player = state.players.find(item => Number(item.rank) === Number(rank));
        if (!player) return;

        $('#modalTitle').textContent = `#${player.rank} ${player.class_emoji || '✨'} ${player.name}`;
        $('#modalSubtitle').textContent = `${player.class} | ${player.guild} | MMR ${numberFormat(player.mmr)}`;

        $('#modalBody').innerHTML = `
            <div class="detail-grid">
                <div class="detail-box"><div class="detail-label">Guild</div><div class="detail-value">🛡️ ${escapeHtml(player.guild)}</div></div>
                <div class="detail-box"><div class="detail-label">Cargo</div><div class="detail-value">👑 ${escapeHtml(player.guild_status)}</div></div>
                <div class="detail-box"><div class="detail-label">Clase</div><div class="detail-value">${player.class_emoji || '✨'} ${escapeHtml(player.class)}</div></div>
                <div class="detail-box"><div class="detail-label">Estado</div><div class="detail-value">${Number(player.online) === 1 ? '🟢 Online' : '🔴 Offline'}</div></div>
                <div class="detail-box"><div class="detail-label">Migración</div><div class="detail-value">🌐 ${escapeHtml(player.migration)}</div></div>
                <div class="detail-box"><div class="detail-label">MMR</div><div class="detail-value">💎 ${numberFormat(player.mmr)}</div></div>
                <div class="detail-box"><div class="detail-label">Rank Title</div><div class="detail-value">🏅 ${escapeHtml(player.rank_title)}</div></div>
                <div class="detail-box"><div class="detail-label">División</div><div class="detail-value">${escapeHtml(player.division_emoji || '✨')} ${escapeHtml(player.division)}</div></div>
            </div>
            <div class="history-grid">
                <div class="history-list"><h3>⚔️ Duelos (${numberFormat(player.duels_count)})</h3>${duelListHtml(player.duels)}</div>
                <div class="history-list"><h3>🎯 Eventos (${numberFormat(player.events_count)})</h3>${eventListHtml(player.events)}</div>
                <div class="history-list"><h3>🏆 Wins de eventos (${numberFormat(player.wins_count)})</h3>${winsListHtml(player.wins)}</div>
                <div class="history-list"><h3>👹 Monster Kills (${numberFormat(player.monster_kills_count)})</h3>${monsterListHtml(player.monster_kills)}</div>
            </div>
            <div style="margin-top:14px;"><div class="section-title"><h2>📦 JSON completo</h2></div><pre class="raw-json">${escapeHtml(JSON.stringify(player.raw, null, 2))}</pre></div>
        `;
        $('#playerModalBackdrop').classList.add('show');
    };

    function closeModal() { $('#playerModalBackdrop').classList.remove('show'); }

    function render(data) {
        if (data.client_config) state.config = data.client_config;
        state.players = data.players || [];
        state.buckets = data.buckets || [];
        state.divisions = data.divisions || [];
        state.detected = data.detected || {};
        state.summary = data.summary || {};

        renderSidePanels();
        renderTableHead();

        $('#totalPlayers').textContent = numberFormat(state.summary.total_players);
        $('#onlinePlayers').textContent = numberFormat(state.summary.online_players);
        $('#bestPlayer').textContent = state.summary.best_player || '-';
        $('#bestScore').textContent = numberFormat(state.summary.best_score);
        $('#totalEvents').textContent = numberFormat(state.summary.total_events);
        $('#totalDuels').textContent = numberFormat(state.summary.total_duels);

        $('#cacheBadge').textContent = data.from_cache ? '⚡ Cache PHP activo' : '🔥 Datos frescos API';
        $('#status').innerHTML = `Actualizado: ${escapeHtml(data.generated_at || '-')}<br>Método: ${escapeHtml(data.method || '-')} | Ruta detectada: ${escapeHtml(state.detected.rows_path || 'no detectada')} | Campo puntaje: ${escapeHtml(state.detected.score_key || 'no detectado')} | Campo nombre: ${escapeHtml(state.detected.name_key || 'no detectado')}${(state.config.ui || {}).show_auto_refresh_text ? '<br>Auto-refresh activo cada ' + escapeHtml((state.config.ui || {}).auto_refresh_seconds || 60) + ' segundos.' : ''}`;

        updateFilters();
        renderTable();
        barChart('#bucketChart', state.buckets, 'label', 'count');
        barChart('#divisionChart', state.divisions, 'name', 'count', 'emoji');

        const debug = $('#debugBox');
        if (debug) {
            debug.textContent = JSON.stringify({
                http_code: data.http_code,
                method: data.method,
                detected: data.detected,
                summary: data.summary,
                visible_columns: visibleColumns(),
                players_loaded: state.players.length,
                first_player: state.players[0] || null
            }, null, 2);
        }
    }

    async function loadRanking() {
        $('#errorBox').style.display = 'none';
        $('#reloadBtn').disabled = true;
        $('#reloadBtn').textContent = '⏳ Cargando...';

        try {
            const response = await fetch('?ajax=1&_=' + Date.now(), { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            const text = await response.text();
            let data;

            try { data = JSON.parse(text); }
            catch (jsonError) { throw new Error('La respuesta AJAX no es JSON válido. Preview: ' + text.slice(0, 500)); }

            if (!response.ok || !data.ok) throw new Error((data.error || 'No se pudo leer la API.') + '\nMétodo: ' + (data.method || '-') + '\nHTTP: ' + (data.http_code || '-'));
            render(data);
        } catch (error) {
            $('#errorBox').textContent = 'Error: ' + error.message + '\n\nAbre el botón "Debug API" para ver el diagnóstico completo.';
            $('#errorBox').style.display = 'block';
            $('#rankingBody').innerHTML = `<tr><td>No se pudo cargar el ranking.</td></tr>`;
            const debug = $('#debugBox');
            if (debug) debug.textContent = String(error.stack || error.message || error);
        } finally {
            $('#reloadBtn').disabled = false;
            $('#reloadBtn').textContent = '🔄 Actualizar';
        }
    }

    $('#reloadBtn').addEventListener('click', loadRanking);
    $('#searchInput').addEventListener('input', renderTable);
    $('#divisionFilter').addEventListener('change', renderTable);
    $('#onlineFilter').addEventListener('change', renderTable);
    $('#guildFilter').addEventListener('change', renderTable);
    $('#limit').addEventListener('change', renderTable);

    $('#closeModalBtn').addEventListener('click', closeModal);
    $('#playerModalBackdrop').addEventListener('click', (event) => { if (event.target.id === 'playerModalBackdrop') closeModal(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

    renderSidePanels();
    renderTableHead();
    loadRanking();

    const refreshSeconds = Number((state.config.ui || {}).auto_refresh_seconds || 60);
    if (refreshSeconds > 0) setInterval(loadRanking, refreshSeconds * 1000);
</script>
</body>
</html>
