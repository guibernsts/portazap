<?php
require_once dirname(__DIR__) . '/inc/bootstrap.php';
if (current_user_id() > 0) { header('Location: painel.php'); exit; }
$error = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $received = $_POST['csrf'] ?? '';
    if (is_string($received) && hash_equals(csrf_token(), $received)) {
        $email = trim((string) ($_POST['email'] ?? ''));
        $stmt = db()->prepare('SELECT id, senha_hash FROM apps.portaria_usuarios WHERE email = ? AND ativo = 1 LIMIT 1');
        $stmt->execute(array($email));
        $user = $stmt->fetch();
        if ($user && password_verify((string) ($_POST['senha'] ?? ''), $user['senha_hash'])) {
            session_regenerate_id(true); $_SESSION['usuario_id'] = (int) $user['id'];
            create_remembered_login((int) $user['id']);
            db()->prepare('UPDATE apps.portaria_usuarios SET ultimo_login = NOW() WHERE id = ?')->execute(array($user['id']));
            $return = $_GET['return'] ?? 'painel.php';
            if (!is_string($return) || strpos($return, '/apps/portaria/') !== 0 || strpos($return, '://') !== false) { $return = 'painel.php'; }
            header('Location: ' . $return); exit;
        }
    }
    $error = true;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070b14">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="PortaZap">
<title>Login do morador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/apps/portaria/assets/css/app.css">
<link rel="stylesheet" href="/apps/portaria/assets/css/locker.css?nocache=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app resident-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell resident-login-shell">
    <form method="post" class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon"><i class="bi bi-person-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">ÁREA DO MORADOR</div></div>
        </header>
        <div class="locker-content">
            <div class="locker-step">BEM-VINDO</div>
            <h1 class="locker-title">Entre na sua residência</h1>
            <p class="locker-description">Acompanhe chamadas, entregas e notificações.</p>
            <?php if ($error) { ?><div class="locker-error">E-mail ou senha inválidos.</div><?php } ?>
            <input type="hidden" name="csrf" value="<?=csrf_token()?>">
            <label class="locker-label" for="email">E-mail</label>
            <input id="email" class="resident-input" type="email" name="email" required autocomplete="username" placeholder="seu@email.com">
            <label class="locker-label resident-password-label" for="senha">Senha</label>
            <input id="senha" class="resident-input" type="password" name="senha" required autocomplete="current-password" placeholder="Sua senha">
            <button class="locker-primary-button resident-login-button"><i class="bi bi-box-arrow-in-right"></i> ENTRAR</button>
        </div>
    </form>
</main>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
