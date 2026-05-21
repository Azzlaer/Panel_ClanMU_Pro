<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Método no permitido.');
    }

    admin_save_news([
        'id' => (int)($_POST['id'] ?? 0),
        'title' => trim((string)($_POST['title'] ?? '')),
        'category' => trim((string)($_POST['category'] ?? 'General')),
        'emoji' => trim((string)($_POST['emoji'] ?? '📰')),
        'content' => trim((string)($_POST['content'] ?? '')),
        'author' => trim((string)($_POST['author'] ?? 'Staff')),
        'image' => trim((string)($_POST['image'] ?? '')),
        'is_active' => admin_get_post_bool('is_active') ? 1 : 0,
    ]);

    admin_flash_set('success', 'Noticia guardada correctamente.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#news');
exit;
