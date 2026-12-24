<?php
declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function validate_csrf(): void
{
    $received = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
    if (!is_string($received) || !hash_equals(csrf_token(), $received)) {
        json_response(array('ok' => false, 'erro' => 'Requisição inválida.'), 403);
    }
}

function json_input(): array
{
    $data = json_decode((string) file_get_contents('php://input'), true);
    return is_array($data) ? $data : array();
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        json_response(array('ok' => false, 'erro' => 'Método não permitido.'), 405);
    }
}

function valid_public_token($token): bool
{
    return is_string($token) && preg_match('/^[a-f0-9]{64}$/D', $token) === 1;
}

function client_ip_hash(): string
{
    global $config;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    return hash_hmac('sha256', $ip, $config['app']['ip_hash_secret'], true);
}

function is_developer_ip(): bool
{
    $file = dirname(__DIR__, 3) . '/iadm/ip_desenvolvedor.txt';
    if (!is_file($file)) {
        return false;
    }
    $developerIp = trim((string) file_get_contents($file));
    $currentIp = $_SERVER['REMOTE_ADDR'] ?? '';
    return $developerIp !== '' && $currentIp === $developerIp;
}

function location_settings(): array
{
    static $settings = null;
    if ($settings === null) {
        $settings = require __DIR__ . '/localizacao.php';
    }
    return $settings;
}

function location_required(): bool
{
    $settings = location_settings();
    return (int) ($settings['exigir_localizacao'] ?? 0) === 1;
}

function validate_delivery_location(PortariaDatabase $pdo, int $houseId, array $data): bool
{
    if (!location_required()) {
        return false;
    }

    $settings = location_settings();
    $stmt = $pdo->prepare('SELECT co.latitude, co.longitude FROM apps.portaria_casas c INNER JOIN apps.portaria_condominio co ON co.id = c.id_condominio WHERE c.id = ? LIMIT 1');
    $stmt->execute(array($houseId));
    $condominium = $stmt->fetch();
    $portariaLatitude = (float) ($condominium['latitude'] ?? 0);
    $portariaLongitude = (float) ($condominium['longitude'] ?? 0);
    if ($portariaLatitude === 0.0 && $portariaLongitude === 0.0) {
        json_response(array('ok' => false, 'erro' => 'Localização da portaria ainda não foi configurada.'), 500);
    }

    if (!isset($data['latitude'], $data['longitude'], $data['precisao']) || !is_numeric($data['latitude']) || !is_numeric($data['longitude']) || !is_numeric($data['precisao'])) {
        return false;
    }

    $latitude = (float) $data['latitude'];
    $longitude = (float) $data['longitude'];
    $precisao = (float) $data['precisao'];
    if ($precisao > (float) ($settings['precisao_maxima_metros'] ?? 200)) {
        return false;
    }

    $earthRadius = 6371000;
    $latitudeDifference = deg2rad($portariaLatitude - $latitude);
    $longitudeDifference = deg2rad($portariaLongitude - $longitude);
    $calculation = sin($latitudeDifference / 2) * sin($latitudeDifference / 2) + cos(deg2rad($latitude)) * cos(deg2rad($portariaLatitude)) * sin($longitudeDifference / 2) * sin($longitudeDifference / 2);
    $distance = $earthRadius * 2 * atan2(sqrt($calculation), sqrt(1 - $calculation));
    if ($distance > (float) ($settings['raio_metros'] ?? 150)) {
        json_response(array('ok' => false, 'erro' => 'Você precisa estar próximo à portaria para continuar.'), 403);
    }
    return true;
}

function expire_call(PortariaDatabase $pdo, string $token): void
{
    $stmt = $pdo->prepare("UPDATE apps.portaria_chamadas SET status = 'EXPIRADA' WHERE token_publico = ? AND status IN ('AGUARDANDO', 'VISUALIZADA') AND expira_em <= NOW()");
    $stmt->execute(array($token));
}
