# Zentask: developer shortcuts. `make help` lists them; every target is a thin wrapper around docker compose / npm,
# and _documents/development.md shows the plain commands for when make is not available.
DC    = docker compose
PHP   = $(DC) exec -T php
# The frontend container (compose profile "web"), so the Node checks need nothing but Docker.
NODE  = $(DC) --profile web run --rm --no-deps frontend
# node_modules lives in a Docker volume: (re)install whenever package-lock.json differs from the last install.
NPM_READY = cmp -s package-lock.json node_modules/.installed-lock || (npm ci --no-audit --no-fund --loglevel=error && cp package-lock.json node_modules/.installed-lock)

.DEFAULT_GOAL := help
.PHONY: help up up-api down restart logs ps install migrate migrate-test test test-api test-front phpstan lint check sh-php sh-db reset-db build-prod

help: ## List the targets
	@grep -E '^[a-zA-Z_-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-12s\033[0m %s\n", $$1, $$2}'

up: ## Start everything: API, database and frontend → http://localhost:5173
	$(DC) --profile web up -d --build
	@printf '\n  Zentask    http://localhost:%s\n  Dev docs   http://localhost:%s/docs\n  API docs   http://localhost:%s/api/docs\n\n  The first start installs dependencies; watch it with: make logs\n\n' "$${WEB_PORT:-5173}" "$${WEB_PORT:-5173}" "$${API_PORT:-8080}"

up-api: ## Start only the API and database (then: cd frontend && npm install && npm start)
	$(DC) up -d --build --wait

down: ## Stop the stack (data is kept)
	$(DC) --profile web down

restart: down up ## Restart the stack

logs: ## Follow the logs of all containers
	$(DC) --profile web logs -f --tail=100

ps: ## Show the containers and their health
	$(DC) --profile web ps

install: ## Install the backend and frontend dependencies (the containers also do it on first start)
	$(PHP) composer install --no-interaction
	$(NODE) npm install --no-audit --no-fund

migrate: ## Run the database migrations (dev)
	$(PHP) bin/console doctrine:migrations:migrate --no-interaction

migrate-test: ## Run the database migrations (test database)
	$(PHP) sh -c 'APP_ENV=test bin/console doctrine:migrations:migrate --no-interaction'

test: test-api test-front ## Run all tests

test-api: ## Backend tests (PHPUnit: unit + functional)
	$(PHP) bin/phpunit

test-front: ## Frontend tests (Jest)
	$(NODE) sh -c '$(NPM_READY) && npm test'

phpstan: ## Backend static analysis (PHPStan level 8)
	$(PHP) bin/console cache:warmup -q
	$(PHP) vendor/bin/phpstan analyse --memory-limit=1G

lint: ## Frontend lint, formatting and types
	$(NODE) sh -c '$(NPM_READY) && npm run lint && npm run format:check && npm run typecheck'

check: test phpstan lint ## Everything CI checks

sh-php: ## Shell in the PHP container
	$(DC) exec php sh

sh-db: ## psql in the database
	$(DC) exec database psql -U zentask zentask

reset-db: ## Delete the local database volume and start again with an empty database
	$(DC) --profile web down --volumes
	$(MAKE) up

build-prod: ## Build the production images locally (what CI pushes to GHCR)
	docker build -f docker/php/Dockerfile --target prod -t zentask/php:local .
	docker build -f docker/web/Dockerfile -t zentask/web:local .
