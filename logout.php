<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/auth.php';
logout();
header('Location: ' . BASE_URL);
exit;
