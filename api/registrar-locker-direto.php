<?php
require_once __DIR__ . '/init.php';
require_post();
validate_csrf();

global $config;
$data = json_input();
$houseId = filter_var($data['id_casa'] ?? null, FILTER_VALIDATE_INT);
$lockerId = filter_var($data['id_locker'] ?? null, FILTER_VALIDATE_INT);
$key = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($data['chave'] ?? ''));
if (!$houseId || !$lockerId) {
    json_response(array('ok' => false, 'erro' => 'Selecione a residência e o locker.'), 422);
}

$pdo = db();
validate_delivery_location($pdo, (int) $houseId, $data);
$ipHash = client_ip_hash();
if (!is_developer_ip()) {
    $since = date('Y-m-d H:i:s', time() - 86400);
    $rate = $pdo->prepare('SELECT COUNT(*) AS total FROM apps.portaria_entregas_locker WHERE ip_hash = ? AND data_hora >= ?');
    $rate->execute(array($ipHash, $since));
    if ((int) $rate->fetchColumn() >= 5) {
        json_response(array('ok' => false, 'erro' => 'Limite de 5 registros por dia atingido.'), 429);
    }
}

$valid = $pdo->prepare('SELECT h.id AS id_casa, h.nome AS casa, l.id AS id_locker, l.nome AS locker FROM apps.portaria_casas h INNER JOIN apps.portaria_condominio co ON co.id = h.id_condominio AND co.chave = ? INNER JOIN apps.portaria_lockers l ON l.id = ? AND l.id_condominio = h.id_condominio AND l.ativo = 1 WHERE h.id = ? AND h.ativo = 1');
$valid->execute(array($key, $lockerId, $houseId));
$delivery = $valid->fetch();
if (!$delivery) {
    json_response(array('ok' => false, 'erro' => 'Residência ou locker indisponível.'), 404);
}

$occupationToken = bin2hex(random_bytes(32));
$insert = $pdo->prepare('INSERT INTO apps.portaria_entregas_locker (id_casa, id_locker, token_ocupacao, ip_hash) VALUES (?, ?, ?, ?)');
$insert->execute(array($houseId, $lockerId, $occupationToken, $ipHash));
$occupy = $pdo->prepare("INSERT IGNORE INTO apps.portaria_lockers_ocupacoes (id_locker, id_casa, token_ocupacao, tipo_origem) VALUES (?, ?, ?, 'DIRETO')");
$occupy->execute(array($lockerId, $houseId, $occupationToken));
if ($occupy->rowCount() !== 1) {
    $pdo->prepare('DELETE FROM apps.portaria_entregas_locker WHERE token_ocupacao = ?')->execute(array($occupationToken));
    json_response(array('ok' => false, 'erro' => 'Este locker acabou de ser ocupado. Escolha outro compartimento.'), 409);
}
$pdo->prepare('DELETE FROM apps.portaria_codigos_entrega WHERE id_casa = ?')->execute(array($houseId));
try {
    send_locker_push($pdo, (int) $delivery['id_casa'], $delivery['casa'], $delivery['locker']);
} catch (Throwable $e) {
    error_log('Portaria locker Push: ' . $e->getMessage());
}
try {
    send_locker_whatsapp($pdo, (int) $delivery['id_casa'], $delivery['casa'], $delivery['locker']);
} catch (Throwable $e) {
    error_log('Portaria locker WhatsApp: ' . $e->getMessage());
}
json_response(array('ok' => true, 'locker' => $delivery['locker']));
