<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070b14">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="PortaZap Locker">
<title>Registrar locker</title>
<link rel="manifest" href="/apps/portaria/manifest-locker.php?chave=<?=rawurlencode($chave)?>">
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
            <div class="locker-brand-icon"><i class="bi bi-box-seam-fill" aria-hidden="true"></i></div>
            <div>
                <div class="locker-brand-name">PORTAZAP</div>
                <div class="locker-brand-subtitle">ENTREGA INTELIGENTE</div>
            </div>
        </header>

        <div class="locker-content">
            <section id="etapa-casas">
                <div class="locker-step">ETAPA 1 DE 3</div>
                <h1 class="locker-title">Para qual residência é a entrega?</h1>
                <p class="locker-description">Escolha a casa que receberá a encomenda.</p>
                <div id="casas" class="locker-house-list"></div>
            </section>

            <section id="etapa-lockers" class="d-none">
                <button id="voltar-casas" type="button" class="locker-back"><i class="bi bi-arrow-left"></i> Casas</button>
                <div class="locker-step">ETAPA 2 DE 3</div>
                <h1 id="casa-selecionada" class="locker-title"></h1>
                <p class="locker-description">Selecione um compartimento disponível.</p>
                <div id="codigo-entrega-card" class="locker-delivery-code">
                    <span class="locker-delivery-code-icon"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></span>
                    <span class="locker-delivery-code-copy">
                        <small>CÓDIGO DE ENTREGA</small>
                        <strong id="codigo-entrega-valor">Consultando...</strong>
                    </span>
                </div>
                <div id="lockers" class="locker-grid"></div>
            </section>

            <section id="etapa-confirmacao" class="d-none text-center">
                <button id="voltar-lockers" type="button" class="locker-back"><i class="bi bi-arrow-left"></i> Lockers</button>
                <div class="locker-step">ETAPA 3 DE 3</div>
                <div class="locker-hero-icon"><i class="bi bi-box2-heart-fill" aria-hidden="true"></i></div>
                <h1 id="locker-selecionado" class="locker-title locker-title-center"></h1>
                <p id="entrega-selecionada" class="locker-description text-center"></p>
                <div class="locker-instruction">
                    <i class="bi bi-door-closed-fill" aria-hidden="true"></i>
                    <span>Coloque a encomenda no locker e bata a porta.</span>
                </div>
                <button id="confirmar" type="button" class="locker-primary-button">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span class="locker-button-copy">
                        <strong>Confirmar entrega</strong>
                        <small>Enviar aviso ao morador</small>
                    </span>
                </button>
            </section>

            <section id="etapa-sucesso" class="d-none text-center">
                <div class="locker-success-icon"><i class="bi bi-check-lg" aria-hidden="true"></i></div>
                <h1 class="locker-title locker-title-center">Mensagem enviada</h1>
                <p id="mensagem-sucesso" class="locker-description text-center"></p>
                <button id="nova-entrega" type="button" class="locker-primary-button">
                    <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                    REGISTRAR NOVA ENTREGA
                </button>
            </section>

            <div id="retorno" class="locker-error d-none"></div>
            <div id="contador-retorno" class="locker-timeout d-none"><i class="bi bi-clock"></i> Voltando às casas em <strong><span>60</span>s</strong></div>
        </div>
    </div>
</main>
<script>window.PORTARIA_CHAVE='<?=$chave?>';</script>
<script src="/apps/portaria/assets/js/locker.js?nocache=<?=$semCache?>"></script>
<script src="/apps/portaria/assets/js/atualizar.js?nocache=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
