<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; require_user(false); ?>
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
<title>Ativar notificações</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/apps/portaria/assets/css/app.css?nocache=<?=$semCache?>">
<link rel="stylesheet" href="/apps/portaria/assets/css/locker.css?nocache=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app resident-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell resident-form-shell">
    <div class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon"><i class="bi bi-bell-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">NOTIFICAÇÕES</div></div>
        </header>
        <div class="locker-content">
            <a href="painel.php" class="locker-back resident-page-back" data-transicao><i class="bi bi-arrow-left"></i> Minha residência</a>
            <div class="resident-form-hero"><i class="bi bi-bell-fill"></i></div>
            <h1 class="locker-title locker-title-center">Não perca nenhuma entrega</h1>
            <p class="locker-description text-center">Ative os avisos neste aparelho para receber chamadas e confirmações do locker.</p>
            <div id="ios" class="alert alert-info d-none">No iPhone/iPad, adicione esta página à Tela de Início e abra o aplicativo instalado antes de ativar.</div>
            <div id="mensagem" class="alert d-none"></div>
            <button id="ativar" type="button" class="locker-primary-button resident-form-button">
                <i class="bi bi-bell-fill"></i>
                <span>ATIVAR NOTIFICAÇÕES</span>
            </button>
        </div>
    </div>
</main>
<script>window.PORTARIA_BASE='../';</script>
<script src="/apps/portaria/assets/js/morador-transicoes.js?nocache=<?=asset_version('assets/js/morador-transicoes.js')?>"></script>
<script src="/apps/portaria/assets/js/notificacoes.js?nocache=<?=asset_version('assets/js/notificacoes.js')?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
