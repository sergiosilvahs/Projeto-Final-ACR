# Grão & Folha — Café, chá e ritual

Loja online de cafés de origem, blends artesanais, chás e acessórios de preparação, desenvolvida em Laravel com arquitetura MVC e MySQL. O tema é diferente dos temas já escolhidos pela turma e não é uma loja de informática.

## Funcionalidades

- Catálogo com pesquisa por produto/marca, filtro por coleção, ordenação e paginação.
- Páginas de produto com descrição, produtor, preço e disponibilidade.
- Coleções temáticas e destaque aleatório na página inicial.
- Carrinho com atualização de quantidades e validação de stock.
- Checkout demonstrativo: não processa pagamentos nem recolhe dados bancários.
- Pedidos associados à conta, histórico privado do utilizador e controlo de stock.
- Autenticação com Laravel Breeze.
- Utilizadores autenticados podem sugerir produtos para revisão.
- Administração protegida por middleware com CRUD de produtos e coleções.
- Upload de imagens, formulários validados e mensagens de erro em português.
- Fotografias locais de demonstração para produtos e coleções em `public/images/grao-folha`.
- Página de contacto com envio de email, interface responsiva e animações.

## Modelos e relação

- `Categoria`: coleção de produtos, descrição e imagem.
- `Produto`: nome, marca/produtor, preço, descrição, imagem, stock e estado de publicação.
- Relação 1:N: uma categoria contém muitos produtos.

## Arranque local

Requisitos: PHP 8.3+, Composer, MySQL e Node.js.

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Configura `DB_*` no `.env` e executa:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Sem credenciais Cloudinary, os uploads locais ficam em `storage/app/public`; define `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY` e `CLOUDINARY_API_SECRET` para guardar uploads no Cloudinary.

## Contas de demonstração

As contas seguintes são criadas apenas fora de produção:

| Perfil | Email | Password |
|---|---|---|
| Administrador | admin@teste.pt | 12345678 |
| Utilizador | user@teste.pt | 12345678 |

## Deploy no Render com Aiven e Cloudinary

1. Envia o código para um repositório GitHub; o workflow em `.github/workflows/tests.yml` executa os testes e o build. Cria um Blueprint no Render a partir do `render.yaml`.
2. No Aiven, cria uma base de dados MySQL e configura no Render `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD`. Define `MYSQL_ATTR_SSL_CA` para o caminho do certificado CA disponibilizado pelo Aiven dentro do container.
3. Cria credenciais no Cloudinary e configura `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY` e `CLOUDINARY_API_SECRET` no Render.
4. Define `APP_KEY` com o resultado de `php artisan key:generate --show`, `APP_URL` com o URL público do serviço e `CONTACT_EMAIL` com o destinatário de contacto. Configura também as variáveis SMTP para envio de email.
5. Depois do primeiro deploy, executa `php artisan migrate --force` e `php artisan db:seed --force` na shell do Render. Regista a conta de administrador na aplicação e promove-a com `php artisan app:make-admin email@exemplo.pt`.

O Dockerfile adapta o Apache à porta `PORT` do Render e o `.dockerignore` impede que `.env`, dependências locais e dados de desenvolvimento sejam copiados para a imagem. As imagens enviadas em produção são guardadas no Cloudinary; os segredos ficam nas variáveis do Render, nunca no repositório.

## Testes

Os testes usam a base de dados isolada `portal_grao_folha_test` (MySQL em `127.0.0.1:3307`); cria-a antes de executar `php artisan test`. Nunca apontes a configuração de testes à base de dados de desenvolvimento ou produção.
