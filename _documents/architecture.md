# Architecture

```
Browser ──► Vite dev server :5173 ──/api──► nginx :8080 ──FastCGI──► PHP-FPM (Symfony 8.1) ──► PostgreSQL 18
             (production: nginx serves the built SPA and passes /api to PHP-FPM, behind Caddy for HTTPS)
```

The browser only ever talks to **one origin**. In development Vite proxies `/api`; in production the web container's nginx does. So the session cookie is first-party, and no CORS configuration exists (and none is needed).

## Repository layout

| Path | Content |
| --- | --- |
| `api/` | Symfony application (PHP 8.5): `src/`, `tests/`, `migrations/`, `openapi/openapi.yaml` |
| `frontend/` | React 19 + TypeScript single-page app (Vite, Chakra UI v3, RTK Query) |
| `_documents/` | These docs, served by the API and shown at `/docs` |
| `docker/` | Dockerfiles and configs: `php/`, `nginx/` (dev), `web/` (production SPA + proxy), `postgres/` |
| `deploy/` | Production compose file, Caddyfile and the deploy script for the droplet |
| `.github/workflows/` | CI (tests, static analysis, lint) and deployment |

## Domain

- **User**: username + password hash. Registering creates the user and their first space.
- **Space**: belongs to one user, has a name and an immutable prefix (`OMN`), unique per user. It also holds the counter of the last todo number.
- **Todo**: belongs to a space, has a number and its key (`OMN-00007`), a title, an optional description and a completion time.

A user sees only their own spaces and the todos in them. Ownership is checked in every query, see [Security](security.md).

## Request flow in the API

```
Controller (HTTP: routing, request DTO validation, status codes)
  └─► Service (use case: who is asking, assembles the response view DTO)
        └─► Business (domain rules: allocate a key, refuse deleting the last space)
              └─► Repository + QueryFilter (Doctrine queries, always scoped to the owner)
```

More in [Backend](backend.md). The frontend side is in [Frontend](frontend.md).
