<?php
require_once __DIR__ . '/init.php';
$userId = require_user();

$stmt = db()->prepare('SELECT c.id, c.nome FROM apps.portaria_casas c INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id WHERE uc.id_usuario = ? AND c.ativo = 1 ORDER BY c.nome');
$stmt->execute(array($userId));
json_response(array('ok' => true, 'csrf' => csrf_token(), 'vapid_public_key' => $config['vapid']['public_key'], 'casas' => $stmt->fetchAll()));
