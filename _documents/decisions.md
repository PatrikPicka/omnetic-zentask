# Decisions

Short records of choices that are not obvious from the code.

## PHP 8.5.12 exactly

The PHP image is pinned to `php:8.5.12-fpm-alpine`, not `8.5`: this patch release contains the fix for the data-breach vulnerability, so the version must not drift. `composer.json` requires `>=8.5.12` as well.

## Keys come from a counter on the space, not from `MAX()+1`

The brief forbids sequences, auto-increment and triggers for the keys. An atomic `UPDATE … RETURNING` on the space row is application code, safe under concurrency, and never reuses a number. Details in [Todo keys](todo-keys.md). Primary keys are still identity columns: they are internal row ids, never shown or used as the todo's address.

## Keys are `OMN-00001`, with a dash

The brief's example is `ZEN00001`. Spaces were added on top of the brief (each with its own prefix, e.g. Omnetic = `OMN`, Carvago = `CRV`), and the agreed format is `PREFIX-NUMBER`, like Jira. The dash also keeps a key unambiguous when a prefix ends in a digit (`A1-00001`). Each user gets a default space with the configured prefix (`ZEN`), so "keys per user, from config" still holds for the default space.

## Spaces are private, prefixes unique per user

Two users can both have an `OMN` space. A key is only ever resolved within the signed-in user's spaces, so this is never ambiguous, and nobody can find out which prefixes other users use. Deleted spaces keep their prefix reserved, because their keys must never come back.

## Session cookie, not tokens

The brief asks for cookie auth with no tokens in `localStorage`. A server-side session with an HttpOnly cookie is the simplest correct answer. JWTs in cookies would add expiry and revocation problems without any benefit for a single-origin app. CSRF protection uses a custom header on top of SameSite, see [Security](security.md).

## One origin everywhere

Vite proxies `/api` in development, and nginx does in production, so the browser never makes a cross-origin call. There is no CORS configuration to get wrong, and the cookie can stay `SameSite=Lax`.

## OpenAPI written by hand

The schema (`api/openapi/openapi.yaml`) is the contract the frontend is written against, so it is written deliberately rather than generated from annotations. A contract test keeps it in sync with the router.

## Chakra UI v3 + RTK Query

Chakra gives accessible primitives (menu, dialog, checkbox, toasts) styled with the prototype's tokens (`src/theme/tokens.ts` → `theme/system.ts`). RTK Query is the job's stack, and it gives caching, invalidation and optimistic updates without hand-written reducers.

## TypeScript `moduleResolution: bundler`

The scaffold used `node` resolution, which cannot see the `exports` subpaths of Chakra and Ark UI, so their compound components lost their types. `module: esnext` + `moduleResolution: bundler` matches how Vite actually resolves modules.

## React Router 7, not 8

React Router 8 ships ESM only, which the scaffold's Jest (Babel, CommonJS) cannot load without a larger test-tooling change. Version 7 has the same API for this app.

## Page titles without react-helmet-async

The scaffold's `react-helmet-async` 2 does not support React 19 (titles went stale), and version 3 renders native `<title>` elements that compete with the static one. A 10-line `usePageTitle()` hook is deterministic and tested.

## Dependencies upgraded from the scaffold

`i18next` 27 / `react-i18next` 18, because of a moderate advisory (GHSA-6jcc-5g8w-32mx) in older `i18next`. `npm audit --omit=dev` is clean.
