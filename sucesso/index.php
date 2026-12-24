<?php
header("Content-Type: text/html; charset=iso-8859-1");
require_once dirname(__DIR__, 3).'/checkout/saas/inc/bootstrap.php';

$token = isset($_REQUEST['token']) ? preg_replace('/[^a-f0-9]/', '', strtolower($_REQUEST['token'])) : '';
$acesso = false;
$mensagem = '';
$concluido = false;

if(strlen($token)==64)
{
    $tokenHash = hash('sha256', $token);
    $obj = bancoSaasCentral();
    mysqli_set_charset($obj->con, 'utf8mb4');
    $tokenHashSql = mysqli_real_escape_string($obj->con, $tokenHash);
    $obj->sql = "SELECT tentativa.id,tentativa.pagarme_order_id,tentativa.status,
                        produto.nome AS plano,produto.codigo_externo,
                        condominio.id AS id_condominio,condominio.nome AS condominio,
                        condominio.limite_casas,usuario.id AS id_usuario,usuario.email
                 FROM saas_checkout_tentativas tentativa
                 INNER JOIN saas_produtos produto ON produto.id=tentativa.id_produto
                 INNER JOIN saas_aplicacoes aplicacao ON aplicacao.id=tentativa.id_aplicacao AND aplicacao.codigo='PORTAZAP'
                 LEFT JOIN portaria_condominio condominio ON condominio.pagarme_order_id=tentativa.pagarme_order_id
                 LEFT JOIN portaria_usuarios usuario ON usuario.id_condominio=condominio.id AND usuario.admin=1
                 WHERE tentativa.token_hash='$tokenHashSql'
                 LIMIT 1";
    $obj->query();
    $acesso = $obj->Data ? $obj->Data : false;
    $obj->close();
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
    $condominio = isset($_POST['condominio']) ? trim($_POST['condominio']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    $confirmacao = isset($_POST['confirmacao']) ? $_POST['confirmacao'] : '';

    if($acesso===false || (int)$acesso['id_condominio']<1 || (int)$acesso['id_usuario']<1)
    {
        $mensagem = 'O pagamento ainda nao foi confirmado. Aguarde alguns instantes e atualize a pagina.';
    }
    else if(strlen($condominio)<3)
    {
        $mensagem = 'Informe o nome do condominio.';
    }
    else if(strlen($senha)<8)
    {
        $mensagem = 'A senha precisa ter pelo menos 8 caracteres.';
    }
    else if($senha!=$confirmacao)
    {
        $mensagem = 'As senhas informadas nao sao iguais.';
    }
    else
    {
        $obj = bancoSaasCentral();
        mysqli_set_charset($obj->con, 'utf8mb4');
        $condominioSql = mysqli_real_escape_string($obj->con, $condominio);
        $senhaSql = mysqli_real_escape_string($obj->con, password_hash($senha, PASSWORD_DEFAULT));
        mysqli_begin_transaction($obj->con);
        $salvouCondominio = mysqli_query($obj->con, "UPDATE portaria_condominio SET nome='$condominioSql' WHERE id='".(int)$acesso['id_condominio']."'");
        $salvouUsuario = mysqli_query($obj->con, "UPDATE portaria_usuarios SET senha_hash='$senhaSql',ativo=1 WHERE id='".(int)$acesso['id_usuario']."' AND id_condominio='".(int)$acesso['id_condominio']."'");

        if($salvouCondominio && $salvouUsuario)
        {
            mysqli_commit($obj->con);
            $concluido = true;
            $mensagem = 'Cadastro concluido. Entre agora no painel do seu condominio.';
        }
        else
        {
            mysqli_rollback($obj->con);
            $mensagem = 'Nao foi possivel concluir o cadastro. Tente novamente.';
        }

        $obj->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Concluir cadastro - PortaZap</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #e9f8f4;
            color: #11364a;
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            padding: 40px 20px;
        }

        main {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 22px 60px rgba(3, 47, 71, 0.14);
            margin: auto;
            max-width: 580px;
            padding: 36px;
        }

        h1 {
            color: #031e30;
            margin-top: 0;
        }

        p {
            line-height: 1.6;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 18px;
        }

        input {
            border: 1px solid #bfd8d2;
            border-radius: 8px;
            display: block;
            font-size: 16px;
            margin-top: 7px;
            padding: 13px;
            width: 100%;
        }

        button,
        .botao {
            background: #08a983;
            border: 0;
            border-radius: 8px;
            color: #ffffff;
            cursor: pointer;
            display: inline-block;
            font-size: 16px;
            font-weight: bold;
            margin-top: 24px;
            padding: 14px 22px;
            text-decoration: none;
        }

        .mensagem {
            background: #f4faf8;
            border-left: 4px solid #08a983;
            margin: 20px 0;
            padding: 14px;
        }
    </style>
</head>
<body>
<main>
    <h1>Seu PortaZap</h1>
    <? if($mensagem!='') { ?><div class="mensagem"><?=$mensagem?></div><? } ?>

    <? if($concluido) { ?>
        <p>Use o e-mail da compra e a senha que voc&ecirc; acabou de criar.</p>
        <a class="botao" href="https://www.portazap.me/apps/portaria/admin/login.php">Entrar no painel</a>
    <? } else if($acesso!==false && (int)$acesso['id_condominio']>0) { ?>
        <p>Pagamento confirmado para o plano <strong><?=$acesso['plano']?></strong>, com limite de <strong><?=(int)$acesso['limite_casas']?> casas</strong>.</p>
        <form method="post">
            <input type="hidden" name="token" value="<?=$token?>">
            <label>Nome do condom&iacute;nio
                <input type="text" name="condominio" minlength="3" required>
            </label>
            <label>Crie a senha do administrador
                <input type="password" name="senha" minlength="8" autocomplete="new-password" required>
            </label>
            <label>Repita a senha
                <input type="password" name="confirmacao" minlength="8" autocomplete="new-password" required>
            </label>
            <button type="submit">Concluir cadastro</button>
        </form>
    <? } else if($acesso!==false) { ?>
        <p>Recebemos o retorno da compra, mas o pagamento ainda est&aacute; sendo confirmado pelo Pagar.me.</p>
        <a class="botao" href="?token=<?=$token?>">Verificar novamente</a>
    <? } else { ?>
        <p>Este link n&atilde;o foi localizado ou expirou. Confirme se voc&ecirc; abriu o endere&ccedil;o completo recebido depois da compra.</p>
    <? } ?>
</main>
</body>
</html>
