# Project status — Cayo Blanco

**Fase corrente:** Fase 5 approvata dall’utente il 12 dicembre 2026. Verifica visuale indipendente, configurazione hosting/404 e controlli end-to-end restano aperti e documentati.  
**Ultimo aggiornamento:** 12 dicembre 2026.  
**Fase 1:** la verifica indipendente resta `BLOCKED` per l’ispezione visuale responsive e il flusso My-Ticket non leggibile. L’utente ha autorizzato esplicitamente la Fase 2, proseguendo con quei limiti documentati.  
**Git:** branch `master`, nessun commit iniziale. I materiali preesistenti in `docs/` e gli inventari non tracciati sono stati conservati.

## Fase 2 — implementazione completata

- Creati endpoint PHP `/it/`, `/en/`, `/de/` e redirect temporaneo `/` → `/it/`.
- Creati bootstrap, configurazione per sottocartella/origine canonica, helper di lingua, URL, escaping, SEO e sicurezza.
- Separati i dati tecnici temporanei per lingua dai template PHP; aggiunto layout semantico condiviso e CSS foundation minimo.
- Le pagine sono dichiarate `noindex, nofollow`; non presentano contenuti commerciali o placeholder come homepage finite.
- Non aggiunti `.htaccess`, framework, database, form, CDN o dipendenze Node/npm/Composer.
- Aggiunte istruzioni locali in `DEVELOPMENT.md`; documentazione progetto aggiornata in `PROJECT_DOCUMENTATION.md`.

## Verifiche eseguite

- PHP CLI Laragon 8.1.10: lint di 18 file PHP, tutti `PASS`.
- `php tests/smoke.php`: `PASS` per IT/EN/DE, URL, escaping, noindex e canonical assente senza dominio.
- `php tests/config_smoke.php`: `PASS` per base path, canonical configurato e alternate hreflang.
- Server PHP integrato su porta locale temporanea: redirect root seguito fino a `/it/`; `/it/`, `/en/`, `/de/` e CSS hanno risposto HTTP 200; `lang`, noindex e header X-Content-Type-Options, Referrer-Policy e X-Frame-Options verificati. Il processo locale è stato fermato.
- Nessuna verifica su hosting/Apache in produzione; non sono stati scelti dominio o versione PHP hosting.

## Limiti e rischi residui

- Il PHP locale 8.1.10 è inferiore alla baseline preferita 8.2+ della specifica. La base è stata lintata/testata con 8.1; ricontrollare con PHP 8.2+ prima del deploy.
- Non essendo stato scelto il dominio, i canonical assoluti, gli alternate hreflang e `og:url` restano assenti finché `APP_CANONICAL_ORIGIN` non viene configurata.
- Le route `/it/`, `/en/`, `/de/` ora mostrano la homepage tradotta e restano `noindex` in attesa di approvazione e configurazione del dominio.
- CSP, CSRF e protezione anti-spam non sono implementati: non esistono script di terze parti o operazioni POST in questa fase. Definirli insieme alle integrazioni approvate.
- L’hosting target e l’effettivo supporto a `index.php` come directory index devono essere confermati; non è stato creato `.htaccess`.
- I limiti Fase 1 visuale/My-Ticket restano aperti, ma non bloccano la base di routing.

## File Fase 2 creati

`index.php`, `it/index.php`, `en/index.php`, `de/index.php`, `app/bootstrap.php`, `app/config/app.php`, helper PHP in `app/helpers/`, layout in `app/includes/layout.php`, renderer in `app/pages/home.php`, dati prova in `app/data/{it,en,de}/home.php`, `assets/css/foundation.css`, `tests/smoke.php`, `tests/config_smoke.php`, `DEVELOPMENT.md`.

## Fase 3 — Design system e shell globale

- Definiti token colore, spaziatura, larghezze, tipografia e stati; aggiunti font variabili locali Cormorant Garamond e DM Sans con licenze OFL incluse.
- Sostituito il layout minimo con header, selettore lingua, dialog fullscreen, skip link, footer e pagina tecnica ancora esplicitamente temporanea/noindex.
- Aggiunto menu Vanilla JS con trigger abilitato solo se supportato, chiusura nativa con ESC, click sul backdrop, focus iniziale e ripristino focus.
- Aggiunti stili mobile-first per navigazione, pulsanti, link, card, gallery, stati hover/focus/disabled e reduced motion. Le pagine complete restano fuori ambito.
- Il menu espone solo la Home, unica destinazione implementata; non sono stati aggiunti link inattivi né asset di marchio non verificati.
- Verifiche automatiche Fase 3: 18 file PHP lintati, smoke PHP e configurazione PASS; JavaScript `node --check` PASS; server locale ha restituito HTTP 200 per IT/EN/DE, CSS e JS.
- Verifica browser mobile/tablet/desktop, mouse, tastiera, ESC, focus, contrasto visuale e reduced motion non completata: Chrome era aperto sul sito durante l’ispezione e CUA ha rilevato input utente, rifiutando l’interazione. Vedi `PHASE_03_VERIFICATION.md`.

## Fase 4 — Homepage

- Realizzata homepage IT/EN/DE con hero video locale, introduzione, quattro aree/servizi documentati, gallery di sei foto originali autorizzate dall’utente per questo impiego, location e contatti pubblici.
- File video verticale 360×640; su desktop è mostrato a destra, scelta temporanea confermata dall’utente. Il player è silenziato, inline, stoppabile e rispettoso di reduced motion; fallback grafico CSS.
- Le foto sono copie locali ottimizzate (totale circa 1,45 MiB), alt text tradotti e caricamento lazy. Originali staging invariati; fonti mappate in `ASSET_INVENTORY.md`.
- Prezzi/orari stagionali, WhatsApp deep-link, Virtual Tour e contenuti eventi correnti esclusi. My-Ticket, email e telefono corrispondono alle destinazioni già inventariate; booking non collaudato end-to-end.
- Verifiche automatiche PHP/JS e HTTP per route e immagini `PASS`. L’utente riferisce il controllo manuale della versione precedente alla gallery come positivo; la nuova gallery va ancora vista manualmente. L’automazione browser resta indisponibile; vedi `PHASE_04_VERIFICATION.md`.

## Fase 5 — Pagine interne

- Implementate sette pagine censite con contenuti utilizzabili: spiaggia, piscina, ristorante, amici a quattro zampe, eventi, contatti e FAQ; URL e traduzioni IT/EN/DE separati, navigazione e footer condivisi.
- Riutilizzate immagini già integrate e autorizzate nel progetto; CTA portano ai link inventariati My-Ticket, PrimeOnde, email e telefono.
- Prezzi/orari stagionali, date eventi, modulo contatti, WhatsApp deep-link, store, partner, social e informazioni residuali esclusi per dati mancanti o contenuto insufficiente. Privacy e cookie restano link alle policy Iubenda esistenti, senza copiare o redigere testi legali.
- Creati template 404 localizzati e handler di progetto. Il server/hosting deve ancora essere configurato per servirli come pagine di errore per URL inesistenti.
- Lint PHP, smoke IT/EN/DE, configurazione e HTTP per homepage + 21 pagine interne: `PASS`. Risposta HTTP 404 e testo localizzato verificati sull’handler. Controllo visuale browser responsive e flusso booking non eseguiti; vedi `PHASE_05_IMPLEMENTATION.md`.

## Decisioni e verifiche ancora aperte

- Confermare prezzi e orari correnti; date/programma eventi; eventuali contenuti da riportare nelle pagine Servizi, Social, Store, Partner e Informazioni.
- Concordare backend e destinatario per un modulo contatti, e verificare manualmente WhatsApp/My-Ticket.
- Configurare il server di produzione per URL pulite e handler 404, definire dominio/origine canonica e validare il layout su viewport reali.

## Prossimo passaggio

La Fase 5 è approvata. Attendere autorizzazione esplicita prima di iniziare la Fase 6.

**Homepage e sette pagine interne implementate in IT/EN/DE; restano noindex.**
