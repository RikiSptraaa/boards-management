# Boards Management API

A production-ready REST API boilerplate built with **[Flight PHP v3](https://docs.flightphp.com)** — the lightweight, zero-bloat micro-framework for PHP.

## ✨ Features

| Feature | Details |
|---|---|
| 🗄️ **Database (PDO)** | Clean `DatabaseService` with `fetchAll`, `fetchOne`, `insert`, `update`, `delete`, `transaction` |
| 🌐 **CORS Middleware** | Auto-handles pre-flight OPTIONS and sets access-control headers |
| 🚦 **Rate Limiting** | APCu-backed sliding-window limiter with `X-RateLimit-*` response headers |
| ✅ **Request Validation** | Fluent `Validator` with rules for required, email, string, min/max, in, confirmed |
| 📦 **Standardised Responses** | `ResponseHelper` with consistent JSON envelopes for all HTTP status codes |
| 🧪 **PHPUnit Tests** | Unit test suites for `Validator` and `BoardController` |
| 🌍 **`.env` Support** | `vlucas/phpdotenv` with required-field validation |

## 📁 Project Structure

```
boards-management/
├── app/
│   ├── config/
│   │   ├── config.php        # Typed app configuration
│   │   ├── services.php      # Flight service/dependency registration
│   │   └── routes.php        # Route definitions (public + protected)
│   ├── Controllers/
│   │   └── BoardController.php
│   ├── Exceptions/
│   │   └── HttpException.php
│   ├── Middleware/
│   │   ├── CorsMiddleware.php      # CORS + pre-flight handling
│   │   └── RateLimitMiddleware.php # APCu sliding-window rate limiter
│   ├── Repositories/
│   │   └── BoardRepository.php    # SQL queries for boards
│   ├── Services/
│   │   ├── BoardService.php       # Business logic for boards
│   │   ├── DatabaseService.php    # PDO wrapper with CRUD helpers
│   │   └── ResponseBuilderService.php # Fluent response envelope builder
│   └── Utils/
│       ├── ResponseHelper.php     # Standardised JSON responses
│       └── Validator.php          # Fluent request validator
├── database/
│   └── migrations/
│       └── 001_initial_schema.sql
├── public/
│   ├── index.php              # Single entry point
│   └── .htaccess              # Apache mod_rewrite rules
├── tests/
│   └── Unit/
│       ├── BoardControllerTest.php
│       └── ValidatorTest.php
├── .env.example
├── .gitignore
├── composer.json
├── phpunit.xml
```

## 🚀 Quick Start

### 1. Install dependencies

```bash
cd boards-management
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
# Edit .env with your database credentials and JWT secret
```

### 3. Run database migration

```bash
mysql -u root -p boards_management < database/migrations/001_initial_schema.sql
```

### 4. Start the dev server

```bash
composer start
# → http://localhost:8000
```

### Docker alternative

```bash
docker-compose up -d
# App: http://localhost:8000 | MySQL: localhost:3306
```

## 📡 API Endpoints

### Public

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET`  | `/api/v1/health` | Health-check |

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET`    | `/api/v1/boards` | List boards (paginated) |
| `POST`   | `/api/v1/boards` | Create a board |
| `GET`    | `/api/v1/boards/{id}` | Get a board |
| `PUT`    | `/api/v1/boards/{id}` | Update a board |
| `DELETE` | `/api/v1/boards/{id}` | Delete a board |

### Example request

## 🧪 Running Tests

```bash
composer test
```

## 🛠 Adding a New Resource

1. Create `app/Controllers/YourController.php`
2. Add routes to `app/config/routes.php` inside the protected group
3. Add the corresponding SQL migration in `database/migrations/`
4. Write unit tests in `tests/Unit/`

