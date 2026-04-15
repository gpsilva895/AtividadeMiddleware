<p align="center">
<a href="https://laravel.com" target="_blank">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</a>
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-8.x-blue">
<img src="https://img.shields.io/badge/Laravel-10.x-red">
<img src="https://img.shields.io/badge/Status-Em%20Desenvolvimento-green">
</p>

---

# CHIPER: Twitter-Clone de Gustavo Pires da Silva

## Sobre o projeto

Este projeto foi desenvolvido utilizando o framework Laravel com o objetivo de fazer uma cópia do twitter.

O sistema permite:

* Criar contar
* Logar com a conta.
* Deslogar da conta.
* Permite twittar depois de logar.

---

## Tecnologias utilizadas

* PHP
* Laravel
* SQLite
* HTML
* CSS
* Bootstrap

---

## Como executar o projeto

Siga os passos abaixo para rodar o projeto localmente:

* É necessário ter composer, php, node e laravel instalado para que o projeto funcione.


```bash
# Clone o repositório
git clone https://github.com/seu-usuario/seu-repositorio.git

# Acesse a pasta do projeto
cd nome-do-projeto

# Instale as dependências
composer install

# Copie o arquivo de ambiente
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate
```

Configure o banco de dados no arquivo `.env`.

```bash
# Execute as migrations
php artisan migrate
```

Acesse no navegador:
http://127.0.0.1:8000

---

## Aprendizados

Durante o desenvolvimento deste projeto, foi possível aprender:

* Estrutura do framework Laravel
* Criação de rotas e controllers
* Uso do padrão MVC
* Integração com banco de dados
* Criação e execução de migrations
* Manipulação de dados com Eloquent ORM

---

## Funcionamento

O sistema funciona da seguinte forma:

1. O usuário acessa a aplicação pelo navegador e a página é a home.
2. Pode cadastrar uma conta através de um formulário.
3. Os dados são armazenados no banco de dados.
4. É possível logar com a conta cadastrada.
5. Ao cadastrar é mandado de volta para home onde consegue agora twittar, também se pode deslogar ao apertar o botão sair.
6. Na págiana home agora depois de logar é possível ver qual o nome da conta.

---