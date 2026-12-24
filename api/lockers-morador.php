<?php
require_once __DIR__ . '/init.php';
$userId = require_user();

$stmt = db()->prepare('SELECT o.id_locker, o.data_ocupacao, c.id AS id_casa, c.nome AS casa, l.nome AS locker FROM apps.portaria_lockers_ocupacoes o INNER JOIN apps.portaria_casas c ON c.id = o.id_casa INNER JOIN apps.portaria_lockers l ON l.id = o.id_locker INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = o.id_casa WHERE uc.id_usuario = ? ORDER BY o.data_ocupacao DESC');
$stmt->execute(array($userId));
json_response(array('ok' => true, 'csrf' => csrf_token(), 'lockers' => $stmt->fetchAll()));
