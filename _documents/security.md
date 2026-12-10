# Security

## Session in a cookie

- Signing in creates a server-side PHP session. The browser gets only the cookie `zentask_session`: **HttpOnly** (JavaScript cannot read it), **SameSite=Lax**, and **Secure** over HTTPS.
- Nothing about the session is kept in `localStorage` or `sessionStorage`.
- The session id is regenerated on login (no session fixation) and destroyed on logout.
- Sessions expire after 8 hours without activity. If the password hash ever changes, existing sessions end (`User::isEqualTo` compares it on every request).
- Passwords are hashed with Symfony's `auto` hasher (bcrypt/argon2) and rehashed automatically when the algorithm changes.

## CSRF

Two layers:

1. **SameSite=Lax** cookies are not sent on cross-site `POST`/`PATCH`/`DELETE` requests in modern browsers.
2. **Custom header**: every state-changing `/api` request must carry `X-Requested-With: zentask` (`CsrfHeaderSubscriber`). A plain HTML form cannot set headers, and a cross-site `fetch` with a custom header needs a CORS preflight, which the API never approves. So a forged request is rejected with 403 even in a browser that ignores SameSite.

`tests/Functional/Security/CsrfTest.php` covers it, including the login endpoint (login CSRF).

## User isolation

- Every query for spaces and todos is scoped to the signed-in user in the repository (the `owner` filter). There is no "load by id, then check" path that could be forgotten.
- Someone else's todo or space answers **404**, the same as a key that does not exist, so it is impossible to probe what other users have. `OwnershipTest` tries to read, edit, complete and delete another user's data, and to create a todo in their space.

## Abuse limits

| What | Limit |
| --- | --- |
| Login | 5 failed attempts per username + IP per 15 minutes (Symfony login throttling) |
| Registration | 10 per IP per hour |
| Unknown username | Same response and same hashing time as a wrong password (no user enumeration) |

## HTTP headers

API responses send `Cache-Control: no-store`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY` and a strict `Content-Security-Policy` (relaxed only for the Swagger UI page). In production, Caddy adds HSTS. The web container's nginx sets the SPA's own CSP.

## Rendering the docs

These documents are rendered by league/commonmark with raw HTML **escaped** and unsafe links (`javascript:`, …) removed, so the HTML the docs page inserts cannot run scripts.
