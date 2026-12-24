# Masterer: loja virtual em Laravel

![PHP](https://img.shields.io/badge/PHP-informational?style=flat-square) ![Laravel](https://img.shields.io/badge/Laravel-informational?style=flat-square) ![MySQL](https://img.shields.io/badge/MySQL-informational?style=flat-square) ![Bootstrap](https://img.shields.io/badge/Bootstrap-informational?style=flat-square) ![Docker](https://img.shields.io/badge/Docker-informational?style=flat-square)

Masterer é uma loja virtual de roupas e calçados. O cliente navega pelos produtos, monta o carrinho, conclui a compra e pode cancelar itens depois. O administrador cuida dos produtos e das categorias.

O projeto foi o trabalho final, em equipe, da disciplina de **Programação para Web** (FACOM/UFMS, 2022). A compra é simulada: não há pagamento real.

![Vitrine da loja](docs/vitrine.jpg)

| Carrinho | Minhas compras |
|---|---|
| ![Carrinho com dois produtos](docs/carrinho.jpg) | ![Compra concluída](docs/compras.jpg) |

## Minha parte no projeto
Eu, Gabriel Cardoso, desenvolvi o fluxo de compra:
- **Carrinho:** adicionar e remover produtos, com quantidade e total.
- **Pedidos:** concluir a compra, ver o histórico e cancelar a compra inteira ou só alguns itens.
- **Banco de dados:** tabelas e modelos de pedidos (`orders`) e itens do pedido (`sale_orders`).
- **Página do produto**, aberta a partir da vitrine.

O código principal está em [`CarrinhoController.php`](app/Http/Controllers/CarrinhoController.php).

## O que a loja faz
**Cliente**
- Busca produtos por nome e filtra por categoria
- Cria a conta, edita ou exclui o perfil e recupera a senha por e-mail
- Compra, consulta o histórico e cancela

**Administrador**
- Cadastra, edita e exclui produtos (com foto) e categorias, em área restrita

## Tecnologias
PHP 7.4 · Laravel 8 · MySQL 8 · Blade, Bootstrap e JavaScript · Docker e Nginx · PHPUnit

## Como executar
Pré-requisito: [Docker](https://docs.docker.com/get-docker/).

```bash
cp .env.example .env
docker compose up -d
```

Na primeira vez, a instalação leva alguns minutos. Acompanhe com `docker compose logs -f app` e depois abra http://localhost:8000.

Contas de teste, só para uso local (senha `123456`):

| Perfil | E-mail |
|---|---|
| Cliente | `user@masterer.com` |
| Administrador | `admin@masterer.com` |

Os e-mails de recuperação de senha são gravados em `storage/logs`. Para enviá-los de verdade, configure o SMTP no `.env`.

## Testes
```bash
docker compose exec app php vendor/bin/phpunit
```

Os testes cobrem carrinho, compra e cancelamento, busca e filtro, cadastro e controle de acesso. Eles usam um banco em memória e não alteram os dados da loja.

## Equipe
Enzo Paiva, Arthur Ramires e Gabriel Cardoso.

---

Feito por **Gabriel Cardoso** · [Portfólio](https://gabrielcardososr.vercel.app) · [LinkedIn](https://www.linkedin.com/in/gabrielcardososr/)
