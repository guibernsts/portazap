<?php
require_once __DIR__ . '/init.php';
$userId = require_user();
require_post();
validate_csrf();

$data = json_input();
$lockerId = filter_var($data['id_locker'] ?? null, FILTER_VALIDATE_INT);
if (!$lockerId) {
    json_response(array('ok' => false, 'erro' => 'Locker inválido.'), 422);
}

$pdo = db();
$stmt = $pdo->prepare('SELECT o.id_locker, o.id_casa, o.token_ocupacao, o.tipo_origem, l.nome AS locker FROM apps.portaria_lockers_ocupacoes o INNER JOIN apps.portaria_lockers l ON l.id = o.id_locker INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = o.id_casa WHERE o.id_locker = ? AND uc.id_usuario = ? LIMIT 1');
$stmt->execute(array($lockerId, $userId));
$occupation = $stmt->fetch();
if (!$occupation) {
    json_response(array('ok' => false, 'erro' => 'Este locker não está ocupado por uma de suas residências.'), 403);
}

$release = $pdo->prepare('DELETE FROM apps.portaria_lockers_ocupacoes WHERE id_locker = ? AND id_casa = ? AND token_ocupacao = ?');
$release->execute(array($occupation['id_locker'], $occupation['id_casa'], $occupation['token_ocupacao']));
if ($release->rowCount() !== 1) {
    json_response(array('ok' => false, 'erro' => 'O locker já foi liberado. Atualize a tela.'), 409);
}

if ($occupation['tipo_origem'] === 'CHAMADA') {
    $update = $pdo->prepare('UPDATE apps.portaria_chamadas SET data_retirada_locker = NOW(), id_usuario_retirada_locker = ? WHERE token_publico = ? AND data_retirada_locker IS NULL');
    $update->execute(array($userId, $occupation['token_ocupacao']));
} else {
    $update = $pdo->prepare('UPDATE apps.portaria_entregas_locker SET data_retirada = NOW(), id_usuario_retirada = ? WHERE token_ocupacao = ? AND data_retirada IS NULL');
    $update->execute(array($userId, $occupation['token_ocupacao']));
}
json_response(array('ok' => true, 'mensagem' => $occupation['locker'] . ' liberado para novas entregas.'));
