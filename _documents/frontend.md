# Frontend

React 19 + TypeScript, built by Vite. The UI follows the prototype (`prototype/index.html`), with Chakra UI v3 as the component base.

## Structure (`frontend/src/`)

| Folder | Content |
| --- | --- |
| `api/` | RTK Query: `baseApi.ts` (base URL `/api/v1`, CSRF header, 401 handling) and one file per area (`authApi`, `spacesApi`, `todosApi`, `documentsApi`). `types.ts` mirrors the OpenAPI schemas. |
| `components/ui/` | The component system: `Button`, `Card`, `Checkbox`, `TextField`, `PasswordField`, `KeyBadge`, `QuickActionsMenu`, `ConfirmDialog`, `QueryState`, `ErrorAlert`, `EmptyState`, `Toaster`… Import them from `components/ui`. |
| `components/icons.tsx` | The prototype's SVG icons as components. |
| `layouts/` | `AppLayout` (header, account menu), `AuthLayout`, and the route guards `RequireAuth` / `PublicOnly`. |
| `pages/` | One folder per area: `auth`, `todos`, `spaces`, `docs`. |
| `lib/` | Pure functions (formatting, prefixes, errors, splitting todos). All are unit tested. |
| `theme/` | Design tokens from the prototype turned into a Chakra system. |
| `i18n/` | i18next with `en.json` (flat keys such as `todo.form.save`). No text is hard-coded in components. |
| `test/` | Test helpers: `renderWithProviders`, `mockApi`, fixtures, polyfills. |

## Data fetching

Every server state goes through RTK Query hooks. Pages never call `fetch` themselves.

- **Loading, error, data** is handled in one place by `<QueryState>`: skeleton, then the API's message with a retry button, then the content. Failed mutations show a toast or an inline message. Nothing fails silently.
- **Tags** keep lists fresh: creating a todo invalidates the todo list and the space counts.
- **Optimistic completion**: ticking a todo updates every cached list and the detail at once, and rolls back with an error toast if the API refuses.
- **Session**: `GET /auth/me` decides whether you are signed in. Any 401 from a non-auth endpoint clears the cache, so the guard sends you to the login page.

## Routing

| Path | Page | Access |
| --- | --- | --- |
| `/login`, `/register` | Credentials form | Signed out only |
| `/` (`?space=<id>`) | Todo list with the space filter | Signed in |
| `/todos/new` (`?space=<id>`) | Create a todo | Signed in |
| `/todos/:key`, `/todos/:key/edit` | Detail, edit | Signed in |
| `/spaces` | Manage spaces | Signed in |
| `/docs`, `/docs/:slug` | These docs | Public |

## Scripts

`npm start` · `npm test` · `npm run lint` · `npm run format:check` (`npm run prettify` fixes it) · `npm run typecheck` · `npm run build`
