# Sistema Bancário

Simulador bancário didático refeito em PHP 8.3+, Laravel e SQLite. O projeto preserva as regras de domínio da implementação original em Java, agora separadas da interface e cobertas por testes automatizados.

> **Demonstração de portfólio:** use somente os dados sintéticos fornecidos. O projeto não processa dinheiro real, não oferece autenticação e não deve ser usado como serviço bancário ou receber dados pessoais/financeiros verdadeiros.

## Visão geral

O painel reúne saldos, contas e movimentações recentes. O sistema permite cadastrar clientes e contas, depositar, sacar, transferir, consultar extratos com filtros e aplicar rendimento manualmente à poupança. A interface é responsiva, tem tema claro/escuro e valida as operações no servidor.

![Painel bancário em desktop](docs/screenshots/painel-desktop.png)

![Painel bancário em viewport móvel, com tema escuro](docs/screenshots/painel-mobile.png)

## Requisitos

- PHP 8.3 ou superior, com `mbstring`, `pdo_sqlite` e `sqlite3`.
- Composer 2.

Não é necessário instalar ou configurar um servidor de banco de dados, Node.js ou Java para executar a versão PHP. O projeto Java permanece disponível em [`legacy-java/`](legacy-java/).

## Executar localmente

Depois de instalar os requisitos:

```bash
composer install
composer dev
```

`composer dev` cria `.env` e o banco SQLite quando necessário, gera a chave da aplicação apenas se estiver vazia, aplica as migrations e carrega os dados sintéticos antes de iniciar o servidor em <http://127.0.0.1:8000>. A configuração e os dados existentes são preservados em execuções posteriores.

Para apenas preparar o ambiente sem iniciar o servidor:

```bash
composer setup
```

O banco local fica em `database/database.sqlite`; `.env` e o banco são ignorados pelo Git. Para restaurar manualmente a base de demonstração, execute `php artisan migrate:fresh --seed --force` — isso apaga os dados locais.

## Testes e qualidade

```bash
composer test
composer analyse
composer lint
```

Os testes incluem os 17 casos de domínio portados da suíte JUnit, casos adicionais de arredondamento e transferência, serviços de aplicação e fluxos HTTP integrados ao SQLite. A análise estática usa Larastan/PHPStan no nível 8; o estilo é verificado pelo Pint. O GitHub Actions executa os três comandos em PHP 8.3 a cada push e pull request.

Para conferir a implementação Java original, execute os testes Ant/JUnit a partir de `legacy-java/`, usando a configuração de bibliotecas do projeto NetBeans.

## Regras de negócio

- Depósito e saque exigem valores positivos. O saque não pode exceder o saldo; o cheque especial cadastrado não é usado. Não há limite diário.
- A conta poupança aceita aniversário do dia 1 ao 28. O rendimento pode ser aplicado manualmente e não depende da data de aniversário.
- Conta corrente calcula tributo mensal fixo; poupança calcula saldo × rendimento × IOF de 0,0038.
- Transferências validam saldo e contas distintas e salvam débito, crédito e movimentações em uma única transação SQLite.
- Dinheiro é representado por centavos inteiros. Taxas usam decimais exatos; conversões monetárias arredondam `HALF_UP` para centavos.

A especificação completa, com os arquivos de origem Java, está em [`docs/REGRAS.md`](docs/REGRAS.md). Diferenças e decisões da migração estão em [`docs/MIGRACAO.md`](docs/MIGRACAO.md).

## Arquitetura

```mermaid
flowchart LR
    Navegador --> Rotas
    Rotas --> Controllers
    Controllers --> Servicos["Serviços de aplicação"]
    Servicos --> Dominio["Domínio PHP independente"]
    Servicos --> Contratos["Contratos de repositório / transação"]
    Contratos --> Adaptadores["Adaptadores Eloquent"]
    Adaptadores --> SQLite
```

- **Domínio (`app/Domain/Bancario`)**: entidades, validações, taxas, dinheiro e regras; não depende do Laravel.
- **Aplicação (`app/Application`)**: casos de uso e contratos de persistência.
- **Infraestrutura (`app/Infrastructure`)**: repositórios Eloquent, SQLite e transações.
- **Interface (`app/Http`, `resources/views`)**: rotas, controllers e páginas Blade; controllers delegam operações aos serviços.

## Stack e decisões

- **PHP 8.3+ e Laravel 13:** aproveita roteamento, validação, CSRF, migrations e testes HTTP integrados sem acoplar o domínio ao framework.
- **SQLite:** persistência local sem serviço externo; migrations e seeder tornam a demonstração reproduzível.
- **Centavos inteiros + `brick/math`:** impede o uso de `float` para dinheiro e preserva precisão decimal nas taxas. O arredondamento segue `HALF_UP`; os limites do inteiro são documentados em `docs/MIGRACAO.md`.
- **Blade + CSS próprio:** interface server-rendered, sem pipeline JavaScript ou dependências de frontend adicionais.
- **PHPUnit, Larastan/PHPStan e Pint:** testes, análise estática e formatação verificáveis pelos scripts Composer.

## Licença

Distribuído sob a licença [MIT](LICENSE).
