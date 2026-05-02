# Docker App Commerce FusionCore

Projeto: `/var/www/commerce.fusioncore.com.br`

Estrutura Docker isolada para validar o Commerce em containers proprios, em paralelo com a producao e sem alterar o Nginx do host, banco, `.env` real ou servicos atuais.

## Objetivo

Rodar o app Laravel/PHP em uma stack local isolada com PHP 8.3 FPM e Nginx na porta alternativa `8083`.

## Estrutura

```text
docker/app-commerce/
├── docker-compose.yml
├── nginx/default.conf
└── php/
    ├── Dockerfile
    └── conf.d/commerce.ini
```

## Servicos

- `php`: container `app-commerce-php`, PHP 8.3 FPM Bookworm, Composer e extensoes Laravel comuns.
- `nginx`: container `app-commerce-nginx`, exposto em `127.0.0.1:8083`.
- rede: `app-commerce-net`.
- app: `/var/www/commerce.fusioncore.com.br` montado como `/var/www:ro`.
- runtime: `storage/` e `bootstrap/cache/` usam volumes Docker separados.

## Variaveis De Ambiente Docker

Nao altere o `.env` real de producao. Para testar futuramente:

```bash
cd /var/www/commerce.fusioncore.com.br/docker/app-commerce
cp .env.docker.example .env.docker
```

Preencha `.env.docker` localmente com valores reais do ambiente de teste. Nao commitar `.env.docker`.

## Banco Do Host

Esta stack monta o socket MySQL do host:

```text
/run/mysqld/mysqld.sock:/run/mysqld/mysqld.sock:ro
```

Com isso, dentro do container use:

```text
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
```

O socket evita o problema de `127.0.0.1` apontar para dentro do container.

## Como Subir Futuramente

Nao executado nesta etapa.

```bash
cd /var/www/commerce.fusioncore.com.br/docker/app-commerce
docker compose up -d --build
```

## Como Testar

Depois de subir futuramente:

```bash
curl -I http://127.0.0.1:8083
curl -I http://127.0.0.1:8083/.env
```

Resultado esperado:

- `/`: resposta do Laravel ou redirecionamento esperado;
- `.env`: `403` ou `404`.

## Logs

```bash
cd /var/www/commerce.fusioncore.com.br/docker/app-commerce
docker compose logs --tail=100 nginx
docker compose logs --tail=100 php
```

## Parar

```bash
cd /var/www/commerce.fusioncore.com.br/docker/app-commerce
docker compose down
```

## Migrations

Nao rodar migrations sem aprovacao explicita. Esta stack foi criada apenas para validacao isolada do app, sem alterar banco existente.

## Seguranca

- O `.env` real nao e montado nem alterado.
- `.env.docker` deve existir apenas localmente.
- Nginx bloqueia `.env`, dotfiles, arquivos de configuracao, logs, dumps, backups e scripts de debug/test/setup/migrate/seed/update/fix.
- PHP direto e permitido somente via `/index.php`.
