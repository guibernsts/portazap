# Roadmap do PortaZap

Este documento registra melhorias reais do produto em desenvolvimento. A ordem pode mudar conforme testes, uso em produção e decisões de engenharia.

## Prioridade imediata

- Gravar a retirada e a liberação do locker na mesma transação para manter a ocupação e o histórico consistentes em caso de falha.
- Corrigir a validação obrigatória de localização no backend.
- Exibir corretamente ao entregador quando a chamada for visualizada.
- Aplicar as regras de situação e validade da assinatura nos fluxos do condomínio.
- Reforçar a política de senhas e limitar tentativas de login.
- Reduzir e rotacionar a duração dos tokens persistentes de autenticação.

## Qualidade e manutenção

- Adicionar testes automatizados para autenticação, isolamento entre condomínios, ciclo das chamadas e disputa pela ocupação de lockers.
- Adicionar validações automáticas no GitHub.
- Melhorar a legibilidade dos arquivos JavaScript e das páginas PHP mais compactas.
- Atualizar a documentação junto com as mudanças de comportamento.
- Substituir gradualmente o adaptador legado de banco por prepared statements nativos.

## Desacoplamento do sistema privado

- Definir contratos para banco de dados, WhatsApp, checkout e encurtador de URLs.
- Permitir uma instalação de desenvolvimento sem dependências do monólito privado.
- Documentar configuração, instalação e dados de demonstração.
- Manter segredos e configurações locais fora do repositório.

## Evolução do produto

- Melhorar o gerenciamento de condomínios, planos e assinaturas.
- Ampliar auditoria e histórico das chamadas e entregas.
- Avaliar métricas operacionais sem armazenar dados pessoais desnecessários.
- Refinar a experiência PWA e as orientações para notificações no iOS.
