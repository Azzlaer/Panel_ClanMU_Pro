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
        'background_image' => './assets/countdown/castlesiege.png',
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
];
