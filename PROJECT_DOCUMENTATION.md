# Cayo Blanco — documentazione progetto

## Stato e requisiti

Workspace inizialmente senza codice applicativo. La Fase 1 è stata documentata; la sua verifica resta `BLOCKED` per browser visuale indisponibile e flusso My-Ticket non leggibile. La Fase 2 è stata verificata `PASS` e approvata dall’utente; anche la Fase 3 è stata approvata, lasciando aperta la verifica browser. La Fase 4 è stata approvata dall’utente il 12 dicembre 2026. La Fase 5 è stata approvata dall’utente il 12 dicembre 2026; limiti visuali, hosting/404 e booking sono registrati in `PHASE_05_IMPLEMENTATION.md`.

Requisiti vincolanti: PHP nativo MPA, HTML5/CSS, JavaScript Vanilla, contenuti IT/EN/DE separati, runtime di produzione senza Node/npm/Composer, nessun framework/CMS, una fase per volta. Specifica: `docs/01_documentazione/SPECIFICA_TECNICA_DEFINITIVA.md`.

## Struttura implementata

```text
/
├── index.php                 # redirect temporaneo a /it/
├── it/, en/, de/             # homepage, sette pagine e handler 404 per lingua
├── app/
│   ├── bootstrap.php
│   ├── config/app.php        # APP_BASE_PATH, APP_CANONICAL_ORIGIN, allowlist
│   ├── data/{it,en,de}/home.php
│   ├── data/internal.php     # contenuti pagine interne IT/EN/DE
│   ├── helpers/              # escaping, lingua, URL, SEO, security headers
│   ├── includes/layout.php   # HTML condiviso e navigazione lingua
│   └── pages/                # renderer homepage e pagine interne
├── assets/css/foundation.css
├── assets/css/home.css
├── assets/js/home-video.js
├── assets/videos/hero.mp4
├── tests/                    # smoke test senza framework
└── DEVELOPMENT.md
```

Gli endpoint `/it/`, `/en/`, `/de/` sono URL distinti e reali. La root invia `302 Location: /it/`. In Fase 4 gli endpoint servono la homepage localizzata, ancora marcata `noindex, nofollow` mentre si completa la verifica/approvazione.

## Configurazione e sicurezza

- `APP_BASE_PATH` aggiunge un prefisso URL, utile se il progetto gira in una sottocartella.
- `APP_CANONICAL_ORIGIN` accetta solo un’origine HTTP(S) senza credenziali o percorso. Finché resta vuota, non si inventa il dominio e non si producono canonical/hreflang assoluti o `og:url`.
- `e()` applica `htmlspecialchars` con UTF-8 e sostituzione dei caratteri non validi.
- Le lingue e le pagine vengono validate con allowlist prima di comporre percorsi file o URL.
- Header inviati: `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`.
- CSP, CSRF, anti-spam e gestione sessioni non sono ancora necessari perché non ci sono script esterni, form o POST. Definirli quando le funzionalità saranno autorizzate e note.
- Nessun segreto, database, invio mail o credenziale è presente.

## Lingue e contenuti

I dati di pagina stanno in `app/data/<locale>/`. I template non contengono le traduzioni specifiche. La homepage è disponibile in IT/EN/DE con fatti tradotti dall’inventario approvato; non mostra prezzi e orari stagionali né simula disponibilità/risultati booking. Una route non presente nella allowlist o una lingua sconosciuta genera un’eccezione invece di includere file arbitrari.

Il cambio lingua conduce alla pagina logica omologa. La strategia di fallback contenuti incompleti, traduzioni reali e slug di tutte le pagine va definita quando si approverà l’inventario e le traduzioni.

## SEO e URL

Title, description, OpenGraph base e `lang` sono generati dai dati lingua. Le pagine tecniche sono `noindex`. Canonical, hreflang e `og:url` vengono generati solo con origine canonica configurata. Non sono stati aggiunti redirect degli URL Wix, sitemap o `.htaccess`: il mapping legacy e l’hosting restano da approvare.

## CSS, media e dipendenze

`assets/css/foundation.css` contiene il design system Fase 3 mobile-first: palette, font, spaziatura e layout fluidi, stati di interazione, componenti base, header/menu/footer, pagine interne, griglia gallery e riduzione motion. I font Cormorant Garamond e DM Sans sono locali, con licenze OFL e provenienza in `assets/fonts/`; nessuna richiesta font esterna è necessaria. `assets/js/menu.js` gestisce il dialog nativo e focus da tastiera. Nessun Tailwind, framework o CDN è stato introdotto. Gli originali delle foto restano in `audit-staging/`; sei copie ottimizzate sono integrate dopo richiesta esplicita dell’utente. Il video hero è il file fornito dall’utente.

Il layout condiviso in `app/includes/layout.php` ospita homepage e pagine interne IT/EN/DE. Le pagine mantengono `noindex, nofollow` mentre si completa il workflow di validazione. La hero usa il video fornito dall’utente, 360×640 e 15,04 secondi, con riproduzione muted/inline controllabile e avvio disabilitato con reduced motion; un fondo grafico basato sulla palette fa da fallback se il video non parte. La risoluzione verticale è adatta a un’inquadratura mobile; su desktop il video è impaginato come pannello verticale senza ingrandirlo fino a coprire lo schermo.

La pagina mostra solo fatti presenti nell’audit: spiaggia, piscina con idromassaggio, ristorante/asporto/snack bar, regole cani, località, email e telefono. Le versioni EN/DE sono traduzioni di questi fatti, senza prezzi o orari stagionali. La gallery contiene sei fotografie locali selezionate fra quelle della Home originale, ottimizzate in JPEG e con alt text localizzati; l’utente ha chiesto esplicitamente di inserirle nella homepage il 10 dicembre 2026. La titolarità dei file non è stata verificata indipendentemente. Il link My-Ticket era presente nel sito pubblico; il flusso booking non è stato provato. Il Virtual Tour non ha una destinazione verificata e resta escluso.

## Sviluppo e deployment

Istruzioni locali e comandi di controllo in `DEVELOPMENT.md`. Laragon fornisce PHP CLI 8.1.10; la specifica raccomanda 8.2+, quindi il deploy deve confermare la versione e ripetere lint/test. Verificato il server integrato PHP; Apache/hosting effettivo non è stato collaudato. Non è stato aggiunto `.htaccess`; il server deve servire `index.php` come directory index.

## Test e verifiche

- `php -l` su 18 file PHP con PHP 8.1.10: nessun errore.
- `tests/smoke.php`: route, 3 lingue, escaping, SEO senza dominio.
- `tests/config_smoke.php`: prefisso sottocartella, canonical e alternate hreflang configurati.
- Smoke HTTP su server temporaneo: root→`/it/`, pagine IT/EN/DE e CSS, noindex e header di sicurezza.
- Report indipendenti: `PHASE_01_VERIFICATION.md` (BLOCKED per limiti browser/booking) e `PHASE_02_VERIFICATION.md` (PASS in locale, hosting non verificato).
- Fase 3: `php -l` su 18 file, `tests/smoke.php`, `tests/config_smoke.php`, `node --check assets/js/menu.js` e richieste HTTP locali IT/EN/DE + CSS/JS: PASS. Verifica visuale responsive, interazione tastiera/mouse e reduced motion: BLOCKED perché CUA ha segnalato input utente sulla finestra Chrome e ha rifiutato l’azione. Rapporto: `PHASE_03_VERIFICATION.md`.
- Fase 4: smoke aggiornato per hero video, sezioni e link localizzati; video metadata analizzati localmente. Browser playback, frame, responsive e performance non sono stati collaudati; la gallery resta bloccata dai diritti non confermati. Rapporto: `PHASE_04_VERIFICATION.md`.

## Inventari e decisioni

- `SITE_AUDIT.md`, `CONTENT_INVENTORY.md`, `INTEGRATIONS_INVENTORY.md`
- `ASSET_INVENTORY.md` e `audit-staging/ASSET_INVENTORY.csv`
- `DECISIONS.md` per scelte autorizzate e punti ancora da definire
- `PROJECT_STATUS.md` per fase, test e rischi correnti

Le Fasi 4 e 5 sono state approvate dall’utente il 12 dicembre 2026. La Fase 5 aggiunge sette pagine interne; i relativi limiti e prove sono in `PHASE_05_IMPLEMENTATION.md`. Prezzi/orari stagionali, modulo contatti e testi legali proprietari sono stati esclusi. La configurazione dell’handler 404 nell’hosting, la verifica visuale indipendente e il booking end-to-end restano aperti.
