<?php
/**
 * config.php
 * Generado desde Admin Panel el 2026-05-21 06:24:48
 */

return array (
  'api_url' => 'https://s6.jewelmu.com/api/doom.php?token=DOOM_TOKEN_2016_43252',
  'cache_file' => 'D:\\xampp\\htdocs\\test/doom_cache.json',
  'cache_seconds' => 20,
  'site' => 
  array (
    'title' => 'Doom Portal',
    'ranking_title' => 'Doom Clasificatorias',
    'subtitle' => 'Portal competitivo estilo MU Online Season 6 Episodio 3',
    'server_name' => 'JewelMU Season 6 EP3',
    'season_badge' => 'Season 6 Episodio 3',
    'logo' => '',
    'background_image' => '',
    'footer_credit' => 'Creado por ChatGPT OpenAI y Azzlaer para LatinBattle.com',
  ),
  'menu' => 
  array (
    0 => 
    array (
      'emoji' => '🏰',
      'label' => 'INICIO',
      'url' => 'index.php',
    ),
    1 => 
    array (
      'emoji' => '🏆',
      'label' => 'RANKING',
      'url' => 'ranking.php',
    ),
    2 => 
    array (
      'emoji' => '🎬',
      'label' => 'MULTIMEDIA',
      'url' => 'multimedia.php',
    ),
    3 => 
    array (
      'emoji' => '📨',
      'label' => 'CONTACTO',
      'url' => 'contacto.php',
    ),
  ),
  'ui' => 
  array (
    'show_debug_button' => true,
    'show_diagnostics_panel' => true,
    'show_divisions_panel' => true,
    'show_exponential_group_panel' => true,
    'show_auto_refresh_text' => true,
    'show_footer_credit' => true,
    'auto_refresh_seconds' => 60,
  ),
  'portal' => 
  array (
    'show_recent_activity' => true,
    'show_top_mmr' => true,
    'show_countdown' => true,
    'show_news' => true,
    'show_online_players' => true,
    'show_last_duels' => true,
    'recent_activity_limit' => 10,
    'top_mmr_limit' => 10,
    'online_players_limit' => 50,
    'last_duels_limit' => 10,
  ),
  'countdown' => 
  array (
    'enabled' => true,
    'title' => '⚔️ Próxima Batalla',
    'subtitle' => 'Castle Siege',
    'target_datetime' => '2026-06-01 21:00:00',
    'days' => 7,
    'hours' => 0,
    'minutes' => 0,
    'seconds' => 0,
    'timezone' => 'America/Santiago',
    'font_family' => 'Cinzel, Georgia, serif',
    'title_color' => '#fde68a',
    'subtitle_color' => '#ffedd5',
    'number_color' => '#facc15',
    'label_color' => '#d6b28a',
    'glow_color' => 'rgba(250, 204, 21, .55)',
    'background' => 'linear-gradient(135deg, rgba(55,20,13,.95), rgba(127,29,29,.62))',
    'border_color' => 'rgba(250, 204, 21, .35)',
    'background_image' => './assets/countdown/castle_siege.gif',
    'background_size' => 'cover',
    'background_position' => 'center center',
    'background_repeat' => 'no-repeat',
    'background_attachment' => 'scroll',
    'background_opacity' => 0.42,
    'background_blur' => '0px',
    'background_brightness' => 0.82,
    'overlay_color' => 'rgba(0, 0, 0, .55)',
    'overlay_opacity' => 0.65,
    'blend_mode' => 'normal',
    'effects' => 
    array (
      'glow' => true,
      'led' => true,
      'rain' => true,
      'pulse' => true,
    ),
    'finished_text' => '🔥 Castle Siege ha comenzado',
  ),
  'news' => 
  array (
    'enabled' => true,
    'database' => 'sqlite',
    'sqlite_path' => 'D:\\xampp\\htdocs\\test/data/news.sqlite',
    'mysql' => 
    array (
      'host' => 'localhost',
      'port' => 3306,
      'database' => 'mu_portal',
      'username' => 'root',
      'password' => '',
      'charset' => 'utf8mb4',
    ),
    'limit' => 5,
    'fallback_items' => 
    array (
      0 => 
      array (
        'title' => 'Bienvenido al Portal Doom',
        'category' => 'Sistema',
        'emoji' => '🔥',
        'content' => 'El portal está listo para mostrar noticias, ranking, duelos, eventos y actividad competitiva del servidor.',
        'author' => 'Staff',
        'created_at' => '2026-05-20 12:00:00',
      ),
      1 => 
      array (
        'title' => 'Castle Siege se aproxima',
        'category' => 'Evento',
        'emoji' => '⚔️',
        'content' => 'Prepara tu guild, revisa tu MMR y entrena para la próxima batalla del castillo.',
        'author' => 'Game Master',
        'created_at' => '2026-05-20 12:10:00',
      ),
    ),
  ),
  'class_images' => 
  array (
    'Grand Master' => './class/darkwizard.png',
    'Dimension Master' => './class/summoner.png',
    'High Elf' => './class/elf.png',
    'Blade Master' => './class/darkknight.png',
    'Fist Master' => './class/rage.png',
    'Duel Master' => './class/magicgladiator.png',
    'Soul Master' => './class/darkwizard.png',
    'Dark Wizard' => './class/darkwizard.png',
    'Bloody Summoner' => './class/summoner.png',
    'Summoner' => './class/summoner.png',
    'Muse Elf' => './class/elf.png',
    'Elf' => './class/elf.png',
    'Dark Knight' => './class/darkknight.png',
    'Blade Knight' => './class/darkknight.png',
    'Rage Fighter' => './class/rage.png',
    'Magic Gladiator' => './class/magicgladiator.png',
    'Lord Emperor' => './class/darklord.png',
    'Dark Lord' => './class/darklord.png',
  ),
  'class_emojis' => 
  array (
    'Grand Master' => '🧙‍♂️',
    'Dimension Master' => '🌌',
    'High Elf' => '🏹',
    'Blade Master' => '⚔️',
    'Fist Master' => '🥊',
    'Duel Master' => '🛡️',
    'default' => '✨',
  ),
  'table_columns' => 
  array (
    'rank' => true,
    'character' => true,
    'guild' => true,
    'guild_status' => true,
    'guild_priority' => false,
    'class' => true,
    'online' => true,
    'migration' => true,
    'mmr' => true,
    'rank_title' => true,
    'events_count' => true,
    'duels_count' => true,
    'wl' => true,
    'wins_count' => true,
    'monster_kills_count' => false,
    'last_event_date' => true,
    'last_duel_date' => false,
    'division' => true,
    'details' => true,
  ),
  'column_labels' => 
  array (
    'rank' => '#',
    'character' => 'Personaje',
    'guild' => 'Guild',
    'guild_status' => 'Cargo',
    'guild_priority' => 'Prioridad',
    'class' => 'Clase',
    'online' => 'Estado',
    'migration' => 'Migración',
    'mmr' => 'MMR',
    'rank_title' => 'Título',
    'events_count' => 'Eventos',
    'duels_count' => 'Duelos',
    'wl' => 'W/L',
    'wins_count' => 'Wins',
    'monster_kills_count' => 'Monsters',
    'last_event_date' => 'Último evento',
    'last_duel_date' => 'Último duelo',
    'division' => 'División',
    'details' => 'Detalle',
  ),
  'score_fields' => 
  array (
    0 => 'mmr',
    1 => 'score',
    2 => 'points',
    3 => 'puntos',
    4 => 'puntaje',
    5 => 'ranking_points',
    6 => 'rank_points',
    7 => 'wins',
    8 => 'kills',
    9 => 'level',
    10 => 'reset',
    11 => 'resets',
    12 => 'elo',
    13 => 'total',
    14 => 'doom_points',
  ),
  'name_fields' => 
  array (
    0 => 'name',
    1 => 'nombre',
    2 => 'character',
    3 => 'charactername',
    4 => 'char',
    5 => 'charname',
    6 => 'player',
    7 => 'nick',
    8 => 'nickname',
    9 => 'username',
    10 => 'account',
    11 => 'memb___id',
    12 => 'usuario',
    13 => 'personaje',
    14 => 'pj',
  ),
  'divisions' => 
  array (
    0 => 
    array (
      'name' => 'Ancient Legend',
      'emoji' => '👑',
      'max_percentile' => 0.01,
    ),
    1 => 
    array (
      'name' => 'Chaos Master',
      'emoji' => '🔥',
      'max_percentile' => 0.05,
    ),
    2 => 
    array (
      'name' => 'Excellent',
      'emoji' => '💎',
      'max_percentile' => 0.15,
    ),
    3 => 
    array (
      'name' => 'Soul',
      'emoji' => '🔮',
      'max_percentile' => 0.3,
    ),
    4 => 
    array (
      'name' => 'Bless',
      'emoji' => '✨',
      'max_percentile' => 0.5,
    ),
    5 => 
    array (
      'name' => 'Zen Warrior',
      'emoji' => '🪙',
      'max_percentile' => 0.75,
    ),
    6 => 
    array (
      'name' => 'Lorencia Rookie',
      'emoji' => '🛡️',
      'max_percentile' => 1.0,
    ),
  ),
  'admin' => 
  array (
    'enabled' => true,
    'database' => 'sqlite',
    'sqlite_path' => 'D:\\xampp\\htdocs\\test/data/admin.sqlite',
    'mysql' => 
    array (
      'host' => 'localhost',
      'port' => 3306,
      'database' => 'mu_portal',
      'username' => 'root',
      'password' => '',
      'charset' => 'utf8mb4',
    ),
    'default_user' => 'admin',
    'default_password' => 'admin123',
    'session_key' => 'mu_portal_admin_logged_in',
    'session_user_key' => 'mu_portal_admin_user',
  ),
  'multimedia' => 
  array (
    'enabled' => true,
    'database' => 'sqlite',
    'sqlite_path' => 'D:\\xampp\\htdocs\\test/data/social.sqlite',
    'mysql' => 
    array (
      'host' => 'localhost',
      'port' => 3306,
      'database' => 'mu_portal',
      'username' => 'root',
      'password' => '',
      'charset' => 'utf8mb4',
    ),
    'title' => '🎬 Multimedia',
    'subtitle' => 'Galería social de imágenes, videos, eventos y recuerdos del servidor.',
    'grid_columns' => 4,
    'grid_rows' => 4,
    'items_per_page' => 16,
    'allow_guest_view' => true,
    'allow_guest_comments' => true,
    'allow_guest_ratings' => true,
    'allow_html_embed' => true,
    'allow_bbcode' => true,
    'show_comments' => true,
    'show_signatures' => true,
    'show_user_avatar' => true,
    'moderate_comments' => true,
    'default_avatar' => './assets/default-avatar.png',
    'avatar_upload_dir' => 'D:\\xampp\\htdocs\\test/uploads/avatars',
    'avatar_public_path' => './uploads/avatars',
    'media_upload_dir' => 'D:\\xampp\\htdocs\\test/uploads/media',
    'media_public_path' => './uploads/media',
    'fallback_items' => 
    array (
      0 => 
      array (
        'type' => 'image',
        'title' => 'Castle Siege',
        'description' => 'Screenshot destacado del evento Castle Siege.',
        'url' => './assets/countdown/castle_siege.gif',
        'embed_code' => '',
        'author_name' => 'Staff',
        'created_at' => '2026-05-20 18:00:00',
      ),
      1 => 
      array (
        'type' => 'video',
        'title' => 'Trailer del Servidor',
        'description' => 'Puedes pegar aquí código HTML, iframe o BBCode de YouTube/Twitch.',
        'url' => '',
        'embed_code' => '[youtube]https://www.youtube.com/watch?v=dQw4w9WgXcQ[/youtube]',
        'author_name' => 'Game Master',
        'created_at' => '2026-05-20 18:10:00',
      ),
    ),
  ),
  'contact' => 
  array (
    'title' => '📨 Contacto',
    'subtitle' => 'Comunícate con el staff, soporte o comunidad del servidor.',
    'allow_html' => true,
    'allow_bbcode' => true,
    'content' => '<h2>🔥 LatinBattle / JewelMU</h2><p>Agrega aquí información de contacto, Discord, WhatsApp, soporte o formularios externos.</p>',
    'social_buttons' => 
    array (
      0 => 
      array (
        'emoji' => '💬',
        'label' => 'Discord',
        'url' => '#',
        'color' => '#5865F2',
      ),
      1 => 
      array (
        'emoji' => '📘',
        'label' => 'Facebook',
        'url' => '#',
        'color' => '#1877F2',
      ),
      2 => 
      array (
        'emoji' => '▶️',
        'label' => 'YouTube',
        'url' => '#',
        'color' => '#FF0000',
      ),
      3 => 
      array (
        'emoji' => '🟣',
        'label' => 'Twitch',
        'url' => '#',
        'color' => '#9146FF',
      ),
    ),
    'comments_enabled' => true,
  ),
  'theme' => 
  array (
    'font_family' => 'Inter, Segoe UI, Roboto, Arial, sans-serif',
    'heading_font_family' => 'Cinzel, Georgia, serif',
    'body_background' => 'radial-gradient(circle at 15% 8%, rgba(250,204,21,.14), transparent 25rem), radial-gradient(circle at 85% 10%, rgba(220,38,38,.22), transparent 30rem), radial-gradient(circle at 50% 100%, rgba(168,85,247,.12), transparent 32rem), linear-gradient(135deg, #020202, #120807 48%, #050307)',
    'text_color' => '#fff7ed',
    'muted_color' => '#d6b28a',
    'panel_background' => 'linear-gradient(135deg, rgba(18,12,10,.92), rgba(42,25,16,.82))',
    'panel_background_soft' => 'rgba(80, 45, 20, .22)',
    'panel_border_color' => 'rgba(255, 189, 89, .20)',
    'panel_border_strong' => 'rgba(255, 189, 89, .36)',
    'panel_radius' => '24px',
    'panel_shadow' => '0 26px 80px rgba(0,0,0,.58)',
    'header_background' => 'rgba(10, 7, 6, .76)',
    'header_radius' => '24px',
    'gold_color' => '#facc15',
    'orange_color' => '#f97316',
    'red_color' => '#dc2626',
    'green_color' => '#22c55e',
    'blue_color' => '#38bdf8',
    'purple_color' => '#a855f7',
    'menu_link_color' => '#fde68a',
    'menu_link_background' => 'rgba(250,204,21,.06)',
    'menu_link_active_background' => 'linear-gradient(135deg, rgba(250,204,21,.20), rgba(220,38,38,.18))',
    'stat_icon_opacity' => 0.1,
    'dashboard_list_max_height' => '430px',
    'dashboard_list_item_min_height' => '64px',
    'dashboard_scrollbar_color' => '#facc15',
  ),
  'event_schedule' => 
  array (
    'enabled' => false,
    'title' => '📅 Horarios del Servidor',
    'subtitle' => 'Eventos, invasiones y batallas disponibles.',
    'source_url' => 'https://s6.jewelmu.com/horarios',
    'server_timezone' => 'UTC-3',
    'show_source_link' => false,
    'cache_file' => 'D:\\xampp\\htdocs\\test/data/event_schedule_cache.json',
    'cache_seconds' => 300,
    'categories' => 
    array (
      'pvp' => 
      array (
        'enabled' => true,
        'emoji' => '⚔️',
        'title' => 'Invasiones PVP',
        'subtitle' => 'Zonas de batalla',
        'items' => 
        array (
          0 => 
          array (
            'name' => 'PVP Event',
            'time' => 'Consultar web oficial',
            'map' => 'Zona PvP',
            'note' => 'Horario sincronizado con el servidor',
          ),
        ),
      ),
      'events' => 
      array (
        'enabled' => true,
        'emoji' => '🎯',
        'title' => 'Eventos',
        'subtitle' => 'BC / DS / CC / Trivia',
        'items' => 
        array (
          0 => 
          array (
            'name' => 'Blood Castle',
            'time' => 'Repetitivo',
            'map' => 'BC',
            'note' => 'Evento clásico',
          ),
          1 => 
          array (
            'name' => 'Devil Square',
            'time' => 'Repetitivo',
            'map' => 'DS',
            'note' => 'Evento clásico',
          ),
          2 => 
          array (
            'name' => 'Chaos Castle',
            'time' => 'Repetitivo',
            'map' => 'CC',
            'note' => 'Evento clásico',
          ),
        ),
      ),
      'new_land' => 
      array (
        'enabled' => true,
        'emoji' => '🛡️',
        'title' => 'Invasiones para Nuevos y Land',
        'subtitle' => 'Nuevos y Land',
        'items' => 
        array (
          0 => 
          array (
            'name' => 'Invasión Newbies',
            'time' => 'Consultar web oficial',
            'map' => 'Mapas iniciales',
            'note' => 'Pensado para nuevos jugadores',
          ),
        ),
      ),
      'general' => 
      array (
        'enabled' => true,
        'emoji' => '👹',
        'title' => 'Invasiones Generales',
        'subtitle' => 'Boss',
        'items' => 
        array (
          0 => 
          array (
            'name' => 'Boss General',
            'time' => 'Consultar web oficial',
            'map' => 'Global',
            'note' => 'Invasiones generales del servidor',
          ),
        ),
      ),
      'land' => 
      array (
        'enabled' => true,
        'emoji' => '🏰',
        'title' => 'Land / Castle Siege',
        'subtitle' => 'Domingo 21:30 hs',
        'items' => 
        array (
          0 => 
          array (
            'name' => 'Castle Siege',
            'time' => 'Domingo 21:30',
            'map' => 'Valley of Loren',
            'note' => 'Horario fijo del servidor',
          ),
        ),
      ),
    ),
  ),
);
