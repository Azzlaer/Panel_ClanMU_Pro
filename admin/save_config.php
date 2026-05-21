<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Método no permitido.');
    }

    $cfg = admin_load_config_array();
    $section = (string)($_POST['section'] ?? '');

    switch ($section) {
        case 'theme':
            admin_update_nested($cfg, 'theme.font_family', trim((string)$_POST['font_family']));
            admin_update_nested($cfg, 'theme.heading_font_family', trim((string)$_POST['heading_font_family']));
            admin_update_nested($cfg, 'theme.body_background', trim((string)$_POST['body_background']));
            admin_update_nested($cfg, 'theme.text_color', trim((string)$_POST['text_color']));
            admin_update_nested($cfg, 'theme.muted_color', trim((string)$_POST['muted_color']));
            admin_update_nested($cfg, 'theme.panel_background', trim((string)$_POST['panel_background']));
            admin_update_nested($cfg, 'theme.panel_background_soft', trim((string)$_POST['panel_background_soft']));
            admin_update_nested($cfg, 'theme.panel_border_color', trim((string)$_POST['panel_border_color']));
            admin_update_nested($cfg, 'theme.panel_border_strong', trim((string)$_POST['panel_border_strong']));
            admin_update_nested($cfg, 'theme.panel_radius', trim((string)$_POST['panel_radius']));
            admin_update_nested($cfg, 'theme.panel_shadow', trim((string)$_POST['panel_shadow']));
            admin_update_nested($cfg, 'theme.header_background', trim((string)$_POST['header_background']));
            admin_update_nested($cfg, 'theme.header_radius', trim((string)$_POST['header_radius']));
            admin_update_nested($cfg, 'theme.gold_color', trim((string)$_POST['gold_color']));
            admin_update_nested($cfg, 'theme.orange_color', trim((string)$_POST['orange_color']));
            admin_update_nested($cfg, 'theme.red_color', trim((string)$_POST['red_color']));
            admin_update_nested($cfg, 'theme.green_color', trim((string)$_POST['green_color']));
            admin_update_nested($cfg, 'theme.blue_color', trim((string)$_POST['blue_color']));
            admin_update_nested($cfg, 'theme.purple_color', trim((string)$_POST['purple_color']));
            admin_update_nested($cfg, 'theme.menu_link_color', trim((string)$_POST['menu_link_color']));
            admin_update_nested($cfg, 'theme.menu_link_background', trim((string)$_POST['menu_link_background']));
            admin_update_nested($cfg, 'theme.menu_link_active_background', trim((string)$_POST['menu_link_active_background']));
            admin_update_nested($cfg, 'theme.stat_icon_opacity', (float)$_POST['stat_icon_opacity']);
            admin_update_nested($cfg, 'theme.dashboard_list_max_height', trim((string)$_POST['dashboard_list_max_height']));
            admin_update_nested($cfg, 'theme.dashboard_list_item_min_height', trim((string)$_POST['dashboard_list_item_min_height']));
            admin_update_nested($cfg, 'theme.dashboard_scrollbar_color', trim((string)$_POST['dashboard_scrollbar_color']));
            break;

        case 'events':
            admin_update_nested($cfg, 'event_schedule.enabled', admin_get_post_bool('events_enabled'));
            admin_update_nested($cfg, 'event_schedule.title', trim((string)$_POST['events_title']));
            admin_update_nested($cfg, 'event_schedule.subtitle', trim((string)$_POST['events_subtitle']));
            admin_update_nested($cfg, 'event_schedule.source_url', trim((string)$_POST['events_source_url']));
            admin_update_nested($cfg, 'event_schedule.server_timezone', trim((string)$_POST['events_server_timezone']));
            admin_update_nested($cfg, 'event_schedule.show_source_link', admin_get_post_bool('events_show_source_link'));
            admin_update_nested($cfg, 'event_schedule.cache_seconds', max(0, (int)$_POST['events_cache_seconds']));

            $categories = admin_json_decode_field('event_categories_json', $cfg['event_schedule']['categories'] ?? []);
            admin_update_nested($cfg, 'event_schedule.categories', $categories);
            break;

        case 'site':
            admin_update_nested($cfg, 'site.title', trim((string)$_POST['site_title']));
            admin_update_nested($cfg, 'site.ranking_title', trim((string)$_POST['ranking_title']));
            admin_update_nested($cfg, 'site.subtitle', trim((string)$_POST['subtitle']));
            admin_update_nested($cfg, 'site.server_name', trim((string)$_POST['server_name']));
            admin_update_nested($cfg, 'site.season_badge', trim((string)$_POST['season_badge']));
            admin_update_nested($cfg, 'site.logo', trim((string)$_POST['logo']));
            admin_update_nested($cfg, 'site.background_image', trim((string)$_POST['background_image']));
            admin_update_nested($cfg, 'site.footer_credit', trim((string)$_POST['footer_credit']));
            admin_update_nested($cfg, 'menu', admin_json_decode_field('menu_json', $cfg['menu'] ?? []));
            break;

        case 'api':
            admin_update_nested($cfg, 'api_url', trim((string)$_POST['api_url']));
            admin_update_nested($cfg, 'cache_seconds', max(0, (int)$_POST['cache_seconds']));
            break;

        case 'ui':
            $uiKeys = [
                'show_debug_button',
                'show_diagnostics_panel',
                'show_divisions_panel',
                'show_exponential_group_panel',
                'show_auto_refresh_text',
                'show_footer_credit',
            ];

            foreach ($uiKeys as $key) {
                admin_update_nested($cfg, 'ui.' . $key, admin_get_post_bool($key));
            }

            admin_update_nested($cfg, 'ui.auto_refresh_seconds', max(0, (int)$_POST['auto_refresh_seconds']));

            $portalKeys = [
                'show_recent_activity',
                'show_top_mmr',
                'show_countdown',
                'show_news',
                'show_online_players',
                'show_last_duels',
            ];

            foreach ($portalKeys as $key) {
                admin_update_nested($cfg, 'portal.' . $key, admin_get_post_bool('portal_' . $key));
            }

            admin_update_nested($cfg, 'portal.recent_activity_limit', max(1, (int)$_POST['recent_activity_limit']));
            admin_update_nested($cfg, 'portal.top_mmr_limit', max(1, (int)$_POST['top_mmr_limit']));
            admin_update_nested($cfg, 'portal.online_players_limit', max(1, (int)$_POST['online_players_limit']));
            admin_update_nested($cfg, 'portal.last_duels_limit', max(1, (int)$_POST['last_duels_limit']));
            break;

        case 'countdown':
            $fields = [
                'title', 'subtitle', 'target_datetime', 'timezone',
                'font_family', 'title_color', 'subtitle_color', 'number_color',
                'label_color', 'glow_color', 'background', 'border_color',
                'background_image', 'background_size', 'background_position',
                'background_repeat', 'background_attachment', 'background_blur',
                'overlay_color', 'blend_mode', 'finished_text'
            ];

            foreach ($fields as $field) {
                admin_update_nested($cfg, 'countdown.' . $field, trim((string)($_POST[$field] ?? '')));
            }

            admin_update_nested($cfg, 'countdown.enabled', admin_get_post_bool('enabled'));
            admin_update_nested($cfg, 'countdown.days', (int)$_POST['days']);
            admin_update_nested($cfg, 'countdown.hours', (int)$_POST['hours']);
            admin_update_nested($cfg, 'countdown.minutes', (int)$_POST['minutes']);
            admin_update_nested($cfg, 'countdown.seconds', (int)$_POST['seconds']);
            admin_update_nested($cfg, 'countdown.background_opacity', (float)$_POST['background_opacity']);
            admin_update_nested($cfg, 'countdown.background_brightness', (float)$_POST['background_brightness']);
            admin_update_nested($cfg, 'countdown.overlay_opacity', (float)$_POST['overlay_opacity']);

            admin_update_nested($cfg, 'countdown.effects.glow', admin_get_post_bool('effect_glow'));
            admin_update_nested($cfg, 'countdown.effects.led', admin_get_post_bool('effect_led'));
            admin_update_nested($cfg, 'countdown.effects.rain', admin_get_post_bool('effect_rain'));
            admin_update_nested($cfg, 'countdown.effects.pulse', admin_get_post_bool('effect_pulse'));
            break;

        case 'classes':
            admin_update_nested($cfg, 'class_images', admin_json_decode_field('class_images_json', $cfg['class_images'] ?? []));
            admin_update_nested($cfg, 'class_emojis', admin_json_decode_field('class_emojis_json', $cfg['class_emojis'] ?? []));
            admin_update_nested($cfg, 'score_fields', admin_json_decode_field('score_fields_json', $cfg['score_fields'] ?? []));
            admin_update_nested($cfg, 'name_fields', admin_json_decode_field('name_fields_json', $cfg['name_fields'] ?? []));
            admin_update_nested($cfg, 'divisions', admin_json_decode_field('divisions_json', $cfg['divisions'] ?? []));
            break;

        case 'columns':
            $currentColumns = $cfg['table_columns'] ?? [];
            foreach ($currentColumns as $key => $value) {
                $currentColumns[$key] = admin_get_post_bool('column_' . $key);
            }

            admin_update_nested($cfg, 'table_columns', $currentColumns);
            admin_update_nested($cfg, 'column_labels', admin_json_decode_field('column_labels_json', $cfg['column_labels'] ?? []));
            break;

        case 'newsdb':
            admin_update_nested($cfg, 'news.enabled', admin_get_post_bool('news_enabled'));
            admin_update_nested($cfg, 'news.database', trim((string)$_POST['news_database']));
            admin_update_nested($cfg, 'news.sqlite_path', trim((string)$_POST['news_sqlite_path']));
            admin_update_nested($cfg, 'news.limit', max(1, (int)$_POST['news_limit']));
            admin_update_nested($cfg, 'news.mysql.host', trim((string)$_POST['news_mysql_host']));
            admin_update_nested($cfg, 'news.mysql.port', (int)$_POST['news_mysql_port']);
            admin_update_nested($cfg, 'news.mysql.database', trim((string)$_POST['news_mysql_database']));
            admin_update_nested($cfg, 'news.mysql.username', trim((string)$_POST['news_mysql_username']));
            admin_update_nested($cfg, 'news.mysql.password', (string)$_POST['news_mysql_password']);
            admin_update_nested($cfg, 'news.mysql.charset', trim((string)$_POST['news_mysql_charset']));
            admin_update_nested($cfg, 'news.fallback_items', admin_json_decode_field('news_fallback_json', $cfg['news']['fallback_items'] ?? []));
            break;

        case 'multimedia':
            admin_update_nested($cfg, 'multimedia.enabled', admin_get_post_bool('multimedia_enabled'));
            admin_update_nested($cfg, 'multimedia.database', trim((string)$_POST['multimedia_database']));
            admin_update_nested($cfg, 'multimedia.sqlite_path', trim((string)$_POST['multimedia_sqlite_path']));
            admin_update_nested($cfg, 'multimedia.title', trim((string)$_POST['multimedia_title']));
            admin_update_nested($cfg, 'multimedia.subtitle', trim((string)$_POST['multimedia_subtitle']));
            admin_update_nested($cfg, 'multimedia.grid_columns', max(1, min(5, (int)$_POST['grid_columns'])));
            admin_update_nested($cfg, 'multimedia.grid_rows', max(1, min(8, (int)$_POST['grid_rows'])));
            admin_update_nested($cfg, 'multimedia.items_per_page', max(1, (int)$_POST['items_per_page']));
            admin_update_nested($cfg, 'multimedia.allow_guest_view', admin_get_post_bool('allow_guest_view'));
            admin_update_nested($cfg, 'multimedia.allow_guest_comments', admin_get_post_bool('allow_guest_comments'));
            admin_update_nested($cfg, 'multimedia.allow_guest_ratings', admin_get_post_bool('allow_guest_ratings'));
            admin_update_nested($cfg, 'multimedia.allow_html_embed', admin_get_post_bool('allow_html_embed'));
            admin_update_nested($cfg, 'multimedia.allow_bbcode', admin_get_post_bool('allow_bbcode'));
            admin_update_nested($cfg, 'multimedia.show_comments', admin_get_post_bool('show_comments'));
            admin_update_nested($cfg, 'multimedia.show_signatures', admin_get_post_bool('show_signatures'));
            admin_update_nested($cfg, 'multimedia.show_user_avatar', admin_get_post_bool('show_user_avatar'));
            admin_update_nested($cfg, 'multimedia.moderate_comments', admin_get_post_bool('moderate_comments'));
            admin_update_nested($cfg, 'multimedia.default_avatar', trim((string)$_POST['default_avatar']));
            admin_update_nested($cfg, 'multimedia.avatar_upload_dir', trim((string)$_POST['avatar_upload_dir']));
            admin_update_nested($cfg, 'multimedia.avatar_public_path', trim((string)$_POST['avatar_public_path']));
            admin_update_nested($cfg, 'multimedia.media_upload_dir', trim((string)$_POST['media_upload_dir']));
            admin_update_nested($cfg, 'multimedia.media_public_path', trim((string)$_POST['media_public_path']));
            admin_update_nested($cfg, 'multimedia.mysql.host', trim((string)$_POST['multimedia_mysql_host']));
            admin_update_nested($cfg, 'multimedia.mysql.port', (int)$_POST['multimedia_mysql_port']);
            admin_update_nested($cfg, 'multimedia.mysql.database', trim((string)$_POST['multimedia_mysql_database']));
            admin_update_nested($cfg, 'multimedia.mysql.username', trim((string)$_POST['multimedia_mysql_username']));
            admin_update_nested($cfg, 'multimedia.mysql.password', (string)$_POST['multimedia_mysql_password']);
            admin_update_nested($cfg, 'multimedia.mysql.charset', trim((string)$_POST['multimedia_mysql_charset']));
            admin_update_nested($cfg, 'multimedia.fallback_items', admin_json_decode_field('multimedia_fallback_json', $cfg['multimedia']['fallback_items'] ?? []));
            break;

        case 'contact':
            admin_update_nested($cfg, 'contact.title', trim((string)$_POST['contact_title']));
            admin_update_nested($cfg, 'contact.subtitle', trim((string)$_POST['contact_subtitle']));
            admin_update_nested($cfg, 'contact.allow_html', admin_get_post_bool('contact_allow_html'));
            admin_update_nested($cfg, 'contact.allow_bbcode', admin_get_post_bool('contact_allow_bbcode'));
            admin_update_nested($cfg, 'contact.comments_enabled', admin_get_post_bool('contact_comments_enabled'));
            admin_update_nested($cfg, 'contact.content', (string)$_POST['contact_content']);
            admin_update_nested($cfg, 'contact.social_buttons', admin_json_decode_field('contact_social_buttons_json', $cfg['contact']['social_buttons'] ?? []));
            break;

        case 'admin':
            admin_update_nested($cfg, 'admin.enabled', admin_get_post_bool('admin_enabled'));
            admin_update_nested($cfg, 'admin.database', trim((string)$_POST['admin_database']));
            admin_update_nested($cfg, 'admin.sqlite_path', trim((string)$_POST['admin_sqlite_path']));
            admin_update_nested($cfg, 'admin.mysql.host', trim((string)$_POST['admin_mysql_host']));
            admin_update_nested($cfg, 'admin.mysql.port', (int)$_POST['admin_mysql_port']);
            admin_update_nested($cfg, 'admin.mysql.database', trim((string)$_POST['admin_mysql_database']));
            admin_update_nested($cfg, 'admin.mysql.username', trim((string)$_POST['admin_mysql_username']));
            admin_update_nested($cfg, 'admin.mysql.password', (string)$_POST['admin_mysql_password']);
            admin_update_nested($cfg, 'admin.mysql.charset', trim((string)$_POST['admin_mysql_charset']));
            break;

        default:
            throw new RuntimeException('Sección inválida.');
    }

    admin_save_config_array($cfg);
    admin_flash_set('success', 'Configuración guardada correctamente.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#' . urlencode((string)($_POST['section'] ?? 'dashboard')));
exit;
