<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; $chave = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($_GET['chave'] ?? '')); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070b14">
<title>Portaria virtual</title>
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
            <div class="locker-step">CHAMAR MORADOR</div>
            <h1 class="locker-title">Para qual residência você deseja chamar?</h1>
            <p class="locker-description">Escolha a casa para avisar que você chegou.</p>
            <div id="casas" class="locker-house-list"></div>
            <div id="erro" class="locker-error d-none"></div>
        </div>
    </div>
</main>

<div class="modal fade locker-modal" id="morador-indisponivel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="locker-modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <h2 id="titulo-indisponivel" class="locker-title locker-title-center">Morador indisponível</h2>
                <p class="locker-description text-center">Este morador não está disponível pelo QR Code. Entre em contato pela portaria eletrônica.</p>
                <button type="button" class="locker-primary-button" data-bs-dismiss="modal">ENTENDI</button>
            </div>
        </div>
    </div>
</div>
<script>window.PORTARIA_BASE='../';window.PORTARIA_CHAVE='<?=$chave?>';</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/apps/portaria/assets/js/entregador.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
