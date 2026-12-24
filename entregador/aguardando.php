<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; $chave = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? '')); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070b14">
<title>Aguardando morador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/apps/portaria/assets/css/app.css?nocache=<?=$semCache?>">
<link rel="stylesheet" href="/apps/portaria/assets/css/locker.css?nocache=<?=asset_version('assets/css/locker.css')?>">
</head>
<body class="locker-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente">
    <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
</button>
<main class="locker-shell">
    <div class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon"><i class="bi bi-bell-fill" aria-hidden="true"></i></div>
            <div>
                <div class="locker-brand-name">PORTAZAP</div>
                <div class="locker-brand-subtitle">PORTARIA INTELIGENTE</div>
            </div>
        </header>
        <div class="locker-content text-center">
            <div id="icone" class="call-status-icon waiting-hourglass">&#9203;</div>
            <h1 id="titulo" class="locker-title locker-title-center">Chamando morador...</h1>
            <p id="texto" class="locker-description text-center">Aguardando resposta.</p>
            <div id="tempo-chamada" class="call-countdown">
                <div class="call-progress" role="progressbar" aria-label="Tempo restante da chamada" aria-valuemin="0" aria-valuemax="100">
                    <div id="progresso-chamada" class="call-progress-bar" style="width:100%" aria-valuenow="100"></div>
                </div>
                <div id="contador-chamada" class="call-counter">Calculando tempo restante...</div>
            </div>
            <div id="lockers" class="locker-grid d-none"><p class="locker-grid-title">Em qual locker a encomenda foi deixada?</p></div>
            <a id="voltar" href="../entregador-<?=$chave?>" class="locker-primary-button d-none">NOVA CHAMADA</a>
        </div>
    </div>
</main>
<script>window.PORTARIA_BASE='../';window.PORTARIA_RETORNO_CASAS='../entregador-<?=$chave?>';window.PORTARIA_INATIVIDADE_ESPERAR_CONCLUSAO=true;</script>
<script src="/apps/portaria/assets/js/aguardando.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/entregador-inatividade.js?nocache=<?=asset_version('assets/js/entregador-inatividade.js')?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
