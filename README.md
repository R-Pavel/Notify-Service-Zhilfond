# Notify Service — Zhilfond

Multi-channel notification delivery service built on Laravel 13 with Domain-Driven Design architecture.

Supports **email** and **Telegram** channels with async queue delivery, exponential backoff retry, and CSV report generation.

---

## Tech Stack

- PHP 8.4 (Docker) / 8.3 (local)
- Laravel 13
- MySQL 8.0
- Redis 7 (queue + cache)
- Docker + Docker Compose
- PHPStan level 5
- Laravel Pint (code style)
- PHPUnit 12

---

## Requirements

- PHP 8.3+ with extensions: pdo, pdo_mysql, mbstring, bcmath, gd, zip, redis
- Composer
- MySQL 8.0+
- Redis 7+
- Node.js 22+ (for Vite asset build, optional for API)
- Docker + Docker Compose (alternative to local setup)

---

## Running Locally (without Docker)

### 1. Install dependencies

```bash
composer install
npm install        # optional, only if building frontend assets
```

### 2. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` to match your local MySQL and Redis:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=notify_service
DB_USERNAME=root
DB_PASSWORD=secret

QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1

MAIL_MAILER=log
```

### 3. Create database and run migrations

```bash
mysql -u root -e "CREATE DATABASE notify_service"
php artisan migrate
```

### 4. Seed database (optional)

```bash
php artisan db:seed
```

Creates 40 notifications (5 users x 8 notifications each, mixed email/telegram channels).

### 5. Start the application

```bash
# Terminal 1: HTTP server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:work

# Terminal 3: (optional) Scheduler
php artisan schedule:work
```

API available at `http://localhost:8000`.

### Make targets

```bash
make test              # Run all tests
make test-unit         # Unit tests only
make test-feature      # Feature tests only
make stan              # PHPStan static analysis
make pint              # Fix code style
make pint-test         # Check code style (no fix)
make setup             # Full setup (install + env + migrate)
make dev               # Start all dev services (server, queue, logs, vite)
```

---

## Running with Docker

### 1. Start containers

```bash
docker-compose up -d
```

This starts:
| Service | Description |
|---|---|
| `app` | PHP 8.4 FPM application |
| `nginx` | Reverse proxy on port 8080 |
| `mysql` | MySQL 8.0 database |
| `redis` | Redis 7 |
| `queue` | Queue worker (`queue:work`) |
| `scheduler` | Laravel task scheduler (`schedule:work`) |
| `retry-processor` | Dedicated retry queue worker |

### 2. Install dependencies and setup

```bash
docker-compose exec app composer install
cp .env.example .env
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate
```

### 3. Seed database (optional)

```bash
docker-compose exec app php artisan db:seed
```

### 4. Use the application

API available at `http://localhost:8080`.

### Common Docker commands

```bash
make docker-up         # Start containers
make docker-down       # Stop containers
make docker-build      # Rebuild containers
make docker-logs       # Tail logs
make docker-shell      # Shell into app container
make docker-migrate    # Run migrations
```

---

## API Endpoints

All endpoints are prefixed with `/api/v1` and rate-limited to 60 requests per minute.

### Send a notification

```http
POST /api/v1/notifications
Content-Type: application/json

{
    "user_id": 1,
    "channel": "email",
    "text": "Your order #12345 has been confirmed."
}
```

**Channels:** `email`, `telegram`

**Response (201):**

```json
{
    "data": {
        "id": 1,
        "user_id": 1,
        "channel": "email",
        "status": "pending",
        "text": "Your order #12345 has been confirmed.",
        "external_id": null,
        "error_message": null,
        "delivered_at": null,
        "created_at": "2026-07-21T10:00:00+00:00",
        "updated_at": "2026-07-21T10:00:00+00:00"
    }
}
```

### Get notification by ID

```http
GET /api/v1/notifications/{id}
```

### User notification history

```http
GET /api/v1/users/{userId}/notifications?status=sent&channel=email&date_from=2026-01-01&date_to=2026-12-31&limit=50
```

**Query parameters:** `status`, `channel`, `date_from`, `date_to`, `limit` (default: 50)

### Generate a report

```http
POST /api/v1/reports
Content-Type: application/json

{
    "type": "notifications",
    "filters": {
        "status": "sent",
        "channel": "email"
    }
}
```

### Get report status

```http
GET /api/v1/reports/{id}
```

### Download report CSV

```http
GET /api/v1/reports/{id}/download
```

---

## Project Structure

```
├── app/
│   ├── Models/User.php                     Eloquent User model
│   └── Providers/NotificationServiceProvider.php
├── config/notifications.php                Channel, retry, queue config
├── database/
│   ├── factories/                          Model factories (Notification, Report, User)
│   ├── migrations/                         Migration files
│   └── seeders/                            Database seeders
├── docker/
│   ├── Dockerfile                          PHP 8.4 FPM image
│   └── nginx.conf                          Nginx reverse proxy config
├── routes/
│   ├── api.php                             API routes (v1)
│   ├── web.php                             Health check endpoint
│   └── console.php                         Scheduled tasks
├── src/
│   ├── Domain/
│   │   ├── Notification/
│   │   │   ├── Enums/                      NotificationChannel, NotificationStatus
│   │   │   ├── Exceptions/                 NotificationException
│   │   │   └── Models/                     Notification model
│   │   └── Report/
│   │       ├── Enums/                      ReportStatus
│   │       └── Models/                     Report model
│   ├── Application/
│   │   ├── Notification/
│   │   │   ├── Commands/                   SendNotificationCommand
│   │   │   ├── DTOs/                       SendNotificationDTO
│   │   │   └── Services/                   NotificationDispatcherService, NotificationService
│   │   └── Report/
│   │       └── Services/                   ReportService
│   ├── Infrastructure/
│   │   ├── Notification/
│   │   │   ├── Channels/                   ChannelInterface, EmailChannel, TelegramChannel, ChannelFactory
│   │   │   └── Queue/                      SendNotificationJob
│   │   └── Report/
│   │       └── Queue/                      GenerateNotificationReportJob
│   └── Presentation/
│       └── Http/
│           ├── Controllers/                NotificationController, ReportController
│           ├── Requests/                   Form request validation
│           └── Resources/                  API resources (JSON transformers)
├── tests/
│   ├── Unit/                               Unit tests
│   └── Feature/                            Feature/integration tests
├── Makefile                                Dev workflow targets
├── phpstan.neon                            PHPStan level 5 config
└── pint.json                               Laravel Pint code style config
```

---

## Что можно улучшил для прода

### Безопасность и аутентификация

- **Аутентификация API** — В настоящее время отсутствует промежуточное ПО для аутентификации. 
Добавил бы Laravel Sanctum или Passport с аутентификацией на основе токенов. Каждая конечная точка должна требовать действительный токен API.

- **Ограничение скорости запросов для каждого пользователя** — Текущее значение `throttle:60,1` глобальное.
Ограничение скорости запросов для каждого пользователя или ключа API предотвращает злоупотребления.

- **Очистка входных данных** — Добавить более строгую проверку длины `text`, проверку существования `user_id` и ограничения, специфичные для канала.

- **Политика CORS** — Настройте разрешенные источники явно, вместо того чтобы разрешать все подряд.

### Инфраструктура и надежность

- **Очередь недоставленных уведомлений** — Конфигурация существует, но нет потребителя. Добавьте выделенный обработчик
для уведомлений, которые постоянно не проходят проверку (журнал, оповещение, очередь ручного просмотра).

- **Дедупликация уведомлений** — Отсутствует проверка идемпотентности. Повторная попытка или дублирующий вызов API создают 
второе уведомление. Добавить уникальный `idempotency_key` для каждого запроса.

### Наблюдаемость

- **Структурированное логирование** — Канал логов `notifications` записывает данные в файл. Отправлять логи в централизованную 
систему (ELK, Datadog, Loki) в структурированном формате JSON.

- **Метрики** — Добавить метрики Prometheus или StatsD: количество отправленных/неудачных уведомлений по каналам, 
глубина очереди, частота повторных попыток, гистограммы задержки.

- **Трассировка** — Добавьте OpenTelemetry или аналогичную распределенную трассировку для отслеживания уведомления от 
запроса API через очередь до доставки.

- **Оповещения** — Настроить оповещения о: всплеске неудачных уведомлений, превышении порогового значения глубины очереди, 
исчерпании частоты повторных попыток.

### Качество кода и тестирвание

- **Паттерн репозитория** — Модели вызываются непосредственно в контроллерах и заданиях (`Notification::create()`, `Notification::find()`). 
Вынесите вызовы в интерфейсы репозитория для лучшей тестируемости и соответствия DDD.

- **Архитектура, управляемая событиями** — Уведомления отправляются непосредственно в коде. Используйте события Laravel, 
чтобы другие системы могли реагировать на `NotificationSent`, `NotificationFailed` и т. д.

- **Контрактные тесты** — Убедитесь, что `EmailChannel` и `TelegramChannel` соответствуют ожиданиям поведения `ChannelInterface`.
