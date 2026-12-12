# PROMPT 00 — Analisi iniziale del repository e del sito Cayo Blanco

Agisci come senior web architect, UX/UI auditor e technical analyst. Devi preparare il progetto Cayo Blanco per un restyling completo, ma **in questa fase non devi implementare il nuovo sito**.

## Contesto e specifica
Leggi integralmente `01_documentazione/SPECIFICA_TECNICA_DEFINITIVA.md` se presente nel workspace; altrimenti usa la specifica allegata al progetto/conversazione. Il workspace è un repository esistente. L'analisi del sito originale deve essere sia visiva sia tecnica. Gli asset originali vanno scaricati localmente quando possibile, mantenendo un inventario con URL fonte.

## Regole di sicurezza
1. Parti da `pwd`, elenco file, `git status`, branch e log recente.
2. Non modificare file applicativi, non installare dipendenze, non fare commit.
3. Non eseguire comandi Git distruttivi.
4. Non cancellare, rinominare o sovrascrivere file.
5. Non aggirare login, protezioni o restrizioni del sito.
6. Non inventare contenuti o attribuire funzioni non osservate.
7. Se un URL non è raggiungibile, registra il limite e continua con le fonti pubbliche alternative.

## Attività A — Audit repository
- Rileva stack, struttura, entry point, routing, componenti, asset, build, dipendenze e convenzioni.
- Individua codice già funzionante e funzionalità da preservare.
- Verifica file non tracciati e modifiche non committate; non toccarli.
- Identifica rischi di migrazione e incompatibilità con PHP nativo MPA.
- Non presumere che il repository sia vuoto o che possa essere ricreato da zero.

## Attività B — Audit pubblico completo
Esamina `https://cayoblanco.it/` e tutte le pagine/link pubblici raggiungibili:
- navigazione, footer, sitemap, robots;
- tutte le pagine e lingue;
- CTA, moduli, booking, link esterni, mappe e social;
- sezioni, testi, gerarchia, immagini, video, loghi e font;
- layout e comportamenti desktop, tablet e mobile.
Segui i flussi fino al punto in cui diventano visibili; non inviare prenotazioni o messaggi reali.

## Attività C — Analisi tecnica delle risorse pubbliche
Quando tecnicamente possibile, esamina HTML, CSS, JS, metadati e asset pubblici. Rileva:
- URL e nomi dei file;
- formati e dimensioni;
- dipendenze e servizi esterni;
- provider di prenotazione e URL effettivi;
- tracker/cookie osservabili;
- canonical, hreflang, OpenGraph e dati strutturati.
Non tentare bypass o scraping aggressivo. Rispetta limiti e termini applicabili.

## Attività D — Download asset
Scarica in una cartella di staging gli asset originali pubblicamente accessibili e pertinenti, senza sovrascrivere file esistenti. Mantieni i nomi originali quando utili o assegna nomi descrittivi, ma registra sempre:
- URL fonte;
- percorso locale;
- tipo e dimensioni;
- pagina di provenienza;
- stato download;
- note su diritti/licenza, se verificabili.
Non usare stock come sostituto. Se non è chiaro che l'uso sia autorizzato, segnala la verifica necessaria.

## Deliverable
Crea o aggiorna, senza duplicare documenti già esistenti:
- `CONTENT_INVENTORY.md`
- `ASSET_INVENTORY.md` (o CSV)
- `SITE_AUDIT.md`
- `INTEGRATIONS_INVENTORY.md`
- `DECISIONS.md`
- `PROJECT_STATUS.md`
Includi mappa delle pagine e delle lingue, screenshot/riferimenti visivi se gli strumenti lo consentono, e matrice delle funzionalità.

## Output finale
Fornisci:
1. sintesi del repository;
2. elenco pagine effettivamente trovate;
3. flussi e servizi esterni verificati;
4. asset scaricati e mancanti;
5. limiti di accesso;
6. conflitti tra sito attuale e specifica;
7. proposta di architettura coerente con il repository;
8. domande bloccanti da sottoporre all'utente;
9. dichiarazione esplicita: “Nessuna implementazione del restyling eseguita”.
Fermati. Non iniziare la Fase 1 finché l'utente non approva l'audit e autorizza esplicitamente la fase.
