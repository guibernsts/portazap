<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; $chave = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? '')); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070b14">
<title>Chamar morador</title>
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
        <div class="locker-content">
            <a href="../entregador-<?=$chave?>" class="locker-back"><i class="bi bi-arrow-left"></i> Casas</a>
            <div class="locker-step">PREPARAR CHAMADA</div>
            <h1 id="casa" class="locker-title"></h1>
            <p class="locker-description">Informe rapidamente o motivo da sua visita.</p>

            <div id="localizacao-box" class="locker-location">
                <div><i class="bi bi-geo-alt-fill"></i> Confirme que você está próximo da portaria.</div>
                <button id="ativar-localizacao" type="button" class="locker-secondary-button">ATIVAR LOCALIZAÇÃO</button>
                <div id="status-localizacao" class="d-none"></div>
            </div>

            <label for="mensagem" class="locker-label">Mensagem</label>
            <textarea id="mensagem" maxlength="500" class="locker-textarea" rows="3" placeholder="Ex.: Encomenda"></textarea>
            <div class="locker-suggestions" id="sugestoes"></div>
            <button id="chamar" class="locker-primary-button">
                <i class="bi bi-bell-fill" aria-hidden="true"></i>
                CHAMAR MORADOR
            </button>
            <div id="erro" class="locker-error d-none"></div>
        </div>
    </div>
</main>
<script>window.PORTARIA_BASE='../';window.PORTARIA_RETORNO_CASAS='../entregador-<?=$chave?>';window.PORTARIA_INATIVIDADE_ESPERAR_CONCLUSAO=false;</script>
<script src="/apps/portaria/assets/js/chamar.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/entregador-inatividade.js?nocache=<?=asset_version('assets/js/entregador-inatividade.js')?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
