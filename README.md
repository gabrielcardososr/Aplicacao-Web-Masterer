# Masterer

![PHP](https://img.shields.io/badge/PHP-informational?style=flat-square) ![Laravel](https://img.shields.io/badge/Laravel-informational?style=flat-square) ![MySQL](https://img.shields.io/badge/MySQL-informational?style=flat-square) ![Bootstrap](https://img.shields.io/badge/Bootstrap-informational?style=flat-square) ![Docker](https://img.shields.io/badge/Docker-informational?style=flat-square)

Aplicação web entregue como trabalho final da disciplina de **Programação para Web** (FACOM/UFMS, 2022), usando conceitos de computação distribuída.

## Funcionalidades
- Cadastro, login, edição e exclusão de perfil de usuário
- Redefinição de senha
- Carrinho de compras: adicionar, remover, concluir e cancelar compras
- Histórico de compras
- Área administrativa com acesso restrito
- Integração com API externa via Guzzle

## Tecnologias
PHP 7.4 · Laravel 8 · MySQL 8 · HTML, CSS (Bootstrap) e JavaScript · Docker e Nginx

## Como executar
Pré-requisito: [Docker](https://docs.docker.com/get-docker/).
```bash
cp .env.example .env
docker-compose up -d
docker ps -a          # confira os containers
```
Mais detalhes de configuração em `.docker/`.

## Equipe
Enzo Paiva, Arthur Ramires e Gabriel Cardoso.

---

Feito por **Gabriel Cardoso** · [LinkedIn](https://www.linkedin.com/in/gabriel-cardoso-b970a71a2)

