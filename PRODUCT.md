# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

delegated: PHP 8.3+, Laravel 13, Blade, CSS/JavaScript próprios, SQLite; domínio independente do framework.

## Users

Recrutadores e desenvolvedores que avaliam o repositório como portfólio; também desenvolvedores que querem entender a arquitetura e executar o demo.

## Product Purpose

Demonstrar um sistema bancário didático com operações comuns, regras explícitas, testes e uma interface web executável localmente. Sucesso significa que um visitante consegue explorar as operações e um desenvolvedor consegue testar e explicar as camadas.

## Positioning

É uma migração didática de uma implementação Java legada, com a versão original preservada para comparar regras e decisões da versão PHP.

## Operating Context

A aplicação é um demo local e público de portfólio. Os dados devem ser sintéticos; não processa dinheiro real nem dados pessoais verdadeiros. A prioridade de execução é um fluxo local documentado e simples.

## Capabilities and Constraints

- Cadastro demonstrativo de clientes e contas corrente/poupança.
- Depósitos, saques, transferências, extratos, rendimento e consulta de tributos.
- Domínio PHP sem dependência de framework, HTTP ou persistência.
- Persistência local SQLite; transferências atômicas.
- Preservar regras Java cobertas pelos 17 testes. Diferenças deliberadas devem ser descritas em `docs/MIGRACAO.md`.
- Interface em português, responsiva, com tema claro/escuro, validação no servidor e proteção CSRF.
- Não há serviço de hospedagem nem infraestrutura de produção fornecidos.

## Brand Commitments

O nome do projeto é Sistema Bancário. Não há marca, paleta, logotipo ou identidade visual existente que precise ser preservada; a interface JavaFX é referência funcional, não visual.

## Evidence on Hand

- Código Java legado e interface em `legacy-java/`.
- Suíte JUnit 4.13.2 com 17 testes; todos passam no baseline registrado.
- Não há clientes reais, integrações bancárias, depoimentos, métricas de produção ou capturas da futura aplicação. Dados exibidos no demo devem ser identificados como sintéticos quando necessário.

## Product Principles

- Regras financeiras devem ser explícitas, testadas e independentes da interface.
- Valores monetários nunca usam ponto flutuante binário.
- Operações devem mostrar resultado ou erro compreensível sem ocultar falhas.
- O projeto deve ser simples de executar e explicar em uma entrevista.

## Accessibility & Inclusion

Interface responsiva em português, com HTML semântico, operação por teclado, foco visível, contraste legível e feedback que não dependa apenas de cor.
