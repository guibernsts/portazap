<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; $token = (string) ($_GET['token'] ?? ''); if (call_user_id($token) <= 0) { require_user(false); } ?>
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
<title>Chamada da portaria</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/apps/portaria/assets/css/app.css?nocache=<?=$semCache?>">
<link rel="stylesheet" href="/apps/portaria/assets/css/locker.css?nocache=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app resident-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell resident-call-shell">
    <div class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon resident-call-brand"><i class="bi bi-bell-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">CHAMADA NA PORTARIA</div></div>
        </header>
        <div class="locker-content card-body text-center">
            <div class="resident-call-icon"><i class="bi bi-bell-fill"></i></div>
            <div class="locker-step">ATENÇÃO</div>
            <h1 class="locker-title locker-title-center">Alguém está na portaria</h1>
            <p id="casa" class="resident-call-house"></p>
            <p id="mensagem" class="resident-call-message"></p>
            <div id="respostas" class="resident-response-list"></div>
            <div id="retorno" class="alert d-none"></div>
        </div>
    </div>
</main>
<script>window.PORTARIA_BASE='../';</script>
<script src="/apps/portaria/assets/js/chamada.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
