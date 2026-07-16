# Notify Service — Zhilfond

Multi-channel notification delivery service built on Laravel 13 with Domain-Driven Design architecture.

Supports email, SMS, and push notifications with reliable delivery via queue, exponential backoff retry, and dead letter queue for permanently failed notifications.

---

## Architecture

The project follows **Clean Architecture + DDD** principles. Business logic is separated from infrastructure concerns through layered architecture with strict dependency direction: Presentation → Application → Domain ← Infrastructure.

```
src/
├── Domain/              Pure business logic, zero framework dependencies
│   ├── Notification/    Core domain: models, enums, repository contracts, events
│   └── SharedKernel/    Cross-domain shared concepts
│
├── Application/         Use case orchestration (CQRS pattern)
│   └── Notification/    Commands, Queries, DTOs, service interfaces
│
├── Infrastructure/      External concerns: database, channels, queue
│   └── Notification/    Channel implementations, Eloquent repos, jobs, retry
│
└── Presentation/        HTTP layer: controllers, form requests, resources
```

### Why this structure

- **Domain** has zero dependencies on Laravel, making it testable and portable
- **Application** orchestrates use cases via CQRS (Commands write, Queries read)
- **Infrastructure** implements contracts defined in Domain (repo interfaces, channel interfaces)
- **Presentation** is thin — just HTTP parsing/validation, delegates to Application layer

### Channel Strategy + Factory

Each notification channel implements `NotificationChannelInterface`. The `ChannelFactory` resolves the correct implementation based on channel type — no if/else chains, no switch statements. Adding a new channel (Telegram, WhatsApp, etc.) requires only creating a new class and registering it in `NotificationServiceProvider`.

### Queue + Retry

Notifications are dispatched to Laravel queues for async processing. Failed jobs are retried with exponential backoff (`30s * 2^attempt`, capped at 1 hour). A dedicated `ProcessRetriesJob` runs every minute to pick up expired retries. Permanently failed notifications (exceeded max attempts) are moved to a dead letter queue.

Queue names are separated by priority level so critical notifications are never blocked by bulk sends.

---

## Tech Stack

- PHP 8.3
- Laravel 13
- MySQL 8.0 (or PostgreSQL)
- Redis
- Docker + Docker Compose
- Nginx

---

## Requirements

- Docker and Docker Compose installed
- Git

---

## Getting Started

### 1. Clone the repository

```bash
git clone <repository-url>
cd Notify-Service-Zhilfond
```

### 2. Start Docker containers

```bash
docker-compose up -d
```

This starts:
- `app` — PHP 8.3 CLI application
- `nginx` — reverse proxy on port 8080
- `mysql` — MySQL 8.0 database
- `redis` — Redis for queue and cache
- `queue` — queue worker for notifications
- `scheduler` — Laravel task scheduler
- `retry-processor` — dedicated worker for retry queue

### 3. Install dependencies

```bash
docker-compose exec app composer install
```

### 4. Environment configuration

Copy the example environment file and configure it:

```bash
cp .env.example .env
docker-compose exec app php artisan key:generate
```

Edit `.env` and set your database credentials, mail settings, and API keys:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=notify_service
DB_USERNAME=notify_user
DB_PASSWORD=secret

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
```

### 5. Run migrations

```bash
docker-compose exec app php artisan migrate
```

### 6. Start the application

```bash
docker-compose up -d
```

The API is available at `http://localhost:8080`.

---

## Database

### Tables

| Table | Description |
|-------|-------------|
| `notifications` | All notification records with status, priority, payload, and metadata |
| `notification_logs` | Attempt history for each notification (timing, errors) |
| `notification_retries` | Scheduled retry records with exponential backoff timestamps |
| `jobs` | Laravel queue jobs table |
| `failed_jobs` | Laravel failed jobs table |

### Creating new migrations

```bash
docker-compose exec app php artisan make:migration create_example_table
docker-compose exec app php artisan migrate
```

---

## Queue Workers

### Start queue workers

```bash
# Default queue (normal priority)
docker-compose exec app php artisan queue:work --sleep=3 --tries=3

# Specific priority queue
docker-compose exec app php artisan queue:work --queue=notifications-high

# Retry queue
docker-compose exec app php artisan queue:work --queue=notifications-retry
```

### Process failed jobs

```bash
docker-compose exec app php artisan queue:failed
docker-compose exec app php artisan queue:retry all
```

---

## API Reference

All endpoints are prefixed with `/api/v1/notifications`.

### Send a notification

```http
POST /api/v1/notifications
Content-Type: application/json

{
    "type": "order_confirmation",
    "channel": "email",
    "recipient": "user@example.com",
    "recipient_identifier": "user@example.com",
    "subject": "Order Confirmed",
    "body": "Your order #12345 has been confirmed.",
    "data": {
        "order_id": 12345,
        "amount": 99.99
    },
    "priority": 1,
    "metadata": {
        "source": "api"
    }
}
```

**Channels:** `email`, `sms`, `push`

**Priority levels:** `0` (Low), `1` (Normal), `2` (High), `3` (Critical)

### Send bulk notifications

```http
POST /api/v1/notifications/bulk
Content-Type: application/json

{
    "notifications": [
        {
            "type": "promo",
            "channel": "email",
            "recipient": "user1@example.com",
            "recipient_identifier": "user1@example.com",
            "subject": "Special Offer",
            "body": "Get 50% off!"
        },
        {
            "type": "promo",
            "channel": "sms",
            "recipient": "+79001234567",
            "recipient_identifier": "+79001234567",
            "subject": "",
            "body": "Get 50% off! Use code PROMO50"
        }
    ]
}
```

### Get notification by ID

```http
GET /api/v1/notifications/{id}
```

### List notifications

```http
GET /api/v1/notifications?status=pending&channel=email&limit=50
```

**Query parameters:**
- `status` — filter by status (`pending`, `sent`, `delivered`, `failed`, `retrying`, `dead_lettered`)
- `channel` — filter by channel (`email`, `sms`, `push`)
- `limit` — max results (default: 50)

### Retry a failed notification

```http
POST /api/v1/notifications/{id}/retry
```

### Retry all failed notifications

```http
POST /api/v1/notifications/retry-all
```

---

## Configuration

### Notification channels

Edit `config/notifications.php` to enable/disable channels and configure gateway settings.

### Retry settings

| Variable | Default | Description |
|----------|---------|-------------|
| `NOTIFICATION_RETRY_ENABLED` | `true` | Enable/disable retry mechanism |
| `NOTIFICATION_RETRY_MAX_ATTEMPTS` | `5` | Maximum retry attempts before dead lettering |
| `NOTIFICATION_RETRY_DELAY_SECONDS` | `30` | Initial delay between retries |
| `NOTIFICATION_RETRY_MAX_DELAY_SECONDS` | `3600` | Maximum delay cap (1 hour) |
| `NOTIFICATION_RETRY_BACKOFF_MULTIPLIER` | `2.0` | Exponential backoff multiplier |

### Queue priorities

| Queue name | Priority | Use case |
|------------|----------|----------|
| `notifications-critical` | Critical | System alerts, security notifications |
| `notifications-high` | High | Time-sensitive notifications |
| `notifications` | Normal | Default queue |
| `notifications-low` | Low | Marketing, non-urgent notifications |
| `notifications-retry` | — | Retry queue for failed notifications |

---

## Development

### Run tests

```bash
docker-compose exec app php artisan test
```

### Run linter

```bash
docker-compose exec app ./vendor/bin/pint
```

### Access Laravel Tinker

```bash
docker-compose exec app php artisan tinker
```

### View logs

```bash
docker-compose exec app tail -f storage/logs/laravel.log
```

---

## Project Structure

```
.
├── app/                         Laravel application layer (controllers, providers)
├── config/                      Configuration files
│   └── notifications.php        Notification service configuration
├── database/
│   └── migrations/              Database migrations
├── docker/
│   ├── Dockerfile               PHP 8.3 CLI image
│   ├── nginx.conf               Nginx reverse proxy config
│   └── php.ini                  PHP runtime config
├── docker-compose.yml           Multi-container orchestration
├── routes/
│   ├── api.php                  API routes
│   └── console.php              Scheduled tasks
└── src/
    ├── Domain/                  Business logic (no framework deps)
    ├── Application/             Use cases (CQRS)
    ├── Infrastructure/          External implementations
    └── Presentation/            HTTP layer
```

---

## License

MIT
