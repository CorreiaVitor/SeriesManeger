<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Laravel

# Controle de Séries com Laravel

Projeto desenvolvido em **Laravel** para gerenciamento de séries, temporadas e episódios assistidos.

A aplicação permite cadastrar séries, listar os registros salvos, visualizar as temporadas de cada série, acompanhar a quantidade de episódios assistidos e marcar quais episódios já foram vistos.

---

## Sobre o projeto

Este projeto foi criado com o objetivo de praticar conceitos importantes do Laravel, como:

- rotas
- controllers
- views com Blade
- formulários
- listagem de dados
- relacionamento entre séries, temporadas e episódios
- atualização de estado dos episódios assistidos

A proposta da aplicação é simples e prática: o usuário cadastra uma série, acessa suas temporadas e pode marcar os episódios que já assistiu.

---

## Funcionalidades

- cadastrar uma nova série
- listar séries cadastradas
- editar uma série
- remover uma série
- visualizar temporadas de uma série
- visualizar o progresso de episódios assistidos por temporada
- listar episódios de uma temporada
- marcar episódios como assistidos
- salvar o progresso dos episódios assistidos

---

## Fluxo da aplicação

### 1. Listagem de séries
Na tela principal, o usuário consegue visualizar todas as séries cadastradas, além de poder adicionar, editar ou remover uma série.

### 2. Visualização das temporadas
Ao acessar uma série, o sistema exibe suas temporadas e mostra a quantidade de episódios assistidos em cada uma.

### 3. Controle de episódios
Ao entrar em uma temporada, o usuário vê a lista de episódios e pode selecionar quais já assistiu, salvando esse progresso no sistema.

---

## Tecnologias utilizadas

- PHP
- Laravel
- Blade
- HTML
- CSS
- Bootstrap
- Banco de dados relacional

---

## Objetivo de aprendizado

Este projeto foi importante para praticar na prática vários pontos do ecossistema Laravel, principalmente:

- organização de rotas
- uso de controllers para separar responsabilidades
- renderização de páginas com Blade
- envio e tratamento de formulários
- manipulação de dados no backend
- criação de interfaces para CRUD
- controle de progresso de episódios assistidos

---

## Estrutura funcional do sistema

O sistema foi pensado para trabalhar com três partes principais:

- **Séries**: cadastro e listagem
- **Temporadas**: exibição das temporadas vinculadas a uma série
- **Episódios**: controle de episódios assistidos dentro de cada temporada

Essa divisão ajuda a representar melhor o domínio da aplicação e torna o projeto mais organizado.
