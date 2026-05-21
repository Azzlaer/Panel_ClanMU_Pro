<?php
/**
 * common.php
 * Funciones compartidas por index.php y ranking.php
 */

declare(strict_types=1);

/**
 * Inicia la sesión antes de cualquier salida HTML.
 * Evita el warning:
 * session_start(): Session cannot be started after headers have already been sent.
 */
function portal_session_start(): void {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

portal_session_start();

$configPath = __DIR__ . '/config.php';
$config = is_file($configPath) ? require $configPath : [];

function cfg(string $key, $default = null) {
    global $config;
    $parts = explode('.', $key);
    $value = $config;
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function respond_json($payload, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

function is_assoc_array(array $array): bool {
    return array_keys($array) !== range(0, count($array) - 1);
}

function normalize_key(string $key): string {
    return strtolower(str_replace([' ', '-', '_', '.', ':'], '', trim($key)));
}

function first_existing_key(array $row, array $candidates): ?string {
    $map = [];
    foreach ($row as $key => $_) {
        $map[normalize_key((string)$key)] = (string)$key;
    }
    foreach ($candidates as $candidate) {
        $normalized = normalize_key((string)$candidate);
        if (isset($map[$normalized])) return $map[$normalized];
    }
    return null;
}

function get_field(array $row, array $keys, $default = null) {
    $key = first_existing_key($row, $keys);
    return $key !== null ? ($row[$key] ?? $default) : $default;
}

function fetch_with_curl(string $url, bool $verifyPeer = true): array {
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'body' => null, 'http_code' => 0, 'error' => 'cURL no está habilitado en PHP.', 'method' => 'curl_unavailable'];
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => $verifyPeer,
        CURLOPT_SSL_VERIFYHOST => $verifyPeer ? 2 : 0,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'Mozilla/5.0 MUOnlineDoomPortal/5.0',
        CURLOPT_HTTPHEADER => ['Accept: application/json,text/plain,*/*', 'Cache-Control: no-cache', 'Pragma: no-cache'],
    ]);

    $body = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = $body === false ? curl_error($ch) : null;
    curl_close($ch);

    return [
        'ok' => $body !== false && $body !== null && trim((string)$body) !== '',
        'body' => $body,
        'http_code' => $httpCode,
        'error' => $error,
        'method' => $verifyPeer ? 'curl_ssl_verify_on' : 'curl_ssl_verify_off'
    ];
}

function fetch_with_file_get_contents(string $url): array {
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 20,
            'header' => "Accept: application/json,text/plain,*/*\r\nUser-Agent: Mozilla/5.0 MUOnlineDoomPortal/5.0\r\nCache-Control: no-cache\r\nPragma: no-cache\r\n",
            'ignore_errors' => true,
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    ]);

    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $httpCode = 0;

    foreach ($headers as $header) {
        if (preg_match('/HTTP\/\S+\s+(\d+)/', $header, $m)) {
            $httpCode = (int)$m[1];
            break;
        }
    }

    return [
        'ok' => $body !== false && trim((string)$body) !== '',
        'body' => $body,
        'http_code' => $httpCode,
        'error' => $body === false ? 'file_get_contents no pudo leer la URL.' : null,
        'method' => 'file_get_contents_ssl_relaxed'
    ];
}

function fetch_api(): array {
    $apiUrl = (string)cfg('api_url', '');
    $cacheFile = (string)cfg('cache_file', __DIR__ . '/doom_cache.json');
    $cacheSeconds = (int)cfg('cache_seconds', 20);
    $cachedRaw = null;

    if (is_file($cacheFile)) {
        $cache = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cache) && isset($cache['created_at'], $cache['raw'])) {
            $cachedRaw = $cache['raw'];
            if (time() - (int)$cache['created_at'] <= $cacheSeconds) {
                return ['ok' => true, 'from_cache' => true, 'http_code' => 200, 'raw' => $cache['raw'], 'raw_body_preview' => null, 'method' => 'cache', 'error' => null, 'attempts' => []];
            }
        }
    }

    $attempts = [];
    $attempts[] = fetch_with_curl($apiUrl, true);
    if (!$attempts[count($attempts) - 1]['ok']) $attempts[] = fetch_with_curl($apiUrl, false);
    if (!$attempts[count($attempts) - 1]['ok']) $attempts[] = fetch_with_file_get_contents($apiUrl);

    $selected = null;
    foreach ($attempts as $attempt) {
        if ($attempt['ok']) {
            $selected = $attempt;
            break;
        }
    }

    if ($selected === null) {
        return ['ok' => false, 'from_cache' => false, 'http_code' => 0, 'raw' => $cachedRaw, 'raw_body_preview' => null, 'method' => 'none', 'error' => 'No se pudo leer la API con cURL ni con file_get_contents.', 'attempts' => $attempts];
    }

    $body = trim((string)$selected['body']);
    $body = preg_replace('/^\xEF\xBB\xBF/', '', $body);
    $decoded = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        $startObject = strpos($body, '{');
        $startArray = strpos($body, '[');
        $starts = array_filter([$startObject, $startArray], static fn($v) => $v !== false);
        $start = $starts ? min($starts) : false;
        if ($start !== false) {
            $candidate = substr($body, $start);
            $decoded = json_decode($candidate, true);
        }
    }

    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['ok' => false, 'from_cache' => false, 'http_code' => $selected['http_code'], 'raw' => $cachedRaw, 'raw_body_preview' => mb_substr($body, 0, 2000), 'method' => $selected['method'], 'error' => 'La API respondió, pero PHP no pudo decodificar JSON: ' . json_last_error_msg(), 'attempts' => $attempts];
    }

    @file_put_contents($cacheFile, json_encode(['created_at' => time(), 'raw' => $decoded], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    return ['ok' => true, 'from_cache' => false, 'http_code' => $selected['http_code'], 'raw' => $decoded, 'raw_body_preview' => mb_substr($body, 0, 2000), 'method' => $selected['method'], 'error' => null, 'attempts' => $attempts];
}

function score_list_candidate(array $list): int {
    $score = 0;
    foreach ($list as $item) {
        if (is_array($item)) {
            $score += 5;
            if (first_existing_key($item, cfg('name_fields', []))) $score += 6;
            if (first_existing_key($item, cfg('score_fields', []))) $score += 6;
            if (isset($item['events']) && is_array($item['events'])) $score += 4;
            if (isset($item['duels']) && is_array($item['duels'])) $score += 4;
            if (isset($item['guild'])) $score += 2;
            if (isset($item['class'])) $score += 2;
        }
    }
    return $score + count($list);
}

function find_best_list_recursive($node, string $path = '$'): array {
    $best = ['rows' => [], 'path' => null, 'score' => 0];
    if (!is_array($node)) return $best;

    if (!is_assoc_array($node)) {
        $candidateScore = score_list_candidate($node);
        if ($candidateScore > $best['score']) $best = ['rows' => $node, 'path' => $path, 'score' => $candidateScore];
    } else {
        $numericValues = 0;
        foreach ($node as $value) if (is_numeric($value)) $numericValues++;
        if ($numericValues >= 2) {
            $rows = [];
            foreach ($node as $name => $value) {
                if (is_numeric($value)) $rows[] = ['name' => (string)$name, 'score' => (float)$value];
            }
            $candidateScore = score_list_candidate($rows) + 10;
            if ($candidateScore > $best['score']) $best = ['rows' => $rows, 'path' => $path . ' {map:name=>score}', 'score' => $candidateScore];
        }
    }

    foreach ($node as $key => $value) {
        if (is_array($value)) {
            $child = find_best_list_recursive($value, $path . '.' . (string)$key);
            if ($child['score'] > $best['score']) $best = $child;
        }
    }
    return $best;
}

function to_number($value): float {
    if (is_numeric($value)) return (float)$value;
    if (is_string($value)) {
        $value = str_replace(',', '.', $value);
        $clean = preg_replace('/[^0-9\.\-]/', '', $value);
        return is_numeric($clean) ? (float)$clean : 0.0;
    }
    return 0.0;
}

function detect_score_key(array $rows): ?string {
    foreach ($rows as $row) {
        if (!is_array($row)) continue;
        $preferred = first_existing_key($row, cfg('score_fields', []));
        if ($preferred !== null) return $preferred;

        $bestKey = null;
        $bestValue = null;
        foreach ($row as $key => $value) {
            if (!is_numeric($value) && !(is_string($value) && preg_match('/^[0-9\.,\-]+$/', trim($value)))) continue;
            if (preg_match('/id|guid|serial|date|time|ip|class|type|map|priority|online/i', (string)$key)) continue;
            $num = to_number($value);
            if ($bestKey === null || $num > $bestValue) {
                $bestKey = (string)$key;
                $bestValue = $num;
            }
        }
        if ($bestKey !== null) return $bestKey;
    }
    return null;
}

function detect_name_key(array $rows): ?string {
    foreach ($rows as $row) {
        if (!is_array($row)) continue;
        $preferred = first_existing_key($row, cfg('name_fields', []));
        if ($preferred !== null) return $preferred;

        foreach ($row as $key => $value) {
            if (!is_string($value) || trim($value) === '' || is_numeric($value)) continue;
            if (preg_match('/date|time|ip|token|password|pass|email|mail|guild|class|status/i', (string)$key)) continue;
            return (string)$key;
        }
    }
    return null;
}

function exponential_bucket(float $score): array {
    if ($score <= 0) return ['key' => '0', 'label' => '0', 'min' => 0, 'max' => 0];
    $power = (int) floor(log($score, 2));
    $min = (int) pow(2, $power);
    $max = (int) pow(2, $power + 1) - 1;
    return ['key' => $min . '-' . $max, 'label' => number_format($min, 0, ',', '.') . ' - ' . number_format($max, 0, ',', '.'), 'min' => $min, 'max' => $max];
}

function division_by_percentile(int $position, int $total): array {
    $divisions = cfg('divisions', []);
    if ($total <= 0 || empty($divisions)) return ['name' => 'Sin división', 'emoji' => '❔'];

    $p = $position / $total;
    foreach ($divisions as $division) {
        if ($p <= (float)($division['max_percentile'] ?? 1)) {
            return ['name' => (string)($division['name'] ?? 'División'), 'emoji' => (string)($division['emoji'] ?? '✨')];
        }
    }

    $last = end($divisions);
    return ['name' => (string)($last['name'] ?? 'División'), 'emoji' => (string)($last['emoji'] ?? '✨')];
}

function last_date_from_list($list): ?string {
    if (!is_array($list) || empty($list)) return null;
    $dates = [];
    foreach ($list as $item) {
        if (is_array($item) && !empty($item['date'])) $dates[] = (string)$item['date'];
    }
    if (!$dates) return null;
    rsort($dates);
    return $dates[0];
}

function class_asset(string $class): array {
    $images = cfg('class_images', []);
    $emojis = cfg('class_emojis', []);
    return [
        'image' => $images[$class] ?? '',
        'emoji' => $emojis[$class] ?? ($emojis['default'] ?? '✨'),
    ];
}

function make_player(array $row, int $index, ?string $scoreKey, ?string $nameKey): array {
    $events = isset($row['events']) && is_array($row['events']) ? $row['events'] : [];
    $duels = isset($row['duels']) && is_array($row['duels']) ? $row['duels'] : [];
    $monsterKills = isset($row['monster_kills']) && is_array($row['monster_kills']) ? $row['monster_kills'] : [];
    $wins = isset($row['wins']) && is_array($row['wins']) ? $row['wins'] : [];

    $duelWins = 0;
    $duelLoses = 0;
    $mmrChangeTotal = 0;
    foreach ($duels as $duel) {
        $result = strtolower((string)($duel['result'] ?? ''));
        if ($result === 'win') $duelWins++;
        if ($result === 'lose' || $result === 'loss') $duelLoses++;
        $mmrChangeTotal += to_number($duel['mmr_change'] ?? 0);
    }

    $score = $scoreKey !== null ? to_number($row[$scoreKey] ?? 0) : 0;
    $name = $nameKey !== null ? trim((string)($row[$nameKey] ?? 'Jugador ' . ($index + 1))) : 'Jugador ' . ($index + 1);

    $guild = (string)get_field($row, ['guild', 'guild_name', 'guildname', 'clan'], '-');
    $guildStatus = (string)get_field($row, ['guild_status', 'guildstatus', 'guild_rank', 'guildrank'], '-');
    $guildPriority = to_number(get_field($row, ['guild_priority', 'guildpriority'], 0));
    $class = (string)get_field($row, ['class', 'character_class', 'char_class', 'raza'], '-');
    $online = (int)to_number(get_field($row, ['online', 'is_online', 'isonline'], 0));
    $migration = (string)get_field($row, ['migration', 'migracion'], '-');
    $rankTitle = (string)get_field($row, ['rank_title', 'ranktitle', 'title', 'titulo'], '-');
    $mmr = to_number(get_field($row, ['mmr', 'elo', 'score', 'points'], $score));
    $classAsset = class_asset($class);

    return [
        'rank' => 0,
        'name' => $name !== '' ? $name : 'Jugador ' . ($index + 1),
        'score' => $score,
        'mmr' => $mmr,
        'guild' => $guild !== '' ? $guild : '-',
        'guild_status' => $guildStatus !== '' ? $guildStatus : '-',
        'guild_priority' => $guildPriority,
        'class' => $class !== '' ? $class : '-',
        'class_image' => $classAsset['image'],
        'class_emoji' => $classAsset['emoji'],
        'online' => $online,
        'migration' => $migration !== '' ? $migration : '-',
        'rank_title' => $rankTitle !== '' ? $rankTitle : '-',
        'events_count' => count($events),
        'duels_count' => count($duels),
        'duel_wins' => $duelWins,
        'duel_loses' => $duelLoses,
        'monster_kills_count' => count($monsterKills),
        'wins_count' => count($wins),
        'mmr_change_total' => $mmrChangeTotal,
        'last_event_date' => last_date_from_list($events),
        'last_duel_date' => last_date_from_list($duels),
        'last_win_date' => last_date_from_list($wins),
        'bucket' => exponential_bucket($score),
        'events' => $events,
        'duels' => $duels,
        'monster_kills' => $monsterKills,
        'wins' => $wins,
        'raw' => $row,
    ];
}

function make_payload(bool $debug = false): array {
    $api = fetch_api();

    if (!$api['ok'] && $api['raw'] === null) {
        return ['ok' => false, 'error' => $api['error'], 'http_code' => $api['http_code'], 'method' => $api['method'], 'attempts' => $api['attempts'], 'raw_body_preview' => $api['raw_body_preview']];
    }

    $best = find_best_list_recursive($api['raw']);
    $rows = array_values(array_filter($best['rows'], 'is_array'));

    $scoreKey = detect_score_key($rows);
    $nameKey = detect_name_key($rows);

    $players = [];
    foreach ($rows as $index => $row) $players[] = make_player($row, $index, $scoreKey, $nameKey);

    usort($players, static fn($a, $b) => $b['score'] <=> $a['score']);

    $total = count($players);
    foreach ($players as $i => &$player) {
        $division = division_by_percentile($i + 1, $total);
        $player['rank'] = $i + 1;
        $player['division'] = $division['name'];
        $player['division_emoji'] = $division['emoji'];
    }
    unset($player);

    $buckets = [];
    foreach ($players as $player) {
        $key = $player['bucket']['key'];
        if (!isset($buckets[$key])) $buckets[$key] = ['key' => $key, 'label' => $player['bucket']['label'], 'min' => $player['bucket']['min'], 'max' => $player['bucket']['max'], 'count' => 0, 'top_score' => 0];
        $buckets[$key]['count']++;
        $buckets[$key]['top_score'] = max($buckets[$key]['top_score'], $player['score']);
    }
    uasort($buckets, static fn($a, $b) => $a['min'] <=> $b['min']);

    $divisions = [];
    foreach ($players as $player) {
        $division = $player['division'];
        if (!isset($divisions[$division])) $divisions[$division] = ['name' => $division, 'emoji' => $player['division_emoji'], 'count' => 0, 'top_score' => 0];
        $divisions[$division]['count']++;
        $divisions[$division]['top_score'] = max($divisions[$division]['top_score'], $player['score']);
    }

    $onlineCount = count(array_filter($players, static fn($p) => (int)$p['online'] === 1));
    $totalDuels = array_sum(array_column($players, 'duels_count'));
    $totalEvents = array_sum(array_column($players, 'events_count'));
    $totalWins = array_sum(array_column($players, 'wins_count'));

    $payload = [
        'ok' => true,
        'from_cache' => $api['from_cache'],
        'http_code' => $api['http_code'],
        'method' => $api['method'],
        'generated_at' => date('Y-m-d H:i:s'),
        'detected' => ['score_key' => $scoreKey, 'name_key' => $nameKey, 'rows_path' => $best['path'], 'rows_score' => $best['score'], 'total_rows' => $total],
        'summary' => ['total_players' => $total, 'online_players' => $onlineCount, 'total_events' => $totalEvents, 'total_duels' => $totalDuels, 'total_wins' => $totalWins, 'best_score' => $players[0]['score'] ?? 0, 'best_player' => $players[0]['name'] ?? null, 'average_score' => $total ? array_sum(array_column($players, 'score')) / $total : 0],
        'players' => $players,
        'buckets' => array_values($buckets),
        'divisions' => array_values($divisions),
        'client_config' => ['site' => cfg('site', []), 'ui' => cfg('ui', []), 'portal' => cfg('portal', []), 'countdown' => cfg('countdown', []), 'table_columns' => cfg('table_columns', []), 'column_labels' => cfg('column_labels', [])],
    ];

    if ($debug) {
        $payload['debug'] = [
            'api_url' => cfg('api_url'),
            'raw_body_preview' => $api['raw_body_preview'],
            'attempts' => array_map(static function ($attempt) {
                return ['method' => $attempt['method'], 'ok' => $attempt['ok'], 'http_code' => $attempt['http_code'], 'error' => $attempt['error'], 'body_preview' => isset($attempt['body']) && is_string($attempt['body']) ? mb_substr($attempt['body'], 0, 500) : null];
            }, $api['attempts']),
            'raw_json' => $api['raw'],
            'sample_rows' => array_slice($rows, 0, 5),
        ];
    }

    return $payload;
}

function get_countdown_target(): string {
    $tzName = (string)cfg('countdown.timezone', 'America/Santiago');
    $tz = new DateTimeZone($tzName);
    $target = trim((string)cfg('countdown.target_datetime', ''));

    if ($target !== '') {
        try {
            return (new DateTime($target, $tz))->format(DateTimeInterface::ATOM);
        } catch (Throwable $e) {}
    }

    $now = new DateTime('now', $tz);
    $now->modify('+' . (int)cfg('countdown.days', 0) . ' days');
    $now->modify('+' . (int)cfg('countdown.hours', 0) . ' hours');
    $now->modify('+' . (int)cfg('countdown.minutes', 0) . ' minutes');
    $now->modify('+' . (int)cfg('countdown.seconds', 0) . ' seconds');
    return $now->format(DateTimeInterface::ATOM);
}

function news_pdo(): ?PDO {
    $driver = (string)cfg('news.database', 'sqlite');
    try {
        if ($driver === 'mysql') {
            $m = cfg('news.mysql', []);
            $dsn = 'mysql:host=' . ($m['host'] ?? 'localhost') . ';port=' . ($m['port'] ?? 3306) . ';dbname=' . ($m['database'] ?? '') . ';charset=' . ($m['charset'] ?? 'utf8mb4');
            return new PDO($dsn, (string)($m['username'] ?? 'root'), (string)($m['password'] ?? ''), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        }

        $path = (string)cfg('news.sqlite_path', __DIR__ . '/data/news.sqlite');
        $dir = dirname($path);
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $pdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $pdo->exec("CREATE TABLE IF NOT EXISTS news (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(80) DEFAULT 'General',
            emoji VARCHAR(16) DEFAULT '📰',
            content TEXT NOT NULL,
            author VARCHAR(80) DEFAULT 'Staff',
            image VARCHAR(255) DEFAULT '',
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        return $pdo;
    } catch (Throwable $e) {
        return null;
    }
}

function get_news_items(): array {
    if (!cfg('news.enabled', true)) return [];
    $limit = (int)cfg('news.limit', 5);
    $pdo = news_pdo();

    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT id, title, category, emoji, content, author, image, created_at FROM news WHERE is_active = 1 ORDER BY created_at DESC LIMIT " . max(1, $limit));
            $items = $stmt->fetchAll();
            if ($items) return $items;
        } catch (Throwable $e) {}
    }

    return array_slice(cfg('news.fallback_items', []), 0, $limit);
}

function render_menu(string $active): string {
    portal_session_start();

    $items = cfg('menu', []);
    $user = $_SESSION['social_user'] ?? null;
    $current = strtoupper($active);

    $html = '<div class="header-nav-wrap">';
    $html .= '<nav class="top-menu">';

    foreach ($items as $item) {
        $label = (string)($item['label'] ?? '');
        $url = (string)($item['url'] ?? '#');
        $emoji = (string)($item['emoji'] ?? '');
        $class = $current === strtoupper($label) ? 'active' : '';
        $html .= '<a class="' . $class . '" href="' . h($url) . '"><span>' . h($emoji) . '</span>' . h($label) . '</a>';
    }

    $html .= '</nav>';

    $html .= '<div class="account-menu">';

    if (is_array($user)) {
        $avatar = trim((string)($user['avatar'] ?? ''));
        if ($avatar === '') {
            $avatar = (string)cfg('multimedia.default_avatar', './assets/default-avatar.png');
        }

        $display = (string)($user['display_name'] ?? $user['username'] ?? 'Usuario');
        $username = (string)($user['username'] ?? '');

        $html .= '<a class="account-chip logged" href="user_panel.php" title="Mi perfil">';
        $html .= '<span class="account-avatar"><img src="' . h($avatar) . '" alt="" onerror="this.parentElement.innerHTML=\'👤\'"></span>';
        $html .= '<span class="account-text"><strong>' . h($display) . '</strong><small>@' . h($username) . '</small></span>';
        $html .= '</a>';
        $html .= '<a class="account-btn profile" href="user_panel.php">⚙️ Perfil</a>';
        $html .= '<a class="account-btn logout" href="user_logout.php">🚪 Salir</a>';
    } else {
        $html .= '<a class="account-btn login" href="user_login.php">🔐 Login</a>';
        $html .= '<a class="account-btn register" href="user_register.php">📝 Crear cuenta</a>';
    }

    $html .= '</div>';
    $html .= '</div>';

    return $html;
}

function base_styles(): string {
    $css = <<<'CSS'
        :root {
            --bg: #050307;
            --panel: rgba(18, 12, 10, .90);
            --panel-2: rgba(34, 22, 16, .86);
            --panel-soft: <?=THEME_PANEL_SOFT?>;
            --border: <?=THEME_BORDER?>;
            --border-strong: <?=THEME_BORDER_STRONG?>;
            --text: <?=THEME_TEXT?>;
            --muted: <?=THEME_MUTED?>;
            --gold: <?=THEME_GOLD?>;
            --orange: <?=THEME_ORANGE?>;
            --red: <?=THEME_RED?>;
            --green: <?=THEME_GREEN?>;
            --blue: <?=THEME_BLUE?>;
            --purple: <?=THEME_PURPLE?>;
            --shadow: <?=THEME_SHADOW?>;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 8%, rgba(250,204,21,.14), transparent 25rem),
                radial-gradient(circle at 85% 10%, rgba(220,38,38,.22), transparent 30rem),
                radial-gradient(circle at 50% 100%, rgba(168,85,247,.12), transparent 32rem),
                linear-gradient(135deg, #020202, #120807 48%, #050307);
            min-height: 100vh;
            font-family: Inter, Segoe UI, Roboto, Arial, sans-serif;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: linear-gradient(to bottom, black, transparent 85%);
            pointer-events: none;
            z-index: -1;
        }

        .app {
            width: min(1660px, calc(100% - 28px));
            margin: 0 auto;
            padding: 18px 0 42px;
        }

        .site-header {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 16px;
            align-items: center;
            margin-bottom: 16px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: rgba(10, 7, 6, .76);
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 260px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #facc15, #dc2626);
            color: #1c0906;
            font-size: 24px;
            box-shadow: 0 0 28px rgba(250, 204, 21, .24);
        }

        .brand-title {
            font-weight: 950;
            letter-spacing: -.4px;
            font-size: 18px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 12px;
        }

        .header-nav-wrap {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            min-width: 0;
        }

        .top-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
            min-width: 0;
        }

        .top-menu a {
            text-decoration: none;
            color: #fde68a;
            border: 1px solid rgba(250,204,21,.18);
            background: rgba(250,204,21,.06);
            padding: 11px 13px;
            border-radius: 15px;
            font-weight: 950;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: .18s ease;
        }

        .top-menu a:hover,
        .top-menu a.active {
            background: linear-gradient(135deg, rgba(250,204,21,.20), rgba(220,38,38,.18));
            border-color: rgba(250,204,21,.40);
            transform: translateY(-1px);
        }

        .account-menu {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 10px;
            margin-left: 2px;
            border-left: 1px solid rgba(250,204,21,.18);
            flex-shrink: 0;
        }

        .account-btn,
        .account-chip {
            text-decoration: none;
            border-radius: 15px;
            font-weight: 950;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .18s ease;
            white-space: nowrap;
        }

        .account-btn {
            padding: 11px 13px;
            color: #fff7ed;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.06);
        }

        .account-btn.login {
            color: #bfdbfe;
            background: rgba(56,189,248,.10);
            border-color: rgba(56,189,248,.24);
        }

        .account-btn.register {
            color: #bbf7d0;
            background: rgba(34,197,94,.10);
            border-color: rgba(34,197,94,.24);
        }

        .account-btn.profile {
            color: #fde68a;
            background: rgba(250,204,21,.10);
            border-color: rgba(250,204,21,.24);
        }

        .account-btn.logout {
            color: #fecaca;
            background: rgba(239,68,68,.10);
            border-color: rgba(239,68,68,.24);
        }

        .account-btn:hover,
        .account-chip:hover {
            transform: translateY(-1px);
            filter: brightness(1.12);
        }

        .account-chip.logged {
            padding: 7px 10px 7px 7px;
            color: #fff7ed;
            border: 1px solid rgba(250,204,21,.24);
            background: linear-gradient(135deg, rgba(250,204,21,.12), rgba(220,38,38,.10));
        }

        .account-avatar {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            overflow: hidden;
            background: rgba(250,204,21,.10);
            border: 1px solid rgba(250,204,21,.22);
            font-size: 18px;
        }

        .account-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .account-text {
            display: grid;
            line-height: 1.1;
        }

        .account-text strong {
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .account-text small {
            color: var(--muted);
            font-size: 11px;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #fde68a;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(250,204,21,.10);
            border-radius: 999px;
            padding: 7px 11px;
            font-size: 12px;
            font-weight: 900;
            white-space: nowrap;
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(18,12,10,.92), rgba(42,25,16,.82));
            box-shadow: var(--shadow);
            padding: 18px;
            min-width: 0;
            position: relative;
            overflow: hidden;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .section-title h2 { margin: 0; font-size: 21px; }

        button, select, input {
            border: 1px solid var(--border);
            background: rgba(12, 8, 7, .92);
            color: var(--text);
            border-radius: 15px;
            padding: 11px 14px;
            outline: none;
        }

        button {
            cursor: pointer;
            background: linear-gradient(135deg, #f59e0b, #dc2626);
            border: none;
            font-weight: 900;
            box-shadow: 0 10px 30px rgba(220,38,38,.25);
        }

        button.secondary {
            background: rgba(255,255,255,.08);
            border: 1px solid var(--border);
            box-shadow: none;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 5px 9px;
            font-size: 12px;
            font-weight: 900;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.07);
            white-space: nowrap;
        }

        .pill.online { color: #bbf7d0; background: rgba(34,197,94,.13); border-color: rgba(34,197,94,.25); }
        .pill.offline { color: #fecaca; background: rgba(239,68,68,.13); border-color: rgba(239,68,68,.25); }
        .pill.guild-master { color: #fde68a; background: rgba(234,179,8,.13); border-color: rgba(234,179,8,.25); }
        .pill.migrate { color: #bfdbfe; background: rgba(56,189,248,.10); border-color: rgba(56,189,248,.25); }

        .class-img {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(0,0,0,.25);
            box-shadow: 0 0 20px rgba(250,204,21,.10);
        }

        .class-fallback {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-grid;
            place-items: center;
            border: 1px solid rgba(250,204,21,.25);
            background: rgba(250,204,21,.08);
            font-size: 20px;
        }

        .tiny { font-size: 12px; color: var(--muted); }
        .muted { color: var(--muted); }
        .score { font-weight: 950; color: #fef3c7; }
        .win { color: #bbf7d0; }
        .lose { color: #fecaca; }

        .footer {
            margin-top: 18px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 1180px) {
            .site-header {
                grid-template-columns: 1fr;
            }

            .header-nav-wrap {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .top-menu {
                justify-content: flex-start;
            }

            .account-menu {
                width: 100%;
                border-left: 0;
                margin-left: 0;
                padding-left: 0;
                padding-top: 10px;
                border-top: 1px solid rgba(250,204,21,.14);
                flex-wrap: wrap;
            }
        }

        @media (max-width: 640px) {
            .top-menu,
            .account-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
            }

            .top-menu a,
            .account-btn,
            .account-chip {
                justify-content: center;
                width: 100%;
            }

            .account-chip.logged {
                grid-column: 1 / -1;
            }
        }
CSS;

    $theme = [
        '<?=THEME_PANEL_SOFT?>' => (string)cfg('theme.panel_background_soft', 'rgba(80, 45, 20, .22)'),
        '<?=THEME_BORDER?>' => (string)cfg('theme.panel_border_color', 'rgba(255, 189, 89, .20)'),
        '<?=THEME_BORDER_STRONG?>' => (string)cfg('theme.panel_border_strong', 'rgba(255, 189, 89, .36)'),
        '<?=THEME_TEXT?>' => (string)cfg('theme.text_color', '#fff7ed'),
        '<?=THEME_MUTED?>' => (string)cfg('theme.muted_color', '#d6b28a'),
        '<?=THEME_GOLD?>' => (string)cfg('theme.gold_color', '#facc15'),
        '<?=THEME_ORANGE?>' => (string)cfg('theme.orange_color', '#f97316'),
        '<?=THEME_RED?>' => (string)cfg('theme.red_color', '#dc2626'),
        '<?=THEME_GREEN?>' => (string)cfg('theme.green_color', '#22c55e'),
        '<?=THEME_BLUE?>' => (string)cfg('theme.blue_color', '#38bdf8'),
        '<?=THEME_PURPLE?>' => (string)cfg('theme.purple_color', '#a855f7'),
        '<?=THEME_SHADOW?>' => (string)cfg('theme.panel_shadow', '0 26px 80px rgba(0,0,0,.58)'),
    ];

    $css = str_replace(array_keys($theme), array_values($theme), $css);

    $extra = '
        body { font-family: ' . cfg('theme.font_family', 'Inter, Segoe UI, Roboto, Arial, sans-serif') . '; background: ' . cfg('theme.body_background', 'linear-gradient(135deg, #020202, #120807 48%, #050307)') . '; }
        h1, h2, h3, .brand-title { font-family: ' . cfg('theme.heading_font_family', cfg('theme.font_family', 'Inter, Segoe UI, Roboto, Arial, sans-serif')) . '; }
        .card { background: ' . cfg('theme.panel_background', 'linear-gradient(135deg, rgba(18,12,10,.92), rgba(42,25,16,.82))') . '; border-radius: ' . cfg('theme.panel_radius', '24px') . '; }
        .site-header { background: ' . cfg('theme.header_background', 'rgba(10, 7, 6, .76)') . '; border-radius: ' . cfg('theme.header_radius', '24px') . '; }
        .top-menu a { color: ' . cfg('theme.menu_link_color', '#fde68a') . '; background: ' . cfg('theme.menu_link_background', 'rgba(250,204,21,.06)') . '; }
        .top-menu a:hover, .top-menu a.active { background: ' . cfg('theme.menu_link_active_background', 'linear-gradient(135deg, rgba(250,204,21,.20), rgba(220,38,38,.18))') . '; }
        .stat-card::after { opacity: ' . cfg('theme.stat_icon_opacity', 0.10) . '; }
        .scroll-list { max-height: ' . cfg('theme.dashboard_list_max_height', '430px') . '; overflow-y: auto; overflow-x: hidden; padding-right: 6px; scroll-behavior: smooth; }
        .scroll-list .list-item { min-height: ' . cfg('theme.dashboard_list_item_min_height', '64px') . '; }
        .scroll-list::-webkit-scrollbar { width: 9px; }
        .scroll-list::-webkit-scrollbar-track { background: rgba(255,255,255,.055); border-radius: 999px; }
        .scroll-list::-webkit-scrollbar-thumb { background: ' . cfg('theme.dashboard_scrollbar_color', '#facc15') . '; border-radius: 999px; }
    ';

    return $css . $extra;
}


/*
|--------------------------------------------------------------------------
| Social / Multimedia functions
|--------------------------------------------------------------------------
*/

function social_pdo(): ?PDO {
    $driver = (string)cfg('multimedia.database', 'sqlite');

    try {
        if ($driver === 'mysql') {
            $m = cfg('multimedia.mysql', []);
            $dsn = 'mysql:host=' . ($m['host'] ?? 'localhost') . ';port=' . ($m['port'] ?? 3306) . ';dbname=' . ($m['database'] ?? '') . ';charset=' . ($m['charset'] ?? 'utf8mb4');
            $pdo = new PDO($dsn, (string)($m['username'] ?? 'root'), (string)($m['password'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $pdo->exec("CREATE TABLE IF NOT EXISTS social_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(80) NOT NULL UNIQUE,
                email VARCHAR(160) NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                display_name VARCHAR(120) NOT NULL,
                avatar VARCHAR(255) DEFAULT '',
                signature TEXT NULL,
                bio TEXT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                last_login DATETIME NULL
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo->exec("CREATE TABLE IF NOT EXISTS media_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                type VARCHAR(20) NOT NULL DEFAULT 'image',
                title VARCHAR(180) NOT NULL,
                description TEXT NULL,
                url VARCHAR(255) DEFAULT '',
                embed_code TEXT NULL,
                user_id INT NULL,
                author_name VARCHAR(120) DEFAULT 'Staff',
                is_active TINYINT(1) DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo->exec("CREATE TABLE IF NOT EXISTS media_ratings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                media_id INT NOT NULL,
                user_id INT NULL,
                visitor_hash VARCHAR(120) NULL,
                stars TINYINT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user_rating (media_id, user_id),
                UNIQUE KEY unique_guest_rating (media_id, visitor_hash)
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo->exec("CREATE TABLE IF NOT EXISTS media_comments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                media_id INT NOT NULL,
                user_id INT NULL,
                guest_name VARCHAR(120) NULL,
                comment TEXT NOT NULL,
                signature_snapshot TEXT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo->exec("CREATE TABLE IF NOT EXISTS contact_comments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                guest_name VARCHAR(120) NULL,
                comment TEXT NOT NULL,
                signature_snapshot TEXT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            return $pdo;
        }

        $path = (string)cfg('multimedia.sqlite_path', __DIR__ . '/data/social.sqlite');
        $dir = dirname($path);
        if (!is_dir($dir)) @mkdir($dir, 0775, true);

        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec("CREATE TABLE IF NOT EXISTS social_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(80) NOT NULL UNIQUE,
            email VARCHAR(160) NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            display_name VARCHAR(120) NOT NULL,
            avatar VARCHAR(255) DEFAULT '',
            signature TEXT NULL,
            bio TEXT NULL,
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_login DATETIME NULL
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS media_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            type VARCHAR(20) NOT NULL DEFAULT 'image',
            title VARCHAR(180) NOT NULL,
            description TEXT NULL,
            url VARCHAR(255) DEFAULT '',
            embed_code TEXT NULL,
            user_id INTEGER NULL,
            author_name VARCHAR(120) DEFAULT 'Staff',
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS media_ratings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            media_id INTEGER NOT NULL,
            user_id INTEGER NULL,
            visitor_hash VARCHAR(120) NULL,
            stars INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS media_comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            media_id INTEGER NOT NULL,
            user_id INTEGER NULL,
            guest_name VARCHAR(120) NULL,
            comment TEXT NOT NULL,
            signature_snapshot TEXT NULL,
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NULL,
            guest_name VARCHAR(120) NULL,
            comment TEXT NOT NULL,
            signature_snapshot TEXT NULL,
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        return $pdo;
    } catch (Throwable $e) {
        return null;
    }
}

function social_start(): void {
    portal_session_start();
}

function social_user(): ?array {
    social_start();
    return $_SESSION['social_user'] ?? null;
}

function social_is_logged(): bool {
    return social_user() !== null;
}

function social_require_login(): void {
    if (!social_is_logged()) {
        header('Location: user_login.php');
        exit;
    }
}

function social_login(string $username, string $password): bool {
    social_start();
    $pdo = social_pdo();
    if (!$pdo) return false;

    $stmt = $pdo->prepare("SELECT * FROM social_users WHERE username = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string)$user['password_hash'])) return false;

    $_SESSION['social_user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'display_name' => $user['display_name'],
        'avatar' => $user['avatar'] ?? '',
        'signature' => $user['signature'] ?? '',
    ];

    try {
        $pdo->prepare("UPDATE social_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?")->execute([$user['id']]);
    } catch (Throwable $e) {}

    return true;
}

function social_logout(): void {
    social_start();
    unset($_SESSION['social_user']);
}

function social_register(array $data): void {
    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    $username = trim((string)($data['username'] ?? ''));
    $email = trim((string)($data['email'] ?? ''));
    $display = trim((string)($data['display_name'] ?? $username));
    $password = (string)($data['password'] ?? '');

    if ($username === '' || $display === '' || strlen($password) < 4) {
        throw new RuntimeException('Completa usuario, nombre visible y contraseña de mínimo 4 caracteres.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO social_users (username, email, password_hash, display_name, avatar, signature, bio, is_active) VALUES (?, ?, ?, ?, '', '', '', 1)");
    $stmt->execute([$username, $email !== '' ? $email : null, $hash, $display]);
}

function social_update_profile(array $data, array $file = null): void {
    $user = social_user();
    if (!$user) throw new RuntimeException('Debes iniciar sesión.');

    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    $avatar = (string)($user['avatar'] ?? '');

    if ($file && !empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
        $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) throw new RuntimeException('Avatar inválido. Usa PNG, JPG, WEBP o GIF.');

        $dir = (string)cfg('multimedia.avatar_upload_dir', __DIR__ . '/uploads/avatars');
        if (!is_dir($dir)) @mkdir($dir, 0775, true);

        $filename = 'avatar_' . (int)$user['id'] . '_' . time() . '.' . $allowed[$mime];
        $dest = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename;
        move_uploaded_file($file['tmp_name'], $dest);

        $public = rtrim((string)cfg('multimedia.avatar_public_path', './uploads/avatars'), '/\\');
        $avatar = $public . '/' . $filename;
    }

    $display = trim((string)($data['display_name'] ?? $user['display_name']));
    $signature = trim((string)($data['signature'] ?? ''));
    $bio = trim((string)($data['bio'] ?? ''));

    $stmt = $pdo->prepare("UPDATE social_users SET display_name = ?, avatar = ?, signature = ?, bio = ? WHERE id = ?");
    $stmt->execute([$display, $avatar, $signature, $bio, $user['id']]);

    $_SESSION['social_user']['display_name'] = $display;
    $_SESSION['social_user']['avatar'] = $avatar;
    $_SESSION['social_user']['signature'] = $signature;
}

function bbcode_to_html(string $text): string {
    $safe = $text;

    $safe = preg_replace('~\[b\](.*?)\[/b\]~is', '<strong>$1</strong>', $safe);
    $safe = preg_replace('~\[i\](.*?)\[/i\]~is', '<em>$1</em>', $safe);
    $safe = preg_replace('~\[u\](.*?)\[/u\]~is', '<u>$1</u>', $safe);
    $safe = preg_replace('~\[url=(.*?)\](.*?)\[/url\]~is', '<a href="$1" target="_blank" rel="noopener">$2</a>', $safe);
    $safe = preg_replace('~\[img\](.*?)\[/img\]~is', '<img src="$1" alt="" style="max-width:100%;border-radius:14px;">', $safe);
    $safe = preg_replace('~\[youtube\](.*?)\[/youtube\]~is', '<div class="embed-wrap"><iframe src="https://www.youtube.com/embed/' . '$1' . '" allowfullscreen loading="lazy"></iframe></div>', $safe);

    $safe = preg_replace_callback('~<iframe.*?</iframe>~is', function($m) {
        return $m[0];
    }, $safe);

    return $safe;
}

function youtube_embed_from_url(string $url): ?string {
    if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_\-]+)~', $url, $m)) {
        return '<div class="embed-wrap"><iframe src="https://www.youtube.com/embed/' . htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') . '" allowfullscreen loading="lazy"></iframe></div>';
    }
    return null;
}

function render_rich_content(string $content, bool $allowHtml = false, bool $allowBbcode = true): string {
    $raw = trim($content);
    if ($raw === '') return '';

    if ($allowBbcode) {
        $yt = preg_replace_callback('~\[youtube\](.*?)\[/youtube\]~is', function($m) {
            $url = trim($m[1]);
            if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_\-]+)~', $url, $mm)) {
                return '<div class="embed-wrap"><iframe src="https://www.youtube.com/embed/' . htmlspecialchars($mm[1], ENT_QUOTES, 'UTF-8') . '" allowfullscreen loading="lazy"></iframe></div>';
            }
            return '';
        }, $raw);
        $raw = $yt;
        $raw = preg_replace('~\[b\](.*?)\[/b\]~is', '<strong>$1</strong>', $raw);
        $raw = preg_replace('~\[i\](.*?)\[/i\]~is', '<em>$1</em>', $raw);
        $raw = preg_replace('~\[u\](.*?)\[/u\]~is', '<u>$1</u>', $raw);
        $raw = preg_replace('~\[url=(.*?)\](.*?)\[/url\]~is', '<a href="$1" target="_blank" rel="noopener">$2</a>', $raw);
        $raw = preg_replace('~\[img\](.*?)\[/img\]~is', '<img src="$1" alt="" style="max-width:100%;border-radius:14px;">', $raw);
    }

    if ($allowHtml) {
        return $raw;
    }

    return nl2br(htmlspecialchars($raw, ENT_QUOTES, 'UTF-8'));
}

function media_items(): array {
    $pdo = social_pdo();
    $limit = (int)cfg('multimedia.items_per_page', 16);

    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT m.*, u.display_name, u.avatar, u.signature,
                COALESCE(AVG(r.stars), 0) AS avg_stars,
                COUNT(r.id) AS rating_count
                FROM media_items m
                LEFT JOIN social_users u ON u.id = m.user_id
                LEFT JOIN media_ratings r ON r.media_id = m.id
                WHERE m.is_active = 1
                GROUP BY m.id
                ORDER BY m.created_at DESC
                LIMIT " . max(1, $limit));
            $items = $stmt->fetchAll();
            if ($items) return $items;
        } catch (Throwable $e) {}
    }

    return array_map(function($item) {
        $item['id'] = 0;
        $item['avg_stars'] = 0;
        $item['rating_count'] = 0;
        return $item;
    }, cfg('multimedia.fallback_items', []));
}

function media_item(int $id): ?array {
    $pdo = social_pdo();
    if (!$pdo) return null;

    $stmt = $pdo->prepare("SELECT m.*, u.display_name, u.avatar, u.signature,
        COALESCE(AVG(r.stars), 0) AS avg_stars,
        COUNT(r.id) AS rating_count
        FROM media_items m
        LEFT JOIN social_users u ON u.id = m.user_id
        LEFT JOIN media_ratings r ON r.media_id = m.id
        WHERE m.id = ?
        GROUP BY m.id
        LIMIT 1");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    return $item ?: null;
}

function media_comments(int $mediaId): array {
    $pdo = social_pdo();
    if (!$pdo) return [];

    $stmt = $pdo->prepare("SELECT c.*, u.display_name, u.username, u.avatar, u.signature
        FROM media_comments c
        LEFT JOIN social_users u ON u.id = c.user_id
        WHERE c.media_id = ? AND c.is_active = 1
        ORDER BY c.created_at DESC
        LIMIT 100");
    $stmt->execute([$mediaId]);
    return $stmt->fetchAll();
}

function contact_comments(): array {
    $pdo = social_pdo();
    if (!$pdo) return [];

    $stmt = $pdo->query("SELECT c.*, u.display_name, u.username, u.avatar, u.signature
        FROM contact_comments c
        LEFT JOIN social_users u ON u.id = c.user_id
        WHERE c.is_active = 1
        ORDER BY c.created_at DESC
        LIMIT 100");
    return $stmt->fetchAll();
}

function visitor_hash(): string {
    return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
}

function media_rate(int $mediaId, int $stars): void {
    $stars = max(1, min(5, $stars));
    $user = social_user();

    if (!$user && !cfg('multimedia.allow_guest_ratings', false)) {
        throw new RuntimeException('Debes iniciar sesión para dejar estrellas.');
    }

    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    if ($user) {
        $stmt = $pdo->prepare("DELETE FROM media_ratings WHERE media_id = ? AND user_id = ?");
        $stmt->execute([$mediaId, $user['id']]);
        $stmt = $pdo->prepare("INSERT INTO media_ratings (media_id, user_id, stars) VALUES (?, ?, ?)");
        $stmt->execute([$mediaId, $user['id'], $stars]);
    } else {
        $hash = visitor_hash();
        $stmt = $pdo->prepare("DELETE FROM media_ratings WHERE media_id = ? AND visitor_hash = ?");
        $stmt->execute([$mediaId, $hash]);
        $stmt = $pdo->prepare("INSERT INTO media_ratings (media_id, visitor_hash, stars) VALUES (?, ?, ?)");
        $stmt->execute([$mediaId, $hash, $stars]);
    }
}

function media_comment(int $mediaId, string $comment, string $guestName = ''): void {
    $user = social_user();

    if (!$user && !cfg('multimedia.allow_guest_comments', false)) {
        throw new RuntimeException('Debes iniciar sesión para comentar.');
    }

    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    $comment = trim($comment);
    if ($comment === '') throw new RuntimeException('El comentario no puede estar vacío.');

    $signature = $user ? (string)($user['signature'] ?? '') : '';
    $isActive = cfg('multimedia.moderate_comments', false) ? 0 : 1;

    $stmt = $pdo->prepare("INSERT INTO media_comments (media_id, user_id, guest_name, comment, signature_snapshot, is_active) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$mediaId, $user['id'] ?? null, $guestName ?: null, $comment, $signature, $isActive]);
}

function contact_comment(string $comment, string $guestName = ''): void {
    $user = social_user();

    if (!$user && !cfg('contact.comments_enabled', true)) {
        throw new RuntimeException('Comentarios desactivados.');
    }

    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    $comment = trim($comment);
    if ($comment === '') throw new RuntimeException('El comentario no puede estar vacío.');

    $signature = $user ? (string)($user['signature'] ?? '') : '';

    $stmt = $pdo->prepare("INSERT INTO contact_comments (user_id, guest_name, comment, signature_snapshot, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$user['id'] ?? null, $guestName ?: null, $comment, $signature]);
}

function media_save(array $data): void {
    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');

    $stmt = $pdo->prepare("INSERT INTO media_items (type, title, description, url, embed_code, user_id, author_name, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)");
    $stmt->execute([
        $data['type'], $data['title'], $data['description'], $data['url'],
        $data['embed_code'], $data['user_id'] ?? null, $data['author_name'] ?? 'Staff',
        (int)($data['is_active'] ?? 1)
    ]);
}

function media_delete(int $id): void {
    $pdo = social_pdo();
    if (!$pdo) throw new RuntimeException('No se pudo conectar a la base social.');
    $pdo->prepare("DELETE FROM media_items WHERE id = ?")->execute([$id]);
}

function social_flash_set(string $type, string $message): void {
    social_start();
    $_SESSION['social_flash'] = ['type' => $type, 'message' => $message];
}

function social_flash_get(): ?array {
    social_start();
    $flash = $_SESSION['social_flash'] ?? null;
    unset($_SESSION['social_flash']);
    return is_array($flash) ? $flash : null;
}


function event_schedule_payload(): array {
    $schedule = cfg('event_schedule', []);
    $sourceUrl = (string)($schedule['source_url'] ?? 'https://s6.jewelmu.com/horarios');

    return [
        'enabled' => !empty($schedule['enabled']),
        'title' => (string)($schedule['title'] ?? '📅 Horarios del Servidor'),
        'subtitle' => (string)($schedule['subtitle'] ?? ''),
        'source_url' => $sourceUrl,
        'server_timezone' => (string)($schedule['server_timezone'] ?? 'UTC-3'),
        'show_source_link' => !empty($schedule['show_source_link']),
        'categories' => array_values(array_filter((array)($schedule['categories'] ?? []), static function($cat) {
            return !empty($cat['enabled']);
        })),
        'last_update' => date('Y-m-d H:i:s'),
    ];
}
