# Roadmap

What is still open, as of v1.62.2 (2026-11-23). Every item lands as its own pull
request. Finished items are removed here in the same pull request that finishes
them. New follow-ups from reviews are added here. Each item has a GitHub issue
with size, status and area labels; open and close them together with the item.

Markers: **decision** means the owner chooses first. **brainstorm** means a design
discussion comes before any plan. Unmarked items can be picked up as they are.

## Decisions

- **Email for every notification** (decision) ([#535](https://github.com/pentacore/media-manager/issues/535)): only "Service update available" and
  "Scheduled benchmark alerts" have a mail template, so Notification Preferences
  shows Email disabled for the others. Should each of them get one?

## Brainstorms

- **AI runs and an MCP server** (brainstorm) ([#536](https://github.com/pentacore/media-manager/issues/536)): the draft design covers AI runs, an
  MCP foundation and AI management tools.
- **AI features** (brainstorm):
    - `SearchMediaReleasesTool` should reach Whisparr ([#537](https://github.com/pentacore/media-manager/issues/537)).
    - Short-circuit a stuck download that is all samples ([#538](https://github.com/pentacore/media-manager/issues/538)).
    - A multi-download stuck-import verdict ([#539](https://github.com/pentacore/media-manager/issues/539)).
- **Platform extras** (brainstorm):
    - PWA on iOS (Home Screen install prompt) ([#540](https://github.com/pentacore/media-manager/issues/540)).
    - Onboarding ([#541](https://github.com/pentacore/media-manager/issues/541)).
    - Settings backup ([#542](https://github.com/pentacore/media-manager/issues/542)).
    - Keyboard shortcuts ([#543](https://github.com/pentacore/media-manager/issues/543)).
    - Resend a failed invite ([#544](https://github.com/pentacore/media-manager/issues/544)).
- **Host monitoring, later phases** (brainstorm) ([#545](https://github.com/pentacore/media-manager/issues/545)): AI diagnosis and intrusion
  baselines (including restart-loop detection), then actions, then reflexes, then
  Dockhand events.

## Ready to pick up

- **Live props minors**, from the reviews of the live props pull requests.
    - Live props reload at most once a second (the old reload waited 1.5 s); if
      webhook bursts make the Sonarr, Radarr or Whisparr list pages call their
      APIs too often, pass a longer throttle on those props ([#546](https://github.com/pentacore/media-manager/issues/546)).
    - Report Inertia 3.11's `CurrentPage.set` race upstream: a client
      `router.replace` that starts between a server response's `beforeUpdate`
      and its commit drops that response. `useResponseSettled` works around it ([#547](https://github.com/pentacore/media-manager/issues/547)).
- **Frontend unit test minors**, from the review of the frontend unit tests pull
  request.
    - The `liveTransport.test.ts` `console.warn` assertions count calls but don't
      check the message ([#548](https://github.com/pentacore/media-manager/issues/548)).
    - `useChatStream`'s `!response.body` guard on an ok response has no test
      ([#549](https://github.com/pentacore/media-manager/issues/549)).
- **AI routing minors**, from the review of each AI routing pull request.
    - Agreement and gate charts:
        - Agreement "All" window: verdicts are read in chunks now, so memory is
          bounded, but the time still grows with retention. Aggregate in SQL if
          it gets slow ([#550](https://github.com/pentacore/media-manager/issues/550)).
- **AI batch requests (shelved 2026-11-24)** ([#551](https://github.com/pentacore/media-manager/issues/551)). Provider batch APIs (about 50% off,
  results within 24 h) don't pay off yet: AI spend has been about $1/month since
  October, so batching everything that can wait saves at most about $0.50/month.
  The price refresh is a poor fit anyway (a 40-step tool loop inside a 255 s time
  box). Single-call tasks (decision verifier, benchmark judge) would be easy to
  batch, but tool-loop agents (`DecisionAgent`, benchmark cases) need the step loop
  rebuilt, and OpenRouter has no batch API. Revisit if benchmarks or webhook
  decisions start costing real money, or once laravel/ai supports batch requests.
- **Drop `NamespacedToolSearchOpenAiGateway`** ([#552](https://github.com/pentacore/media-manager/issues/552)) once a laravel/ai release ships
  [laravel/ai#1259](https://github.com/laravel/ai/pull/1259) (deferred tools in a
  namespace), along with its registration in `AIServiceProvider`.
- **Drop `LegacyStuckImportCall`** ([#553](https://github.com/pentacore/media-manager/issues/553)) once no AI tool invocation recorded before
  2026-10-16 is left (they are kept up to 90 days, so mid-January 2027): it
  rewrites those old single `download_id` `InspectStuckImportTool` calls when a
  benchmark case is drafted from them. The fixture migration keeps its own copy.
- **Statistics timezone minors**, found while fixing the watch heatmap's timezone:
    - Rollups that `statistics:aggregate` wrote on a non-UTC `APP_TIMEZONE`
      before the fix sit one offset late. Re-run `statistics:backfill` there once
      (it overwrites the buckets). The `library.added` rollups were already right
      and need no rerun. Watch-history rows that `emby:backfill-history` wrote
      before it moved `LastPlayedDate` onto the app clock also sit one offset
      off: re-run `emby:backfill-history` first (it rewrites the same rows), then
      `statistics:backfill` ([#554](https://github.com/pentacore/media-manager/issues/554)).

## Held dependency updates

- **vue-tsc** ([#555](https://github.com/pentacore/media-manager/issues/555)): held at 3.3.11. 3.3.12 to 3.3.14 break `types:check`
  (vuejs/language-tools#6240). Lift the hold when a release includes #6297.
- **TypeScript 7** ([#556](https://github.com/pentacore/media-manager/issues/556)): lift when vue-tsc (or its successor) checks `.vue` files on
  TypeScript 7. vue-tsc runs `typescript/lib/tsc`, which 7 no longer ships
  (vuejs/language-tools#6167).
- **Vite+** ([#557](https://github.com/pentacore/media-manager/issues/557)): Dependabot ignores `vite-plus` and `vite`. Bump `vite-plus`, the
  `vite` alias in `package.json` and the `vite` override in `pnpm-workspace.yaml`
  to the same release by hand (the release's `vite` dependency names the
  `@voidzero-dev/vite-plus-core` version).
- **pest-plugin-browser** ([#558](https://github.com/pentacore/media-manager/issues/558)): a long `script()` waits for the 30 s timeout
  (pestphp/pest#1852). Bump and recheck when a fixed release lands.
- **PHP 8.6** ([#559](https://github.com/pentacore/media-manager/issues/559)): move to it once it reaches general availability.

## Maybe in the future

- **Port to Laravel for Rust**
  ([#520](https://github.com/pentacore/media-manager/issues/520)): maybe in the
  future, once it has matured a bit (0.1.x, first release 2026-11-29). Most of the
  stack has a counterpart already. Octane-specific code falls away and
  `spatie/laravel-prometheus` can be removed altogether. Waiting on a laravel/ai
  counterpart, 2FA and passkeys, and a typed-frontend replacement for Wayfinder
  and Typefinder.
- **Jev picks the chat model and reasoning tier per message** (parked
  2026-12-02) ([#560](https://github.com/pentacore/media-manager/issues/560)): a Jev score question in `ChatToolRouter`'s existing call would
  choose the Chat tier from how hard a message is. Nothing in chat needs it
  today: AI spend is about $1/month, hard answers are not falling short, and
  chat has no answer-quality signal to tell whether routing helped. Revisit if
  chat feels slow on easy messages, hard answers fall short, or chat spend
  grows. A cheap first step then is to record the score next to the model,
  latency and cost of each turn before routing on it.
- **Frontend coverage from the browser suite** (brainstorm): the `frontend-lib`
  Codecov flag counts only Vitest over `resources/js/composables` and `lib`, so
  pages and components show no coverage although the Pest browser suite drives
  them. Two routes: Chromium's own V8 coverage over CDP (real bundle, mapped
  back through source maps; needs pest-plugin-browser to expose a CDP session or
  a coverage hook), or an Istanbul-instrumented build whose `window.__coverage__`
  is read with `$page->script()` before every full page load (works today, but
  tests a different bundle and silently loses data on a missed reload). Either
  adds a `frontend` flag and badge next to `frontend-lib`; SSR-rendered code
  needs its own handling.

## Not planned

- Rewording the decision agent and second opinion prompts away from "reject"
  and "verifier". Only models read them, and a prompt change can move benchmark
  results.
- Typed Inertia pages through `#[TypefinderPage]`. The attribute does not read
  props from `Inertia::render()`: every prop type is still written by hand, as a
  TypeScript string in PHP, and the drift check compares prop names only. Props
  built from a resource already use its generated type.
- qBittorrent and other torrent clients.
- Jellyfin.
- Translations (i18n).
- Not waiting for the pins save in `deliverTemplate`. The wait is the right order:
  an existing chat's turn reads its pins from the server, and it costs only one
  round trip.
