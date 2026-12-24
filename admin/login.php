<?php
require_once dirname(__DIR__) . '/inc/bootstrap.php';

if (is_admin_user(current_user_id())) {
    header('Location: ' . rtrim($config['app']['base_url'], '/') . '/admin/index.php');
    exit;
}

$errorMessage = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $received = $_POST['csrf'] ?? '';
    if (!is_string($received) || !hash_equals(csrf_token(), $received)) {
        $errorMessage = 'A página estava desatualizada. Atualize e tente novamente.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $stmt = db()->prepare('SELECT u.id, u.senha_hash FROM apps.portaria_usuarios u INNER JOIN apps.portaria_condominio c ON c.id = u.id_condominio WHERE u.email = ? AND u.ativo = 1 AND u.admin = 1 LIMIT 1');
        $stmt->execute(array($email));
        $user = $stmt->fetch();

        if ($user && password_verify((string) ($_POST['senha'] ?? ''), $user['senha_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $user['id'];
            create_remembered_login((int) $user['id']);
            db()->prepare('UPDATE apps.portaria_usuarios SET ultimo_login = NOW() WHERE id = ?')->execute(array($user['id']));
            session_write_close();
            header('Location: ' . rtrim($config['app']['base_url'], '/') . '/admin/index.php');
            exit;
        }

        $errorMessage = 'E-mail, senha ou permissão de administrador inválidos.';
    }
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
<meta name="apple-mobile-web-app-title" content="PortaZap Admin">
<title>Administração da portaria</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/app.css?v=<?=asset_version('assets/css/app.css')?>">
<link rel="stylesheet" href="../assets/css/locker.css?v=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app admin-app admin-login-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell admin-login-shell">
    <form method="post" class="locker-card admin-login-card">
        <header class="locker-brand">
            <div class="locker-brand-icon admin-brand-icon"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">ACESSO ADMINISTRATIVO</div></div>
        </header>
        <div class="locker-content">
            <div class="admin-login-hero"><i class="bi bi-person-lock"></i></div>
            <h1 class="locker-title locker-title-center">Administração</h1>
            <p class="locker-description text-center">Entre com um usuário autorizado para gerenciar a portaria.</p>
            <?php if ($errorMessage !== '') { ?><div class="alert alert-danger"><?=$errorMessage?></div><?php } ?>
            <input type="hidden" name="csrf" value="<?=csrf_token()?>">
            <div class="admin-field"><label for="admin-email">E-mail</label><div class="admin-input-wrap"><i class="bi bi-envelope-fill"></i><input id="admin-email" class="form-control" type="email" name="email" required autocomplete="username"></div></div>
            <div class="admin-field"><label for="admin-senha">Senha</label><div class="admin-input-wrap"><i class="bi bi-key-fill"></i><input id="admin-senha" class="form-control" type="password" name="senha" required autocomplete="current-password"></div></div>
            <button class="locker-primary-button admin-login-button"><i class="bi bi-box-arrow-in-right"></i> ENTRAR</button>
            <a href="../morador/painel.php" class="admin-resident-link"><i class="bi bi-house-heart-fill"></i> Voltar para a área do morador</a>
        </div>
    </form>
</main>
<script src="../assets/js/atualizar.js?v=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
