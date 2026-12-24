<?php
declare(strict_types=1);

ob_start();

$configFile = __DIR__ . '/config.php';
$config = require (is_file($configFile) ? $configFile : __DIR__ . '/config.example.php');
$portariaHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$portariaHost = preg_replace('/:[0-9]+$/', '', $portariaHost);
$portariaHostsPermitidos = array('iadmpro.com', 'www.iadmpro.com', 'portazap.me', 'www.portazap.me');
if (in_array($portariaHost, $portariaHostsPermitidos, true)) {
    $config['app']['base_url'] = 'https://' . $portariaHost . '/apps/portaria';
}
date_default_timezone_set($config['app']['timezone']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('PORTARIASESSID');
    session_set_cookie_params(array(
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ));
    session_start();
}

$ambienteLocal = (($_SERVER['HTTP_HOST'] ?? '') === 'localhost') ? '1' : '0';
$urlLocal = 'localhost';
require_once dirname(__DIR__, 3) . '/iadm/class/dbclass.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/web-push.php';
require_once __DIR__ . '/whatsapp.php';
ob_clean();

function asset_version(string $relativePath): string
{
    $file = dirname(__DIR__) . '/' . ltrim($relativePath, '/');
    return is_file($file) ? (string) filemtime($file) : '1';
}
