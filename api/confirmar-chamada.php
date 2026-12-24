<?php
require_once __DIR__ . '/init.php';
require_post();
validate_csrf();
$data = json_input();
$token = $data['token'] ?? '';
$responseId = filter_var($data['id_tipo_resposta'] ?? null, FILTER_VALIDATE_INT);
if (!valid_public_token($token)) {
    json_response(array('ok' => false, 'erro' => 'Chamada invalida.'), 422);
}
$userId = call_user_id($token);
if ($userId <= 0) {
    json_response(array('ok' => false, 'erro' => 'Acesso a mensagem expirado.'), 401);
}
if (!$responseId) {
    json_response(array('ok' => false, 'erro' => 'Selecione uma resposta valida.'), 422);
}
$pdo = db();
expire_call($pdo, $token);
$stmt = $pdo->prepare("UPDATE apps.portaria_chamadas c INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id_casa INNER JOIN apps.portaria_tipos_resposta tr ON tr.id = ? AND tr.ativo = 1 SET c.status = 'CONFIRMADA', c.id_tipo_resposta = tr.id, c.data_confirmacao = NOW() WHERE c.token_publico = ? AND uc.id_usuario = ? AND c.status IN ('AGUARDANDO', 'VISUALIZADA')");
$stmt->execute(array($responseId, $token, $userId));
if ($stmt->rowCount() !== 1) {
    json_response(array('ok' => false, 'erro' => 'A chamada ja foi respondida ou expirou.'), 409);
}
json_response(array('ok' => true));
