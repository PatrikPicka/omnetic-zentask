# AGENTS.md

Guide for AI coding agents working in this repository.

## Project

The Zentask frontend: React 19 + Vite + TypeScript, Chakra UI v3, RTK Query, React Router 7, i18next, Jest. It talks to the Symfony API in `../api` through the Vite proxy (`/api`). The rules for the whole repository are in `../AGENTS.md`; frontend details are in `../_documents/frontend.md`.

## Structure

- `src/api/` - RTK Query endpoints and the API types (mirror `../api/openapi/openapi.yaml`)
- `src/components/ui/` - the component system (Button, Card, Checkbox, TextField, QuickActionsMenu, QueryState, …)
- `src/pages/` - pages per area (`auth`, `todos`, `spaces`, `docs`)
- `src/lib/` - pure, unit-tested helpers
- `src/theme/` - design tokens (`tokens.ts`, from the scaffold) wired into a Chakra system (`system.ts`)
- `src/test/` - `renderWithProviders`, `mockApi`, fixtures, polyfills
- `prototype/index.html` - the clickable prototype the UI follows
- `README.md` - the original assignment brief

## Commands

- `npm start` - run the dev server (Vite, http://localhost:5173)
- `npm test` - run unit tests (Jest)
- `npm run lint` - eslint, check only
- `npm run format:check` - prettier, check only
- `npm run eslint` - lint (auto-fixes)
- `npm run prettify` - format with Prettier (writes files)
- `npm run typecheck` - TypeScript check, no emit

Code must pass eslint, prettier and typecheck:
`npm run lint && npm run format:check && npm run typecheck && npm test`

## Links

- [README.md](./README.md)
- [prototype/index.html](./prototype/index.html)

## Before you start

- Read README.md
- Read prototype/index.html
