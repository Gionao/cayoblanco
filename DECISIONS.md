# Decisioni e punti di progetto — Cayo Blanco

## Fatti di partenza

- La cartella applicativa non contiene sorgenti, configurazione o struttura di runtime. Il repository è sul branch `master`, senza commit; `docs/` e i relativi file sono non tracciati. Non esiste codice da preservare o stack applicativo pregresso.
- La specifica tecnica fornita indica PHP nativo MPA, HTML/CSS, Tailwind statico se motivato, JavaScript Vanilla, runtime senza Node/npm/Composer e lingue IT/EN/DE.
- Il sito originale è un sito Wix in italiano. Audit pagina e servizi: vedi [SITE_AUDIT.md](SITE_AUDIT.md), [CONTENT_INVENTORY.md](CONTENT_INVENTORY.md) e [INTEGRATIONS_INVENTORY.md](INTEGRATIONS_INVENTORY.md).

## Architettura iniziale raccomandata per approvazione

1. PHP nativo multipagina, senza framework/CMS, con un front controller semplice o endpoint di pagina reali; include condivisi per bootstrap, head SEO, header/menu, footer e form.
2. Separare dati testuali per lingua dai template; URL `/it/`, `/en/`, `/de/` soltanto dopo aver approvato strategia di traduzione e slug. Vietare pagine linguistiche vuote o fallback che mescolino lingue.
3. CSS statico mobile-first e JS Vanilla minimo. Tailwind solo se l’output generato viene committato come CSS statico e se la catena di build di sviluppo è davvero utile; nessun Node/npm sul server.
4. Asset originali tracciati in `assets/` solo dopo conferma diritti; mantenere staging e provenienza per ora. Niente video hero inventato: verificare con il titolare un video originale oppure approvare una hero statica.
5. Integrazioni esterne come link verificati e minimali (My-Ticket, WhatsApp, Maps, social, policy). Modulo contatti non dichiarato operativo finché hosting, invio e prova end-to-end non sono concordati.
6. URL legacy da mappare con redirect 301 (root, `/home`, pagine censite, pagina cani, contenuti residuali) dopo aver deciso quali pagine mantenere. Non replicare automaticamente le pagine sitemap prive di contenuto.

## Scelte tecniche applicate nella Fase 2

La Fase 2 è stata autorizzata dall’utente il 10 dicembre 2026. Per mantenere verificabile la struttura senza inventare contenuti o dominio, sono state applicate queste scelte di fondazione:

- Endpoint PHP reali `/it/`, `/en/`, `/de/`, con dati della stessa pagina separati per lingua e un layout condiviso.
- La root risponde con redirect temporaneo `302` verso `/it/`. È una scelta iniziale basata sulla lingua italiana verificata nel sito originale; può essere modificata prima del deploy se il titolare approva una diversa strategia.
- Le pagine iniziali sono prove tecniche esplicite e `noindex, nofollow`; non sono homepage o copy definitivi.
- `APP_CANONICAL_ORIGIN` resta vuota fino alla scelta del dominio. Canonical assoluti, alternate hreflang e `og:url` non vengono emessi senza quell’origine.
- `APP_BASE_PATH` consente installazione in sottocartella.
- Nessun `.htaccess` è stato aggiunto perché l’hosting finale, pur essendoci Apache in Laragon, non è confermato. Le directory con `index.php` sono state provate con il server PHP integrato.
- I test locali usano PHP 8.1.10 di Laragon; la specifica raccomanda PHP 8.2+ in produzione. La versione hosting va verificata e i controlli ripetuti.
- Non sono implementati form, CSRF, DB, CSP o integrazioni: non esistono ancora operazioni POST o script esterni da proteggere/configurare.

## Scelte tecniche applicate nella Fase 3

La Fase 3 è stata autorizzata il 10 dicembre 2026. La shell usa font locali Cormorant Garamond e DM Sans con licenze OFL incluse; il menu è un `<dialog>` nativo e il relativo trigger viene mostrato solo quando `showModal()` è disponibile. La navigazione del menu contiene per ora soltanto l’endpoint Home esistente; link di pagine non costruite sarebbero destinazioni inattive. I test automatizzati e HTTP sono passati, ma la sessione browser è diventata indisponibile durante il controllo visuale: la verifica viewport/interazione resta BLOCCATA e deve essere ripetuta prima di considerare la Fase 3 validata.

## Decisioni bloccanti da ottenere prima dell’implementazione

- Confermare prima del deploy se la root deve continuare a reindirizzare a `/it/` o diventare la home italiana; decidere anche i redirect legacy da Wix.
- Chi fornirà/approverà le traduzioni EN/DE e i testi legalmente approvati di privacy/cookie?
- Quali pagine residuali sono da mantenere: Servizi, Social, Store, Partner, Informazioni; va unificato il ristorante sulla pagina descrittiva o sulla pagina Menu del giorno?
- Quali prezzi, orari, servizi e menu saranno validi per la stagione al lancio? Le pagine consultate hanno lastmod aprile 2026.
- Il provider My-Ticket resta quello ufficiale? Quali aree, regole e link specifici devono essere prenotabili?
- Il numero WhatsApp e il modulo contatti sono attivi; quale destinatario e infrastruttura SMTP/hosting saranno usati? Il deep-link attuale va verificato.
- Il titolare autorizza il riuso delle fotografie, logo e PDF? È disponibile un video hero originale/licenziato?
- Quale hosting PHP/Apache, versione PHP e dominio/staging sono previsti? Serve un backend email, CMS o aggiornamento autonomo dei contenuti?
- Confermare indirizzo pubblico completo da mostrare, mappa corretta e presenza di parcheggio/indicazioni attuali. Le fonti esterne riportano indirizzi diversi; usare soltanto il dato approvato dal titolare.
- Come trattare cookie/analytics: rimuovere tracker Wix non necessari o mantenere tag/servizi dichiarati da Iubenda? Serve configurazione e testo approvati dal titolare/consulente.
