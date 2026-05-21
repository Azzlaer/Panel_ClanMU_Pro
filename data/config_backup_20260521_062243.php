<?php
/**
 * config.php
 * Configuración principal del portal Doom Clasificatorias.
 * Temática: MU Online Season 6 Episodio 3.
 */

return [
    /*
    |--------------------------------------------------------------------------
    | API
    |--------------------------------------------------------------------------
    */
    'api_url' => 'https://s6.jewelmu.com/api/doom.php?token=DOOM_TOKEN_2016_43252',
    'cache_file' => __DIR__ . '/doom_cache.json',
    'cache_seconds' => 20,

    /*
    |--------------------------------------------------------------------------
    | Sitio / Portal
    |--------------------------------------------------------------------------
    */
    'site' => [
        'title' => 'Doom Portal',
        'ranking_title' => 'Doom Clasificatorias',
        'subtitle' => 'Portal competitivo estilo MU Online Season 6 Episodio 3',
        'server_name' => 'JewelMU Season 6 EP3',
        'season_badge' => 'Season 6 Episodio 3',
        'logo' => '',
        'background_image' => '',
        'footer_credit' => 'Creado por ChatGPT OpenAI y Azzlaer para LatinBattle.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Menú principal
    |--------------------------------------------------------------------------
    */
    'menu' => [
        ['emoji' => '🏰', 'label' => 'INICIO', 'url' => 'index.php'],
        ['emoji' => '🏆', 'label' => 'RANKING', 'url' => 'ranking.php'],
        ['emoji' => '🎬', 'label' => 'MULTIMEDIA', 'url' => 'multimedia.php'],
        ['emoji' => '📨', 'label' => 'CONTACTO', 'url' => 'contacto.php'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mostrar / ocultar secciones y botones del ranking
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'show_debug_button' => true,
        'show_diagnostics_panel' => true,
        'show_divisions_panel' => true,
        'show_exponential_group_panel' => true,
        'show_auto_refresh_text' => true,
        'show_footer_credit' => true,
        'auto_refresh_seconds' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Portal dashboard
    |--------------------------------------------------------------------------
    */
    'portal' => [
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
    ],

    /*
    |--------------------------------------------------------------------------
    | Contador Castle Siege
    |--------------------------------------------------------------------------
    | Puedes configurar la fecha objetivo directamente o usando días/horas/min/seg.
    | Si target_datetime tiene valor, tiene prioridad.
    |--------------------------------------------------------------------------
    */
    'countdown' => [
        'enabled' => true,
        'title' => '⚔️ Próxima Batalla',
        'subtitle' => 'Castle Siege',
        'target_datetime' => '2026-06-01 21:00:00',

        // Alternativa si no usas target_datetime:
        'days' => 7,
        'hours' => 0,
        'minutes' => 0,
        'seconds' => 0,

        'timezone' => 'America/Santiago',

        // Visual
        'font_family' => 'Cinzel, Georgia, serif',
        'title_color' => '#fde68a',
        'subtitle_color' => '#ffedd5',
        'number_color' => '#facc15',
        'label_color' => '#d6b28a',
        'glow_color' => 'rgba(250, 204, 21, .55)',
        'background' => 'linear-gradient(135deg, rgba(55,20,13,.95), rgba(127,29,29,.62))',
        'border_color' => 'rgba(250, 204, 21, .35)',

        /*
        |--------------------------------------------------------------------------
        | Imagen / GIF de fondo del bloque Castle Siege
        |--------------------------------------------------------------------------
        | background_image: ruta del archivo. Puede ser PNG, JPG, WEBP o GIF.
        | background_size:
        |   cover   = llena el bloque recortando si hace falta.
        |   contain = muestra la imagen completa.
        |   stretch = estira a 100% 100%.
        |   auto    = tamaño original.
        | background_position: center center, top center, bottom center, etc.
        | background_repeat: no-repeat, repeat, repeat-x, repeat-y.
        | background_attachment: scroll o fixed.
        | background_opacity: 0.0 a 1.0.
        | background_blur: ejemplo 0px, 2px, 5px.
        | background_brightness: ejemplo 0.75, 1, 1.2.
        | overlay_color: capa encima de la imagen para mejorar lectura.
        | overlay_opacity: 0.0 a 1.0.
        | blend_mode: normal, multiply, screen, overlay, soft-light, color-dodge.
        |--------------------------------------------------------------------------
        */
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

        // Efectos: glow, led, rain
        'effects' => [
            'glow' => true,
            'led' => true,
            'rain' => true,
            'pulse' => true,
        ],

        'finished_text' => '🔥 Castle Siege ha comenzado',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sistema de noticias
    |--------------------------------------------------------------------------
    | database: sqlite o mysql
    |--------------------------------------------------------------------------
    */
    'news' => [
        'enabled' => true,
        'database' => 'sqlite',

        'sqlite_path' => __DIR__ . '/data/news.sqlite',

        'mysql' => [
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'mu_portal',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
        ],

        'limit' => 5,

        // Si la base está vacía, se muestran estas noticias demo.
        'fallback_items' => [
            [
                'title' => 'Bienvenido al Portal Doom',
                'category' => 'Sistema',
                'emoji' => '🔥',
                'content' => 'El portal está listo para mostrar noticias, ranking, duelos, eventos y actividad competitiva del servidor.',
                'author' => 'Staff',
                'created_at' => '2026-05-20 12:00:00',
            ],
            [
                'title' => 'Castle Siege se aproxima',
                'category' => 'Evento',
                'emoji' => '⚔️',
                'content' => 'Prepara tu guild, revisa tu MMR y entrena para la próxima batalla del castillo.',
                'author' => 'Game Master',
                'created_at' => '2026-05-20 12:10:00',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Imágenes de clases
    |--------------------------------------------------------------------------
    */
    'class_images' => [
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
    ],

    'class_emojis' => [
        'Grand Master' => '🧙‍♂️',
        'Dimension Master' => '🌌',
        'High Elf' => '🏹',
        'Blade Master' => '⚔️',
        'Fist Master' => '🥊',
        'Duel Master' => '🛡️',
        'default' => '✨',
    ],

    /*
    |--------------------------------------------------------------------------
    | Columnas visibles en ranking.php
    |--------------------------------------------------------------------------
    */
    'table_columns' => [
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
    ],

    'column_labels' => [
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
    ],

    'score_fields' => [
        'mmr', 'score', 'points', 'puntos', 'puntaje', 'ranking_points',
        'rank_points', 'wins', 'kills', 'level', 'reset', 'resets',
        'elo', 'total', 'doom_points'
    ],

    'name_fields' => [
        'name', 'nombre', 'character', 'charactername', 'char', 'charname',
        'player', 'nick', 'nickname', 'username', 'account', 'memb___id',
        'usuario', 'personaje', 'pj'
    ],

    'divisions' => [
        ['name' => 'Ancient Legend', 'emoji' => '👑', 'max_percentile' => 0.01],
        ['name' => 'Chaos Master', 'emoji' => '🔥', 'max_percentile' => 0.05],
        ['name' => 'Excellent', 'emoji' => '💎', 'max_percentile' => 0.15],
        ['name' => 'Soul', 'emoji' => '🔮', 'max_percentile' => 0.30],
        ['name' => 'Bless', 'emoji' => '✨', 'max_percentile' => 0.50],
        ['name' => 'Zen Warrior', 'emoji' => '🪙', 'max_percentile' => 0.75],
        ['name' => 'Lorencia Rookie', 'emoji' => '🛡️', 'max_percentile' => 1.00],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel
    |--------------------------------------------------------------------------
    | Login del panel administrativo.
    | database: sqlite o mysql.
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'enabled' => true,
        'database' => 'sqlite',

        'sqlite_path' => __DIR__ . '/data/admin.sqlite',

        'mysql' => [
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'mu_portal',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
        ],

        // Se crea automáticamente si la tabla está vacía.
        // Cambia esta contraseña después del primer login.
        'default_user' => 'admin',
        'default_password' => 'admin123',

        'session_key' => 'mu_portal_admin_logged_in',
        'session_user_key' => 'mu_portal_admin_user',
    ],

    /*
    |--------------------------------------------------------------------------
    | Multimedia Social
    |--------------------------------------------------------------------------
    */
    'multimedia' => [
        'enabled' => true,
        'database' => 'sqlite',
        'sqlite_path' => __DIR__ . '/data/social.sqlite',
        'mysql' => [
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'mu_portal',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
        ],
        'title' => '🎬 Multimedia',
        'subtitle' => 'Galería social de imágenes, videos, eventos y recuerdos del servidor.',
        'grid_columns' => 4,
        'grid_rows' => 4,
        'items_per_page' => 16,
        'allow_guest_view' => true,
        'allow_guest_comments' => false,
        'allow_guest_ratings' => false,
        'allow_html_embed' => true,
        'allow_bbcode' => true,
        'show_comments' => true,
        'show_signatures' => true,
        'show_user_avatar' => true,
        'moderate_comments' => false,
        'default_avatar' => './assets/default-avatar.png',
        'avatar_upload_dir' => __DIR__ . '/uploads/avatars',
        'avatar_public_path' => './uploads/avatars',
        'media_upload_dir' => __DIR__ . '/uploads/media',
        'media_public_path' => './uploads/media',
        'fallback_items' => [
            [
                'type' => 'image',
                'title' => 'Castle Siege',
                'description' => 'Screenshot destacado del evento Castle Siege.',
                'url' => './assets/countdown/castle_siege.gif',
                'embed_code' => '',
                'author_name' => 'Staff',
                'created_at' => '2026-05-20 18:00:00',
            ],
            [
                'type' => 'video',
                'title' => 'Trailer del Servidor',
                'description' => 'Puedes pegar aquí código HTML, iframe o BBCode de YouTube/Twitch.',
                'url' => '',
                'embed_code' => '[youtube]https://www.youtube.com/watch?v=dQw4w9WgXcQ[/youtube]',
                'author_name' => 'Game Master',
                'created_at' => '2026-05-20 18:10:00',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contacto
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'title' => '📨 Contacto',
        'subtitle' => 'Comunícate con el staff, soporte o comunidad del servidor.',
        'allow_html' => true,
        'allow_bbcode' => true,
        'content' => '<h2>🔥 LatinBattle / JewelMU</h2><p>Agrega aquí información de contacto, Discord, WhatsApp, soporte o formularios externos.</p>',
        'social_buttons' => [
            ['emoji' => '💬', 'label' => 'Discord', 'url' => '#', 'color' => '#5865F2'],
            ['emoji' => '📘', 'label' => 'Facebook', 'url' => '#', 'color' => '#1877F2'],
            ['emoji' => '▶️', 'label' => 'YouTube', 'url' => '#', 'color' => '#FF0000'],
            ['emoji' => '🟣', 'label' => 'Twitch', 'url' => '#', 'color' => '#9146FF'],
        ],
        'comments_enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tema visual global
    |--------------------------------------------------------------------------
    | Colores, fuentes, paneles y bloques configurables.
    |--------------------------------------------------------------------------
    */
    'theme' => [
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

        'stat_icon_opacity' => 0.10,

        // Altura de listas deslizables del dashboard.
        'dashboard_list_max_height' => '430px',
        'dashboard_list_item_min_height' => '64px',
        'dashboard_scrollbar_color' => '#facc15',
    ],

    /*
    |--------------------------------------------------------------------------
    | Horarios / Eventos del servidor
    |--------------------------------------------------------------------------
    | Fuente pública: https://s6.jewelmu.com/horarios
    | Si la fuente no expone horarios detallados sin JS, se usan los items manuales.
    |--------------------------------------------------------------------------
    */
    'event_schedule' => [
        'enabled' => true,
        'title' => '📅 Horarios del Servidor',
        'subtitle' => 'Eventos, invasiones y batallas disponibles.',
        'source_url' => 'https://s6.jewelmu.com/horarios',
        'server_timezone' => 'UTC-3',
        'show_source_link' => true,
        'cache_file' => __DIR__ . '/data/event_schedule_cache.json',
        'cache_seconds' => 300,

        'categories' => [
            'pvp' => [
                'enabled' => true,
                'emoji' => '⚔️',
                'title' => 'Invasiones PVP',
                'subtitle' => 'Zonas de batalla',
                'items' => [
                    ['name' => 'PVP Event', 'time' => 'Consultar web oficial', 'map' => 'Zona PvP', 'note' => 'Horario sincronizado con el servidor'],
                ],
            ],
            'events' => [
                'enabled' => true,
                'emoji' => '🎯',
                'title' => 'Eventos',
                'subtitle' => 'BC / DS / CC / Trivia',
                'items' => [
                    ['name' => 'Blood Castle', 'time' => 'Repetitivo', 'map' => 'BC', 'note' => 'Evento clásico'],
                    ['name' => 'Devil Square', 'time' => 'Repetitivo', 'map' => 'DS', 'note' => 'Evento clásico'],
                    ['name' => 'Chaos Castle', 'time' => 'Repetitivo', 'map' => 'CC', 'note' => 'Evento clásico'],
                ],
            ],
            'new_land' => [
                'enabled' => true,
                'emoji' => '🛡️',
                'title' => 'Invasiones para Nuevos y Land',
                'subtitle' => 'Nuevos y Land',
                'items' => [
                    ['name' => 'Invasión Newbies', 'time' => 'Consultar web oficial', 'map' => 'Mapas iniciales', 'note' => 'Pensado para nuevos jugadores'],
                ],
            ],
            'general' => [
                'enabled' => true,
                'emoji' => '👹',
                'title' => 'Invasiones Generales',
                'subtitle' => 'Boss',
                'items' => [
                    ['name' => 'Boss General', 'time' => 'Consultar web oficial', 'map' => 'Global', 'note' => 'Invasiones generales del servidor'],
                ],
            ],
            'land' => [
                'enabled' => true,
                'emoji' => '🏰',
                'title' => 'Land / Castle Siege',
                'subtitle' => 'Domingo 21:30 hs',
                'items' => [
                    ['name' => 'Castle Siege', 'time' => 'Domingo 21:30', 'map' => 'Valley of Loren', 'note' => 'Horario fijo del servidor'],
                ],
            ],
        ],
    ],
];
