<?php
require_once __DIR__ . '/init.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$key = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? ''));
$stmt = db()->prepare('SELECT c.id, c.nome, c.descricao FROM apps.portaria_casas c INNER JOIN apps.portaria_condominio co ON co.id = c.id_condominio WHERE c.id = ? AND co.chave = ? AND c.ativo = 1');
$stmt->execute(array($id ?: 0, $key));
$house = $stmt->fetch();
if (!$house) {
    json_response(array('ok' => false, 'erro' => 'Residência indisponível.'), 404);
}
json_response(array('ok' => true, 'csrf' => csrf_token(), 'exigir_localizacao' => location_required(), 'casa' => $house));
