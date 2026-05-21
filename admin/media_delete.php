<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    media_delete((int)($_GET['id'] ?? 0));
    admin_flash_set('success', 'Elemento multimedia eliminado.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#media');
exit;
