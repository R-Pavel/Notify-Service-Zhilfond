.PHONY: help install setup

# ─── Setup ────────────────────────────────────────────────────────────────────

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

install: ## Install composer dependencies
	composer install

setup: ## Full project setup (install + env + key + migrate + npm)
	@make install
	@php -r "file_exists('.env') || copy('.env.example', '.env');"
	php artisan key:generate
	php artisan migrate --force
	@if [ -s "$(HOME)/.nvm/nvm.sh" ]; then . "$(HOME)/.nvm/nvm.sh" && nvm use 22; fi
	npm install --ignore-scripts
	npm run build

# ─── Testing (phpunit) ────────────────────────────────────────────────────────

test: ## Run all tests
	php artisan config:clear --ansi
	vendor/bin/phpunit

test-unit: ## Run unit tests only
	vendor/bin/phpunit --testsuite=Unit

test-feature: ## Run feature tests only
	vendor/bin/phpunit --testsuite=Feature

test-coverage: ## Run tests with coverage report
	vendor/bin/phpunit --coverage-html=coverage

test-filter: ## Run tests matching filter (usage: make test-filter FILTER=Notification)
	vendor/bin/phpunit --filter=$(FILTER)

# ─── Code Quality (pint) ──────────────────────────────────────────────────────

pint: ## Fix code style with Laravel Pint
	vendor/bin/pint

pint-test: ## Check code style without fixing
	vendor/bin/pint --test

# ─── Static Analysis (phpstan) ────────────────────────────────────────────────

stan: ## Run PHPStan static analysis
	vendor/bin/phpstan analyse

stan-clear: ## Clear PHPStan cache
	vendor/bin/phpstan clear-result-cache

# ─── REPL (psysh) ─────────────────────────────────────────────────────────────

psysh: ## Start PsySH REPL
	vendor/bin/psysh

# ─── Debug (var-dump-server) ──────────────────────────────────────────────────

dump-server: ## Start VarDumper server
	vendor/bin/var-dump-server

# ─── PHP AST (php-parse) ─────────────────────────────────────────────────────

parse: ## Parse PHP file to AST (usage: make parse FILE=src/app.php)
	vendor/bin/php-parse --format=json $(FILE)

parse-pretty: ## Parse PHP file to AST (pretty)
	vendor/bin/php-parse $(FILE)

# ─── Database ─────────────────────────────────────────────────────────────────

migrate: ## Run migrations
	php artisan migrate

migrate-fresh: ## Drop all tables and re-migrate
	php artisan migrate:fresh

migrate-rollback: ## Rollback last migration
	php artisan migrate:rollback

seed: ## Run database seeders
	php artisan db:seed

fresh-seed: ## Fresh migrate + seed
	php artisan migrate:fresh --seed

# ─── Queue ────────────────────────────────────────────────────────────────────

queue-work: ## Start queue worker
	php artisan queue:work --tries=3 --timeout=60

queue-listen: ## Start queue listener (dev)
	php artisan queue:listen

queue-retry: ## Retry all failed jobs
	php artisan queue:retry all

queue-failed: ## List failed jobs
	php artisan queue:failed

queue-clear: ## Clear all jobs from queue
	php artisan queue:clear

# ─── Scheduler ────────────────────────────────────────────────────────────────

schedule-run: ## Run scheduled tasks once
	php artisan schedule:run

schedule-work: ## Start schedule worker (dev)
	php artisan schedule:work

# ─── Server ───────────────────────────────────────────────────────────────────

serve: ## Start Laravel dev server
	php artisan serve

tinker: ## Start Laravel Tinker REPL
	php artisan tinker

# ─── Dev (all-in-one) ────────────────────────────────────────────────────────

dev: ## Start all dev services (server, queue, logs, vite)
	npx concurrently \
		-c "#93c5fd,#c4b5fd,#fb7185,#fdba74" \
		"php artisan serve" \
		"php artisan queue:listen --tries=1 --timeout=0" \
		"php artisan pail --timeout=0" \
		"npm run dev" \
		--names=server,queue,logs,vite \
		--kill-others

# ─── Docker ───────────────────────────────────────────────────────────────────

docker-up: ## Start Docker containers
	docker-compose up -d

docker-down: ## Stop Docker containers
	docker-compose down

docker-build: ## Rebuild Docker containers
	docker-compose build --no-cache

docker-logs: ## Tail Docker logs
	docker-compose logs -f

docker-shell: ## Open shell in app container
	docker-compose exec app bash

docker-migrate: ## Run migrations in Docker
	docker-compose exec app php artisan migrate

docker-queue: ## Start queue worker in Docker
	docker-compose exec app php artisan queue:work --tries=3

# ─── Assets ───────────────────────────────────────────────────────────────────

npm-install: ## Install npm dependencies
	npm install

npm-dev: ## Start Vite dev server
	npm run dev

npm-build: ## Build production assets
	npm run build
