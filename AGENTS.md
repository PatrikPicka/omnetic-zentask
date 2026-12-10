# Zentask: notes for coding agents

A todo app with Jira-like keys: Symfony 8.1 API on PHP 8.5.12 (`api/`), React 19 SPA (`frontend/`), PostgreSQL 18, all in Docker Compose. Todos live in per-user **spaces**, each with its own prefix (`OMN-00001`). Start with `_documents/README.md`. The same docs are rendered at http://localhost:5173/docs.

## Ground rules

- **Backend layering** (the owner's house style, as in `../eshop`): Controller → Service → Business → Repository + QueryFilter (`$filterable`), View/Data DTOs + assemblers, `IdTrait`/`CUDTrait` soft deletes, readonly classes, tabs, `declare(strict_types=1)`. Never serialize entities. See `_documents/backend.md`.
- **Isolation**: every space/todo query is scoped to the signed-in owner inside the repository (the `owner` criteria). Someone else's record is **404**, never 403. Every new endpoint needs an `OwnershipTest` case.
- **Keys**: allocated only through `SpaceRepository::allocateTodoNumber()` inside the create transaction, formatted by `TodoKeyFormatter`. Never compute `MAX()+1`, never use a DB sequence/trigger for keys, never decrement the counter, never hard-delete a space or todo (keys must not come back). Prefixes are immutable. See `_documents/todo-keys.md`.
- **API contract**: `api/openapi/openapi.yaml` is written by hand. Update it together with any route change (`OpenApiContractTest` fails otherwise), and update `frontend/src/api/types.ts` with it. Errors always have the shape `{"error": {"code", "message", "violations?"}}`. Messages are shown to users, so write them for people, in English.
- **CSRF**: non-GET `/api` calls need `X-Requested-With: zentask` (`CsrfHeaderSubscriber`). `ApiTestCase` and `frontend/src/api/baseApi.ts` add it. Keep it that way.
- **Frontend**: server state only through RTK Query (`frontend/src/api/`). Render fetched data through `<QueryState>`, and surface every failed mutation (toast or inline). UI building blocks come from `components/ui` (Chakra UI v3 styled with `theme/`). Copy lives in `i18n/en.json` (flat keys, no hard-coded text). Page titles use `usePageTitle()`.
- **Pinned versions**: PHP image `php:8.5.12-fpm-alpine` (security fix, do not float it), react-router 7 (v8 is ESM-only for Jest). Reasons are in `_documents/decisions.md`; add a record there for any new non-obvious choice.

## Commands

```bash
make up                 # everything, http://localhost:5173 (API :8080, Swagger :8080/api/docs)
make check              # PHPUnit + PHPStan (level 8) + Jest + lint/format/types, as CI
docker compose exec -T php bin/phpunit tests/Functional/Todo        # one folder
docker compose exec php bin/console doctrine:migrations:diff        # after entity changes; review the SQL
cd frontend && npm test -- TodoListPage                              # one Jest file
cd frontend && npm run prettify                                      # fix formatting
```

## Gotchas

- Do not set `APP_ENV` in the dev php container env: PHPUnit must be able to force `test`. The test database `zentask_test` is migrated by the container entrypoint.
- Functional tests run inside a rolled-back transaction (DAMA). Login throttling in tests uses an in-memory limiter service, because the array cache is reset between requests.
- Test names are sentences: `test_deleted_keys_are_never_reused` (PHP) and `it('completes a todo …')` (Jest). Frontend tests mock the network with `mockApi()` from `frontend/src/test/` and render with `renderWithProviders()`.
- The browser talks to one origin: Vite proxies `/api` in dev (`VITE_API_PROXY`), nginx does in prod. Do not add CORS.
- Migrations run on container start. Keep them compatible with the previous release (expand, then contract).
- Production: `deploy/` (Caddy + images from GHCR) and `.github/workflows/deploy.yml`. Secrets never go into the repository; the droplet has `/opt/zentask/.env`.
