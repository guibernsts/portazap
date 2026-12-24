<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; $userId = require_user(false); $isAdmin = is_admin_user($userId); ?>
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
<link rel="manifest" href="../manifest.json">
<title>Portaria - morador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/apps/portaria/assets/css/app.css?nocache=<?=$semCache?>">
<link rel="stylesheet" href="/apps/portaria/assets/css/locker.css?nocache=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app resident-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell resident-shell">
    <div class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon"><i class="bi bi-house-heart-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">ÁREA DO MORADOR</div></div>
        </header>
        <div class="locker-content">
            <?php if ($isAdmin) { ?><a href="../admin/index.php" class="resident-admin-link"><i class="bi bi-gear-fill"></i> Administração</a><?php } ?>
            <div class="locker-step">MINHA RESIDÊNCIA</div>
            <h1 id="casas" class="locker-title resident-houses">Carregando...</h1>

            <div class="resident-action-list">
                <a href="notificacoes.php" class="resident-action-card" data-transicao>
                    <span class="resident-section-icon"><i class="bi bi-bell-fill"></i></span>
                    <span class="resident-section-copy"><strong>Notificações</strong><span>Ativar avisos de chamadas e entregas.</span></span>
                    <i class="bi bi-chevron-right resident-action-arrow"></i>
                </a>
                <a href="codigo-entrega.php" class="resident-action-card resident-code-action" data-transicao>
                    <span class="resident-section-icon"><i class="bi bi-shield-lock-fill"></i></span>
                    <span class="resident-section-copy"><strong>Informar código</strong><span>Deixe o código disponível para o entregador.</span></span>
                    <i class="bi bi-chevron-right resident-action-arrow"></i>
                </a>
            </div>
            <div id="mensagem" class="alert d-none"></div>

            <div class="resident-section-heading resident-locker-heading"><i class="bi bi-box-seam-fill"></i><h2>Entregas aguardando retirada</h2></div>
            <div id="lockers-ocupados" class="resident-occupied-list"><div class="text-secondary">Carregando...</div></div>

            <div class="resident-section-heading"><i class="bi bi-clock-history"></i><h2>Histórico recente</h2></div>
            <div id="historico" class="resident-history"><div class="text-secondary">Carregando...</div></div>
            <a href="logout.php" class="resident-logout"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </div>
</main>
<script>window.PORTARIA_BASE='../';</script>
<script src="/apps/portaria/assets/js/morador-transicoes.js?nocache=<?=asset_version('assets/js/morador-transicoes.js')?>"></script>
<script src="/apps/portaria/assets/js/morador.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
