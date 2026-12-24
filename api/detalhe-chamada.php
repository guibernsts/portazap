<?php
require_once __DIR__ . '/init.php';
$token = $_GET['token'] ?? '';
if (!valid_public_token($token)) {
    json_response(array('ok' => false, 'erro' => 'Chamada invalida.'), 422);
}
$userId = call_user_id($token);
if ($userId <= 0) {
    json_response(array('ok' => false, 'erro' => 'Acesso a mensagem expirado.'), 401);
}
$pdo = db();
expire_call($pdo, $token);
$view = $pdo->prepare("UPDATE apps.portaria_chamadas c INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id_casa SET c.status = 'VISUALIZADA', c.data_visualizacao = NOW() WHERE c.token_publico = ? AND uc.id_usuario = ? AND c.status = 'AGUARDANDO'");
$view->execute(array($token, $userId));
$stmt = $pdo->prepare('SELECT c.id_casa, c.mensagem, c.status, h.nome AS casa FROM apps.portaria_chamadas c INNER JOIN apps.portaria_casas h ON h.id = c.id_casa INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id_casa WHERE c.token_publico = ? AND uc.id_usuario = ? LIMIT 1');
$stmt->execute(array($token, $userId));
$call = $stmt->fetch();
if (!$call) {
    json_response(array('ok' => false, 'erro' => 'Chamada nao encontrada.'), 404);
}
$responses = $pdo->query('SELECT id, titulo, mensagem FROM apps.portaria_tipos_resposta WHERE ativo = 1 ORDER BY ordem, id')->fetchAll();
json_response(array('ok' => true, 'csrf' => csrf_token(), 'chamada' => $call, 'respostas' => $responses));
