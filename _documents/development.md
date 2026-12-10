# Development

Everything the backend needs runs in Docker: PHP 8.5.12-FPM (Alpine), nginx and PostgreSQL 18. The frontend runs on your machine with Node, or optionally in Docker as well.

## Prerequisites

- Docker with the Compose plugin
- Node.js 22+ and npm, unless you run the frontend in Docker too
- `make` (optional, it only wraps the commands below)

## Option A: Make (recommended)

```bash
make up        # API + database + frontend (http://localhost:5173), all in Docker
make help      # every target with a one-line description
```

On first start the PHP container installs Composer dependencies, waits for the database and runs the migrations (for the dev and the test database).

## Option B: plain Docker + npm

```bash
docker compose up -d            # API on http://localhost:8080 (nginx → PHP-FPM) + PostgreSQL
cd frontend
npm install
npm start                       # http://localhost:5173, proxies /api to localhost:8080
```

Open http://localhost:5173, register, and you will land in your first space **Zentask** (prefix `ZEN`).

## Ports

| Service | URL | Change with |
| --- | --- | --- |
| Frontend (Vite) | http://localhost:5173 | `WEB_PORT` (Docker only; Vite uses 5173 strictly) |
| API (nginx) | http://localhost:8080 | `API_PORT` |
| PostgreSQL | localhost:5434 (user/password/db `zentask`) | `DB_PORT` |

Copy `.env.example` to `.env` in the repository root to change them.

**OrbStack (macOS)** also gives every container a name, no ports needed: http://frontend.zentask.orb.local for the app and http://nginx.zentask.orb.local for the API. Vite's host check would block those, so `frontend/vite.config.ts` allows `*.orb.local` and `*.localhost` (`allowedHosts`). Only add local-only names there: a public domain would reopen the DNS-rebinding hole the check exists to close.

## Everyday commands

| Make | Without Make |
| --- | --- |
| `make test` | `docker compose exec php bin/phpunit` and `cd frontend && npm test` |
| `make phpstan` | `docker compose exec php vendor/bin/phpstan analyse` |
| `make lint` | `cd frontend && npm run lint && npm run format:check && npm run typecheck` |
| `make migrate` | `docker compose exec php bin/console doctrine:migrations:migrate -n` |
| `make sh-php` / `make sh-db` | `docker compose exec php sh` / `docker compose exec database psql -U zentask` |
| `make reset-db` | `docker compose down -v && docker compose up -d` |

## Configuration

Backend configuration lives in `api/.env` (committed defaults) and is overridden by real environment variables or an `api/.env.local` you do not commit.

| Variable | Default | Meaning |
| --- | --- | --- |
| `TODO_KEY_DEFAULT_PREFIX` | `ZEN` | Prefix of the space every new user gets |
| `TODO_KEY_DIGITS` | `5` | Zero padding of the number: `ZEN-00001` |
| `DATABASE_URL` | the compose database | PostgreSQL connection |
| `DOCUMENTS_DIR` | `../_documents` | Where these docs are read from |
| `APP_SECRET` | dev only | **Must** be set in production |

## Troubleshooting

- **Port already in use**: change `API_PORT`, `DB_PORT` or `WEB_PORT` in `.env`.
- **The frontend says it cannot reach the API**: is `docker compose ps` healthy? `curl localhost:8080/api/v1/health` should answer `{"status":"ok","database":true}`.
- **Fresh start**: `make reset-db` drops the database volume, and the migrations run again on start.
