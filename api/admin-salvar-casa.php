<?php
require_once __DIR__ . '/init.php';
require_post();
$userId = require_admin();
$condominiumId = current_admin_condominium_id($userId);
validate_csrf();

$data = json_input();
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$name = trim((string) ($data['nome'] ?? ''));
$description = trim((string) ($data['descricao'] ?? ''));
$active = !empty($data['ativo']) ? 1 : 0;
if ($name === '' || mb_strlen($name) > 100 || mb_strlen($description) > 255) {
    json_response(array('ok' => false, 'erro' => 'Informe um nome valido para a residencia.'), 422);
}
if ($id) {
    $exists = db()->prepare('SELECT id FROM apps.portaria_casas WHERE id = ? AND id_condominio = ? LIMIT 1');
    $exists->execute(array($id, $condominiumId));
    if (!$exists->fetch()) {
        json_response(array('ok' => false, 'erro' => 'Residencia nao encontrada neste condominio.'), 404);
    }
    $stmt = db()->prepare('UPDATE apps.portaria_casas SET nome = ?, descricao = ?, ativo = ? WHERE id = ? AND id_condominio = ?');
    $stmt->execute(array($name, $description === '' ? null : $description, $active, $id, $condominiumId));
} else {
    $planStmt = db()->prepare("SELECT limite_casas FROM apps.portaria_condominio WHERE id = ? AND status_assinatura IN ('ATIVO', 'TESTE') LIMIT 1");
    $planStmt->execute(array($condominiumId));
    $houseLimit = (int) $planStmt->fetchColumn();
    $countStmt = db()->prepare('SELECT COUNT(*) AS total FROM apps.portaria_casas WHERE id_condominio = ?');
    $countStmt->execute(array($condominiumId));
    $usedHouses = (int) $countStmt->fetchColumn();
    if ($houseLimit < 1) {
        json_response(array('ok' => false, 'erro' => 'O plano deste condominio ainda nao possui limite de residencias configurado.'), 422);
    }
    if ($usedHouses >= $houseLimit) {
        json_response(array('ok' => false, 'erro' => 'O limite de ' . $houseLimit . ' residencias do plano foi atingido.'), 422);
    }
    $stmt = db()->prepare("INSERT INTO apps.portaria_casas (id_condominio, nome, descricao, ativo) SELECT c.id, ?, ?, ? FROM apps.portaria_condominio c WHERE c.id = ? AND c.status_assinatura IN ('ATIVO', 'TESTE') AND (SELECT COUNT(*) FROM apps.portaria_casas existentes WHERE existentes.id_condominio = c.id) < c.limite_casas");
    $stmt->execute(array($name, $description === '' ? null : $description, $active, $condominiumId));
    if ($stmt->rowCount() !== 1) {
        json_response(array('ok' => false, 'erro' => 'Nao foi possivel incluir a residencia porque o plano nao permite novas inclusoes.'), 422);
    }
}
json_response(array('ok' => true));

