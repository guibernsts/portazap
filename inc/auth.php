<?php
declare(strict_types=1);

function portaria_base_url(): string
{
    global $config;
    return rtrim((string) $config['app']['base_url'], '/');
}

function current_user_id(): int
{
    if (isset($_SESSION['usuario_id']) && (int) $_SESSION['usuario_id'] > 0) {
        return (int) $_SESSION['usuario_id'];
    }
    return restore_remembered_login();
}

function remember_cookie_options(int $expires): array
{
    return array(
        'expires' => $expires,
        'path' => '/apps/portaria/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    );
}

function create_remembered_login(int $userId): void
{
    $selector = bin2hex(random_bytes(16));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + (10 * 365 * 86400);
    $stmt = db()->prepare('INSERT INTO apps.portaria_login_tokens (id_usuario, seletor, token_hash, expira_em) VALUES (?, ?, ?, ?)');
    $stmt->execute(array($userId, $selector, hash('sha256', $validator), date('Y-m-d H:i:s', $expires)));
    setcookie('PORTARIA_REMEMBER', $selector . ':' . $validator, remember_cookie_options($expires));
}

function restore_remembered_login(): int
{
    $cookie = $_COOKIE['PORTARIA_REMEMBER'] ?? '';
    if (!is_string($cookie) || preg_match('/^([a-f0-9]{32}):([a-f0-9]{64})$/D', $cookie, $parts) !== 1) {
        return 0;
    }
    $stmt = db()->prepare('SELECT t.id, t.id_usuario, t.token_hash FROM apps.portaria_login_tokens t INNER JOIN apps.portaria_usuarios u ON u.id = t.id_usuario AND u.ativo = 1 WHERE t.seletor = ? AND t.expira_em > NOW() LIMIT 1');
    $stmt->execute(array($parts[1]));
    $token = $stmt->fetch();
    if (!$token || !hash_equals($token['token_hash'], hash('sha256', $parts[2]))) {
        clear_remembered_login();
        return 0;
    }
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $token['id_usuario'];
    db()->prepare('UPDATE apps.portaria_login_tokens SET ultimo_uso = NOW() WHERE id = ?')->execute(array($token['id']));
    return (int) $token['id_usuario'];
}

function clear_remembered_login(): void
{
    $cookie = $_COOKIE['PORTARIA_REMEMBER'] ?? '';
    if (is_string($cookie) && preg_match('/^([a-f0-9]{32}):/', $cookie, $parts) === 1) {
        db()->prepare('DELETE FROM apps.portaria_login_tokens WHERE seletor = ?')->execute(array($parts[1]));
    }
    setcookie('PORTARIA_REMEMBER', '', remember_cookie_options(time() - 3600));
    unset($_COOKIE['PORTARIA_REMEMBER']);
}

function require_user(bool $json = true): int
{
    $id = current_user_id();
    if ($id > 0) {
        return $id;
    }

    if ($json) {
        json_response(array('ok' => false, 'erro' => 'Autenticação necessária.'), 401);
    }

    $return = rawurlencode($_SERVER['REQUEST_URI'] ?? 'painel.php');
    header('Location: ' . portaria_base_url() . '/morador/login.php?return=' . $return);
    exit;
}

function is_admin_user(int $userId): bool
{
    return current_admin_condominium_id($userId) > 0;
}

function current_admin_condominium_id(int $userId = 0): int
{
    if ($userId <= 0) {
        $userId = current_user_id();
    }
    if ($userId <= 0) {
        return 0;
    }
    $stmt = db()->prepare('SELECT u.id_condominio FROM apps.portaria_usuarios u INNER JOIN apps.portaria_condominio c ON c.id = u.id_condominio WHERE u.id = ? AND u.ativo = 1 AND u.admin = 1 LIMIT 1');
    $stmt->execute(array($userId));
    return (int) $stmt->fetchColumn();
}

function require_admin(bool $json = true): int
{
    $userId = current_user_id();
    if ($userId > 0 && is_admin_user($userId)) {
        return $userId;
    }
    if ($json) {
        json_response(array('ok' => false, 'erro' => 'Acesso administrativo necessario.'), 403);
    }
    header('Location: ' . portaria_base_url() . '/admin/login.php');
    exit;
}

function user_has_house(PortariaDatabase $pdo, int $userId, int $houseId): bool
{
    $stmt = $pdo->prepare('SELECT 1 AS permitido FROM apps.portaria_usuarios_casas uc INNER JOIN apps.portaria_usuarios u ON u.id = uc.id_usuario AND u.ativo = 1 WHERE uc.id_usuario = ? AND uc.id_casa = ? LIMIT 1');
    $stmt->execute(array($userId, $houseId));
    return (bool) $stmt->fetchColumn();
}

function grant_whatsapp_call_access(string $token, int $userId, int $expires): void
{
    if (!isset($_SESSION['portaria_whatsapp_chamadas']) || !is_array($_SESSION['portaria_whatsapp_chamadas'])) {
        $_SESSION['portaria_whatsapp_chamadas'] = array();
    }
    $_SESSION['portaria_whatsapp_chamadas'][$token] = array('id_usuario' => $userId, 'expira_em' => $expires);
}

function whatsapp_call_user_id(string $token): int
{
    $access = $_SESSION['portaria_whatsapp_chamadas'][$token] ?? null;
    if (!is_array($access) || (int) ($access['id_usuario'] ?? 0) <= 0 || (int) ($access['expira_em'] ?? 0) < time()) {
        if (isset($_SESSION['portaria_whatsapp_chamadas'][$token])) {
            unset($_SESSION['portaria_whatsapp_chamadas'][$token]);
        }
        return 0;
    }
    return (int) $access['id_usuario'];
}

function call_user_id(string $token): int
{
    $userId = whatsapp_call_user_id($token);
    if ($userId > 0) {
        return $userId;
    }
    return current_user_id();
}
