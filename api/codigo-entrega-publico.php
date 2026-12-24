<?php
require_once __DIR__ . '/init.php';

$houseId = filter_var($_GET['id_casa'] ?? null, FILTER_VALIDATE_INT);
$key = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? ''));
if (!$houseId || $key === '') {
    json_response(array('ok' => false, 'erro' => 'Residência inválida.'), 422);
}

$stmt = db()->prepare('SELECT COALESCE(ce.codigo, \'\') AS codigo FROM apps.portaria_casas c INNER JOIN apps.portaria_condominio co ON co.id = c.id_condominio AND co.chave = ? LEFT JOIN apps.portaria_codigos_entrega ce ON ce.id_casa = c.id WHERE c.id = ? AND c.ativo = 1 LIMIT 1');
$stmt->execute(array($key, $houseId));
$house = $stmt->fetch();
if (!$house) {
    json_response(array('ok' => false, 'erro' => 'Residência indisponível.'), 404);
}

json_response(array('ok' => true, 'codigo' => $house['codigo']));
