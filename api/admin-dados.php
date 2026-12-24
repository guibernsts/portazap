<?php
require_once __DIR__ . '/init.php';
$userId = require_admin();
$condominiumId = current_admin_condominium_id($userId);

$condominiumStmt = db()->prepare("SELECT id,nome,codigo_plano,limite_casas,status_assinatura,validade_fim FROM apps.portaria_condominio WHERE id = ? LIMIT 1");
$condominiumStmt->execute(array($condominiumId));
$condominium = $condominiumStmt->fetch();

$housesStmt = db()->prepare('SELECT id, nome, descricao, ativo FROM apps.portaria_casas WHERE id_condominio = ? ORDER BY nome');
$housesStmt->execute(array($condominiumId));
$houses = $housesStmt->fetchAll();

$usersStmt = db()->prepare("SELECT u.id, u.nome, u.email, u.admin, u.ativo, GROUP_CONCAT(c.id ORDER BY c.id SEPARATOR ',') AS casas FROM apps.portaria_usuarios u LEFT JOIN apps.portaria_usuarios_casas uc ON uc.id_usuario = u.id LEFT JOIN apps.portaria_casas c ON c.id = uc.id_casa AND c.id_condominio = u.id_condominio WHERE u.id_condominio = ? GROUP BY u.id, u.nome, u.email, u.admin, u.ativo ORDER BY u.nome");
$usersStmt->execute(array($condominiumId));
$users = $usersStmt->fetchAll();

$usageStmt = db()->prepare('SELECT COUNT(*) AS total FROM apps.portaria_casas WHERE id_condominio = ?');
$usageStmt->execute(array($condominiumId));
$usedHouses = (int) $usageStmt->fetchColumn();

json_response(array(
    'ok' => true,
    'csrf' => csrf_token(),
    'condominio' => $condominium,
    'uso_plano' => array(
        'casas_utilizadas' => $usedHouses,
        'limite_casas' => (int) ($condominium['limite_casas'] ?? 0),
    ),
    'casas' => $houses,
    'usuarios' => $users,
));

