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
<title>Informar código de entrega</title>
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
            <div class="locker-brand-icon resident-code-brand"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">CÓDIGO DE ENTREGA</div></div>
        </header>
        <div class="locker-content">
            <a href="painel.php" class="locker-back resident-page-back" data-transicao><i class="bi bi-arrow-left"></i> Minha residência</a>
            <h1 class="locker-title">Informe o código</h1>
            <p class="locker-description">O entregador verá este código depois de escolher sua residência. Ele será removido quando a entrega for confirmada.</p>
            <div id="casa-box" class="resident-field d-none">
                <label for="casa">Residência</label>
                <select id="casa" class="form-select"></select>
            </div>
            <div class="resident-field resident-code-field">
                <label for="codigo">Código da entrega</label>
                <div class="resident-code-input-wrap">
                    <i class="bi bi-key-fill"></i>
                    <input id="codigo" type="text" class="form-control" maxlength="30" inputmode="text" autocomplete="off" autocapitalize="characters" placeholder="Ex.: 1193">
                </div>
                <small>Use números, letras ou hífen.</small>
            </div>
            <div id="mensagem" class="alert d-none"></div>
            <button id="salvar" type="button" class="locker-primary-button resident-form-button"><i class="bi bi-check-circle-fill"></i> SALVAR CÓDIGO</button>
            <button id="remover" type="button" class="resident-secondary-button d-none"><i class="bi bi-trash3-fill"></i> Remover código atual</button>
        </div>
    </div>
</main>
<script src="/apps/portaria/assets/js/morador-transicoes.js?nocache=<?=asset_version('assets/js/morador-transicoes.js')?>"></script>
<script src="/apps/portaria/assets/js/codigo-entrega.js?nocache=<?=asset_version('assets/js/codigo-entrega.js')?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
