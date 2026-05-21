<?php
require_once __DIR__ . '/common_admin.php';
admin_require_login();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Método no permitido.');
    }

    admin_change_password(trim((string)$_POST['username']), (string)$_POST['password']);
    admin_flash_set('success', 'Usuario/contraseña actualizado correctamente.');
} catch (Throwable $e) {
    admin_flash_set('error', $e->getMessage());
}

header('Location: index.php#security');
exit;
