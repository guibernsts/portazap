<?php
require_once __DIR__ . '/init.php';

$key = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? ''));
$stmt = db()->prepare('SELECT l.id, l.nome, IF(o.id_locker IS NULL, 1, 0) AS disponivel FROM apps.portaria_lockers l INNER JOIN apps.portaria_condominio co ON co.id = l.id_condominio LEFT JOIN apps.portaria_lockers_ocupacoes o ON o.id_locker = l.id WHERE co.chave = ? AND l.ativo = 1 ORDER BY l.ordem, l.id');
$stmt->execute(array($key));
json_response(array('ok' => true, 'csrf' => csrf_token(), 'lockers' => $stmt->fetchAll()));
