<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    admin_delete_news((int)($_GET['id'] ?? 0));
    admin_flash_set('success', 'Noticia eliminada correctamente.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#news');
exit;
