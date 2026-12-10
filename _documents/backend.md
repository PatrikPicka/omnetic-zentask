# Backend

Symfony 8.1 on PHP 8.5.12, Doctrine ORM 3 and PostgreSQL 18. The code lives in `api/src/`, with tabs, `declare(strict_types=1)` and readonly classes wherever possible.

## Layers

| Layer | Folder | Responsibility |
| --- | --- | --- |
| Controller | `Controller/Api/<Area>/` | Routes, request DTOs (`#[MapRequestPayload]`, `#[MapQueryString]`) and their validation, HTTP status codes. Extends `AbstractApiController` (`ok()`, `created()`, `noContent()`). |
| Service | `Service/<Area>/` | One method per use case. Knows the current user and turns entities into view DTOs through assemblers. |
| Business | `Business/<Area>/` | Domain rules and transactions: key allocation, "the last space cannot be deleted", PATCH semantics. |
| Repository | `Repository/<Area>/` | Doctrine queries. Listing goes through a `QueryFilter` with a whitelist of fields and operators (`$filterable`), plus custom callables such as `owner`. |
| DTO | `Dto/<Area>/{Data,View}/` | `Data` = input to the business layer, `View` = JSON output (`JsonSerializable`). The API never serializes entities. |

Entities (`Entity/`) use `IdTrait` (identity primary key) and `CUDTrait` (created/updated/deleted timestamps). Deleting is soft (`dateDeleted`), so a deleted space keeps its prefix and counter and keys are never reused.

## Errors

Throw a domain exception and `ApiExceptionSubscriber` turns it into the JSON error format (see [API](api.md)):

| Exception | Status | Code |
| --- | --- | --- |
| `EntityNotFoundException` | 404 | `not_found` |
| `AccessDeniedException` | 403 | `forbidden` |
| `ConflictException` | 409 | `conflict` |
| `LogicException` | 422 | `business_rule` (e.g. deleting your last space) |
| `InvalidArgumentException` | 400 | `bad_request` |
| validation failure | 422 | `validation_failed`, with `violations` per field |
| anything else | 500 | `server_error` (logged; the message never leaks internals) |

A record owned by somebody else answers **404, not 403**, so it does not reveal that it exists.

## Adding an endpoint

1. Add the route to a controller, with a request DTO and constraints for the input.
2. Add a service method; check ownership through the repository (`owner` criteria) or a `get…` business method that 404s.
3. Return a view DTO through an assembler.
4. Describe it in `api/openapi/openapi.yaml`. `OpenApiContractTest` fails while a route is missing from the schema or vice versa.
5. Write a functional test in `api/tests/Functional/`, including the "someone else's record" case.

## Static analysis

PHPStan runs at **level 8** with the Symfony and Doctrine extensions over `src/` and `tests/` (`make phpstan`). Collections are typed (`array<string, mixed>`, `list<Todo>`) instead of ignoring the rule.
