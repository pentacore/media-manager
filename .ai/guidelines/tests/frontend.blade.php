# Frontend Testing

Whenever making frontend changes, add browser tests that cover the changed user flow. Smoke tests are useful for proving a page loads without errors, but they do not replace functional browser tests that exercise the affected flow and confirm the expected elements render.

Behaviour in a composable or a `resources/js/lib/` module also gets a Vitest unit test next to it (`foo.ts` has `foo.test.ts`). See `.ai/rules/frontend-unit-tests.md`.
