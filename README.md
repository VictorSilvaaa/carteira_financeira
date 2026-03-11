# Carteira Financeira - Fluxo Verde

Interface completa de carteira financeira com cadastro, autenticação, depósito, transferência e reversão de transações.

## Instalação e Execução

### 1. Subir com Docker
```sh
docker compose up -d --build
```
Serviços: backend Laravel, frontend Vue, MySQL e Mailhog.

### 2. Variáveis de ambiente (backend)
No container do backend:
```sh
docker exec -it c_financeira_backend bash
```
Dentro do container:
```sh
cp .env.example .env
composer install
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

### 4. Variáveis de ambiente (frontend)
No container do frontend:
```sh
docker exec -it c_financeira_frontend sh
```
Dentro do container:
```sh
cp .env.example .env
VITE_API_URL=http://localhost:8080/api
```

### 3. Fila de emails (backend)
Em outro terminal:
```sh
docker exec -it c_financeira_backend php artisan queue:work
```

## Acessos
- Frontend: `http://localhost:5173`
- API: `http://localhost:8080/api`
- Mailhog: `http://localhost:8025` (SMTP em `localhost:1025`)

## Credenciais de Seed
- `alice@carteira.test` / `password`
- `bruno@carteira.test` / `password`

## Funcionalidades (resumo)
- Cadastro e autenticação JWT
- Depósito e transferência com validação de saldo
- Reversão de transações
- Histórico completo de movimentações
- Envio de comprovante por e-mail (assíncrono)

## Endpoints principais

### Autenticação
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me` (protegido)
- `POST /api/auth/logout` (protegido)

### Carteira
- `GET /api/wallet/balance`
- `POST /api/wallet/deposit`
- `POST /api/wallet/transfer`
- `GET /api/wallet/transactions`
- `POST /api/wallet/transactions/{transactionId}/reverse`

## Observações
- Controllers sem lógica de negócio; serviços e repositórios com interfaces.
- Validações via Form Requests.
- Respostas com códigos HTTP usando constantes do Laravel.
