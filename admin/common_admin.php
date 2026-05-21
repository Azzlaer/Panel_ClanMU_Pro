<?php
/**
 * admin/common_admin.php
 * Núcleo del panel administrativo.
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../common.php';

function admin_cfg(string $key, $default = null) {
    return cfg('admin.' . $key, $default);
}

function admin_enabled(): bool {
    return (bool)admin_cfg('enabled', true);
}

function admin_pdo(): PDO {
    $driver = (string)admin_cfg('database', 'sqlite');

    if ($driver === 'mysql') {
        $m = admin_cfg('mysql', []);
        $dsn = 'mysql:host=' . ($m['host'] ?? 'localhost')
            . ';port=' . ($m['port'] ?? 3306)
            . ';dbname=' . ($m['database'] ?? '')
            . ';charset=' . ($m['charset'] ?? 'utf8mb4');

        $pdo = new PDO(
            $dsn,
            (string)($m['username'] ?? 'root'),
            (string)($m['password'] ?? ''),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );

        $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(80) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            display_name VARCHAR(120) DEFAULT 'Administrator',
            role VARCHAR(40) DEFAULT 'admin',
            is_active TINYINT(1) DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_login DATETIME NULL
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        return $pdo;
    }

    $path = (string)admin_cfg('sqlite_path', __DIR__ . '/../data/admin.sqlite');
    $dir = dirname($path);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    $pdo = new PDO(
        'sqlite:' . $path,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(80) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        display_name VARCHAR(120) DEFAULT 'Administrator',
        role VARCHAR(40) DEFAULT 'admin',
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        last_login DATETIME NULL
    )");

    return $pdo;
}

function admin_bootstrap(): void {
    if (!admin_enabled()) {
        return;
    }

    $pdo = admin_pdo();
    $count = (int)$pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();

    if ($count <= 0) {
        $username = (string)admin_cfg('default_user', 'admin');
        $password = (string)admin_cfg('default_password', 'admin123');
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash, display_name, role, is_active) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$username, $hash, 'Administrator', 'admin']);
    }
}

function admin_login(string $username, string $password): bool {
    admin_bootstrap();

    $pdo = admin_pdo();
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string)$user['password_hash'])) {
        return false;
    }

    $_SESSION[(string)admin_cfg('session_key', 'mu_portal_admin_logged_in')] = true;
    $_SESSION[(string)admin_cfg('session_user_key', 'mu_portal_admin_user')] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'display_name' => $user['display_name'] ?? $user['username'],
        'role' => $user['role'] ?? 'admin',
    ];

    try {
        $stmt = $pdo->prepare("UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$user['id']]);
    } catch (Throwable $e) {}

    return true;
}

function admin_is_logged(): bool {
    return !empty($_SESSION[(string)admin_cfg('session_key', 'mu_portal_admin_logged_in')]);
}

function admin_user(): array {
    return $_SESSION[(string)admin_cfg('session_user_key', 'mu_portal_admin_user')] ?? [];
}

function admin_require_login(): void {
    if (!admin_enabled()) {
        http_response_code(403);
        exit('Admin panel deshabilitado desde config.php');
    }

    admin_bootstrap();

    if (!admin_is_logged()) {
        header('Location: login.php');
        exit;
    }
}

function admin_logout(): void {
    unset($_SESSION[(string)admin_cfg('session_key', 'mu_portal_admin_logged_in')]);
    unset($_SESSION[(string)admin_cfg('session_user_key', 'mu_portal_admin_user')]);
}

function admin_flash_set(string $type, string $message): void {
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function admin_flash_get(): ?array {
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    return is_array($flash) ? $flash : null;
}

function admin_config_file(): string {
    return __DIR__ . '/../config.php';
}

function admin_load_config_array(): array {
    $path = admin_config_file();
    if (!is_file($path)) {
        return [];
    }

    $cfg = require $path;
    return is_array($cfg) ? $cfg : [];
}

function admin_save_config_array(array $newConfig): void {
    $path = admin_config_file();

    if (!is_writable($path)) {
        throw new RuntimeException('config.php no tiene permisos de escritura. Revisa permisos del archivo.');
    }

    $backup = __DIR__ . '/../data/config_backup_' . date('Ymd_His') . '.php';
    @copy($path, $backup);

    $content = "<?php\n";
    $content .= "/**\n";
    $content .= " * config.php\n";
    $content .= " * Generado desde Admin Panel el " . date('Y-m-d H:i:s') . "\n";
    $content .= " */\n\n";
    $content .= "return " . var_export($newConfig, true) . ";\n";

    file_put_contents($path, $content);
}

function admin_bool($value): bool {
    return $value === '1' || $value === 1 || $value === true || $value === 'true' || $value === 'on';
}

function admin_get_post_bool(string $name): bool {
    return isset($_POST[$name]) && admin_bool($_POST[$name]);
}

function admin_update_nested(array &$array, string $path, $value): void {
    $parts = explode('.', $path);
    $ref = &$array;

    foreach ($parts as $part) {
        if (!isset($ref[$part]) || !is_array($ref[$part])) {
            $ref[$part] = [];
        }
        $ref = &$ref[$part];
    }

    $ref = $value;
}

function admin_json_decode_field(string $name, $default) {
    $raw = trim((string)($_POST[$name] ?? ''));
    if ($raw === '') {
        return $default;
    }

    $decoded = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new RuntimeException('JSON inválido en el campo ' . $name . ': ' . json_last_error_msg());
    }

    return $decoded;
}

function admin_news_pdo(): ?PDO {
    return news_pdo();
}

function admin_save_news(array $data): void {
    $pdo = admin_news_pdo();
    if (!$pdo) {
        throw new RuntimeException('No se pudo conectar a la base de datos de noticias.');
    }

    $id = (int)($data['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE news SET title = ?, category = ?, emoji = ?, content = ?, author = ?, image = ?, is_active = ? WHERE id = ?");
        $stmt->execute([
            $data['title'],
            $data['category'],
            $data['emoji'],
            $data['content'],
            $data['author'],
            $data['image'],
            (int)$data['is_active'],
            $id,
        ]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title, category, emoji, content, author, image, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)");
        $stmt->execute([
            $data['title'],
            $data['category'],
            $data['emoji'],
            $data['content'],
            $data['author'],
            $data['image'],
            (int)$data['is_active'],
        ]);
    }
}

function admin_delete_news(int $id): void {
    $pdo = admin_news_pdo();
    if (!$pdo) {
        throw new RuntimeException('No se pudo conectar a la base de datos de noticias.');
    }

    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);
}

function admin_news_items(): array {
    $pdo = admin_news_pdo();
    if (!$pdo) {
        return [];
    }

    try {
        return $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 50")->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function admin_change_password(string $username, string $password): void {
    if (trim($username) === '' || trim($password) === '') {
        throw new RuntimeException('Usuario y contraseña son obligatorios.');
    }

    $pdo = admin_pdo();
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    $hash = password_hash($password, PASSWORD_DEFAULT);

    if ($row) {
        $stmt = $pdo->prepare("UPDATE admin_users SET password_hash = ?, is_active = 1 WHERE username = ?");
        $stmt->execute([$hash, $username]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash, display_name, role, is_active) VALUES (?, ?, ?, 'admin', 1)");
        $stmt->execute([$username, $hash, $username]);
    }
}

function admin_css(): string {
    return <<<'CSS'
        :root {
            --bg: #09090b;
            --panel: rgba(24, 24, 27, .92);
            --panel-2: rgba(39, 39, 42, .86);
            --soft: rgba(255,255,255,.055);
            --border: rgba(255,255,255,.10);
            --border-strong: rgba(250,204,21,.28);
            --text: #fafafa;
            --muted: #a1a1aa;
            --gold: #facc15;
            --orange: #f97316;
            --red: #ef4444;
            --green: #22c55e;
            --blue: #38bdf8;
            --purple: #a855f7;
            --shadow: 0 24px 80px rgba(0,0,0,.48);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            color: var(--text);
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 0%, rgba(250,204,21,.12), transparent 30rem),
                radial-gradient(circle at 100% 0%, rgba(239,68,68,.16), transparent 34rem),
                radial-gradient(circle at 50% 100%, rgba(56,189,248,.10), transparent 28rem),
                linear-gradient(135deg, #020617, #18181b 52%, #09090b);
            font-family: Inter, ui-sans-serif, system-ui, Segoe UI, Roboto, Arial, sans-serif;
        }

        a { color: inherit; text-decoration: none; }

        .admin-shell {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 18px;
            background: rgba(9,9,11,.74);
            border-right: 1px solid var(--border);
            backdrop-filter: blur(18px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--soft);
            margin-bottom: 18px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--gold), var(--red));
            color: #111827;
            font-size: 24px;
            box-shadow: 0 0 34px rgba(250,204,21,.22);
        }

        .brand-title {
            font-weight: 950;
            letter-spacing: -.4px;
        }

        .brand-sub {
            color: var(--muted);
            font-size: 12px;
        }

        .nav {
            display: grid;
            gap: 8px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 13px;
            border-radius: 16px;
            color: #d4d4d8;
            border: 1px solid transparent;
            font-weight: 800;
            cursor: pointer;
        }

        .nav a:hover,
        .nav a.active {
            color: #fef3c7;
            background: rgba(250,204,21,.10);
            border-color: rgba(250,204,21,.20);
        }

        .main {
            padding: 22px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: center;
            margin-bottom: 18px;
        }

        .page-title h1 {
            margin: 0;
            font-size: clamp(28px, 3vw, 44px);
            letter-spacing: -1.1px;
        }

        .page-title p {
            margin: 7px 0 0;
            color: var(--muted);
        }

        .top-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn {
            border: 0;
            border-radius: 14px;
            padding: 11px 14px;
            color: #111827;
            font-weight: 950;
            background: linear-gradient(135deg, var(--gold), var(--orange));
            cursor: pointer;
            box-shadow: 0 14px 34px rgba(249,115,22,.18);
        }

        .btn.secondary {
            background: rgba(255,255,255,.07);
            color: var(--text);
            border: 1px solid var(--border);
            box-shadow: none;
        }

        .btn.danger {
            background: linear-gradient(135deg, #fb7185, var(--red));
            color: white;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        .stat {
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--panel);
            box-shadow: var(--shadow);
            padding: 18px;
            position: relative;
            overflow: hidden;
        }

        .stat::after {
            content: attr(data-icon);
            position: absolute;
            right: 12px;
            bottom: -14px;
            font-size: 62px;
            opacity: .08;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 950;
            margin-top: 5px;
        }

        .panel {
            border: 1px solid var(--border);
            border-radius: 24px;
            background: var(--panel);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 14px;
        }

        .panel-header {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,.025);
        }

        .panel-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .panel-body {
            padding: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .form-grid.three {
            grid-template-columns: repeat(3, 1fr);
        }

        .field {
            display: grid;
            gap: 7px;
        }

        label {
            color: #e4e4e7;
            font-weight: 850;
            font-size: 13px;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid var(--border);
            background: rgba(9,9,11,.72);
            color: var(--text);
            border-radius: 14px;
            padding: 11px 12px;
            outline: none;
        }

        textarea {
            min-height: 140px;
            font-family: Consolas, monospace;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            border-color: rgba(250,204,21,.48);
            box-shadow: 0 0 0 3px rgba(250,204,21,.08);
        }

        .switches {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .switch {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: rgba(255,255,255,.035);
        }

        .switch input {
            width: auto;
            transform: scale(1.2);
        }

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .tab-btn {
            border: 1px solid var(--border);
            background: rgba(255,255,255,.055);
            color: var(--text);
            border-radius: 999px;
            padding: 10px 13px;
            cursor: pointer;
            font-weight: 900;
        }

        .tab-btn.active {
            background: rgba(250,204,21,.14);
            border-color: rgba(250,204,21,.28);
            color: #fef3c7;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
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

        .table-wrap {
            overflow: auto;
            border: 1px solid var(--border);
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
        }

        th {
            color: #fef3c7;
            background: rgba(255,255,255,.04);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .muted { color: var(--muted); }
        .tiny { color: var(--muted); font-size: 12px; }
        .full { grid-column: 1 / -1; }

        .login-wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 22px;
        }

        .login-card {
            width: min(460px, 100%);
            border: 1px solid var(--border-strong);
            border-radius: 28px;
            background: rgba(24,24,27,.88);
            box-shadow: var(--shadow);
            padding: 24px;
            backdrop-filter: blur(18px);
        }

        .login-logo {
            width: 64px;
            height: 64px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            font-size: 32px;
            color: #111827;
            background: linear-gradient(135deg, var(--gold), var(--red));
            margin-bottom: 14px;
        }

        .login-card h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .login-card p {
            color: var(--muted);
            margin: 0 0 18px;
        }

        @media (max-width: 1100px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                height: auto;
            }

            .nav {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid, .form-grid, .form-grid.three {
                grid-template-columns: 1fr;
            }

            .switches {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
CSS;
}


function admin_media_items(): array {
    $pdo = social_pdo();
    if (!$pdo) return [];
    try {
        return $pdo->query("SELECT m.*, u.display_name FROM media_items m LEFT JOIN social_users u ON u.id = m.user_id ORDER BY m.created_at DESC LIMIT 100")->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}
