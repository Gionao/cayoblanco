# Cayo Blanco — Specifica tecnica definitiva

**Versione:** 1.0  
**Destinazione:** OpenCode / Codex  
**Modalità:** restyling completo di workspace esistente, sviluppo PHP nativo multipagina, workflow a fasi con approvazione.

## 1. Obiettivo

Realizzare il restyling moderno e completo del sito Cayo Blanco, mantenendo e migliorando le funzionalità reali già presenti. Il risultato deve essere elegante, coerente, veloce, accessibile, mobile-first e predisposto a future integrazioni PHP/MySQL.

Il progetto parte da un **repository/workspace esistente**: prima di modificare qualsiasi cosa è obbligatorio comprenderne struttura, stato e contenuti. La prima attività è un audit del sito pubblico e del repository, non la costruzione immediata della homepage.

## 2. Decisioni approvate

| Area | Decisione |
|---|---|
| Workspace | Repository/cartella esistente |
| Analisi sito originale | Entrambe: navigazione visiva pagina per pagina + analisi tecnica delle risorse pubbliche accessibili |
| Asset | Scaricare e organizzare localmente gli asset originali quando possibile, mantenendo inventario e URL fonte |
| Workflow | Una fase alla volta; verifica e approvazione utente prima della fase successiva |
| Tipologia | Restyling moderno di tutte le pagine effettivamente censite |
| Stack | PHP nativo, HTML5, CSS3, Tailwind CSS, JavaScript Vanilla |
| Librerie | Ammesse via CDN se motivate, minimali e con versione fissata |
| Runtime | Nessun Node/npm/Composer richiesto per eseguire il sito in produzione |
| Architettura | Multipagina PHP (MPA), non SPA |
| Lingue | Italiano, inglese, tedesco |
| Prenotazioni | Entrambe: provider online originale se verificato + WhatsApp/telefono |
| Responsive | Mobile-first |
| Direzione visuale | Tropical Luxury / Beach Club |
| Hero | Video fullscreen con poster/fallback |
| Navigazione | Menu overlay fullscreen |
| Motion | Animazioni eleganti, fluide, non invasive |

## 3. Principi non negoziabili

1. Non inventare contenuti, servizi, prezzi, orari, contatti, disponibilità o integrazioni.
2. Non sostituire le fotografie originali con stock casuali. Se un asset originale non è recuperabile, documentare la mancanza e chiedere/attendere una decisione.
3. Nessun pulsante morto, link `#` usato come falsa destinazione, pagina vuota o placeholder presentato come finito.
4. Nessuna dichiarazione di completamento senza test e prove.
5. Non sacrificare mobile per il desktop.
6. Nessun framework PHP o JavaScript: no Laravel, Symfony, React, Vue, Angular, CMS/WordPress.
7. Non introdurre dipendenze senza motivazione.
8. Non modificare o eliminare parti esistenti senza prima comprenderne lo scopo.
9. Non passare alla fase successiva senza verifica e approvazione esplicita dell'utente.
10. Se mancano accessi o informazioni, produrre un elenco chiaro di blocchi e domande, non supposizioni.

## 4. Audit obbligatorio iniziale

Esaminare il sito pubblico ufficiale e tutte le pagine raggiungibili:
- homepage, menu e footer;
- link interni e sitemap/robots se disponibili;
- pagine in tutte le lingue eventualmente presenti;
- moduli, pulsanti, prenotazioni, link esterni, mappe, social;
- immagini, video, loghi, icone, font e altri asset;
- layout desktop, tablet e mobile;
- testi, gerarchia, sezioni, CTA e comportamenti.

Effettuare inoltre analisi tecnica delle risorse pubbliche accessibili:
- HTML renderizzato e sorgente quando disponibile;
- CSS, JavaScript, immagini, video, font;
- metadati SEO, canonical, hreflang, OpenGraph;
- richieste/servizi esterni visibili e flussi di prenotazione;
- eventuali limiti di accesso, contenuti caricati dinamicamente o pagine non raggiungibili.

Non tentare bypass di autenticazione, protezioni o restrizioni. Registrare ciò che non è accessibile.

Deliverable audit:
- inventario pagine con URL, lingua, scopo, sezioni, CTA, stato;
- inventario funzionalità e flussi;
- inventario asset con URL fonte, nome locale proposto, tipo, dimensioni, licenza/diritti se verificabili, stato download;
- mappa dei link e delle integrazioni;
- analisi responsive;
- elenco contenuti mancanti/incongruenze/elementi da confermare;
- raccomandazioni e rischi;
- proposta di mappatura tra sito attuale e nuova architettura.

Pagine già ipotizzate da verificare, non da considerare definitive: Home, Piscina, Spiaggia, Ristorante, Amici a 4 zampe, Eventi, Contatti, FAQ, Virtual Tour, Menu del giorno, Partner, Privacy, Cookie, 404. Il censimento reale prevale su questo elenco.

## 5. Direzione visuale

### 5.1 Identità
Direzione: **Tropical Luxury / Beach Club**, raffinata e contemporanea, non kitsch né eccessivamente “caraibica”.

Palette iniziale:
- Sabbia: `#F5F1E8`
- Verde petrolio: `#174E49`
- Acqua: `#82B9B0`
- Oro sabbia: `#D5A66D`
- Bianco: `#FFFFFF`

La palette può essere calibrata dopo l'audit per mantenere coerenza con il marchio originale. Non alterare logo o identità senza una motivazione e approvazione.

Font suggeriti:
- Titoli editoriali: Cormorant Garamond
- Testi e navigazione: DM Sans
Usare font locali o Google Fonts con fallback robusti; verificare licenze e performance.

### 5.2 Componenti visivi
- Hero video fullscreen, poster ottimizzato, fallback immagine, overlay per leggibilità.
- Header leggero e menu overlay fullscreen.
- CTA chiare e riconoscibili.
- Fotografie originali grandi e immersive.
- Alternanza ponderata di sezioni chiare/scure.
- Griglie e gallery coerenti.
- Footer completo con contatti e link verificati.
- Animazioni di entrata/transizione discrete; nessuna animazione deve impedire l'accesso ai contenuti.

### 5.3 Homepage: struttura candidata
La struttura finale va confermata dopo audit. Possibili blocchi:
1. Hero video e claim.
2. Intro/identità.
3. Esperienze/aree principali.
4. Gallery.
5. Virtual tour, se esistente e funzionante.
6. Eventi, se confermati.
7. Pet friendly, se confermato.
8. Location e contatti.
9. Footer.

## 6. Architettura tecnica

### 6.1 Modello
PHP nativo multipagina (MPA). Ogni pagina deve essere un endpoint PHP reale, con componenti condivisi inclusi tramite `require`/`include`. Evitare un router SPA o un'applicazione monolitica con contenuti duplicati.

La struttura definitiva deve rispettare il repository esistente. La seguente è una possibile organizzazione, da adattare dopo l'audit:

```text
/
├── index.php
├── .htaccess
├── robots.txt
├── sitemap.xml
├── it/
│   ├── index.php
│   └── [pagine censite].php
├── en/
│   ├── index.php
│   └── [pagine censite].php
├── de/
│   ├── index.php
│   └── [pagine censite].php
├── app/
│   ├── bootstrap.php
│   ├── config/
│   ├── includes/
│   ├── components/
│   ├── data/
│   │   ├── it/
│   │   ├── en/
│   │   └── de/
│   ├── helpers/
│   └── actions/
├── assets/
│   ├── images/
│   ├── videos/
│   ├── icons/
│   └── fonts/
├── css/
│   ├── main.css
│   ├── components.css
│   └── animations.css
├── js/
└── storage/
    └── logs/
```

Non forzare questa struttura se il repository ha convenzioni valide già adottate. Documentare le differenze.

### 6.2 PHP
- PHP 8.2+ come baseline preferita, compatibilità da verificare con hosting effettivo.
- Strict escaping dell'output con `htmlspecialchars` o helper equivalente.
- Validazione server-side.
- Helper per URL, lingua, SEO e sicurezza.
- Configurazioni separate dal markup.
- PDO predisposto per futuro MySQL; usare prepared statements quando il DB sarà introdotto.
- Nessuna credenziale nel repository.
- Non richiedere Composer in produzione.

### 6.3 CSS/Tailwind
Tailwind è ammesso, ma il sito distribuito deve contenere CSS statico già generato. Non usare Tailwind Play CDN in produzione. Se si usa un processo di build durante lo sviluppo, documentarlo e committare/distribuire l'output compilato; il server non deve dover eseguire Node/npm.

CSS custom organizzato e senza conflitti. Evitare fogli enormi o duplicati.

### 6.4 JavaScript
JavaScript Vanilla per menu, gallery, interazioni, validazione client-side e animazioni.
Librerie candidate, da usare solo se utili:
- Swiper per slider;
- Lucide per icone;
- GSAP per motion complesso solo se giustificato;
- Lenis solo se il beneficio è reale e non penalizza accessibilità;
- lightbox solo se necessario.
Fissare versioni CDN, usare `defer` dove appropriato, prevedere fallback e rispettare CSP/integrità quando applicabile.

### 6.5 Multilingua
Lingue: `it`, `en`, `de`.
- URL distinti per lingua, preferibilmente `/it/`, `/en/`, `/de/`.
- Stessa pagina logica disponibile nelle lingue supportate.
- Traduzioni separate dai template.
- `lang`, title, description, canonical, hreflang, OpenGraph coerenti.
- Se una traduzione non è disponibile, non mostrare testo inventato o una pagina vuota: segnalare il contenuto mancante e gestire il fallback secondo decisione approvata.
- Evitare contenuti misti tra lingue.

### 6.6 Prenotazioni e contatti
- Identificare provider e flussi originali durante l'audit.
- CTA “Prenota online” solo se URL/provider è stato verificato e il flusso è realmente disponibile.
- Canale WhatsApp e telefono come alternative, con recapiti verificati.
- Messaggi WhatsApp precompilati possono distinguere piscina, spiaggia e ristorante solo se i servizi sono confermati.
- Non simulare disponibilità, conferme o prenotazioni.
- Non costruire un backend di booking senza requisiti e autorizzazione.

### 6.7 Form
- Validazione server-side.
- Token CSRF per operazioni POST.
- Protezione anti-spam proporzionata.
- Invio via SMTP o sistema mail dell'hosting, da configurare con credenziali esterne al repository.
- Feedback accessibile e gestione errori.
- Non dichiarare il form operativo finché non è stato testato su ambiente configurato.

### 6.8 Cookie e privacy
- Inventariare cookie e tracker effettivamente presenti.
- Gestire consenso e preferenze per categorie appropriate.
- Non caricare tracker non essenziali prima del consenso, quando richiesto.
- Non dichiarare conformità legale automatica: testi, basi giuridiche e configurazione vanno verificati dal titolare/consulente.
- Privacy e cookie policy devono usare contenuti approvati, non testi legali inventati.

## 7. Asset e media

- Scaricare gli asset originali pubblicamente accessibili quando possibile.
- Salvare una copia locale ottimizzata e mantenere un registro con URL fonte e stato.
- Non alterare il contenuto sostanziale delle immagini.
- Organizzare per area/pagina e usare nomi descrittivi.
- Generare WebP/AVIF dove supportato, mantenendo sorgente originale se opportuno.
- Immagini responsive (`srcset`, `sizes`) e `loading="lazy"` per contenuti non above-the-fold.
- Hero video: file ottimizzato, poster, `muted`, `playsinline`, autoplay solo se consentito e senza audio; fallback statico e rispetto di `prefers-reduced-motion`.
- Non scaricare o riutilizzare contenuti protetti se i diritti non sono chiari: registrare il dubbio e chiedere conferma.
- Non usare asset remoti come unica copia se è stato richiesto il download, salvo limiti documentati.

## 8. Accessibilità

Target: buone pratiche WCAG 2.2 AA, senza dichiarare certificazione formale.
- Navigazione completa da tastiera.
- Focus visibile e gestione focus per menu/dialog.
- Menu chiudibile con ESC e ripristino focus.
- Contrasto leggibile.
- Alt text significativi.
- Label e messaggi per form.
- Semantica HTML corretta, landmark e heading gerarchici.
- `prefers-reduced-motion`.
- Video non deve essere l'unico veicolo di informazione.

## 9. SEO e condivisione

- Title e description unici per pagina/lingua.
- Canonical e hreflang verificati.
- OpenGraph e social metadata.
- Sitemap XML aggiornata e robots.txt.
- URL leggibili e redirect coerenti.
- 404 reale e utile.
- Dati strutturati solo quando i dati sono verificati e applicabili.
- Evitare duplicazioni e pagine sottili/placeholder.
- Nessuna promessa di ranking.

## 10. Performance

- Immagini dimensionate e compresse.
- Formati moderni quando compatibili.
- Lazy loading sotto la piega.
- Video hero leggero con poster e fallback.
- Minimizzare JS e richieste esterne.
- Evitare layout shift (dimensioni media esplicite).
- Font con caricamento efficiente.
- Test Lighthouse o strumenti equivalenti, se disponibili.
- Target indicativi da misurare, non garanzie: LCP < 2.5s, CLS < 0.1, INP < 200ms su condizioni di test documentate.

## 11. Sicurezza e hosting

- Hosting non ancora scelto: non presumere provider, versioni o funzionalità disponibili.
- Verificare Apache/PHP e moduli necessari prima del deployment.
- HTTPS in produzione.
- Segreti fuori dalla webroot ove possibile.
- Proteggere `storage`, log, backup e file di configurazione.
- Non esporre stack trace o errori sensibili in produzione.
- Header di sicurezza ragionevoli e compatibili con le integrazioni.
- `.htaccess` solo se Apache è confermato; documentare fallback se necessario.
- No operazioni distruttive Git.
- Non eseguire migrazioni DB senza schema e approvazione.

## 12. Documentazione e tracciamento

Mantenere aggiornati:
- `PROJECT_STATUS.md`: fase corrente, completata, in corso, bloccata, decisioni, test, difetti e approvazioni.
- `PROJECT_DOCUMENTATION.md`: architettura, struttura, componenti, configurazione, traduzioni, asset, integrazioni, sicurezza, deploy.
- `ASSET_INVENTORY.md` o CSV: asset, fonte, destinazione, licenza/diritti, stato.
- `CONTENT_INVENTORY.md`: pagine, sezioni, lingue, testi, CTA, stato verifica.
- `DECISIONS.md`: decisioni approvate e motivazioni.

Non creare duplicati se documenti equivalenti esistono già: aggiornare quelli presenti.

## 13. Fasi e criteri di uscita

### Fase 1 — Audit e inventario
Output: audit repository/sito, mappa pagine, contenuti, funzionalità, integrazioni, asset e rischi.
Exit: tutte le aree raggiungibili censite; limiti e lacune documentati; nessuna supposizione presentata come fatto.

### Fase 2 — Architettura e fondamenta PHP
Output: struttura concordata, bootstrap, helper, layout condivisi, gestione lingua/URL, configurazioni e base sicurezza.
Exit: pagine di prova funzionanti nelle tre lingue; nessuna regressione rispetto al repository; struttura documentata.

### Fase 3 — Design system e shell globale
Output: token design, typography, header, menu overlay, footer, CTA, componenti base, responsive e motion.
Exit: componenti verificati su viewport mobile/tablet/desktop, tastiera e reduced motion.

### Fase 4 — Homepage
Output: homepage completa e integrata con asset e contenuti verificati.
Exit: CTA e link funzionanti; media ottimizzati; tre lingue coerenti; nessun contenuto inventato.

### Fase 5 — Pagine interne
Output: tutte le pagine censite, con componenti coerenti e contenuti verificati.
Exit: ogni pagina raggiungibile, completa e responsive; nessun placeholder o link morto.

### Fase 6 — Funzionalità e integrazioni
Output: prenotazioni, WhatsApp/telefono, form, gallery, mappe, eventi, cookie/consenso e servizi esterni previsti e verificati.
Exit: ogni flusso testato; integrazioni non configurabili segnalate come bloccate, non simulate.

### Fase 7 — QA, hardening e ottimizzazione
Output: test funzionali, responsive, accessibilità, SEO, performance e sicurezza; bugfix.
Exit: nessun difetto bloccante; report test; rischi residui espliciti.

### Fase 8 — Deployment e collaudo
Output: guida deploy, configurazione hosting, checklist pre/post rilascio, backup/rollback e collaudo.
Exit: ambiente target verificato; HTTPS, form e integrazioni testati; rilascio approvato.

## 14. Definition of Done generale

Il progetto è completato solo quando:
- tutte le pagine censite sono presenti nelle lingue previste o le eccezioni sono approvate;
- navigazione, CTA, form e booking conducono a destinazioni reali;
- asset originali sono locali dove possibile e tracciati;
- nessun dato non verificato è pubblicato come fatto;
- mobile, tablet e desktop sono testati;
- tastiera, focus e reduced motion sono verificati;
- SEO tecnico, sicurezza e performance sono stati controllati;
- test e limiti sono documentati;
- istruzioni di configurazione e deploy sono aggiornate;
- l'utente ha approvato il rilascio.

## 15. Protocollo obbligatorio per l'agente

Prima di ogni fase:
1. Leggere questa specifica e `PROJECT_STATUS.md`.
2. Controllare `git status`, branch e modifiche non committate.
3. Non sovrascrivere il lavoro dell'utente.
4. Dichiarare obiettivo, file che intende toccare e rischi.
5. Eseguire solo la fase autorizzata.

Dopo ogni fase:
1. Eseguire test pertinenti.
2. Aggiornare documentazione e status.
3. Lanciare il prompt di verifica corrispondente.
4. Presentare risultati, prove, problemi e file modificati.
5. Fermarsi e attendere approvazione esplicita.

L'approvazione della fase non autorizza automaticamente il rilascio in produzione.
