# Verifica Fase 02 — Architettura e fondamenta PHP

**Data:** 10 dicembre 2026  
**Esito complessivo:** **PASS** per la struttura di base in ambiente locale.  
**Ambito:** architettura PHP MPA, bootstrap, lingue, helper, layout, sicurezza di base e test di navigazione. Nessuna attività della Fase 3.

## 1. Criteri e prove

| Criterio | Esito | Prova | File |
|---|---|---|---|
| PHP nativo MPA con endpoint reali | PASS | `/it/`, `/en/`, `/de/` sono directory con `index.php`; server locale le serve tutte con 200. Root verificata con risposta 302 e `Location: /it/`. | `index.php`, `it/index.php`, `en/index.php`, `de/index.php` |
| Bootstrap e include condivisi | PASS | Ogni endpoint carica lo stesso bootstrap; il bootstrap registra helper, layout e pagina consentita. I test renderizzano i tre endpoint con lo stesso layout. | `app/bootstrap.php`, `app/includes/layout.php`, `app/pages/home.php` |
| URL, lingua e contenuti separati | PASS | Allowlist IT/EN/DE; dati pagina in file distinti; test configurazione sottocartella e omologa cambio lingua. | `app/config/app.php`, `app/helpers/language.php`, `app/helpers/url.php`, `app/data/{it,en,de}/home.php` |
| SEO configurabile e non inventato | PASS | Test senza configurazione conferma canonical assoluto assente; test d’ambiente di prova verifica canonical e hreflang se `APP_CANONICAL_ORIGIN` è valorizzata. Title e description provengono dai dati lingua. | `app/helpers/seo.php`, `app/includes/layout.php`, `tests/config_smoke.php` |
| Escaping e sicurezza base | PASS | Test escaping HTML; header osservati su HTTP: `nosniff`, `strict-origin-when-cross-origin`, `SAMEORIGIN`; allowlist impedisce route non configurate. | `app/helpers/escape.php`, `app/helpers/security.php`, `app/helpers/url.php` |
| Pagine tecniche senza contenuti inventati | PASS | Le pagine indicano esplicitamente che sono prove temporanee e non homepage definitive; tutte hanno `noindex, nofollow`. | `app/data/{it,en,de}/home.php`, `app/includes/layout.php` |
| Runtime e dipendenze ammesse | PASS | Nessun `composer.json`, `package.json`, lockfile, `vendor/`, `node_modules/`, `.htaccess` o framework introdotto. Nessuna credenziale rilevata nei file applicativi/documentazione di sviluppo. | Workspace; scansioni `rg` |
| Documentazione e avvio locale | PASS | Istruzioni PHP locale e configurazione ambiente documentate. | `DEVELOPMENT.md`, `PROJECT_DOCUMENTATION.md` |
| Verifica su hosting target | NON VERIFICATA | Hosting/versione PHP target non sono stati scelti; Apache non è stato avviato o configurato. La specifica raccomanda PHP 8.2+, mentre Laragon ha PHP 8.1.10. | `DEVELOPMENT.md`, `DECISIONS.md` |

## 2. Test eseguiti

Ambiente: Windows, workspace `C:\laragon\www\cayoblanco`, PHP CLI `8.1.10` di Laragon.

| Comando / prova | Esito |
|---|---|
| `Get-ChildItem -Recurse -Filter '*.php' | ForEach-Object { & 'C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe' -l $_.FullName }` | PASS — 18 file PHP, zero errori di sintassi. |
| `& 'C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe' tests/smoke.php` | PASS — tre lingue, URL, escaping, `noindex`, dati separati e canonical omesso senza origine configurata. |
| `& 'C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe' tests/config_smoke.php` | PASS — prefisso `/preview`, URL asset, canonical di prova e 4 alternate (IT/EN/DE/x-default). |
| `Start-Process -FilePath 'C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe' -ArgumentList @('-S','127.0.0.1:18081','-t',(Get-Location).Path)` + richieste HTTP locali | PASS — `/` → 302 `/it/`; `/it/`, `/en/`, `/de/` 200 con `lang` corretto e `noindex`; CSS 200; header di sicurezza verificati. Processo nascosto e terminato dopo la prova. |
| `rg --files` su configurazioni vietate | PASS — zero manifest Composer/npm, lockfile, vendor, node_modules o `.htaccess`. |
| `rg` su pattern di segreti in `app`, `tests`, `DEVELOPMENT.md` | PASS — zero corrispondenze. |

Non sono stati eseguiti test browser visuali né prove Apache/hosting; il backend browser era indisponibile nel controllo precedente e l’ambiente di deploy non è stato scelto. Queste prove non rientrano nella raggiungibilità locale delle rotte PHP, ma restano necessarie prima del deploy.

## 3. Difetti, limiti e rischi

- **Non bloccanti per la base:** PHP CLI disponibile è 8.1.10, sotto la versione 8.2+ raccomandata; lint e smoke test passano su 8.1.10. Ripetere i controlli con PHP 8.2+ quando disponibile.
- **Non bloccante in questa fase:** canonical, hreflang assoluti e `og:url` restano assenti finché non viene fornito un dominio approvato. Le pagine di prova non sono indicizzabili.
- **Prima del deploy:** verificare Apache e `DirectoryIndex`; il prompt ha scelto di non aggiungere `.htaccess` senza hosting confermato.
- CSP, CSRF, anti-spam, sessioni e configurazione email restano da realizzare quando saranno approvati gli script esterni o i flussi POST.
- Le traduzioni in `app/data/` sono solo messaggi tecnici; i contenuti reali EN/DE non sono stati forniti.
- I limiti Fase 1 su ispezione visuale e booking My-Ticket restano aperti, ma non compromettono le prove delle rotte tecniche.

## 4. File creati/modificati

Nuovi endpoint `index.php`, `it/index.php`, `en/index.php`, `de/index.php`; codice `app/` e `assets/css/foundation.css`; test `tests/smoke.php` e `tests/config_smoke.php`; guida `DEVELOPMENT.md`. Aggiornati `PROJECT_STATUS.md`, `PROJECT_DOCUMENTATION.md` e `DECISIONS.md`; creato questo rapporto. I file precedenti in `docs/` e gli asset di audit non sono stati sovrascritti. `git status -sb` continua a mostrare i file non tracciati perché la repository non ha un commit iniziale.

## 5. Decisione richiesta

La Fase 2 supera i criteri di base e di navigazione locale. Confermi l’approvazione della Fase 2 oppure vuoi correzioni prima di autorizzare la Fase 3? Nessuna fase successiva è stata avviata.
