<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new RuntimeException('Método no permitido.');

    media_save([
        'type' => trim((string)($_POST['type'] ?? 'image')),
        'title' => trim((string)($_POST['title'] ?? '')),
        'description' => trim((string)($_POST['description'] ?? '')),
        'url' => trim((string)($_POST['url'] ?? '')),
        'embed_code' => (string)($_POST['embed_code'] ?? ''),
        'author_name' => trim((string)($_POST['author_name'] ?? 'Staff')),
        'is_active' => admin_get_post_bool('is_active') ? 1 : 0,
    ]);

    admin_flash_set('success', 'Elemento multimedia guardado correctamente.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#media');
exit;
