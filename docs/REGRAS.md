# Regras de negócio encontradas na versão Java

Este documento registra o comportamento encontrado na implementação Java antes da migração. O código Java foi removido da branch principal; os caminhos de origem abaixo representam a estrutura original e podem ser consultados no histórico do Git. As regras continuam documentadas aqui como referência para a implementação PHP.

## Cliente

- Nome e CPF são obrigatórios e removem espaços nas extremidades.
- O CPF é aceito quando contém exatamente 11 dígitos após remover caracteres não numéricos. A implementação não verifica os dígitos verificadores nem armazena uma versão canônica: mantém o texto informado, aparado.
- Não há validação de CPF duplicado.
- Não é permitido vincular uma conta nula; vincular a mesma instância de conta novamente não duplica o vínculo.
- **Origem:** `src/sistemabancariofx/modelo/Cliente.java`, `Validacoes.java`.

## Conta e cadastro no banco

- Número e titular da conta são obrigatórios e aparados.
- Saldo inicial, limite de cheque especial e taxa mensal da conta corrente não podem ser negativos; saldo e valores monetários são normalizados para duas casas decimais.
- Uma conta com saldo inicial positivo recebe uma movimentação de abertura. Saldo inicial zero não gera essa movimentação.
- `Banco` rejeita conta ou cliente nulos. O número da conta deve ser único após a normalização por espaços usada pela conta; clientes não têm restrição de unicidade.
- A busca de conta remove espaços nas extremidades e retorna `null` para número nulo, vazio ou não encontrado. As listas expostas por `Banco` são somente para leitura.
- **Origem:** `src/sistemabancariofx/modelo/Conta.java`, `Banco.java`, `Validacoes.java`.

## Depósitos, saques e cheque especial

- Depósito e saque exigem valor estritamente positivo depois do arredondamento para centavos.
- Saque não pode exceder o saldo; em caso de falha, o saldo permanece inalterado.
- O limite de cheque especial da conta corrente é validado e armazenado, mas **não é usado** para autorizar saques. Não há limite diário de saque implementado.
- **Origem:** `src/sistemabancariofx/modelo/Conta.java`, `ContaCorrente.java`, `Validacoes.java`; a expectativa de saque sem uso do limite também está em `test/sistemabancariofx/modelo/ModeloBancarioTest.java`.

## Conta poupança: rendimento e aniversário

- A taxa de rendimento não pode ser negativa; não há limite superior definido.
- O dia de aniversário deve estar entre 1 e 28, inclusive.
- A ação de rendimento calcula `saldo × taxa`, arredonda para centavos com `HALF_UP` e credita apenas se o resultado for positivo.
- A data de aniversário não participa do cálculo nem impede a aplicação manual de rendimento. Não há calendário ou controle de quando o rendimento já foi aplicado.
- **Origem:** `src/sistemabancariofx/modelo/ContaPoupanca.java`, `Validacoes.java`, `SistemaBancarioFX.java`.

## Tributos

- `Tributavel` define o cálculo do tributo em reais. `Banco.totalTributos()` soma o resultado de todas as contas e retorna duas casas decimais.
- Conta corrente: tributo mensal fixo igual à taxa mensal informada.
- Poupança: tributo calculado como `saldo × taxa de rendimento × 0,0038`, com arredondamento `HALF_UP` para duas casas.
- **Origem:** `src/sistemabancariofx/modelo/Tributavel.java`, `ContaCorrente.java`, `ContaPoupanca.java`, `Banco.java`.

## Transferências e movimentações

- A transferência exige destino não nulo, número de origem diferente do número de destino, valor positivo e saldo suficiente. O cheque especial não é considerado.
- Depois das validações, debita a origem e credita o destino; as duas contas recebem movimentações de saída/entrada.
- A implementação Java opera apenas em memória. Ela não usa transação de banco de dados nem oferece garantia de atomicidade diante de falhas de processo ou concorrência.
- Depósitos, saques, transferências e rendimentos positivos registram tipo, data/hora, valor, saldo após a operação e descrição. Um saldo inicial positivo também registra abertura.
- `Movimentacao` é imutável, mas seu construtor não valida os argumentos.
- **Origem:** `src/sistemabancariofx/modelo/Conta.java`, `Movimentacao.java`, `TipoMovimentacao.java`.

## Valores monetários e arredondamento

- A versão Java usa `BigDecimal`, não `float` ou `double`.
- Valores de saldo, depósito, saque, limite e taxa mensal são arredondados para duas casas com `RoundingMode.HALF_UP` durante a validação. Assim, por exemplo, `1.005` torna-se `1.01`; um valor positivo menor que meio centavo pode arredondar para zero e ser rejeitado em operações que exigem valor positivo.
- A taxa de rendimento não é normalizada para duas casas; rendimento e tributo da poupança são arredondados no resultado final com `HALF_UP`.
- `MoedaUtil.parseDecimal()` aceita vírgula ou ponto decimal e remove `R$`, espaços e separadores de milhar conforme a posição do último separador. `formatar()` exibe `R$` no padrão `pt-BR`, com duas casas; valor `null` é exibido como zero.
- **Origem:** `src/sistemabancariofx/modelo/Validacoes.java`, `Conta.java`, `ContaCorrente.java`, `ContaPoupanca.java`, `Banco.java`, `src/sistemabancariofx/servico/MoedaUtil.java`.

## Cobertura da especificação original

O teste Java original, `test/sistemabancariofx/modelo/ModeloBancarioTest.java`, continha 17 testes de domínio. Eles cobriam depósitos e valores inválidos, saques e saldo insuficiente, rendimento, tributos, busca e duplicidade de conta, aniversário da poupança, validação básica de CPF e vínculo de contas. Não cobriam parser/formatação, transferência ou histórico de movimentações; os testes de domínio correspondentes foram portados para PHPUnit.
