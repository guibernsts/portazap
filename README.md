# PortaZap

PortaZap é uma aplicação web para portarias de condomínio. O entregador pode avisar que chegou ou registrar uma encomenda em um locker. O morador acompanha as entregas, recebe avisos e confirma a retirada pelo celular.

## Como funciona

| Área | O que permite fazer |
| --- | --- |
| Entregador — chamada | Pelo QR de chamada, escolhe a residência, informa a entrega e acompanha a resposta do morador. |
| Entregador — locker | Pelo QR do locker, escolhe a residência, consulta o código de entrega quando informado e confirma o depósito em um compartimento disponível. |
| Morador | Ativa notificações, informa um código de entrega, consulta o histórico e libera o locker após a retirada. |
| Administração | Gerencia residências, usuários e seus vínculos, além de consultar o uso do plano do condomínio. |

Um depósito confirmado ocupa o locker. Depois de retirar a encomenda, um morador vinculado à residência confirma a retirada no painel e libera o compartimento para outra entrega. A retirada física depende do equipamento do condomínio.

## Organização do código

| Caminho | Responsabilidade |
| --- | --- |
| `entregador/`, `morador/`, `admin/` | Páginas de cada público. |
| `api/` | Endpoints para chamadas, lockers, permissões e notificações. |
| `inc/` | Inicialização, sessão, autorização, banco e integrações. |
| `assets/` | JavaScript, CSS e ícones. |
| `database/` | Esquema consolidado e migrações incrementais. |
| `manifest.json`, `service-worker.js` | Configuração da PWA e tratamento de notificações. |

## Estado do projeto

O PortaZap está em desenvolvimento ativo. Este repositório reúne o código do módulo em PHP e JavaScript. Para executar o fluxo completo, ainda é necessário o ambiente hospedeiro que fornece a conexão de banco, a integração de WhatsApp, o encurtador e o checkout. O Composer instala as dependências PHP do módulo.

- [Manual de uso e desenvolvimento](MANUAL.md)
- [Roadmap](ROADMAP.md)
- [Esquema do banco](database/schema.sql)
