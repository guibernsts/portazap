<?php
require_once __DIR__ . '/init.php';
require_post();
validate_csrf();

global $config;
$data = json_input();
$houseId = filter_var($data['id_casa'] ?? null, FILTER_VALIDATE_INT);
$key = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($data['chave'] ?? ''));
$message = trim((string) ($data['mensagem'] ?? ''));
if (!$houseId || $message === '' || mb_strlen($message) > 500) {
    json_response(array('ok' => false, 'erro' => 'Informe uma mensagem valida de ate 500 caracteres.'), 422);
}

$pdo = db();
$houseStmt = $pdo->prepare("SELECT c.id, c.nome, c.id_condominio, co.qtd_tentativa_entregador, EXISTS (SELECT 1 FROM apps.portaria_usuarios_casas uc INNER JOIN apps.portaria_usuarios u ON u.id = uc.id_usuario AND u.ativo = 1 WHERE uc.id_casa = c.id AND (u.numeros REGEXP '[0-9]' OR EXISTS (SELECT 1 FROM apps.portaria_login_tokens lt INNER JOIN apps.portaria_push_subscriptions ps ON ps.id_usuario = lt.id_usuario AND ps.ativo = 1 WHERE lt.id_usuario = u.id AND lt.expira_em > NOW()))) AS disponivel FROM apps.portaria_casas c INNER JOIN apps.portaria_condominio co ON co.id = c.id_condominio WHERE c.id = ? AND co.chave = ? AND c.ativo = 1");
$houseStmt->execute(array($houseId, $key));
$house = $houseStmt->fetch();
if (!$house) {
    json_response(array('ok' => false, 'erro' => 'Residência indisponível.'), 404);
}
if ((int) $house['disponivel'] !== 1) {
    json_response(array('ok' => false, 'erro' => 'Morador indisponível pelo QR Code. Entre em contato pela portaria eletrônica.'), 409);
}
validate_delivery_location($pdo, (int) $houseId, $data);

$ipHash = client_ip_hash();
if (!is_developer_ip()) {
    $limit = max(0, (int) $house['qtd_tentativa_entregador']);
    $since = date('Y-m-d H:i:s', time() - 86400);
    $rate = $pdo->prepare('SELECT COUNT(*) AS total FROM apps.portaria_chamadas ch INNER JOIN apps.portaria_casas c ON c.id = ch.id_casa WHERE ch.ip_hash = ? AND c.id_condominio = ? AND ch.data_hora >= ?');
    $rate->execute(array($ipHash, $house['id_condominio'], $since));
    if ($limit > 0 && (int) $rate->fetchColumn() >= $limit) {
        json_response(array('ok' => false, 'erro' => 'Limite de ' . $limit . ' chamadas por dia atingido.'), 429);
    }
}

$token = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', time() + (int) $config['app']['chamada_ttl_seconds']);
$insert = $pdo->prepare("INSERT INTO apps.portaria_chamadas (id_casa, token_publico, mensagem, expira_em, tentativas_push, ultimo_push, ip_hash) VALUES (?, ?, ?, ?, 1, NOW(), ?)");
$insert->execute(array($houseId, $token, $message, $expires, $ipHash));

try {
    send_call_push($pdo, (int) $house['id'], $house['nome'], $message, $token);
} catch (Throwable $e) {
    error_log('Portaria Web Push: ' . $e->getMessage());
}
try {
    send_call_whatsapp($pdo, (int) $house['id'], $house['nome'], $message, $token, $expires);
} catch (Throwable $e) {
    error_log('Portaria WhatsApp: ' . $e->getMessage());
}

json_response(array('ok' => true, 'token' => $token));
