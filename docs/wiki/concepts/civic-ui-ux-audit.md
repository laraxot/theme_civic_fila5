---
title: "Civic UI/UX — conoscenza verificata"
type: knowledge
status: active
updated: 2026-12-26
tags: [design-system, civic, ux, bmad, a11y, malta]
---

# Civic UI/UX — conoscenza verificata

## Design first: Civic per servizi pubblici

Civic non è un sito SaaS generico: l'utente deve riconoscere e completare un **servizio pubblico** con fiducia. Preferire pattern Design Comuni, segnalazioni e traceability, testo semplice, stato della pratica, privacy e conferme verificabili. Un brand locale deve usare contenuti reali dell'ente, senza social placeholder o conformità dichiarate a priori.

## Decisioni tecniche

- Header runtime: `resources/views/components/sections/header/v1.blade.php` e partials, data-driven da CMS + `GetEnteDataAction`; non correggere header legacy senza caller map.
- Branding: token verdi Civic definiti in `resources/css/app.css` / [design-tokens](../../design/design-tokens.md); contrasto nel browser necessario per ogni skin. Evitare doppi pacchetti UI; backend Filament 5 ha le proprie basi Xot.
- Form classici: `primary-button.blade.php` e `checkbox.blade.php` devono usare `primary-*`, focus visibile, target sufficienti e component contract testato; markup attualmente aggiornato, test ancora da eseguire.
- Lingua Malta: `/mt` senza copy revisionato non deve ripiegare sull'italiano; inglese provvisorio per la tagline. **Non confondere** disponibilità delle chiavi con qualità della traduzione.
- Privacy: Gravatar/spese terzi vanno gestiti da `comments.gravatar.enabled`, non duplicati nelle Blade canoniche; altri provider esterni devono essere controllati allo stesso modo.
- Performance: evitare override CSS cumulativi senza conoscere la cascata `postcss/isolate-legacy-important.cjs`; solo dopo Vite build e screenshot capire che cosa cancellare.
- Accessibilità: analisi Axe automatica è necessaria ma non sostituisce tastiera, focus, zoom e screen reader.

## Ispirazioni valutate

[UI UX Pro Max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill) propone design system coerenti; [Taste Skill](https://www.tasteskill.dev/docs) richiede messaggi e contenuti autentici e screenshot su più breakpoint; [Impeccable](https://github.com/pbakaus/impeccable) porta una critica visuale e audit con priorità. Non sono stati installati o eseguiti come CLI in questa sessione: usati come checklist e fonti metodologiche.

## Come verificare

Da un host FixCity isolato con `laravel/vendor`, Node, browser e dataset di test:

1. `cd laravel/Themes/Civic && npm run build && npm test && npm run lint`
2. Eseguire i browser test già presenti in `tests/browser` con `FIXCITY_BASE_URL` verso staging; verificare login con storage state di utente fittizio, non reale.
3. Screenshot a 320/390/768/1024/1440 e zoom 200%; axe, tab order, escape, modal focus, reduced motion e lingue `it/en/mt`.
4. `cd laravel && ./vendor/bin/phpstan analyse Modules`, Pest e Pint su codebase completa; CI host deve realmente avviare gli step.
5. Registrare risultati e regressioni in [BMAD story](../../stories/ui-ux-quality-audit.story.md) e [issue #68](https://github.com/laraxot/theme_civic_fila5/issues/68).

**Stato:** audit del codice e sync dei cambi completati; nessuna visual review in browser, build o test funzionale eseguiti. Le schermate reali e i benchmark non vanno inventati.
