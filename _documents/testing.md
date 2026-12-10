# Testing

| Suite | Tool | Run | Size |
| --- | --- | --- | --- |
| API unit + functional | PHPUnit 13 | `make test-api` | 57 tests |
| API static analysis | PHPStan level 8 | `make phpstan` | `src/` + `tests/` |
| Frontend unit + component | Jest + Testing Library | `make test-front` or `cd frontend && npm test` | 93 tests |
| Frontend static | ESLint, Prettier, TypeScript | `make lint` | |

`make check` runs everything above, the same as CI.

## API

- **Unit** (`api/tests/Unit/`): pure logic without a kernel. Examples: the key formatter and parser, and the todo entity's completion rules.
- **Functional** (`api/tests/Functional/`): real HTTP requests through the Symfony kernel against PostgreSQL (`zentask_test`). Every test runs in a transaction that is rolled back (DAMA doctrine-test-bundle), so tests are isolated and fast.
- `ApiTestCase` gives you `createUser()`, `loginAs()`, `getJson()`/`postJson()`/`patchJson()`/`deleteJson()` (with the expected status) and `assertError($response, 'code')`.

What is covered, by file:

| File | Focus |
| --- | --- |
| `Identity/AuthTest` | Register (creates the default space), login, logout, `/me`, cookie flags, validation, login throttling |
| `Todo/TodoTest` | CRUD, PATCH semantics, complete/incomplete, filters, validation |
| `Todo/TodoKeyTest` | Sequence per space and per user, no reuse after delete, overflow past the padding |
| `Space/SpaceTest` | Prefix normalisation, uniqueness per user, immutability, deleting with todos, the last space |
| `Security/OwnershipTest` | Another user's todos and spaces are 404 for every operation |
| `Security/CsrfTest` | State-changing requests without the header are refused; responses are never cached |
| `Document/DocumentTest` | Listing, titles, slugs, escaping of raw HTML, path traversal |
| `System/OpenApiContractTest` | The schema and the router describe the same endpoints |

Test names are sentences in `snake_case`: `test_deleted_keys_are_never_reused`.

## Frontend

- **Pure functions** in `src/lib/` have exhaustive table tests (`it.each`).
- **Components and pages** render with the real store, theme, router and translations through `renderWithProviders()` (`src/test/render.tsx`). The network is replaced per test by `mockApi({'GET /todos': {body: [...]}})` (`src/test/mockApi.ts`), which also records the calls, so tests can check the request (including the CSRF header).
- Tests query what the user sees (roles, labels, text), not class names.

Covered flows include: login form validation and server errors, the list's sections and empty state, optimistic completion and its rollback, the space filter from the URL, the detail page's 404 and delete, and the live prefix check in the space form.

## In CI

`.github/workflows/ci.yml` runs on every push and pull request. The API job starts the real containers (`docker compose up --wait`) and runs PHPUnit, PHPStan and `composer audit`. The frontend job runs lint, format check, typecheck, Jest and the production build.
