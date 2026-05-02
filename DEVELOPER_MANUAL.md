# FusionCore Commerce - Developer Manual

## Visão Geral
Este é um MVP de e-commerce isolado para a FusionCore, focado na venda de roupas e acessórios.
O projeto utiliza Laravel 10 e segue práticas modernas de desenvolvimento, com design premium e foco em conversão.

## Stack Tecnológica
- **Backend:** Laravel 10 (PHP 8.1+)
- **Frontend:** Blade Templates + Tailwind CSS (via Vite)
- **Banco de Dados:** MySQL (Isolado: `commerce_fusioncore`)
- **Autenticação:** Laravel Breeze + Spatie Laravel Permission
- **Uploads:** Spatie Media Library
- **Pagamentos:** Mercado Pago (Integração Direta/Checkout Transparente via Preference)
- **Servidor Web:** Nginx com SSL
- **Design:** Tailwind CSS (Custom Theme), Fontes Premium (Playfair Display/Montserrat)

## Funcionalidades Principais
- **Catálogo de Produtos:** Suporte a múltiplas imagens, variantes (tamanho/cor) e preços diferenciados.
- **Home Page Premium:** Hero section, destaques, benefícios e newsletter.
- **Página de Produto:** Galeria de imagens, seleção de variantes, informações detalhadas e trust signals.
- **Carrinho de Compras:** Persistência em sessão, validação de estoque e cálculo de totais.
- **Checkout:** Integração com Mercado Pago.
- **Painel Administrativo:** Gestão de produtos, categorias e pedidos.
- **Página de Contato:** Formulário funcional com validação.

## Estrutura de Diretórios
O projeto está isolado no diretório:
`/var/www/commerce.fusioncore.com.br`

## Instalação e Configuração

### 1. Requisitos
- PHP 8.1+
- Composer
- Node.js & NPM
- MySQL
- Nginx

### 2. Configuração Inicial
```bash
cd /var/www/commerce.fusioncore.com.br
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan storage:link
```

### 3. Banco de Dados
Configure o `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=commerce_fusioncore
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Execute as migrações e seeders:
```bash
php artisan migrate --seed
```
*O seeder cria um usuário admin padrão: `admin@fusioncore.com.br` / `password`.*

### 4. Build de Assets
Para desenvolvimento:
```bash
npm run dev
```
Para produção:
```bash
npm run build
```

### 5. Configuração Nginx e SSL
O arquivo de configuração está localizado em `/etc/nginx/sites-available/commerce.fusioncore.com.br`.

#### Instalação SSL (Let's Encrypt / Certbot) - RECOMENDADO
O certificado SSL foi instalado com sucesso via Certbot (Let's Encrypt).

Comando executado:
```bash
sudo certbot --nginx -d commerce.fusioncore.com.br --non-interactive --agree-tos -m contato@fusioncore.com.br --redirect
```
Este comando configura automaticamente o Nginx para redirecionar HTTP para HTTPS.

#### Instalação SSL (Self-Signed - Fallback)
Caso necessário em ambiente local sem DNS público:
```bash
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/ssl/private/commerce-selfsigned.key \
    -out /etc/ssl/certs/commerce-selfsigned.crt \
    -subj "/C=BR/ST=RJ/L=Rio de Janeiro/O=FusionCore/OU=Commerce/CN=commerce.fusioncore.com.br"
```

### 6. Design System Premium
O projeto foi atualizado com uma identidade visual "Resort Chic":
- **Paleta de Cores:**
  - Brand (Nude/Areia): `#fcfbf9` a `#423325`
  - Accent (Verde Oliva): `#f6f9f6` a `#232d23`
  - Rose (Rosé): `#fdf7f7` a `#402a2a`
- **Tipografia:**
  - Títulos: `Playfair Display` (Serif)
  - Corpo: `Montserrat` (Sans)
- **Componentes:**
  - Hero Cinematográfico (Home)
  - Cards de Produto com Hover e Sombras Suaves
  - Página de Produto com Galeria Boutique e Trust Signals

### 7. Comandos Úteis
    listen [::]:443 ssl http2;
    server_name commerce.fusioncore.com.br;
    root /var/www/commerce.fusioncore.com.br/public;

    # SSL Config
    ssl_certificate /etc/ssl/certs/commerce-selfsigned.crt;
    ssl_certificate_key /etc/ssl/private/commerce-selfsigned.key;
    
    # Para Let's Encrypt (Produção):
    # ssl_certificate /etc/letsencrypt/live/commerce.fusioncore.com.br/fullchain.pem;
    # ssl_certificate_key /etc/letsencrypt/live/commerce.fusioncore.com.br/privkey.pem;

    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_prefer_server_ciphers on;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
 
    index index.php;
 
    charset utf-8;
 
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
 
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
 
    error_page 404 /index.php;
 
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock; # Verifique a versão do PHP-FPM
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
 
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Após configurar, recarregue o Nginx:
```bash
sudo nginx -t
sudo systemctl reload nginx
```

### 6. Integração Mercado Pago
Adicione as credenciais no `.env`:
```env
MERCADO_PAGO_ACCESS_TOKEN=seu_token_aqui
```
O checkout transparente é processado via `CheckoutController` criando uma preferência de pagamento e redirecionando o usuário.

### 7. Comandos Úteis
- Limpar cache: `php artisan optimize:clear`
- Criar link simbólico storage: `php artisan storage:link`
- Rodar fila (se necessário): `php artisan queue:work`
