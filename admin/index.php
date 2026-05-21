<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

$cfg = admin_load_config_array();
$flash = admin_flash_get();
$user = admin_user();

function oldv(array $cfg, string $path, $default = '') {
    $parts = explode('.', $path);
    $value = $cfg;
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function checked($value): string {
    return !empty($value) ? 'checked' : '';
}

$newsItems = admin_news_items();
$mediaItems = admin_media_items();
$tableColumns = $cfg['table_columns'] ?? [];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Admin Panel - Doom Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style><?= admin_css() ?></style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">⚔️</div>
            <div>
                <div class="brand-title">Doom Admin</div>
                <div class="brand-sub">Enterprise Control Panel</div>
            </div>
        </div>

        <nav class="nav">
            <a data-tab="dashboard" class="active">📊 Dashboard</a>
            <a data-tab="site">🏰 Sitio & Menú</a>
            <a data-tab="theme">🎨 Tema Visual</a>
            <a data-tab="events">📅 Horarios</a>
            <a data-tab="api">🔌 API & Cache</a>
            <a data-tab="ui">🧩 Secciones</a>
            <a data-tab="countdown">⚔️ Castle Siege</a>
            <a data-tab="classes">🧙 Clases & Divisiones</a>
            <a data-tab="columns">🏆 Columnas Ranking</a>
            <a data-tab="media">🎬 Multimedia</a>
            <a data-tab="news">📰 Noticias</a>
            <a data-tab="contact">📨 Contacto</a>
            <a data-tab="newsdb">🗄️ DB Noticias</a>
            <a data-tab="security">🔐 Seguridad</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="page-title">
                <h1>⚔️ Sistema de Gestión Empresarial</h1>
                <p>Administra el portal MU Online Season 6 EP3 desde formularios profesionales.</p>
            </div>

            <div class="top-actions">
                <a class="btn secondary" href="../index.php" target="_blank">🏰 Portal</a>
                <a class="btn secondary" href="../ranking.php" target="_blank">🏆 Ranking</a>
                <a class="btn danger" href="logout.php">🚪 Salir</a>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
        <?php endif; ?>

        <section id="dashboard" class="tab-panel active">
            <div class="grid">
                <article class="stat" data-icon="👤">
                    <div class="stat-label">Usuario conectado</div>
                    <div class="stat-value"><?= h($user['username'] ?? 'admin') ?></div>
                </article>
                <article class="stat" data-icon="🗄️">
                    <div class="stat-label">Admin DB</div>
                    <div class="stat-value"><?= h(oldv($cfg, 'admin.database', 'sqlite')) ?></div>
                </article>
                <article class="stat" data-icon="📰">
                    <div class="stat-label">Noticias</div>
                    <div class="stat-value"><?= count($newsItems) ?></div>
                </article>
                <article class="stat" data-icon="⚙️">
                    <div class="stat-label">Config</div>
                    <div class="stat-value">config.php</div>
                </article>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2>🚀 Estado del sistema</h2>
                    <span class="tiny">Panel creado para administración visual del portal</span>
                </div>
                <div class="panel-body">
                    <p class="muted">
                        Este panel modifica <strong>config.php</strong> usando formularios.
                        Cada guardado genera un backup dentro de <code>data/config_backup_YYYYMMDD_HHMMSS.php</code>.
                    </p>
                    <p class="muted">
                        Usuario inicial: <strong>admin</strong> · contraseña inicial: <strong>admin123</strong>.
                        Cambia la contraseña desde la sección Seguridad.
                    </p>
                </div>
            </div>
        </section>


        <section id="theme" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="theme">
                <div class="panel-header">
                    <h2>🎨 Tema visual global</h2>
                    <button class="btn" type="submit">💾 Guardar tema</button>
                </div>
                <div class="panel-body">
                    <p class="muted">Configura colores, fuentes, paneles, bloques, menú, sombras y scroll del dashboard.</p>
                    <div class="form-grid three">
                        <?php
                        $themeFields = [
                            'font_family' => 'Fuente general',
                            'heading_font_family' => 'Fuente títulos',
                            'body_background' => 'Fondo del body',
                            'text_color' => 'Color texto',
                            'muted_color' => 'Color secundario',
                            'panel_background' => 'Fondo paneles',
                            'panel_background_soft' => 'Fondo suave',
                            'panel_border_color' => 'Borde panel',
                            'panel_border_strong' => 'Borde fuerte',
                            'panel_radius' => 'Radio panel',
                            'panel_shadow' => 'Sombra panel',
                            'header_background' => 'Fondo header',
                            'header_radius' => 'Radio header',
                            'gold_color' => 'Dorado',
                            'orange_color' => 'Naranja',
                            'red_color' => 'Rojo',
                            'green_color' => 'Verde',
                            'blue_color' => 'Azul',
                            'purple_color' => 'Morado',
                            'menu_link_color' => 'Color menú',
                            'menu_link_background' => 'Fondo link menú',
                            'menu_link_active_background' => 'Fondo activo menú',
                            'dashboard_list_max_height' => 'Alto máximo listas dashboard',
                            'dashboard_list_item_min_height' => 'Alto mínimo item lista',
                            'dashboard_scrollbar_color' => 'Color scrollbar',
                        ];
                        foreach ($themeFields as $field => $label):
                        ?>
                            <div class="field <?= in_array($field, ['body_background','panel_background','menu_link_active_background'], true) ? 'full' : '' ?>">
                                <label><?= h($label) ?></label>
                                <input name="<?= h($field) ?>" value="<?= h(oldv($cfg, 'theme.' . $field)) ?>">
                            </div>
                        <?php endforeach; ?>
                        <div class="field">
                            <label>Opacidad iconos stats</label>
                            <input type="number" step="0.01" min="0" max="1" name="stat_icon_opacity" value="<?= h(oldv($cfg, 'theme.stat_icon_opacity', 0.10)) ?>">
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="events" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="events">
                <div class="panel-header">
                    <h2>📅 Horarios / Eventos del servidor</h2>
                    <button class="btn" type="submit">💾 Guardar horarios</button>
                </div>
                <div class="panel-body">
                    <div class="switches">
                        <label class="switch">
                            <span>Mostrar bloque de horarios</span>
                            <input type="checkbox" name="events_enabled" value="1" <?= checked(oldv($cfg, 'event_schedule.enabled')) ?>>
                        </label>
                        <label class="switch">
                            <span>Mostrar link a fuente oficial</span>
                            <input type="checkbox" name="events_show_source_link" value="1" <?= checked(oldv($cfg, 'event_schedule.show_source_link')) ?>>
                        </label>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Título</label>
                            <input name="events_title" value="<?= h(oldv($cfg, 'event_schedule.title')) ?>">
                        </div>
                        <div class="field">
                            <label>Zona horaria servidor</label>
                            <input name="events_server_timezone" value="<?= h(oldv($cfg, 'event_schedule.server_timezone')) ?>">
                        </div>
                        <div class="field full">
                            <label>Subtítulo</label>
                            <input name="events_subtitle" value="<?= h(oldv($cfg, 'event_schedule.subtitle')) ?>">
                        </div>
                        <div class="field full">
                            <label>URL fuente oficial</label>
                            <input name="events_source_url" value="<?= h(oldv($cfg, 'event_schedule.source_url')) ?>">
                        </div>
                        <div class="field">
                            <label>Cache segundos</label>
                            <input type="number" name="events_cache_seconds" value="<?= h(oldv($cfg, 'event_schedule.cache_seconds', 300)) ?>">
                        </div>
                    </div>

                    <div class="field full" style="margin-top:14px;">
                        <label>Categorías JSON</label>
                        <textarea name="event_categories_json" style="min-height:360px;"><?= h(json_encode(oldv($cfg, 'event_schedule.categories', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        <span class="tiny">Activa/desactiva categorías como pvp, events, new_land, general y land. Cada una acepta items con name, time, map y note.</span>
                    </div>
                </div>
            </form>
        </section>

        <section id="site" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="site">
                <div class="panel-header">
                    <h2>🏰 Sitio, marca y menú</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>

                <div class="panel-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Título del portal</label>
                            <input name="site_title" value="<?= h(oldv($cfg, 'site.title')) ?>">
                        </div>
                        <div class="field">
                            <label>Título del ranking</label>
                            <input name="ranking_title" value="<?= h(oldv($cfg, 'site.ranking_title')) ?>">
                        </div>
                        <div class="field full">
                            <label>Subtítulo</label>
                            <input name="subtitle" value="<?= h(oldv($cfg, 'site.subtitle')) ?>">
                        </div>
                        <div class="field">
                            <label>Nombre del servidor</label>
                            <input name="server_name" value="<?= h(oldv($cfg, 'site.server_name')) ?>">
                        </div>
                        <div class="field">
                            <label>Badge de temporada</label>
                            <input name="season_badge" value="<?= h(oldv($cfg, 'site.season_badge')) ?>">
                        </div>
                        <div class="field">
                            <label>Logo / imagen</label>
                            <input name="logo" value="<?= h(oldv($cfg, 'site.logo')) ?>">
                        </div>
                        <div class="field">
                            <label>Imagen de fondo global</label>
                            <input name="background_image" value="<?= h(oldv($cfg, 'site.background_image')) ?>">
                        </div>
                        <div class="field full">
                            <label>Créditos / footer</label>
                            <input name="footer_credit" value="<?= h(oldv($cfg, 'site.footer_credit')) ?>">
                        </div>
                        <div class="field full">
                            <label>Menú JSON</label>
                            <textarea name="menu_json"><?= h(json_encode($cfg['menu'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                            <span class="tiny">Puedes agregar, quitar o reordenar enlaces del header.</span>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="api" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="api">
                <div class="panel-header">
                    <h2>🔌 API & Cache</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <div class="form-grid">
                        <div class="field full">
                            <label>URL de API</label>
                            <input name="api_url" value="<?= h($cfg['api_url'] ?? '') ?>">
                        </div>
                        <div class="field">
                            <label>Cache en segundos</label>
                            <input type="number" name="cache_seconds" value="<?= h($cfg['cache_seconds'] ?? 20) ?>">
                        </div>
                        <div class="field">
                            <label>Archivo cache</label>
                            <input value="<?= h($cfg['cache_file'] ?? '') ?>" disabled>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="ui" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="ui">
                <div class="panel-header">
                    <h2>🧩 Secciones visibles</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <h3>Ranking</h3>
                    <div class="switches">
                        <?php
                        $uiKeys = [
                            'show_debug_button' => '🧪 Botón Debug API',
                            'show_diagnostics_panel' => '🧪 Panel Diagnóstico',
                            'show_divisions_panel' => '🎖️ Panel Divisiones',
                            'show_exponential_group_panel' => '📊 Agrupación Exponencial',
                            'show_auto_refresh_text' => '🔄 Texto Auto-refresh',
                            'show_footer_credit' => '📝 Footer Créditos',
                        ];
                        foreach ($uiKeys as $key => $label):
                        ?>
                            <label class="switch">
                                <span><?= h($label) ?></span>
                                <input type="checkbox" name="<?= h($key) ?>" value="1" <?= checked(oldv($cfg, 'ui.' . $key)) ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Auto-refresh segundos</label>
                            <input type="number" name="auto_refresh_seconds" value="<?= h(oldv($cfg, 'ui.auto_refresh_seconds', 60)) ?>">
                        </div>
                    </div>

                    <h3 style="margin-top:22px;">Portal</h3>
                    <div class="switches">
                        <?php
                        $portalKeys = [
                            'show_recent_activity' => '🕒 Actividad Reciente',
                            'show_top_mmr' => '💎 Top MMR',
                            'show_countdown' => '⚔️ Contador Castle Siege',
                            'show_news' => '📰 Noticias',
                            'show_online_players' => '🟢 Jugadores en Línea',
                            'show_last_duels' => '⚔️ Últimos Duelos',
                        ];
                        foreach ($portalKeys as $key => $label):
                        ?>
                            <label class="switch">
                                <span><?= h($label) ?></span>
                                <input type="checkbox" name="portal_<?= h($key) ?>" value="1" <?= checked(oldv($cfg, 'portal.' . $key)) ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Límite Actividad Reciente</label>
                            <input type="number" name="recent_activity_limit" value="<?= h(oldv($cfg, 'portal.recent_activity_limit', 10)) ?>">
                        </div>
                        <div class="field">
                            <label>Límite Top MMR</label>
                            <input type="number" name="top_mmr_limit" value="<?= h(oldv($cfg, 'portal.top_mmr_limit', 10)) ?>">
                        </div>
                        <div class="field">
                            <label>Límite Online</label>
                            <input type="number" name="online_players_limit" value="<?= h(oldv($cfg, 'portal.online_players_limit', 50)) ?>">
                        </div>
                        <div class="field">
                            <label>Límite Últimos Duelos</label>
                            <input type="number" name="last_duels_limit" value="<?= h(oldv($cfg, 'portal.last_duels_limit', 10)) ?>">
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="countdown" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="countdown">
                <div class="panel-header">
                    <h2>⚔️ Castle Siege Countdown</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <div class="switches">
                        <label class="switch">
                            <span>Activar contador</span>
                            <input type="checkbox" name="enabled" value="1" <?= checked(oldv($cfg, 'countdown.enabled')) ?>>
                        </label>
                        <?php foreach (['glow'=>'Glow', 'led'=>'LED Sweep', 'rain'=>'Magic Rain', 'pulse'=>'Pulse Tick'] as $effect => $label): ?>
                            <label class="switch">
                                <span><?= h($label) ?></span>
                                <input type="checkbox" name="effect_<?= h($effect) ?>" value="1" <?= checked(oldv($cfg, 'countdown.effects.' . $effect)) ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Título</label>
                            <input name="title" value="<?= h(oldv($cfg, 'countdown.title')) ?>">
                        </div>
                        <div class="field">
                            <label>Subtítulo</label>
                            <input name="subtitle" value="<?= h(oldv($cfg, 'countdown.subtitle')) ?>">
                        </div>
                        <div class="field">
                            <label>Target datetime</label>
                            <input name="target_datetime" value="<?= h(oldv($cfg, 'countdown.target_datetime')) ?>">
                        </div>
                        <div class="field">
                            <label>Timezone</label>
                            <input name="timezone" value="<?= h(oldv($cfg, 'countdown.timezone')) ?>">
                        </div>
                        <div class="field"><label>Días</label><input type="number" name="days" value="<?= h(oldv($cfg, 'countdown.days', 0)) ?>"></div>
                        <div class="field"><label>Horas</label><input type="number" name="hours" value="<?= h(oldv($cfg, 'countdown.hours', 0)) ?>"></div>
                        <div class="field"><label>Minutos</label><input type="number" name="minutes" value="<?= h(oldv($cfg, 'countdown.minutes', 0)) ?>"></div>
                        <div class="field"><label>Segundos</label><input type="number" name="seconds" value="<?= h(oldv($cfg, 'countdown.seconds', 0)) ?>"></div>
                    </div>

                    <h3>Diseño</h3>
                    <div class="form-grid three">
                        <?php
                        $countFields = [
                            'font_family' => 'Fuente',
                            'title_color' => 'Color título',
                            'subtitle_color' => 'Color subtítulo',
                            'number_color' => 'Color números',
                            'label_color' => 'Color etiquetas',
                            'glow_color' => 'Color glow',
                            'background' => 'Fondo CSS',
                            'border_color' => 'Color borde',
                            'finished_text' => 'Texto finalizado',
                        ];
                        foreach ($countFields as $field => $label):
                        ?>
                            <div class="field <?= $field === 'background' ? 'full' : '' ?>">
                                <label><?= h($label) ?></label>
                                <input name="<?= h($field) ?>" value="<?= h(oldv($cfg, 'countdown.' . $field)) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <h3>Imagen / GIF de fondo</h3>
                    <div class="form-grid three">
                        <?php
                        $bgFields = [
                            'background_image' => 'Ruta imagen/GIF',
                            'background_size' => 'Size: cover/contain/stretch/auto',
                            'background_position' => 'Position',
                            'background_repeat' => 'Repeat',
                            'background_attachment' => 'Attachment',
                            'background_blur' => 'Blur',
                            'overlay_color' => 'Overlay color',
                            'blend_mode' => 'Blend mode',
                        ];
                        foreach ($bgFields as $field => $label):
                        ?>
                            <div class="field">
                                <label><?= h($label) ?></label>
                                <input name="<?= h($field) ?>" value="<?= h(oldv($cfg, 'countdown.' . $field)) ?>">
                            </div>
                        <?php endforeach; ?>

                        <div class="field">
                            <label>Opacidad imagen</label>
                            <input type="number" step="0.01" min="0" max="1" name="background_opacity" value="<?= h(oldv($cfg, 'countdown.background_opacity', 0.42)) ?>">
                        </div>
                        <div class="field">
                            <label>Brillo imagen</label>
                            <input type="number" step="0.01" min="0" max="3" name="background_brightness" value="<?= h(oldv($cfg, 'countdown.background_brightness', 0.82)) ?>">
                        </div>
                        <div class="field">
                            <label>Opacidad overlay</label>
                            <input type="number" step="0.01" min="0" max="1" name="overlay_opacity" value="<?= h(oldv($cfg, 'countdown.overlay_opacity', 0.65)) ?>">
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="classes" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="classes">
                <div class="panel-header">
                    <h2>🧙 Clases, imágenes, campos y divisiones</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Class Images JSON</label>
                            <textarea name="class_images_json"><?= h(json_encode($cfg['class_images'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                        <div class="field">
                            <label>Class Emojis JSON</label>
                            <textarea name="class_emojis_json"><?= h(json_encode($cfg['class_emojis'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                        <div class="field">
                            <label>Score Fields JSON</label>
                            <textarea name="score_fields_json"><?= h(json_encode($cfg['score_fields'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                        <div class="field">
                            <label>Name Fields JSON</label>
                            <textarea name="name_fields_json"><?= h(json_encode($cfg['name_fields'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                        <div class="field full">
                            <label>Divisiones JSON</label>
                            <textarea name="divisions_json"><?= h(json_encode($cfg['divisions'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="columns" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="columns">
                <div class="panel-header">
                    <h2>🏆 Columnas visibles del ranking</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <div class="switches">
                        <?php foreach ($tableColumns as $key => $value): ?>
                            <label class="switch">
                                <span><?= h($key) ?></span>
                                <input type="checkbox" name="column_<?= h($key) ?>" value="1" <?= checked($value) ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="field full" style="margin-top:14px;">
                        <label>Column Labels JSON</label>
                        <textarea name="column_labels_json"><?= h(json_encode($cfg['column_labels'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                    </div>
                </div>
            </form>
        </section>


        <section id="media" class="tab-panel">
            <form method="post" action="media_save.php" class="panel">
                <div class="panel-header">
                    <h2>🎬 Agregar imagen/video</h2>
                    <button class="btn" type="submit">💾 Guardar multimedia</button>
                </div>
                <div class="panel-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Tipo</label>
                            <select name="type">
                                <option value="image">Imagen</option>
                                <option value="video">Video / Embed</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Activo</label>
                            <select name="is_active">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Título</label>
                            <input name="title" required>
                        </div>
                        <div class="field">
                            <label>Autor visible</label>
                            <input name="author_name" value="Staff">
                        </div>
                        <div class="field full">
                            <label>URL imagen / video</label>
                            <input name="url" placeholder="./uploads/media/imagen.jpg o https://youtu.be/...">
                        </div>
                        <div class="field full">
                            <label>Embed Code / BBCode / HTML</label>
                            <textarea name="embed_code" placeholder="[youtube]https://www.youtube.com/watch?v=...[/youtube] o iframe de YouTube/Twitch"></textarea>
                        </div>
                        <div class="field full">
                            <label>Descripción</label>
                            <textarea name="description"></textarea>
                        </div>
                    </div>
                </div>
            </form>

            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="multimedia">
                <div class="panel-header">
                    <h2>⚙️ Configuración Multimedia Social</h2>
                    <button class="btn" type="submit">💾 Guardar configuración</button>
                </div>
                <div class="panel-body">
                    <label class="switch">
                        <span>Multimedia activado</span>
                        <input type="checkbox" name="multimedia_enabled" value="1" <?= checked(oldv($cfg, 'multimedia.enabled')) ?>>
                    </label>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Título</label>
                            <input name="multimedia_title" value="<?= h(oldv($cfg, 'multimedia.title')) ?>">
                        </div>
                        <div class="field">
                            <label>Motor DB</label>
                            <select name="multimedia_database">
                                <option value="sqlite" <?= oldv($cfg, 'multimedia.database') === 'sqlite' ? 'selected' : '' ?>>SQLite</option>
                                <option value="mysql" <?= oldv($cfg, 'multimedia.database') === 'mysql' ? 'selected' : '' ?>>MySQL</option>
                            </select>
                        </div>
                        <div class="field full">
                            <label>Subtítulo</label>
                            <input name="multimedia_subtitle" value="<?= h(oldv($cfg, 'multimedia.subtitle')) ?>">
                        </div>
                        <div class="field">
                            <label>Columnas grid</label>
                            <input type="number" min="1" max="5" name="grid_columns" value="<?= h(oldv($cfg, 'multimedia.grid_columns', 4)) ?>">
                        </div>
                        <div class="field">
                            <label>Filas grid</label>
                            <input type="number" min="1" max="8" name="grid_rows" value="<?= h(oldv($cfg, 'multimedia.grid_rows', 4)) ?>">
                        </div>
                        <div class="field">
                            <label>Items por página</label>
                            <input type="number" name="items_per_page" value="<?= h(oldv($cfg, 'multimedia.items_per_page', 16)) ?>">
                        </div>
                        <div class="field">
                            <label>Avatar por defecto</label>
                            <input name="default_avatar" value="<?= h(oldv($cfg, 'multimedia.default_avatar')) ?>">
                        </div>
                    </div>

                    <h3>Permisos sociales</h3>
                    <div class="switches">
                        <?php
                        $mediaSwitches = [
                            'allow_guest_view' => '👀 Invitados pueden ver',
                            'allow_guest_comments' => '💬 Invitados comentan',
                            'allow_guest_ratings' => '⭐ Invitados puntúan',
                            'allow_html_embed' => '🧩 Permitir HTML/embed',
                            'allow_bbcode' => '🔤 Permitir BBCode',
                            'show_comments' => '💬 Mostrar comentarios',
                            'show_signatures' => '✍️ Mostrar firmas',
                            'show_user_avatar' => '🖼️ Mostrar avatar',
                            'moderate_comments' => '🛡️ Moderar comentarios',
                        ];
                        foreach ($mediaSwitches as $key => $label):
                        ?>
                            <label class="switch">
                                <span><?= h($label) ?></span>
                                <input type="checkbox" name="<?= h($key) ?>" value="1" <?= checked(oldv($cfg, 'multimedia.' . $key)) ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <h3>Rutas</h3>
                    <div class="form-grid">
                        <div class="field"><label>SQLite Path</label><input name="multimedia_sqlite_path" value="<?= h(oldv($cfg, 'multimedia.sqlite_path')) ?>"></div>
                        <div class="field"><label>Avatar Upload Dir</label><input name="avatar_upload_dir" value="<?= h(oldv($cfg, 'multimedia.avatar_upload_dir')) ?>"></div>
                        <div class="field"><label>Avatar Public Path</label><input name="avatar_public_path" value="<?= h(oldv($cfg, 'multimedia.avatar_public_path')) ?>"></div>
                        <div class="field"><label>Media Upload Dir</label><input name="media_upload_dir" value="<?= h(oldv($cfg, 'multimedia.media_upload_dir')) ?>"></div>
                        <div class="field"><label>Media Public Path</label><input name="media_public_path" value="<?= h(oldv($cfg, 'multimedia.media_public_path')) ?>"></div>
                    </div>

                    <h3>MySQL Multimedia</h3>
                    <div class="form-grid three">
                        <div class="field"><label>Host</label><input name="multimedia_mysql_host" value="<?= h(oldv($cfg, 'multimedia.mysql.host')) ?>"></div>
                        <div class="field"><label>Port</label><input type="number" name="multimedia_mysql_port" value="<?= h(oldv($cfg, 'multimedia.mysql.port', 3306)) ?>"></div>
                        <div class="field"><label>Database</label><input name="multimedia_mysql_database" value="<?= h(oldv($cfg, 'multimedia.mysql.database')) ?>"></div>
                        <div class="field"><label>Username</label><input name="multimedia_mysql_username" value="<?= h(oldv($cfg, 'multimedia.mysql.username')) ?>"></div>
                        <div class="field"><label>Password</label><input name="multimedia_mysql_password" value="<?= h(oldv($cfg, 'multimedia.mysql.password')) ?>"></div>
                        <div class="field"><label>Charset</label><input name="multimedia_mysql_charset" value="<?= h(oldv($cfg, 'multimedia.mysql.charset', 'utf8mb4')) ?>"></div>
                    </div>

                    <div class="field full" style="margin-top:14px;">
                        <label>Fallback multimedia JSON</label>
                        <textarea name="multimedia_fallback_json"><?= h(json_encode(oldv($cfg, 'multimedia.fallback_items', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                    </div>
                </div>
            </form>

            <div class="panel">
                <div class="panel-header">
                    <h2>📚 Multimedia existente</h2>
                    <span class="tiny"><?= count($mediaItems) ?> elementos</span>
                </div>
                <div class="panel-body">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tipo</th>
                                    <th>Título</th>
                                    <th>Autor</th>
                                    <th>Fecha</th>
                                    <th>Activo</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!$mediaItems): ?>
                                <tr><td colspan="7">No hay multimedia en la base de datos.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($mediaItems as $item): ?>
                                <tr>
                                    <td><?= h($item['id']) ?></td>
                                    <td><?= h($item['type']) ?></td>
                                    <td>
                                        <strong><?= h($item['title']) ?></strong>
                                        <div class="tiny"><?= h(mb_substr((string)($item['description'] ?? ''), 0, 120)) ?></div>
                                    </td>
                                    <td><?= h($item['display_name'] ?? $item['author_name'] ?? 'Staff') ?></td>
                                    <td><?= h($item['created_at'] ?? '') ?></td>
                                    <td><?= !empty($item['is_active']) ? '✅' : '❌' ?></td>
                                    <td><a class="btn danger" href="media_delete.php?id=<?= h($item['id']) ?>" onclick="return confirm('¿Eliminar multimedia?')">Eliminar</a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="contact">
                <div class="panel-header">
                    <h2>📨 Configuración de Contacto</h2>
                    <button class="btn" type="submit">💾 Guardar contacto</button>
                </div>
                <div class="panel-body">
                    <div class="switches">
                        <label class="switch">
                            <span>Permitir HTML/JS/embed</span>
                            <input type="checkbox" name="contact_allow_html" value="1" <?= checked(oldv($cfg, 'contact.allow_html')) ?>>
                        </label>
                        <label class="switch">
                            <span>Permitir BBCode</span>
                            <input type="checkbox" name="contact_allow_bbcode" value="1" <?= checked(oldv($cfg, 'contact.allow_bbcode')) ?>>
                        </label>
                        <label class="switch">
                            <span>Comentarios en contacto</span>
                            <input type="checkbox" name="contact_comments_enabled" value="1" <?= checked(oldv($cfg, 'contact.comments_enabled')) ?>>
                        </label>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Título</label>
                            <input name="contact_title" value="<?= h(oldv($cfg, 'contact.title')) ?>">
                        </div>
                        <div class="field">
                            <label>Subtítulo</label>
                            <input name="contact_subtitle" value="<?= h(oldv($cfg, 'contact.subtitle')) ?>">
                        </div>
                        <div class="field full">
                            <label>Contenido HTML / JS / BBCode</label>
                            <textarea name="contact_content" style="min-height:260px;"><?= h(oldv($cfg, 'contact.content')) ?></textarea>
                        </div>
                        <div class="field full">
                            <label>Botones sociales JSON</label>
                            <textarea name="contact_social_buttons_json"><?= h(json_encode(oldv($cfg, 'contact.social_buttons', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="news" class="tab-panel">
            <form method="post" action="news_save.php" class="panel">
                <div class="panel-header">
                    <h2>📰 Publicar noticia</h2>
                    <button class="btn" type="submit">💾 Publicar / Guardar</button>
                </div>
                <div class="panel-body">
                    <input type="hidden" name="id" value="0">
                    <div class="form-grid">
                        <div class="field">
                            <label>Título</label>
                            <input name="title" required>
                        </div>
                        <div class="field">
                            <label>Categoría</label>
                            <input name="category" value="General">
                        </div>
                        <div class="field">
                            <label>Emoji</label>
                            <input name="emoji" value="📰">
                        </div>
                        <div class="field">
                            <label>Autor</label>
                            <input name="author" value="<?= h($user['username'] ?? 'Staff') ?>">
                        </div>
                        <div class="field full">
                            <label>Imagen URL/Ruta</label>
                            <input name="image">
                        </div>
                        <div class="field full">
                            <label>Contenido</label>
                            <textarea name="content" required></textarea>
                        </div>
                        <label class="switch full">
                            <span>Noticia activa</span>
                            <input type="checkbox" name="is_active" value="1" checked>
                        </label>
                    </div>
                </div>
            </form>

            <div class="panel">
                <div class="panel-header">
                    <h2>📚 Noticias existentes</h2>
                    <span class="tiny"><?= count($newsItems) ?> registros</span>
                </div>
                <div class="panel-body">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Noticia</th>
                                    <th>Categoría</th>
                                    <th>Autor</th>
                                    <th>Fecha</th>
                                    <th>Activo</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!$newsItems): ?>
                                <tr><td colspan="7">No hay noticias en la base de datos.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($newsItems as $item): ?>
                                <tr>
                                    <td><?= h($item['id']) ?></td>
                                    <td>
                                        <strong><?= h(($item['emoji'] ?? '📰') . ' ' . ($item['title'] ?? '')) ?></strong>
                                        <div class="tiny"><?= h(mb_substr((string)($item['content'] ?? ''), 0, 120)) ?></div>
                                    </td>
                                    <td><?= h($item['category'] ?? '') ?></td>
                                    <td><?= h($item['author'] ?? '') ?></td>
                                    <td><?= h($item['created_at'] ?? '') ?></td>
                                    <td><?= !empty($item['is_active']) ? '✅' : '❌' ?></td>
                                    <td>
                                        <a class="btn danger" href="news_delete.php?id=<?= h($item['id']) ?>" onclick="return confirm('¿Eliminar noticia?')">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="newsdb" class="tab-panel">
            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="newsdb">
                <div class="panel-header">
                    <h2>🗄️ Base de datos de noticias</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <label class="switch">
                        <span>Noticias activadas</span>
                        <input type="checkbox" name="news_enabled" value="1" <?= checked(oldv($cfg, 'news.enabled')) ?>>
                    </label>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Motor</label>
                            <select name="news_database">
                                <option value="sqlite" <?= oldv($cfg, 'news.database') === 'sqlite' ? 'selected' : '' ?>>SQLite</option>
                                <option value="mysql" <?= oldv($cfg, 'news.database') === 'mysql' ? 'selected' : '' ?>>MySQL</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Límite noticias portal</label>
                            <input type="number" name="news_limit" value="<?= h(oldv($cfg, 'news.limit', 5)) ?>">
                        </div>
                        <div class="field full">
                            <label>SQLite Path</label>
                            <input name="news_sqlite_path" value="<?= h(oldv($cfg, 'news.sqlite_path')) ?>">
                        </div>
                        <div class="field"><label>MySQL Host</label><input name="news_mysql_host" value="<?= h(oldv($cfg, 'news.mysql.host')) ?>"></div>
                        <div class="field"><label>MySQL Port</label><input type="number" name="news_mysql_port" value="<?= h(oldv($cfg, 'news.mysql.port', 3306)) ?>"></div>
                        <div class="field"><label>MySQL Database</label><input name="news_mysql_database" value="<?= h(oldv($cfg, 'news.mysql.database')) ?>"></div>
                        <div class="field"><label>MySQL Username</label><input name="news_mysql_username" value="<?= h(oldv($cfg, 'news.mysql.username')) ?>"></div>
                        <div class="field"><label>MySQL Password</label><input name="news_mysql_password" value="<?= h(oldv($cfg, 'news.mysql.password')) ?>"></div>
                        <div class="field"><label>MySQL Charset</label><input name="news_mysql_charset" value="<?= h(oldv($cfg, 'news.mysql.charset', 'utf8mb4')) ?>"></div>
                        <div class="field full">
                            <label>Fallback Noticias JSON</label>
                            <textarea name="news_fallback_json"><?= h(json_encode(oldv($cfg, 'news.fallback_items', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section id="security" class="tab-panel">
            <form method="post" action="password.php" class="panel">
                <div class="panel-header">
                    <h2>🔐 Usuario administrador</h2>
                    <button class="btn" type="submit">🔑 Cambiar contraseña</button>
                </div>
                <div class="panel-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Usuario</label>
                            <input name="username" value="<?= h($user['username'] ?? 'admin') ?>">
                        </div>
                        <div class="field">
                            <label>Nueva contraseña</label>
                            <input name="password" type="password" required>
                        </div>
                    </div>
                </div>
            </form>

            <form method="post" action="save_config.php" class="panel">
                <input type="hidden" name="section" value="admin">
                <div class="panel-header">
                    <h2>🗄️ Base de datos del login admin</h2>
                    <button class="btn" type="submit">💾 Guardar</button>
                </div>
                <div class="panel-body">
                    <label class="switch">
                        <span>Admin Panel activado</span>
                        <input type="checkbox" name="admin_enabled" value="1" <?= checked(oldv($cfg, 'admin.enabled')) ?>>
                    </label>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="field">
                            <label>Motor</label>
                            <select name="admin_database">
                                <option value="sqlite" <?= oldv($cfg, 'admin.database') === 'sqlite' ? 'selected' : '' ?>>SQLite</option>
                                <option value="mysql" <?= oldv($cfg, 'admin.database') === 'mysql' ? 'selected' : '' ?>>MySQL</option>
                            </select>
                        </div>
                        <div class="field full">
                            <label>SQLite Path</label>
                            <input name="admin_sqlite_path" value="<?= h(oldv($cfg, 'admin.sqlite_path')) ?>">
                        </div>
                        <div class="field"><label>MySQL Host</label><input name="admin_mysql_host" value="<?= h(oldv($cfg, 'admin.mysql.host')) ?>"></div>
                        <div class="field"><label>MySQL Port</label><input type="number" name="admin_mysql_port" value="<?= h(oldv($cfg, 'admin.mysql.port', 3306)) ?>"></div>
                        <div class="field"><label>MySQL Database</label><input name="admin_mysql_database" value="<?= h(oldv($cfg, 'admin.mysql.database')) ?>"></div>
                        <div class="field"><label>MySQL Username</label><input name="admin_mysql_username" value="<?= h(oldv($cfg, 'admin.mysql.username')) ?>"></div>
                        <div class="field"><label>MySQL Password</label><input name="admin_mysql_password" value="<?= h(oldv($cfg, 'admin.mysql.password')) ?>"></div>
                        <div class="field"><label>MySQL Charset</label><input name="admin_mysql_charset" value="<?= h(oldv($cfg, 'admin.mysql.charset', 'utf8mb4')) ?>"></div>
                    </div>
                </div>
            </form>
        </section>
    </main>
</div>

<script>
    const tabs = document.querySelectorAll('[data-tab]');
    const panels = document.querySelectorAll('.tab-panel');

    function activateTab(id) {
        tabs.forEach(tab => tab.classList.toggle('active', tab.dataset.tab === id));
        panels.forEach(panel => panel.classList.toggle('active', panel.id === id));
        history.replaceState(null, '', '#' + id);
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => activateTab(tab.dataset.tab));
    });

    const hash = location.hash.replace('#', '');
    if (hash && document.getElementById(hash)) {
        activateTab(hash);
    }
</script>
</body>
</html>
