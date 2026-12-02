---
title: "ADR 0014 — La CI costruisce il tema dentro un layout host, non da sola"
type: decision
status: accepted
theme: Civic
created: 2026-12-02
updated: 2026-12-02
decision-makers: [Marco Sottana]
issues:
  - "https://github.com/laraxot/theme_civic_fila5/issues/53"
related:
  - 0001-build-assets-via-vite-and-symlink.md
---

# ADR 0014: la CI frontend ricostruisce il layout dell'app host

## Contesto

Il job `frontend` di `ci.yml` falliva su ogni push di `dev` e su ogni PR Dependabot. Nel checkout autonomo del tema mancano
due cose che il bundle importa dall'app host (`laravel/`):

- `resources/css/style-apply.css` importa il CSS di Filament da `../../../../vendor/filament/...` (cioe' `laravel/vendor`);
- `resources/js/app.js` importa `@modules/Geo/...` (3 componenti Lit della mappa) e `@modules/Media/...` (fotocamera),
  con `@modules` = `../../Modules` in `vite.config.js`.

La issue #53 vedeva solo il primo punto. Provato il 2026-12-02: con il solo alias per Filament la build si ferma sui 4
import di Geo e Media.

## Decisione

La CI ricostruisce il layout host e costruisce il tema li' dentro, senza toccare i percorsi del tema:

- checkout del tema in `laravel/Themes/Civic`;
- `module_geo_fila5` e `module_media_fila5` (branch `dev`) clonati in `laravel/Modules/Geo` e `laravel/Modules/Media`;
- `composer require filament/filament:^5` in `laravel/` per avere `vendor/filament/*/resources/css`.

Verificato in locale nello stesso layout: `npm run build`, `npm run lint`, `npm test` verdi.

## Alternative scartate

- **Alias Vite `@filament-vendor` con `FILAMENT_VENDOR_DIR`**: risolve solo Filament; Geo e Media servirebbero altri alias
  e altre variabili, e in produzione cambierebbe la configurazione per un problema che esiste solo in CI.
- **Copiare in un tema i file JS di Geo e Media**: duplica codice che appartiene ai moduli.
- **Togliere Filament da `style-apply.css`**: utile (meno CSS pubblico) ma cambia cosa arriva in pagina; resta un follow-up
  da verificare nel browser sulle pagine vere.

## Conseguenze

- Una nuova dipendenza da un modulo in `app.js` va aggiunta anche allo step «Moduli host» di `ci.yml`.
- La CI usa la punta di `dev` dei moduli: se un modulo rompe la build del tema, la CI del tema lo mostra.
