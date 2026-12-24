<?php
require_once __DIR__ . '/init.php';
require_post();
$adminUserId = require_admin();
$condominiumId = current_admin_condominium_id($adminUserId);
validate_csrf();

$data = json_input();
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$name = trim((string) ($data['nome'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$password = (string) ($data['senha'] ?? '');
$active = !empty($data['ativo']) ? 1 : 0;
$admin = !empty($data['admin']) ? 1 : 0;
$houseIds = array_values(array_unique(array_filter(array_map('intval', is_array($data['casas'] ?? null) ? $data['casas'] : array()))));
if ($name === '' || mb_strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    json_response(array('ok' => false, 'erro' => 'Informe nome e e-mail validos.'), 422);
}
if (!$id && $password === '') {
    json_response(array('ok' => false, 'erro' => 'Informe a senha do novo usuario.'), 422);
}
if ($password !== '' && strlen($password) < 3) {
    json_response(array('ok' => false, 'erro' => 'A senha deve ter pelo menos 3 caracteres.'), 422);
}
$duplicate = db()->prepare('SELECT id FROM apps.portaria_usuarios WHERE email = ? AND id <> ? LIMIT 1');
$duplicate->execute(array($email, $id ?: 0));
if ($duplicate->fetch()) {
    json_response(array('ok' => false, 'erro' => 'Este e-mail ja esta cadastrado.'), 409);
}
if ($id) {
    $exists = db()->prepare('SELECT id FROM apps.portaria_usuarios WHERE id = ? AND id_condominio = ? LIMIT 1');
    $exists->execute(array($id, $condominiumId));
    if (!$exists->fetch()) {
        json_response(array('ok' => false, 'erro' => 'Usuario nao encontrado neste condominio.'), 404);
    }
    if ($password !== '') {
        $stmt = db()->prepare('UPDATE apps.portaria_usuarios SET nome = ?, email = ?, senha_hash = ?, admin = ?, ativo = ? WHERE id = ? AND id_condominio = ?');
        $stmt->execute(array($name, $email, password_hash($password, PASSWORD_DEFAULT), $admin, $active, $id, $condominiumId));
    } else {
        $stmt = db()->prepare('UPDATE apps.portaria_usuarios SET nome = ?, email = ?, admin = ?, ativo = ? WHERE id = ? AND id_condominio = ?');
        $stmt->execute(array($name, $email, $admin, $active, $id, $condominiumId));
    }
    $userId = (int) $id;
} else {
    $stmt = db()->prepare('INSERT INTO apps.portaria_usuarios (id_condominio, nome, email, senha_hash, admin, ativo) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute(array($condominiumId, $name, $email, password_hash($password, PASSWORD_DEFAULT), $admin, $active));
    $last = db()->prepare('SELECT id FROM apps.portaria_usuarios WHERE email = ? AND id_condominio = ? LIMIT 1');
    $last->execute(array($email, $condominiumId));
    $userId = (int) $last->fetchColumn();
}
db()->prepare('DELETE uc FROM apps.portaria_usuarios_casas uc INNER JOIN apps.portaria_usuarios u ON u.id = uc.id_usuario WHERE uc.id_usuario = ? AND u.id_condominio = ?')->execute(array($userId, $condominiumId));
foreach ($houseIds as $houseId) {
    $valid = db()->prepare('SELECT id FROM apps.portaria_casas WHERE id = ? AND id_condominio = ? LIMIT 1');
    $valid->execute(array($houseId, $condominiumId));
    if ($valid->fetch()) {
        db()->prepare('INSERT INTO apps.portaria_usuarios_casas (id_usuario, id_casa) VALUES (?, ?)')->execute(array($userId, $houseId));
    }
}
json_response(array('ok' => true));
