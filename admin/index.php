<?php require_once dirname(__DIR__) . '/inc/bootstrap.php'; require dirname(__DIR__) . '/inc/no-cache.php'; require_admin(false); ?>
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
<body class="locker-app admin-app">
<button type="button" class="locker-refresh" onclick="var u=new URL(location.href);u.searchParams.set('atualizar',Date.now());location.replace(u.href)" aria-label="Atualizar e buscar a versão mais recente"><i class="bi bi-arrow-clockwise"></i></button>
<main class="locker-shell admin-shell">
    <div class="locker-card">
        <header class="locker-brand">
            <div class="locker-brand-icon admin-brand-icon"><i class="bi bi-gear-fill" aria-hidden="true"></i></div>
            <div><div class="locker-brand-name">PORTAZAP</div><div class="locker-brand-subtitle">ADMINISTRAÇÃO</div></div>
        </header>
        <div class="locker-content admin-content">
            <div class="admin-toolbar">
                <a href="../morador/painel.php" class="locker-back"><i class="bi bi-house-heart-fill"></i> Área do morador</a>
                <a href="logout.php" class="admin-logout-link"><i class="bi bi-box-arrow-right"></i> Sair</a>
            </div>

            <div class="locker-step">GESTÃO DO CONDOMÍNIO</div>
            <h1 class="locker-title">Administração da portaria</h1>
            <p class="locker-description">Gerencie residências, moradores e permissões de acesso.</p>

            <section class="admin-plan-card">
                <div class="admin-plan-icon"><i class="bi bi-buildings-fill"></i></div>
                <div class="admin-plan-main">
                    <strong id="condominio-nome">Carregando condomínio...</strong>
                    <span>Plano <b id="plano-codigo">-</b> · <b id="assinatura-status">-</b></span>
                </div>
                <div class="admin-plan-usage"><strong id="plano-uso">-</strong><span>residências utilizadas</span></div>
                <div class="progress admin-plan-progress" role="progressbar" aria-label="Uso do plano"><div id="plano-progresso" class="progress-bar" style="width:0%"></div></div>
            </section>

            <nav class="nav nav-tabs admin-tabs" role="tablist">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#casas" type="button"><i class="bi bi-house-door-fill"></i> Casas</button>
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#usuarios" type="button"><i class="bi bi-people-fill"></i> Usuários</button>
            </nav>

            <div id="retorno" class="alert d-none"></div>
            <div class="tab-content admin-tab-content">
                <section id="casas" class="tab-pane fade show active">
                    <form id="form-casa" class="admin-form-card">
                        <input type="hidden" id="casa-id">
                        <div class="admin-form-title"><span><i class="bi bi-house-add-fill"></i></span><div><h2>Cadastrar ou editar casa</h2><p>Defina o nome, a descrição e a disponibilidade.</p></div></div>
                        <div class="admin-field"><label for="casa-nome">Nome</label><input id="casa-nome" class="form-control" maxlength="100" required></div>
                        <div class="admin-field"><label for="casa-descricao">Descrição</label><input id="casa-descricao" class="form-control" maxlength="255"></div>
                        <div class="form-check admin-check"><input id="casa-ativo" class="form-check-input" type="checkbox" checked><label for="casa-ativo" class="form-check-label">Residência ativa</label></div>
                        <div class="admin-form-actions"><button class="locker-primary-button"><i class="bi bi-check-circle-fill"></i> SALVAR CASA</button><button type="button" id="nova-casa" class="admin-secondary-button"><i class="bi bi-plus-circle"></i> NOVA CASA</button></div>
                    </form>
                    <div class="admin-list-heading"><i class="bi bi-houses-fill"></i><h2>Residências cadastradas</h2></div>
                    <div id="lista-casas" class="d-grid gap-2 admin-list"></div>
                </section>

                <section id="usuarios" class="tab-pane fade">
                    <form id="form-usuario" class="admin-form-card">
                        <input type="hidden" id="usuario-id">
                        <div class="admin-form-title"><span><i class="bi bi-person-plus-fill"></i></span><div><h2>Cadastrar ou editar usuário</h2><p>Configure o acesso e as residências vinculadas.</p></div></div>
                        <div class="admin-field"><label for="usuario-nome">Nome</label><input id="usuario-nome" class="form-control" maxlength="120" required></div>
                        <div class="admin-field"><label for="usuario-email">E-mail</label><input id="usuario-email" type="email" class="form-control" maxlength="190" required></div>
                        <div class="admin-field"><label for="usuario-senha">Senha</label><input id="usuario-senha" type="password" class="form-control" autocomplete="new-password"><small>Ao editar, deixe vazia para manter a senha atual.</small></div>
                        <div class="admin-check-grid">
                            <div class="form-check admin-check"><input id="usuario-ativo" class="form-check-input" type="checkbox" checked><label for="usuario-ativo" class="form-check-label">Usuário ativo</label></div>
                            <div class="form-check admin-check"><input id="usuario-admin" class="form-check-input" type="checkbox"><label for="usuario-admin" class="form-check-label">Administrador</label></div>
                        </div>
                        <div class="admin-field"><label>Casas vinculadas</label><div id="usuario-casas" class="admin-house-checks"></div></div>
                        <div class="admin-form-actions"><button class="locker-primary-button"><i class="bi bi-check-circle-fill"></i> SALVAR USUÁRIO</button><button type="button" id="novo-usuario" class="admin-secondary-button"><i class="bi bi-person-plus"></i> NOVO USUÁRIO</button></div>
                    </form>
                    <div class="admin-list-heading"><i class="bi bi-people-fill"></i><h2>Usuários cadastrados</h2></div>
                    <div id="lista-usuarios" class="d-grid gap-2 admin-list"></div>
                </section>
            </div>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/admin.js?v=<?=asset_version('assets/js/admin.js')?>"></script>
<script src="../assets/js/atualizar.js?v=<?=asset_version('assets/js/atualizar.js')?>"></script>
</body>
</html>
