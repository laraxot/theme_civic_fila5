# Civic — agent operating map

**Owner:** `laraxot/theme_civic_fila5`. **Branch:** use the existing `dev` only. Do not create branches or force-push. Preserve other collaborators' work; synchronize equivalent changes in `base_fixcity_fila5/laravel/Themes/Civic` only after verifying the file contents and conflicts.

## Scope and contracts

- Civic owns **presentation only**: Blade/Folio, CSS, JS, assets, accessibility, localization and brand tokens. Domain logic, policies, persistence, ticket workflows and tenant isolation belong to their Laraxot modules.
- Canonical CMS header is `resources/views/components/sections/header/v1.blade.php` with its partials. Do not retrofit dead/legacy header variants without proving a consumer.
- **Italy + Malta:** country and locale are independent. Support `it`, `en`, `mt` without hardcoded `/it/` links. Use locale-aware URL helpers and official data; a missing Maltese translation should fall back to English, not invent copy.
- Prefer existing semantic Design Comuni structure and Tailwind 4 tokens. Preserve local fonts, accessible contrast, clear focus indicators, 44px primary action targets and reduced-motion behavior. No generic SaaS retheme or arbitrary plugin.
- Never expose real user data, email hashes or direct third-party requests before consent. Reuse shared privacy settings and localized tenant data. Do not invent a Comune, social link, phone number, compliance certificate or service.
- Preserve contract compatibility with Filament 5 used by the Fixcity backoffice; do not override the shared Xot panel architecture from the public theme.

## Audit playbook: understand → measure → improve → prove

Methodology, not imported code:
- [UI UX Pro Max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill): research UX patterns and align **one** coherent Civic token system.
- [Taste Skill](https://www.tasteskill.dev/docs): truthful copy; one task per screen, real content and responsive review at **320, 390, 768, 1024, 1440**.
- [Impeccable](https://github.com/pbakaus/impeccable): audit and critique hierarchy, forms, motion, focus, contrast and error/empty/loading states; rank findings P0–P3.
- [Filament 5 official docs](https://filamentphp.com/docs/5.x/introduction/overview) for integrations only. Avoid installing duplicate UI packages until their value, license, compatibility and maintenance are proven.

Before edits, read [design tokens](docs/design/design-tokens.md), the [UI/UX BMAD story](docs/stories/ui-ux-quality-audit.story.md), [issue #68](https://github.com/laraxot/theme_civic_fila5/issues/68) and [Second Brain](docs/wiki/). Search existing components/tests before new ones.

## Quality gates

1. **Browser proof required:** capture actual pages before/after in the supported host at 320/390/768/1024/1440 px; test 200% zoom, keyboard flow, tab order, contrast, Axe/WCAG, reduced motion and long copy. Report pages or roles skipped.
2. **Stack verification:** from the host's `laravel/Themes/Civic`, run `npm run build`, `npm test`, `npm run lint` and existing Playwright specs. From host `laravel/`, run Pest on theme/module scope, PHPStan Modules and Pint on changed PHP. Use isolated test DB only.
3. **No fabricated PASS:** if Chrome, Node dependencies, Laravel vendor or runner are unavailable, mark the gate **BLOCKED**, not green. Do not add `|| true`, silencing rules, or legacy syntax.
4. Record root cause, changed behavior, screenshots and measurements in the BMAD story; decisions in `docs/adr/` / contracts in `docs/contracts/`; reusable lessons in `docs/wiki/`. Avoid date-stamped Markdown filenames.

Use one writer per file with independent tasks parallelized only when supported by real agent tools. Never invent subagents or test results.
