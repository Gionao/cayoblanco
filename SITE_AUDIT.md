# Site audit — Cayo Blanco

**Data:** 9–10 dicembre 2026  
**Sorgente primaria:** [cayoblanco.it](https://www.cayoblanco.it/) e risorse pubbliche linkate.  
**Metodo:** lettura delle pagine web indicizzate e recupero HTTP in sola lettura di HTML, robots.txt, sitemap, immagini e PDF pubblici. Nessun form o booking è stato inviato.

## 1. Workspace

Root `C:\laragon\www\cayoblanco`. Ci sono cartelle `docs/` con specifica, prompt operativi, verifiche e due PDF; non ci sono sorgenti applicativi, asset applicativi, file di build, dipendenze o configurazione runtime. Git riporta `master`, nessun commit e `?? docs/`. Non assumere che la documentazione non tracciata sia sacrificabile. Nessuno stack preesistente o comportamento software locale da preservare.

## 2. Pagine pubbliche effettivamente censite

La [sitemap index](https://www.cayoblanco.it/sitemap.xml) punta a `pages-sitemap.xml` (Wix; lastmod 18 aprile 2026). Il suo `urlset` contiene: `/servizi`, `/eventi`, `/home`, `/piscina`, `/social`, `/`, `/store`, `/spiaggia`, `/ristorante`, `/contatti`, `/partener`, `/faq`, `/copia-di-ristorante`, `/informazioni`.

La navigazione pubblica aggiunge `/amici-a-4-zampe`, assente dalla sitemap. Il menu presenta inoltre Home, Piscina, Spiaggia, Ristorante, Amici a 4 zampe, Eventi, Chat WhatsApp, Prenota online, Contatti, FAQ e voce “More…”. Privacy e Cookie sono link a Iubenda. La matrice dei contenuti per pagina è in `CONTENT_INVENTORY.md`.

Raggiungibili anche le risorse esterne: provider My-Ticket, menu PrimeOnde, Facebook, Instagram e policy Iubenda. Non risultano versioni EN/DE nel markup pubblico ispezionato.

## 3. Conflitti e lacune del sito originale

- Root e `/home` coesistono in sitemap con canonical distinti; il contenuto editoriale completo della home è stato estratto da `/home`.
- Il link “RISTORANTE” dalla navigazione porta a `/copia-di-ristorante`, pagina con una galleria 1/1 e CTA “MENU DEL GIORNO” verso PrimeOnde. `/ristorante` è la pagina con il testo su ristorante e snack bar. La scelta di pagina e il redirect legacy vanno decisi.
- `/servizi`, `/store` e `/informazioni` non espongono contenuto leggibile significativo; `/social` espone essenzialmente link/etichette social; `/partener` ha un link Noah for Beauty e uno slug errato. Non costruire pagine nuove per replicarle automaticamente.
- L’area pet-friendly è linkata e ricca di indicazioni ma non in sitemap; `/amici-a-4-zampe` non dichiara alternate hreflang nel sorgente esaminato.
- “Virtual Tour” è nominato in Home ma il crawl non ha rivelato un viewer o URL autonomo verificabile.
- Dati prezzo e orario possono cambiare; sitemap lastmod 18/04/2026 e PDF listino marcato Season 2026. Serve conferma prima di trasferire dati nel nuovo sito.

## 4. Audit tecnico e SEO pubblico

- HTML dichiara `lang="it"`, `meta generator="Wix.com Website Builder"`; le pagine hanno canonical propri. `/home` canonica è `https://www.cayoblanco.it/home`.
- Sulle pagine principali sono presenti alternate `it-it` e `x-default`, senza hreflang inglese o tedesco osservato.
- Home contiene 8 meta OpenGraph/Twitter (title, description, URL, site name/type, Twitter card/title/description). Non è stato trovato un blocco JSON-LD nel suo HTML.
- Il markup home carica il widget Iubenda, Sentry browser SDK metadata, Wix Thunderbolt, tag manager Wix e risorse Wix per React 18.3.1, ReactDOM e Lodash. Questi sono componenti del runtime Wix, non dipendenze da trasferire automaticamente nel progetto PHP. Home include un bundle Wix Pro Gallery; FAQ un bundle FAQ Wix.
- Sono presenti riferimenti ai font WOFF2/WOFF/TTF da `static.wixstatic.com/ufonts/`; la famiglia tipografica non è stata identificata con certezza. CSS, JS, media e asset sono serviti anche da `static.wixstatic.com` e `static.parastorage.com`. Il markup include il viewport Wix e stili responsive del builder.
- Robots pubblico consente `/`, disabilita URL `?lightbox=`, indica la sitemap; prevede anche regole per crawler specifici. Non c’è necessità di bypassare restrizioni.
- Cookie effettivamente impostati, richieste runtime di rete e comportamento del banner non sono stati verificati in browser/devtools. Le dichiarazioni dei servizi in Iubenda non provano che tutte le integrazioni elencate siano attive.
- Non individuato un file video mp4/webm/mov nei link del markup ispezionato.

## 5. Funzioni e flussi

- Booking: `https://biglietteria.my-ticket.it/?store=cayoblanco`; link globale e link nelle pagine piscine/spiaggia. La pagina esterna non ha fornito testo estraibile con il metodo corrente; nessun flusso di selezione posto/pagamento/conferma verificato.
- WhatsApp: label in header e numero `+39 392 0167040`; nel markup la query `phone` appare codificata con parentesi angolari, da verificare manualmente.
- Contatti: email `info@cayoblanco.it`, modulo Wix e numero WhatsApp. Sono visibili campi nome/email obbligatori, telefono e oggetto; non è stato inviato.
- Google Maps/Street View: link esterni dalla Home.
- Facebook `CayoBlanco015`, Instagram `cayoblancosottomarina`.
- Menu: `https://www.primeonde.it/menu` dalla copia pagina ristorante.
- Policy Iubenda: privacy `/privacy-policy/55453565`, cookie `/privacy-policy/55453565/cookie-policy`. La policy privacy (ultima modifica dichiarata 16/04/2026) elenca terze parti e finalità inclusi Google Tag Manager, Meta/WhatsApp, Vertigo Media, Wix, Bunny CDN, Google Cloud e Sentry; serve ricontrollare quali script/cookie siano realmente attivi sul sito e quali vadano trasferiti.

## 6. Audit visivo e responsive

Non è stato possibile acquisire screenshot: il browser automation host ha restituito “unavailable”. Sono stati esaminati HTML, titoli, ordine testuale, link e contenuti delle pagine, ma non è corretto dichiarare completato l’audit visuale. Desktop/tablet/mobile, menu overlay, layout, gallery, eventuali slider, banner cookie, tastiera e reduced motion rimangono da ispezionare manualmente prima di una ricostruzione fedele. Wix fornisce stili responsive e viewport meta; questo non prova che ogni breakpoint sia usabile.

## 7. Asset, diritti e fonti

In `audit-staging/` sono presenti 66 immagini Wix (una variante selezionata per ciascun ID media riuscito) e i due PDF linkati nella pagina Eventi. Il censimento ha identificato 67 ID media; una GIF favicon non è stata scaricata dopo un errore temporaneo di rete. URL, pagina fonte, tipo, dimensioni pixel e byte sono in `audit-staging/ASSET_INVENTORY.csv`; riepilogo e diritti in `ASSET_INVENTORY.md`. I PDF scaricati coincidono SHA-256 con le copie in `docs/`. Il riuso va comunque approvato dal titolare. Le varianti Wix duplicate non sono state scaricate separatamente.

## 8. Matrice sintetica

| Funzione | Trovata | Destinazione / stato | Prova di uso |
|---|---|---|---|
| Booking | Sì | My-Ticket, store=cayoblanco | Link verificato, booking non completato |
| WhatsApp | Sì | Numero pubblico | Link/numero visibili, deep-link da controllare |
| Telefono | Numero nel testo | +39 392 0167040 | Nessuna chiamata |
| Email | Sì | info@cayoblanco.it | Nessuna email inviata |
| Modulo contatti | Sì | Wix /contatti | Solo presenza, nessun invio |
| Menu online | Sì | PrimeOnde | Link verificato |
| Maps/Street View | Sì | Google Maps | Link rilevato dalla Home |
| Social | Sì | Facebook/Instagram | Link verificati, feed non testati |
| FAQ | Sì | Wix FAQ | Contenuti estratti |
| Virtual tour | Menzionato | non risolto | Nessun URL/servizio distinto verificato |
| Newsletter | Solo menzionata nella policy | integrazione attiva non provata | Non testata |
| Cookie consent | Policy linkata; banner non verificato | Iubenda dichiarato | Audit visuale da fare |

## 9. Architettura e piano raccomandati

Vedi architettura raccomandata e domande in `DECISIONS.md`. Sintesi: PHP nativo MPA, include condivisi, contenuti separati per lingua, CSS statico e JavaScript Vanilla; asset locali solo dopo approvazione diritti; form e tracker solo con configurazione verificata. Piano: approvare audit/decisioni; completare controllo visuale e validazione contenuti/integrazioni; implementare fondamenta PHP; shell/design system; Home; pagine censite approvate; integrazioni; QA; deployment. Una fase per volta, con approvazione esplicita, come da specifica.

**Nessuna implementazione del restyling eseguita.**
