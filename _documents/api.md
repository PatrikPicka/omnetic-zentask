# API

## Where the schema is

- **Source**: `api/openapi/openapi.yaml` (OpenAPI 3.1, written by hand, reviewed like code)
- **Served**: [`/api/openapi.yaml`](/api/openapi.yaml)
- **Swagger UI**: [`/api/docs`](/api/docs). You can try requests there after signing in to the app in the same browser.

`OpenApiContractTest` compares the schema with Symfony's router: every route must be documented and every documented path must exist.

## Conventions

- Base path `/api/v1`, JSON in and out.
- Authentication is a session cookie (`zentask_session`, HttpOnly). See [Security](security.md).
- Every state-changing request (`POST`, `PATCH`, `DELETE`) must send `X-Requested-With: zentask`, or it gets a 403 with the code `csrf`.
- Todos are addressed by their **key** (`/todos/OMN-00001`, case-insensitive), spaces by their id.
- `PATCH` changes only the fields you send. `"description": null` clears the description.
- Times are ISO 8601 with an offset.

## Errors

Every error has the same shape:

```json
{
  "error": {
    "code": "validation_failed",
    "message": "Please check the highlighted fields.",
    "violations": {"prefix": "You already have a space with the prefix OMN. Keys are never reused, so pick another one."}
  }
}
```

`violations` is only present for 422 validation errors. The frontend shows those next to the matching fields.

## Endpoints

| Method | Path | Purpose |
| --- | --- | --- |
| POST | `/auth/register` | Create an account (also creates the default space) and sign in |
| POST | `/auth/login` | Sign in |
| POST | `/auth/logout` | Sign out (204) |
| GET | `/auth/me` | Current user, or 401 |
| GET | `/spaces` | Your spaces, with todo counts |
| GET | `/spaces/prefix-availability?prefix=OMN` | Is the prefix still free for you? |
| POST | `/spaces` | Create a space (`name`, `prefix`) |
| GET / PATCH / DELETE | `/spaces/{id}` | Detail, rename, delete (with its todos; not the last space) |
| GET | `/todos?spaceId=&completed=` | Your todos, optionally filtered |
| POST | `/todos` | Create (`title`, `description?`, `spaceId?`, the first space by default) |
| GET / PATCH / DELETE | `/todos/{key}` | Detail, edit, delete |
| POST | `/todos/{key}/complete`, `/todos/{key}/incomplete` | Mark as completed / incomplete |
| GET | `/documents`, `/documents/{slug}` | These docs (public) |
| GET | `/health` | Liveness plus a database check (public) |

## Try it with curl

```bash
B=http://localhost:8080/api/v1; H=(-H 'Content-Type: application/json' -H 'X-Requested-With: zentask' -c jar -b jar)
curl "${H[@]}" -X POST $B/auth/register -d '{"username":"demo","password":"demo-password"}'
curl "${H[@]}" -X POST $B/spaces -d '{"name":"Omnetic","prefix":"OMN"}'
curl "${H[@]}" -X POST $B/todos -d '{"title":"Write the docs","spaceId":2}'
curl "${H[@]}" $B/todos/OMN-00001
```
