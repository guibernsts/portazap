# Manual do PortaZap

## Uso

### Entregador

O condomínio fornece dois endereços, normalmente apresentados como QR Codes.

- **Chamar o morador.** Escolha a residência, escreva o recado e acompanhe a resposta na tela.
- **Registrar no locker.** Escolha a residência e consulte o código de entrega, se houver. Escolha um locker disponível, deposite a encomenda, feche a porta e confirme no app. O compartimento aparece como ocupado até a retirada ser confirmada.

### Morador

Entre com a conta vinculada à residência. Em **Notificações**, selecione **Ativar notificações** para habilitar os avisos naquele aparelho. No iPhone, adicione o PortaZap à Tela de Início e abra pelo ícone antes de ativar.

Se a transportadora exigir um código, use **Informar código**, escolha a residência quando necessário e salve. Use o código da encomenda nesse campo. Após a retirada física, vá a **Entregas aguardando retirada**, toque em **Liberar locker** e confirme. O histórico registra a retirada.

### Administrador

Acesse **Administração** pelo painel do morador. O link aparece para contas ativas com perfil administrativo. Use **Casas** para cadastrar residências e **Usuários** para gerenciar contas, permissões e vínculos dentro do condomínio.

## Desenvolvimento

### Requisitos e configuração

- PHP 8.2 ou superior, Composer e MySQL com InnoDB. O ambiente hospedeiro fornece a conexão com o banco `apps` e suas credenciais.
- O módulo espera ser servido em `/apps/portaria/`. Use HTTPS no ambiente de demonstração ou homologação para validar as notificações.
- A inicialização usa a classe de banco do sistema hospedeiro. WhatsApp, encurtador, as rotas amigáveis dos QR Codes e o checkout também dependem dele. O clone público serve para inspeção do código e não inicia sozinho.

Em um ambiente que já forneça essas dependências, vá à pasta do módulo e rode:

```sh
composer install
composer check-platform-reqs
```

Use [inc/config.example.php](inc/config.example.php) como referência para criar `inc/config.php` nesse ambiente. Preencha a URL base, a configuração de notificações e os segredos próprios do ambiente. O arquivo de exemplo contém valores ilustrativos. Use contas, residências, lockers e códigos fictícios na homologação.

### Banco de dados

Para uma instalação nova, crie o banco `apps` no ambiente de teste e importe [schema.sql](database/schema.sql). Para uma instalação existente, aplique em ordem apenas as migrações pendentes:

1. [001 — modelo multi-condomínio](database/001_multi_condominio_saas.sql)
2. [002 — código de entrega](database/002_codigo_entrega.sql)
3. [003 — ocupação e retirada de lockers](database/003_ocupacao_lockers.sql)

A migração `003` começa a controlar as novas ocupações. O histórico antigo é preservado, sem assumir que entregas anteriores ainda estão fisicamente nos compartimentos.

### Validação em homologação

- Use o QR de chamada e confira a resposta no painel do entregador.
- Informe um código como morador e confira se aparece após selecionar a residência na tela de locker.
- Confirme uma entrega, abra a seleção em outra sessão e confira se o locker está indisponível. Tente confirmar o mesmo locker em duas sessões de teste e confira se somente uma entrega foi aceita.
- Confirme a retirada com a conta vinculada à residência, confira o histórico e abra novamente a seleção de lockers. Confira também que outra residência não oferece a ação de liberação para essa entrega.
- Teste Web Push e WhatsApp com aparelhos e destinos de homologação.

## Publicação do código

A publicação usa uma seleção de arquivos do módulo. Inclui o código, os documentos, os arquivos do Composer, o esquema e as migrações. Exclui a pasta `vendor/`, a configuração real, os demais módulos e o histórico privado do sistema principal. O roteiro comercial interno também fica de fora.

No projeto hospedeiro, o script `portazap-github.ps1` sem argumentos mostra os arquivos candidatos. Depois de conferir a lista e registrar a versão local, execute `.\portazap-github.ps1 -Publicar -Mensagem "Publica o PortaZap"` no PowerShell para enviar a versão revisada ao GitHub. Esse envio é independente do deploy da aplicação e das migrações de banco.
