<?php
require_once __DIR__ . '/init.php';
$userId = require_user();

$sql = "SELECT tipo, data_hora, casa, mensagem, status, resposta, locker, token_publico FROM (
    SELECT 'CHAMADA' AS tipo, c.data_hora, h.nome AS casa, c.mensagem, IF(o.id_locker IS NOT NULL, 'OCUPADO', IF(c.data_retirada_locker IS NOT NULL, 'RETIRADO', c.status)) AS status, tr.mensagem AS resposta, l.nome AS locker, c.token_publico
    FROM apps.portaria_chamadas c
    INNER JOIN apps.portaria_casas h ON h.id = c.id_casa
    INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id_casa
    LEFT JOIN apps.portaria_tipos_resposta tr ON tr.id = c.id_tipo_resposta
    LEFT JOIN apps.portaria_lockers l ON l.id = c.id_locker
    LEFT JOIN apps.portaria_lockers_ocupacoes o ON o.token_ocupacao = c.token_publico AND o.tipo_origem = 'CHAMADA'
    WHERE uc.id_usuario = ?
    UNION ALL
    SELECT 'LOCKER' AS tipo, e.data_hora, h.nome AS casa, IF(o.id_locker IS NOT NULL, 'Entrega aguardando retirada', IF(e.data_retirada IS NOT NULL, 'Entrega retirada', 'Entrega registrada diretamente')) AS mensagem, IF(o.id_locker IS NOT NULL, 'OCUPADO', IF(e.data_retirada IS NOT NULL, 'RETIRADO', 'CONFIRMADA')) AS status, NULL AS resposta, l.nome AS locker, NULL AS token_publico
    FROM apps.portaria_entregas_locker e
    INNER JOIN apps.portaria_casas h ON h.id = e.id_casa
    INNER JOIN apps.portaria_lockers l ON l.id = e.id_locker
    INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = e.id_casa
    LEFT JOIN apps.portaria_lockers_ocupacoes o ON o.token_ocupacao = e.token_ocupacao AND o.tipo_origem = 'DIRETO'
    WHERE uc.id_usuario = ?
) historico ORDER BY data_hora DESC LIMIT 30";
$stmt = db()->prepare($sql);
$stmt->execute(array($userId, $userId));
json_response(array('ok' => true, 'historico' => $stmt->fetchAll()));
