<?php
declare(strict_types=1);

$chave = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? ''));
if ($chave === '') {
    http_response_code(404);
    exit;
}

header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$urlLocker = '/apps/portaria/locker-' . $chave;
echo json_encode(array(
    'id' => $urlLocker,
    'name' => 'PortaZap Locker',
    'short_name' => 'Locker',
    'start_url' => $urlLocker,
    'scope' => '/apps/portaria/',
    'display' => 'standalone',
    'background_color' => '#f2f5f9',
    'theme_color' => '#0d6efd',
    'icons' => array(
        array(
            'src' => '/apps/portaria/assets/icons/icon.svg',
            'sizes' => 'any',
            'type' => 'image/svg+xml',
            'purpose' => 'any maskable',
        ),
    ),
), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
