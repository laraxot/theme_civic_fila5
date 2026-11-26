<p align="center">
  <strong>Civic</strong><br>
  <sub>Tema front-office riutilizzabile per servizi civici ed enti locali — Italia e Malta</sub>
</p>

<p align="center">
  <a href="https://github.com/laraxot/theme_civic_fila5/actions/workflows/ci.yml"><img src="https://github.com/laraxot/theme_civic_fila5/actions/workflows/ci.yml/badge.svg?branch=dev" alt="CI"></a>
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.4-777BB4?logo=php&logoColor=white" alt="PHP >= 8.4">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Filament-5-ffab00" alt="Filament 5">
  <img src="https://img.shields.io/badge/license-MIT-yellow.svg" alt="MIT">
  <img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome">
</p>

<p align="center"><img src="https://raw.githubusercontent.com/laraxot/theme_civic_fila5/dev/docs/manuals/assets/front-office-home.png" alt="Homepage del front office con il tema Civic" width="880"></p>

**Civic** è un pacchetto Composer autonomo (`laraxot/theme_civic_fila5`) che fornisce il tema del front office pubblico per applicazioni civiche: layout, componenti, pagine e asset pronti all'uso. L'applicazione ospitante fornisce contenuti, configurazione del tenant, branding e integrazioni di dominio; il tema si limita alla presentazione.

## Cosa fa

- **Tema front-office completo**: pagine Blade/Folio, layout, componenti UI e sezioni riutilizzabili per il portale pubblico.
- **Design system PA**: base Tailwind CSS con componenti ispirati alle Linee Guida di Design per i Servizi Digitali della Pubblica Amministrazione (Designers Italia / Design Comuni).
- **Internazionale**: cataloghi di traduzione `it`, `en`, `de`, `es` e `mt`, con supporto ai contesti Italia e Malta.
- **Integrazione moduli**: vista e composizione dei contenuti forniti dai moduli dell'applicazione ospitante, senza logica di dominio nel tema.
- **Accessibilità**: componenti e navigazione pensati per WCAG, con audit documentati in `docs/`.
- **Asset Vite**: build degli asset in `public/` del pacchetto (`npm run build`), serviti dall'applicazione ospitante.

## Installazione

Il tema è installato come dipendenza Composer nell'applicazione ospitante:

```bash
composer require laraxot/theme_civic_fila5
```

Poi si attiva il tema nella configurazione dell'applicazione e si compilano gli asset dal repository del tema:

```bash
cd Themes/Civic   # o il percorso del pacchetto nell'applicazione
npm install
npm run build
```

## Storia del pacchetto

Civic nasce come evoluzione del tema **Sixteen** (`laraxot/theme_sixteen_fila5`): la migrazione dell'identità del pacchetto — nome Composer, namespace `Themes\Civic`, provider, `theme.json`, configurazione Vite e URL degli asset — è stata completata e registrata nelle decisioni in [`docs/adr/`](docs/adr/README.md) (in particolare ADR 0005 e 0006). Il codice rimane una base comune: Sixteen continua a esistere come tema autonomo e i due pacchetti possono convivere in applicazioni diverse o nella stessa.

## Documentazione

- [Guida tecnica e stato del repository](docs/README.md) — porta d'ingresso tecnica e indice della documentazione
- [Manuale utente](docs/manuals/manuale-utente.pdf)
- [Panoramica in inglese](docs/readme-en.md)
- [Decisioni architetturali (ADR)](docs/adr/README.md)
- [Contratti delle azioni](docs/contracts/README.md)
- [Contribuire](CONTRIBUTING.md) · [Segnalare vulnerabilità](SECURITY.md)

## Sviluppo e contributi

- Lavoro sul branch **`dev`**; i commit seguono [Conventional Commits](https://www.conventionalcommits.org/) e citano sempre il numero dell'issue GitHub (`#N`) nel titolo o nel corpo.
- Ogni modifica va verificata con i test del tema nel contesto dell'applicazione ospitante e con la CI del repository.
- Le pull request sono benvenute: vedi [CONTRIBUTING.md](CONTRIBUTING.md).

**Licenza:** [MIT](LICENSE)
