<?php
require_once __DIR__ . '/init.php';
$userId = require_user();
$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    validate_csrf();
    $data = json_input();
    $houseId = filter_var($data['id_casa'] ?? null, FILTER_VALIDATE_INT);
    $code = trim((string) ($data['codigo'] ?? ''));

    if (!$houseId || !user_has_house($pdo, $userId, (int) $houseId)) {
        json_response(array('ok' => false, 'erro' => 'Residência não permitida para este usuário.'), 403);
    }
    if ($code !== '' && preg_match('/^[a-zA-Z0-9-]{1,30}$/D', $code) !== 1) {
        json_response(array('ok' => false, 'erro' => 'Use somente números, letras ou hífen no código.'), 422);
    }

    if ($code === '') {
        $pdo->prepare('DELETE FROM apps.portaria_codigos_entrega WHERE id_casa = ?')->execute(array($houseId));
        json_response(array('ok' => true, 'mensagem' => 'Código removido.'));
    }

    $stmt = $pdo->prepare('INSERT INTO apps.portaria_codigos_entrega (id_casa, codigo, id_usuario_atualizacao) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE codigo = VALUES(codigo), id_usuario_atualizacao = VALUES(id_usuario_atualizacao), data_atualizacao = NOW()');
    $stmt->execute(array($houseId, $code, $userId));
    json_response(array('ok' => true, 'mensagem' => 'Código salvo.'));
}

$stmt = $pdo->prepare('SELECT c.id, c.nome, COALESCE(ce.codigo, \'\') AS codigo FROM apps.portaria_casas c INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id LEFT JOIN apps.portaria_codigos_entrega ce ON ce.id_casa = c.id WHERE uc.id_usuario = ? AND c.ativo = 1 ORDER BY c.nome');
$stmt->execute(array($userId));
json_response(array('ok' => true, 'csrf' => csrf_token(), 'casas' => $stmt->fetchAll()));
