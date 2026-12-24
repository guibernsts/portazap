<?php
require_once __DIR__ . '/init.php';
require_post();
validate_csrf();

global $config;
$data = json_input();
$token = $data['token'] ?? '';
if (!valid_public_token($token)) {
    json_response(array('ok' => false, 'erro' => 'Chamada invalida.'), 422);
}

$pdo = db();
expire_call($pdo, $token);
$max = (int) $config['app']['push_max_attempts'];
$interval = (int) $config['app']['push_interval_seconds'];
$sql = "UPDATE apps.portaria_chamadas SET tentativas_push = tentativas_push + 1, ultimo_push = NOW() WHERE token_publico = ? AND status = 'AGUARDANDO' AND tentativas_push < ? AND (ultimo_push IS NULL OR ultimo_push <= DATE_SUB(NOW(), INTERVAL " . $interval . " SECOND))";
$reserve = $pdo->prepare($sql);
$reserve->execute(array($token, $max));
if ($reserve->rowCount() !== 1) {
    json_response(array('ok' => true, 'enviado' => false));
}

$stmt = $pdo->prepare('SELECT c.id_casa, c.mensagem, c.expira_em, h.nome FROM apps.portaria_chamadas c INNER JOIN apps.portaria_casas h ON h.id = c.id_casa WHERE c.token_publico = ?');
$stmt->execute(array($token));
$call = $stmt->fetch();
try {
    $result = send_call_push($pdo, (int) $call['id_casa'], $call['nome'], $call['mensagem'], $token);
} catch (Throwable $e) {
    error_log('Portaria Web Push: ' . $e->getMessage());
    $result = array('enviadas' => 0, 'falhas' => 1);
}
try {
    $whatsapp = send_call_whatsapp($pdo, (int) $call['id_casa'], $call['nome'], $call['mensagem'], $token, $call['expira_em']);
} catch (Throwable $e) {
    error_log('Portaria WhatsApp: ' . $e->getMessage());
    $whatsapp = array('enviadas' => 0, 'falhas' => 1);
}
json_response(array('ok' => true, 'enviado' => true, 'resultado' => $result, 'whatsapp' => $whatsapp));
