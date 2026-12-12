# Verifica Fase 3 — Design system e shell globale

**Data:** 10 dicembre 2026  
**Branch:** `master` (nessun commit iniziale; i file del progetto risultano non tracciati già dallo stato di Fase 2).  
**Esito complessivo:** **BLOCKED** — verifiche statiche e HTTP superate; i criteri browser visuali e interattivi obbligatori non sono stati verificati.

## Criteri e prove

| Criterio | Esito | Prova |
|---|---|---|
| Palette e token coerenti con la specifica | PASS statico | `assets/css/foundation.css`: token CSS `--color-sand`, `--color-petrol`, `--color-water`, `--color-gold`, `--color-white` e sistema di spaziatura. Contrasto percepito non verificato nel browser. |
| Font locali e licenze | PASS statico | `@font-face` nel CSS; WOFF2 e licenze OFL locali in `assets/fonts/`; provenienza in `assets/fonts/README.md`. Nessun caricamento CDN. |
| Header, lingue, skip link, footer e menu condivisi | PASS statico/HTTP | `app/includes/layout.php`; HTTP 200 e shell rilevata su `/it/`, `/en/`, `/de/`. Il menu contiene solo il link Home effettivo. |
| Stati componenti e responsive mobile-first | PASS statico, viewport BLOCKED | CSS include pulsanti, link, card, gallery, focus visibile e breakpoint a 48/64 rem. Nessuna misurazione browser/overflow eseguibile. |
| Menu da tastiera, ESC, gestione e ripristino focus | BLOCKED | `assets/js/menu.js` usa dialog nativo, chiusura implicita con ESC, focus sul pulsante Chiudi e ripristino al trigger su evento `close`; il flusso non è stato eseguito in browser. |
| Reduced motion | PASS statico, comportamento BLOCKED | Regola `prefers-reduced-motion` presente nel CSS; media emulation/browser non disponibile. |
| Pagine tecniche noindex e contenuti non inventati | PASS | `robots=noindex, nofollow`; contenuto prova invariato e localizzato; nessuna pagina completa aggiunta. |
| Framework e runtime aggiuntivi vietati assenti | PASS | Solo PHP nativo, CSS e JS Vanilla; Node usato esclusivamente per controllo sintattico, non richiesto dal runtime. |

## Test eseguiti

| Comando/azione | Ambiente | Esito |
|---|---|---|
| PHP `-l` su tutti i `*.php` | PHP Laragon 8.1.10 | PASS, 18 file senza errori |
| `php tests/smoke.php` | PHP Laragon 8.1.10 | PASS (IT/EN/DE, escaping, URL, SEO, menu) |
| `php tests/config_smoke.php` | PHP Laragon 8.1.10 | PASS (base path, canonical, hreflang) |
| `node --check assets/js/menu.js` | Node locale | PASS, nessun errore sintattico |
| Server PHP temporaneo + richieste HTTP | `127.0.0.1:8088` | PASS: `/it/`, `/en/`, `/de/`, CSS e JS HTTP 200; server fermato dopo il controllo |
| Ispezione visuale/interattiva Chrome | CUA desktop | BLOCKED: il browser era già sotto input utente; CUA ha restituito “user input was detected in this window” e ha rifiutato l’azione. Non sono state ottenute schermate responsive né provati mouse/tastiera. |

## Difetti e verifiche mancanti

**Bloccanti per la validazione della fase:** ispezione effettiva a 320/375 px (mobile), tablet e desktop; prova menu con mouse e tastiera, ESC, contenimento/ripristino focus; verifica del contrasto effettivo e dell’assenza di overflow; verifica con reduced motion.

**Non bloccanti osservati:** nessun difetto correggibile rilevato dai controlli statici e smoke. Il dialog richiede browser con supporto HTML `<dialog>`; in browser senza `showModal()` il pulsante menu resta nascosto per non offrire un controllo inoperante.

## Non verificabile e motivo

La sessione Chrome risultava aperta su `cayoblanco.test/it/`. CUA ha enumerato Chrome ma i browser automatizzabili erano assenti; quando si è tentato di raggiungere il server locale, il sistema ha rilevato input utente nella finestra e ha rifiutato la navigazione automatizzata. Per questo il rapporto non attribuisce PASS ai controlli visuali o di interazione richiesti. Non è stato alterato il flusso manuale dell’utente.

## File Fase 3 creati/modificati

- Modificati: `app/includes/layout.php`, `app/data/it/home.php`, `app/data/en/home.php`, `app/data/de/home.php`, `assets/css/foundation.css`, `tests/smoke.php`, `PROJECT_STATUS.md`, `PROJECT_DOCUMENTATION.md`, `DECISIONS.md`.
- Creati: `assets/js/menu.js`, `assets/fonts/README.md`, `PHASE_03_VERIFICATION.md`.
- Font locali acquisiti con licenze: `assets/fonts/CormorantGaramond-Latin-VF.woff2`, `assets/fonts/DMSans-Latin-VF.woff2`, `assets/fonts/OFL-CormorantGaramond.txt`, `assets/fonts/OFL-DMSans.txt`.
- Non sono stati rimossi o sovrascritti gli artefatti d’audit preesistenti. Lo stato Git resta senza commit e i file del progetto risultano non tracciati, come prima della Fase 3.

## Rischi e raccomandazioni

- Ripetere i controlli visuali browser ai viewport mobile/tablet/desktop e l’intero flusso accessibile del menu prima dell’approvazione Fase 3.
- Il subset dei font è Latin: alfabeti ulteriori richiedono subset aggiuntivi.
- La compatibilità browser effettiva del dialog e il supporto hosting restano da collaudare sui browser/ambiente di rilascio.

## Decisione richiesta

La Fase 3 è implementata ma non validata integralmente. Vuoi approvare comunque con queste verifiche ancora aperte, oppure preferisci ripeterle in una sessione browser disponibile prima dell’approvazione? La Fase 4 non è iniziata.
