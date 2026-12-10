# Zentask

A full-stack todo app: **Symfony 8.1 on PHP 8.5.12 + PostgreSQL 18** API with cookie sessions, and a **React 19 + TypeScript** frontend (Chakra UI v3, RTK Query) built from the prototype.

On top of the brief, todos are organised in **spaces**. Each space has its own prefix, so keys look like `OMN-00001` (Omnetic) or `CRV-00042` (Carvago). Every user starts with a space using the configured prefix (`ZEN`).

## Quick start (about 5 minutes)

You need Docker. For option B you also need Node.js 22+.

### A) Make

```bash
make up
```

Opens on **http://localhost:5173**. The API, the database and the frontend dev server all run in Docker. The first start installs the dependencies (follow it with `make logs`). `make help` lists everything else. On OrbStack, http://frontend.zentask.orb.local works too.

### B) Plain Docker + npm (the brief's way)

```bash
docker compose up -d        # API on http://localhost:8080 + PostgreSQL; migrations run automatically
cd frontend
npm install
npm start                   # http://localhost:5173, proxies /api to the API
```

Register an account and start adding tasks. Stop everything with `docker compose down` (add `--profile web` if you used `make up`).

## Where things are

| | |
| --- | --- |
| **OpenAPI schema** | [`api/openapi/openapi.yaml`](api/openapi/openapi.yaml), served at http://localhost:8080/api/openapi.yaml |
| **API reference (Swagger UI)** | http://localhost:8080/api/docs |
| **Developer docs** | [`_documents/`](_documents/README.md), rendered in the app at http://localhost:5173/docs |
| Backend | [`api/`](api/): Symfony, tests in `api/tests/` |
| Frontend | [`frontend/`](frontend/): the assignment brief is [`frontend/README.md`](frontend/README.md) |
| Docker | `docker-compose.yml` (development), `docker/` (images), `deploy/` (production) |
| CI / CD | `.github/workflows/`: `ci.yml` (checks), `deploy.yml` (GHCR + droplet) |

## Checks

```bash
make check                  # everything below, the same as CI

make test-api               # PHPUnit: 57 unit + functional tests against PostgreSQL
make phpstan                # PHPStan level 8
cd frontend && npm test     # Jest: 93 tests (utilities, components, pages)
cd frontend && npm run lint && npm run format:check && npm run typecheck
```

## How it meets the brief

- **Cookie auth**: register, login and logout create and destroy a server-side session. The browser only holds an HttpOnly, SameSite=Lax cookie; nothing goes to `localStorage`. **CSRF**: every state-changing request needs the `X-Requested-With: zentask` header ([why that works](_documents/security.md)).
- **Todos belong to users**: full CRUD plus complete/incomplete. Every query is scoped to the owner, and someone else's todo is a 404 (tested for every endpoint).
- **Jira-like keys**: the prefix (`TODO_KEY_DEFAULT_PREFIX`) and digit count (`TODO_KEY_DIGITS`) come from config. Keys are allocated in application code with an atomic counter on the space: sequential, unique, never reused. No sequences, auto-increment or triggers are involved ([details](_documents/todo-keys.md)).
- **Frontend**: login/register, the list with quick actions (complete, edit, delete), and the detail page with edit, delete and mark as completed, following the prototype. Loading, error and success states are handled everywhere, and failed requests show up as messages or toasts. Components live in `frontend/src/components/ui/`, with Jest tests for utilities, components and pages.

Choices and trade-offs are written down in [`_documents/decisions.md`](_documents/decisions.md).

## Configuration

Defaults work out of the box. To change ports, copy `.env.example` to `.env`. Backend settings (key prefix, digits, …) are in `api/.env`; override them in `api/.env.local`.

## Deployment

Pushing to `main` runs CI, builds the production images to GHCR and deploys them to a droplet: Caddy (automatic HTTPS) → nginx (SPA + `/api`) → PHP-FPM → PostgreSQL. The one-time server setup is in [`_documents/deployment.md`](_documents/deployment.md).
