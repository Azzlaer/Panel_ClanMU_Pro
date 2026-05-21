<?php
require_once __DIR__ . '/common_admin.php';
admin_logout();
header('Location: login.php');
exit;
