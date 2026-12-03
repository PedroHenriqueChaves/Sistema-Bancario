# AGENTS.md — Sistema Bancário

## Contexto
Projeto Java legado criado no NetBeans, com interface JavaFX. Preserve a estrutura e a compatibilidade atuais; não migre de framework ou JDK sem pedido explícito.

## Engenharia
- Entenda o fluxo existente antes de alterar código; preserve nomes, comportamento e convenções do projeto.
- Separe apresentação, regras de negócio e persistência quando a estrutura permitir.
- Use encapsulamento, tipos explícitos, métodos pequenos e nomes em português consistentes com o domínio já adotado.
- Valide entradas na fronteira do sistema. Não confie em valores vindos da UI.
- Trate valores monetários com BigDecimal; evite double/float para dinheiro.
- Não registre senhas, credenciais, dados pessoais ou dados financeiros em logs.
- Nunca armazene senhas em texto puro. Se houver autenticação real, use hash de senha apropriado e nunca invente criptografia própria.
- Use PreparedStatement quando houver SQL; não concatene entradas de usuário em consultas.
- Preserve consistência de saldo e transações; operações que alteram dinheiro devem ser atômicas e validar saldo/limites antes de confirmar.
- Evite dependências novas quando a biblioteca padrão ou as dependências existentes resolvem.

## Testes e validação
- Antes de concluir, compile pelo fluxo suportado no projeto (NetBeans/Ant).
- Para regras de negócio, prefira testes unitários determinísticos, incluindo valores-limite, saldo insuficiente, valores inválidos e operações repetidas.
- Não declare testes executados se não os executou.
- Não altere arquivos gerados em nbproject/build-impl.xml sem necessidade.

## Interface
- Se a interface JavaFX for modificada, mantenha hierarquia visual clara, alinhamento, espaçamento consistente, estados de foco/erro/sucesso e navegação por teclado.
- Não adicione gradientes, animações ou ornamentos sem função.
- Acessibilidade, legibilidade e feedback de validação são requisitos.
