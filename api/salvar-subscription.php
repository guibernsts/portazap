<?php
require_once __DIR__ . '/init.php';
require_post();
$userId = require_user();
validate_csrf();
$data = json_input();

$endpoint = trim((string) ($data['endpoint'] ?? ''));
$p256dh = trim((string) ($data['keys']['p256dh'] ?? ''));
$auth = trim((string) ($data['keys']['auth'] ?? ''));
$encoding = trim((string) ($data['contentEncoding'] ?? 'aes128gcm'));
if ($endpoint === '' || strlen($endpoint) > 4096 || $p256dh === '' || strlen($p256dh) > 255 || $auth === '' || strlen($auth) > 255 || !in_array($encoding, array('aes128gcm', 'aesgcm'), true)) {
    json_response(array('ok' => false, 'erro' => 'Assinatura invalida.'), 422);
}

$hash = hash('sha256', $endpoint, true);
$stmt = db()->prepare('INSERT INTO apps.portaria_push_subscriptions (id_usuario, endpoint, endpoint_hash, p256dh, auth, content_encoding, ativo) VALUES (?, ?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE id_usuario = VALUES(id_usuario), endpoint = VALUES(endpoint), p256dh = VALUES(p256dh), auth = VALUES(auth), content_encoding = VALUES(content_encoding), ativo = 1');
$stmt->execute(array($userId, $endpoint, $hash, $p256dh, $auth, $encoding));
json_response(array('ok' => true));
