# Copilot Anti-Patterns Workshop

This folder contains small snippets for the breakout exercise.

## Snippets

- `shopify/mini-cart.liquid` – Shopify mini-cart drawer that overflows on mobile.
- `adobe/DiscountCalculator.php` – Adobe Commerce-style discount calculator with edge-case bugs.
- `tests/checkout.spec.ts` – Flimsy Playwright checkout test with brittle selectors.

## Prompt templates

- `prompts/fe-bugfix-template.md` – generic frontend bugfix prompt (for devs).
- `prompts/qa-scenario-tests.md` – scenario-to-tests prompt (for QA).

## Breakout Steps (10 minutes)

1. Pick a snippet (Shopify, Adobe, or Playwright) as a team.
2. Write and run three prompts for the fix:
   - Jesse – vague
   - Heisenberg or Saul – overconfident / clever hack
   - Mike – scoped, constrained, with analysis + diff + checks
3. For QA, use `qa-scenario-tests.md` to get test cases and test skeletons for the same scenario.
4. Turn your best prompts into reusable `.md` templates.
