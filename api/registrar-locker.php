<?php
require_once __DIR__ . '/init.php';
require_post();
validate_csrf();

$data = json_input();
$token = $data['token'] ?? '';
$lockerId = filter_var($data['id_locker'] ?? null, FILTER_VALIDATE_INT);
if (!valid_public_token($token) || !$lockerId) {
    json_response(array('ok' => false, 'erro' => 'Dados invalidos.'), 422);
}

$pdo = db();
$valid = $pdo->prepare("SELECT c.id_casa FROM apps.portaria_chamadas c INNER JOIN apps.portaria_casas h ON h.id = c.id_casa INNER JOIN apps.portaria_tipos_resposta tr ON tr.id = c.id_tipo_resposta AND tr.solicita_locker = 1 INNER JOIN apps.portaria_lockers l ON l.id = ? AND l.id_condominio = h.id_condominio AND l.ativo = 1 WHERE c.token_publico = ? AND c.status = 'CONFIRMADA' AND c.id_locker IS NULL LIMIT 1");
$valid->execute(array($lockerId, $token));
$call = $valid->fetch();
if (!$call) {
    json_response(array('ok' => false, 'erro' => 'Não foi possível registrar esse locker.'), 409);
}

$occupy = $pdo->prepare("INSERT IGNORE INTO apps.portaria_lockers_ocupacoes (id_locker, id_casa, token_ocupacao, tipo_origem) VALUES (?, ?, ?, 'CHAMADA')");
$occupy->execute(array($lockerId, $call['id_casa'], $token));
if ($occupy->rowCount() !== 1) {
    json_response(array('ok' => false, 'erro' => 'Este locker acabou de ser ocupado. Escolha outro compartimento.'), 409);
}

$stmt = $pdo->prepare("UPDATE apps.portaria_chamadas SET id_locker = ?, data_deposito_locker = NOW() WHERE token_publico = ? AND status = 'CONFIRMADA' AND id_locker IS NULL");
$stmt->execute(array($lockerId, $token));
if ($stmt->rowCount() !== 1) {
    $pdo->prepare('DELETE FROM apps.portaria_lockers_ocupacoes WHERE token_ocupacao = ?')->execute(array($token));
    json_response(array('ok' => false, 'erro' => 'Não foi possível registrar esse locker.'), 409);
}

$details = $pdo->prepare('SELECT c.id_casa, h.nome AS casa, l.nome AS locker FROM apps.portaria_chamadas c INNER JOIN apps.portaria_casas h ON h.id = c.id_casa INNER JOIN apps.portaria_lockers l ON l.id = c.id_locker WHERE c.token_publico = ?');
$details->execute(array($token));
$delivery = $details->fetch();
try {
    send_locker_push($pdo, (int) $delivery['id_casa'], $delivery['casa'], $delivery['locker']);
} catch (Throwable $e) {
    error_log('Portaria locker Push: ' . $e->getMessage());
}
json_response(array('ok' => true, 'locker' => $delivery['locker']));
