<?php
ob_start();
require_once dirname(__DIR__) . '/inc/bootstrap.php';
require dirname(__DIR__) . '/inc/no-cache.php';

$showWhatsappAccessPage = function($message, $status)
    {
    http_response_code($status); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mensagem da portaria</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container py-5" style="max-width:620px">
<div class="alert alert-warning text-center"><?=$message?></div>
</main>
</body>
</html>
<?php
    exit;
    };

global $config;
$token = (string) ($_GET['token'] ?? '');
$userId = filter_var($_GET['usuario'] ?? null, FILTER_VALIDATE_INT);
$signature = (string) ($_GET['assinatura'] ?? '');
$expected = hash_hmac('sha256', 'portaria-whatsapp|' . $token . '|' . (int) $userId, $config['app']['ip_hash_secret']);

if (!valid_public_token($token) || !$userId || !preg_match('/^[a-f0-9]{64}$/D', $signature) || !hash_equals($expected, $signature)) {
    $showWhatsappAccessPage('Link inválido ou expirado.', 403);
}

$stmt = db()->prepare("SELECT UNIX_TIMESTAMP(c.expira_em) AS expira_em FROM apps.portaria_chamadas c INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_casa = c.id_casa INNER JOIN apps.portaria_usuarios u ON u.id = uc.id_usuario AND u.ativo = 1 WHERE c.token_publico = ? AND uc.id_usuario = ? AND c.status IN ('AGUARDANDO', 'VISUALIZADA') AND c.expira_em >= NOW() LIMIT 1");
$stmt->execute(array($token, $userId));
$expires = (int) $stmt->fetchColumn();
if ($expires <= 0) {
    $showWhatsappAccessPage('O entregador já não está aguardando. Esta mensagem expirou ou já foi respondida.', 410);
}

session_regenerate_id(true);
grant_whatsapp_call_access($token, (int) $userId, $expires);
ob_clean();
header('Location: chamada.php?token=' . rawurlencode($token));
exit;
