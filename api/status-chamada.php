<?php
require_once __DIR__ . '/init.php';

$token = $_GET['token'] ?? '';
if (!valid_public_token($token)) {
    json_response(array('ok' => false, 'erro' => 'Chamada invalida.'), 422);
}
$pdo = db();
expire_call($pdo, $token);
$stmt = $pdo->prepare('SELECT c.id_casa, c.status, c.tentativas_push, c.id_locker, GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), c.expira_em)) AS segundos_restantes, tr.mensagem AS resposta, tr.solicita_locker, l.nome AS locker FROM apps.portaria_chamadas c LEFT JOIN apps.portaria_tipos_resposta tr ON tr.id = c.id_tipo_resposta LEFT JOIN apps.portaria_lockers l ON l.id = c.id_locker WHERE c.token_publico = ?');
$stmt->execute(array($token));
$call = $stmt->fetch();
if (!$call) {
    json_response(array('ok' => false, 'erro' => 'Chamada nao encontrada.'), 404);
}
$lockers = array();
if ((int) $call['solicita_locker'] === 1 && !$call['id_locker']) {
    $lockerStmt = $pdo->prepare('SELECT l.id, l.nome FROM apps.portaria_lockers l INNER JOIN apps.portaria_casas c ON c.id_condominio = l.id_condominio LEFT JOIN apps.portaria_lockers_ocupacoes o ON o.id_locker = l.id WHERE c.id = ? AND l.ativo = 1 AND o.id_locker IS NULL ORDER BY l.ordem, l.id');
    $lockerStmt->execute(array($call['id_casa']));
    $lockers = $lockerStmt->fetchAll();
}
$publicStatus = $call['status'] === 'VISUALIZADA' ? 'AGUARDANDO' : $call['status'];
json_response(array('ok' => true, 'status' => $publicStatus, 'tentativas_push' => (int) $call['tentativas_push'], 'segundos_restantes' => (int) $call['segundos_restantes'], 'duracao_total' => (int) $config['app']['chamada_ttl_seconds'], 'resposta' => $call['resposta'], 'solicita_locker' => (int) $call['solicita_locker'], 'locker' => $call['locker'], 'lockers' => $lockers, 'csrf' => csrf_token()));
