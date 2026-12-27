---
title: "BMAD — Audit UX front office Civic Italia e Malta"
type: story
status: in-review
priority: P1
owner: Civic
issue: "https://github.com/laraxot/theme_civic_fila5/issues/68"
tags: [bmad, civic, ux, a11y, locale, design-system, responsive, verification]
updated: 2026-12-26
---

# BMAD — Audit UX del front office Civic

## Obiettivo, personas e confini

Civic è il **tema** dei servizi civici FixCity per cittadini italiani e Local Councils maltesi. Il cittadino deve cercare, capire, segnalare, monitorare e confermare la risoluzione di un problema, su tastiera e touch, in lingua coerente. Non duplicare la business logic di Geo, Fixcity, Tenant o Xot.

## Riferimenti e decisioni

- [UI UX Pro Max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill): design token, contrasto, tipografia, stato hover/focus/disabled.
- [Taste Skill](https://www.tasteskill.dev/docs): copy e contenuti autentici, audit a 1440/1024/820/768/390 px.
- [Impeccable](https://github.com/pbakaus/impeccable): audit code-level, critique, reduced motion e priorità P0–P3.
- [Filament 5](https://filamentphp.com/docs/5.x/introduction/overview) per wizard condivisi, non come sostituto del Design Comuni.

Le euristiche sono adattate a Civic, **non** installate come dipendenze o usate per cambiare a caso la palette istituzionale.

## Evidenze sul dev, 26 dicembre 2026

1. Il CMS usa la testata **canonica** `resources/views/components/sections/header/v1.blade.php`, non il vecchio `header-comune.blade.php`. Inventariare consumer prima della rimozione.
2. Esistono già `tests/browser/a11y-axe.spec.mjs`, `header-menus-keyboard.spec.mjs`, test wizard, cookie banner, responsive e focus. Riutilizzarli.
3. `resources/css/app.css` importa numerosi override. Due palette verde Civic e blu legacy convivono nel [catalogo token](../design/design-tokens.md): non consolidare via search/replace senza render e regressione.
4. `primary-button.blade.php` e `checkbox.blade.php` usavano gray/indigo legacy: ora utilizzano `primary-*`, focus visibile, target da 44/24 px e disabled. Aggiunto `tests/Unit/PrimaryControlsAccessibilityContractTest.php`.
5. Senza traduzione `mt` revisionata la tagline del CMS usava italiano; fallback cambiato a inglese con dataset `mt` in `HeaderTenantFallbackTest.php`. Traduzioni maltesi autentiche ancora da verificare.
6. Font locali e Gravatar configurabile già esistono; non introdurre CDN/fonts remoti.

## Stories, owner, dipendenze e criteri

| ID | Owner | Prerequisito | Criteri e verifiche | Stato |
| --- | --- | --- | --- | --- |
| UX-F1 | Civic/Design | Nessuno | Componenti condivisi PA con focus, disabilitato, touch e contrasto | Codice e test scritti; browser gate aperto |
| UX-F2 | Civic/I18N | F1, Ente | Test URL/labels per it/en/mt e terminologia Local Council | Fallback implementato; copy non rivisto |
| UX-F3 | Civic/QA | F1/F2 + host | Screenshot **reali** a 320/390/768/1024/1440, axe/tastiera, 200% zoom, reduced motion | Da eseguire |
| UX-F4 | Civic/Frontend | F3 e misure | CSS e Vite minificati senza regressioni; budget LCP/CLS/INP misurati | Da misurare |
| UX-F5 | Geo/Fixcity/Tenant | F2 + API | Wizard luogo/foto, messaggi errori, privacy media, stati e tempi dei ticket | Da eseguire E2E |
| UX-F6 | Civic/Reviewer | Tutti | Revisione critica indipendente, console/network, difetti P0–P3 | Da eseguire |

## Nota sul tema attivo

Il tenant `fixcity` usa ancora `pub_theme => 'Sixteen'` (`config/local/fixcity/xra.php`): gli screenshot del front office
fatti il 26/12 sono di Sixteen. Il passaggio a Civic e' una decisione di Marco, non presa qui.

## Gate e ripresa

- [x] Audit **statico** dei principali componenti e dei test esistenti, con mirate correzioni sui due `dev`.
- [x] Test Pest/Feature/unit **scritti**, non eseguiti.
- [ ] `npm run build`, `npm test`, `npm run lint`, Playwright e Axe sul progetto funzionante. 26/12: `npm run build` riuscito; Pest `tests/Unit` 551 passati, 6 saltati, dopo `npm ci` (senza `node_modules` 17 test PostCSS falliscono per «Cannot find module postcss»: ambiente, non codice). Corretto `layouts/main.blade.php`: il default di `data-geo-theme` era `Sixteen` (`NoSixteenRuntimeReferencesTest`).
- [ ] PHPStan, Pest, Pint, verifica cross-device e review indipendente.
- [ ] Traduzioni professionali `mt`, contrasto WCAG provato e screenshot reali.
- [ ] Nessun PASS dichiarato senza browser e test con report; CI host può fallire prima dei job.

**Issue:** [Civic #68](https://github.com/laraxot/theme_civic_fila5/issues/68). Second Brain: [audit UX Civic](../wiki/concepts/civic-ui-ux-audit.md). 
