# Clientes API

API RESTful de CRUD de Clientes desenvolvida com **Laravel 13**, **PHP 8.3**, **SQLite** e **Docker**, seguindo os princípios **SOLID**.

---

## Tecnologias

| Tecnologia | Versão  |
|------------|---------|
| PHP        | 8.3     |
| Laravel    | 13.x    |
| SQLite     | 3.x     |
| Docker     | 20+     |
| Nginx      | Alpine  |

---

## Arquitetura (SOLID)

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ClienteController.php     # Apenas orquestra request → service → response
│   ├── Requests/
│   │   ├── StoreClienteRequest.php   # Validação de criação
│   │   └── UpdateClienteRequest.php  # Validação de atualização
│   └── Resources/
│       └── ClienteResource.php       # Formatação da resposta JSON
├── Models/
│   └── Cliente.php
├── Repositories/
│   ├── Contracts/
│   │   └── ClienteRepositoryInterface.php  # (I/D) Interface de acesso a dados
│   └── ClienteRepository.php               # Implementação Eloquent
├── Services/
│   ├── Contracts/
│   │   └── ClienteServiceInterface.php     # (I/D) Interface de regras de negócio
│   └── ClienteService.php                  # Implementação da lógica
└── Providers/
    └── AppServiceProvider.php              # Bind das interfaces → implementações
```

### Princípios aplicados

| Princípio | Aplicação |
|-----------|-----------|
| **S** — Single Responsibility | Controller, Service e Repository têm responsabilidades distintas |
| **O** — Open/Closed | Novas implementações de repositório/serviço não alteram o código existente |
| **L** — Liskov Substitution | `ClienteRepository` pode ser substituído por qualquer outra implementação da interface |
| **I** — Interface Segregation | Interfaces focadas e coesas (`ClienteRepositoryInterface`, `ClienteServiceInterface`) |
| **D** — Dependency Inversion | Controller depende de `ClienteServiceInterface`; Service depende de `ClienteRepositoryInterface` |

---

## Endpoints

| Método   | Rota               | Descrição             | Status de sucesso |
|----------|--------------------|-----------------------|-------------------|
| `GET`    | `/api/clientes`    | Listar todos          | 200               |
| `GET`    | `/api/clientes/{id}` | Buscar um           | 200               |
| `POST`   | `/api/clientes`    | Criar                 | 201               |
| `PUT`    | `/api/clientes/{id}` | Atualizar           | 200               |
| `DELETE` | `/api/clientes/{id}` | Remover             | 204               |

### Campos do recurso `Cliente`

| Campo        | Tipo    | Regras                  |
|--------------|---------|-------------------------|
| `id`         | integer | gerado automaticamente  |
| `nome`       | string  | obrigatório, max 255    |
| `email`      | string  | obrigatório, único      |
| `telefone`   | string  | obrigatório, max 20     |
| `created_at` | ISO8601 | gerado automaticamente  |
| `updated_at` | ISO8601 | gerado automaticamente  |

### Exemplos de request/response

**POST /api/clientes**
```json
// Request
{
  "nome": "João Silva",
  "email": "joao@example.com",
  "telefone": "(11) 91234-5678"
}

// Response 201
{
  "data": {
    "id": 1,
    "nome": "João Silva",
    "email": "joao@example.com",
    "telefone": "(11) 91234-5678",
    "created_at": "2024-01-01T00:00:00+00:00",
    "updated_at": "2024-01-01T00:00:00+00:00"
  }
}
```

**Erro de validação — 422**
```json
{
  "message": "Os dados fornecidos são inválidos.",
  "errors": {
    "email": ["Este e-mail já está em uso."]
  }
}
```

**Recurso não encontrado — 404**
```json
{
  "message": "Recurso não encontrado."
}
```

---

## Rodando com Docker

### Pré-requisitos

- Docker 20+
- Docker Compose v2+

### Subir o container

```bash
# 1. Clone o repositório
git clone <url-do-repo>
cd teste-laravel

# 2. Copie o arquivo de ambiente
cp .env.example .env

# 3. Gere a chave da aplicação (necessário antes do build)
php artisan key:generate

# 4. Suba o container
docker-compose up -d

# 5. Execute as migrations dentro do container
docker exec clientes-api php artisan migrate --force
```

A API estará disponível em: **http://localhost:8080/api**

### Parar o container

```bash
docker-compose down
```

### Ver logs

```bash
docker-compose logs -f app
```

---

## Rodando localmente (sem Docker)

### Pré-requisitos

- PHP 8.3+
- Composer 2+

```bash
# 1. Instale as dependências
composer install

# 2. Copie e configure o ambiente
cp .env.example .env
php artisan key:generate

# 3. Crie o banco SQLite e execute as migrations
touch database/database.sqlite
php artisan migrate

# 4. Suba o servidor de desenvolvimento
php artisan serve
```

A API estará disponível em: **http://localhost:8000/api**

---

## Testes com Postman

Importe o arquivo `postman_collection.json` na raiz do projeto:

1. Abra o Postman
2. Clique em **Import**
3. Selecione o arquivo `postman_collection.json`
4. A variável `{{base_url}}` já aponta para `http://localhost:8080/api`

A collection inclui:
- Listar todos os clientes
- Buscar cliente por ID
- Criar cliente
- Atualizar cliente
- Remover cliente
- Cenário de erro: email duplicado (422)
- Cenário de erro: campos obrigatórios ausentes (422)
- Cenário de erro: cliente inexistente (404)

---

## Estrutura de diretórios

```
.
├── app/
│   ├── Http/Controllers/
│   ├── Http/Requests/
│   ├── Http/Resources/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   └── Providers/
├── database/
│   ├── migrations/
│   └── database.sqlite
├── docker/
│   ├── nginx.conf
│   └── supervisord.conf
├── routes/
│   └── api.php
├── Dockerfile
├── docker-compose.yml
├── postman_collection.json
└── README.md
```

---

## Licença

MIT
