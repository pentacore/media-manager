---
paths:
  - 'resources/js/lib/**'
  - 'resources/js/composables/**'
  - 'resources/js/test/**'
  - 'resources/js/**/*.test.ts'
---

# Frontend unit tests

## Run them in Sail
`vendor/bin/sail pnpm run test:js` runs the Vitest suite once; `test:js:watch` watches. Run them in Sail only, because `node_modules` holds Linux binaries. The scripts set `SKIP_TYPE_GENERATION=1` and `LARAVEL_BYPASS_ENV_CHECK=1` (Vitest starts a Vite dev server, which `laravel-vite-plugin` refuses when `CI=true`; under Vitest its server hook writes no `public/hot`), `vite.config.ts` leaves the Wayfinder plugin out under Vitest, and the Typefinder plugin skips its watcher under Vitest (8.7.0+), so a run never rewrites `resources/js/typefinder` and needs no PHP or database. A test that imports `@/actions/...` needs the Wayfinder output on disk: `php artisan wayfinder:generate --with-form`. `composer test` and CI's `js-lint` job run the suite.

## Colocate the test and import from vite-plus
`foo.ts` has `foo.test.ts` in the same folder. Import `describe`, `it`, `expect`, `vi` and `beforeEach` from `vite-plus/test`; there are no globals and no `vitest` dependency. The config uses jsdom, `restoreMocks` and `unstubGlobals`.

## A behaviour change updates the test
Changing the behaviour of a composable or a `lib/` module adds or updates its unit test. A module with no test gets its first one then. A typo, rename or comment edit needs none.

## Use the shared helpers
`resources/js/test/` holds the helpers. `withSetup(composable)` runs a composable inside a component and unmounts it after each test. `fakeWebSocket` (with `fakeWebSocketModule()`) stands in for `useWebSocket`: `emit`, `reconnect`, `setConnected`, `listenerCount`. `fakeInertia` (with `fakeInertiaModule()`) fakes `usePage` only: `setPage`. `sseResponse(chunks)` builds a streamed `Response` for the chat stream reader. Mock a module with `vi.mock('@/composables/useWebSocket', async () => (await import('@/test/fakeWebSocket')).fakeWebSocketModule())` and call the fake's `reset()` in `beforeEach`, so no state leaks between tests. Grow a fake only for what a test needs. `useRealtimeList.test.ts` pins the live list; the chat stream's split chunks and abort are pinned in `useChatStream.test.ts`, and `inferChoices` in `useChatTurns.test.ts`.

## Unit tests do not replace browser tests
A change to a user flow still gets a browser test (`.ai/rules/browser.md`). Unit tests pin the logic under it.
