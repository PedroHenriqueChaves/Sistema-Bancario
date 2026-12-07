# Diferenças entre Java e PHP

A implementação Java foi removida da branch principal para manter o repositório focado na versão PHP. As regras de negócio e as diferenças documentadas abaixo foram levantadas antes da remoção; os caminhos citados em [`REGRAS.md`](REGRAS.md) são os da estrutura Java original.

## Regras preservadas

- Cliente, conta corrente e poupança mantêm as validações documentadas na versão Java, inclusive CPF validado apenas pela quantidade de dígitos, número de conta único, aniversário entre 1 e 28 e ausência de limite diário de saque.
- Depósitos, saques, transferências, rendimento e tributos mantêm os mesmos cálculos e condições. Saques continuam limitados ao saldo, sem usar o cheque especial.
- Valores monetários continuam arredondados com `HALF_UP` para duas casas decimais. A entrada aceita vírgula ou ponto decimal, e a interface exibe valores no padrão brasileiro.
- Os 17 testes JUnit foram portados para PHPUnit preservando seus nomes e intenções. Há testes adicionais para arredondamento, transferências, persistência e rotas.

## Mudanças de implementação e comportamento

- **Persistência:** saldos, clientes, contas e movimentações agora são guardados em SQLite. A versão Java mantinha tudo em memória.
- **Transferências atômicas:** débito, crédito e movimentações são salvos em uma transação do banco. A versão Java não tinha persistência nem transação de banco de dados.
- **Unicidade de conta:** o número normalizado é protegido por uma restrição única no SQLite, além da validação de domínio. A unicidade passa a sobreviver ao reinício do aplicativo.
- **Cadastro e validação HTTP:** entradas da interface web são validadas no servidor. As mensagens de erro aparecem no formulário; formulários usam proteção CSRF.
- **Valores grandes:** o PHP representa dinheiro em centavos como inteiro de 64 bits, enquanto `BigDecimal` não tinha esse mesmo limite fixo. O domínio detecta estouros e retorna erro em vez de aceitar um saldo não representável.
- **Parser decimal:** a entrada conserva o suporte a vírgula, ponto, `R$`, separadores de milhar e a notação decimal aceita pelo `BigDecimal` da regra Java. A interface limita os campos a 32 caracteres e apresenta valores em um formato claro.
- **Dados de demonstração:** a aplicação cria registros sintéticos e não inclui autenticação. Não use dados financeiros ou pessoais reais nem publique a demonstração como serviço bancário de produção.

## Decisões de arquitetura

O domínio PHP não depende de Laravel, HTTP ou SQLite. Serviços de aplicação coordenam casos de uso; controllers validam requisições e chamam os serviços; repositórios Eloquent adaptam o domínio à persistência. O detalhamento está no README.
