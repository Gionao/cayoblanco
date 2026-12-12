# Verifica Fase 01 — Audit e inventario

**Data verifica:** 10 dicembre 2026  
**Esito complessivo:** **BLOCKED**  
**Ambito:** verifica documentale e tecnica della Fase 1; nessuna attività della Fase 2.

## 1. Esito criteri

| Criterio | Esito | Prova | File / URL |
|---|---|---|---|
| Audit del repository e stato Git | PASS | `git status -sb` mostra `master`, nessun commit e solo file non tracciati; la scansione non trova file applicativi o runtime. La documentazione utente in `docs/` resta non tracciata e non è stata sovrascritta. | Workspace; `PROJECT_STATUS.md` |
| Inventario sitemap e pagine pubbliche | PASS | Sitemap index e `pages-sitemap.xml` leggibili in PowerShell; 14 URL sitemap. Verificati anche la pagina `/amici-a-4-zampe` fuori sitemap e gli endpoint `robots.txt`. Controllo HTTP ripetuto: 15 pagine HTML, robots e due sitemap rispondono 200. | `CONTENT_INVENTORY.md`; `SITE_AUDIT.md`; `https://www.cayoblanco.it/sitemap.xml`; `https://www.cayoblanco.it/pages-sitemap.xml` |
| Lingue e metadati SEO | PASS con limite | HTML delle pagine principali dichiara italiano, hreflang `it-it` e `x-default`; nessuna versione EN/DE trovata. Home presenta canonical, 8 tag OpenGraph/Twitter e nessun JSON-LD nel markup esaminato. I metadati non sono stati rilevati per ogni singola pagina né con un crawler browser completo. | `SITE_AUDIT.md`; `CONTENT_INVENTORY.md`; `https://www.cayoblanco.it/home` |
| Contenuti, navigazione e CTA | PASS per il censimento statico | Home, aree, ristorante, area cani, eventi, FAQ, contatti e pagine residuali sono registrati. È documentata la discrepanza tra `/ristorante` e `/copia-di-ristorante`. | `CONTENT_INVENTORY.md`; sito ufficiale |
| Flusso di booking esterno | BLOCKED | Link al provider e parametro `store=cayoblanco` confermati. L’apertura del provider My-Ticket non ha restituito contenuto leggibile via web tool; disponibilità e avanzamento del flusso non provati. Nessun booking inviato. | `INTEGRATIONS_INVENTORY.md`; `https://biglietteria.my-ticket.it/?store=cayoblanco` |
| Modulo contatti e comunicazioni | PASS per presenza; invio non provato | Pagina e campi del modulo rilevati; email e numero pubblici censiti. Nessun dato immesso e nessun invio, come richiesto. Il testo di successo nell’HTML non è prova di consegna. | `INTEGRATIONS_INVENTORY.md`; `https://www.cayoblanco.it/contatti` |
| Integrazioni, policy e asset collegati | PASS per inventario; funzionamento parziale | URL My-Ticket, WhatsApp, PrimeOnde, Google Maps, Facebook, Instagram e Iubenda registrati. La policy Iubenda è stata letta; non tutti i servizi dichiarati sono stati confermati come richieste attive. | `INTEGRATIONS_INVENTORY.md`; `SITE_AUDIT.md` |
| URL fonte e metadati asset | PASS con un’eccezione registrata | CSV con 69 righe: 68 download riusciti (66 immagini + 2 PDF) e una GIF favicon fallita. Tutte le 66 immagini hanno dimensioni pixel; tutti i download riusciti hanno percorso locale, formato, byte, URL e pagina fonte. Diritti marcati da verificare. | `ASSET_INVENTORY.md`; `audit-staging/ASSET_INVENTORY.csv` |
| Integrità e non sovrascrittura asset | PASS | Zero percorsi locali mancanti fra i record scaricati; i due PDF scaricati hanno SHA-256 uguale alle copie preesistenti. I PDF esistenti in `docs/` non sono stati modificati. Un solo errore registrato per la variante GIF. | CSV asset; PDF in `docs/` e `audit-staging/` |
| Audit visuale e responsive | BLOCKED | Il browser automation host non è disponibile; non è stato possibile acquisire screenshot o verificare breakpoint, menu, gallery, banner cookie, tastiera o reduced motion. HTML e CSS Wix non sono prova di resa visuale corretta. | `SITE_AUDIT.md`; limite di accesso documentato |
| Nessuna implementazione del restyling | PASS | Scansione del workspace: zero `.php`, `.html`, `.css`, `.js`, `composer.json` o `package.json`. Nessun framework o requisito runtime aggiunto. | Workspace; `PROJECT_DOCUMENTATION.md` |
| Architettura e decisioni richieste | PASS come proposta | Proposta coerente con la specifica: PHP nativo MPA, contenuti separati IT/EN/DE, CSS statico e JS Vanilla. Hosting, traduzioni, pagine residuali, dati stagione, diritti e integrazioni restano decisioni da approvare. | `DECISIONS.md`; `PROJECT_DOCUMENTATION.md` |

## 2. Test e controlli eseguiti

Non esistono test applicativi eseguibili: il repository non contiene codice o progetto runtime. Sono state eseguite verifiche di audit e integrità:

| Comando / controllo | Ambiente | Esito reale |
|---|---|---|
| `git status -sb`; `git branch --show-current` | PowerShell, `C:\laragon\www\cayoblanco` | `## No commits yet on master`; branch `master`; file documentali e staging non tracciati. |
| `Invoke-WebRequest` per `/`, `/home`, `/piscina`, `/spiaggia`, `/ristorante`, `/copia-di-ristorante`, `/amici-a-4-zampe`, `/eventi`, `/contatti`, `/faq`, `/servizi`, `/social`, `/store`, `/partener`, `/informazioni`, `/robots.txt`, `/sitemap.xml`, `/pages-sitemap.xml` | PowerShell, HTTPS pubblico | Tutte le 18 richieste hanno restituito HTTP 200 durante il controllo del 10/12/2026. |
| `Import-Csv audit-staging/ASSET_INVENTORY.csv` + verifica `Test-Path` | PowerShell, workspace | 69 righe; 68 scaricati, 1 fallito; nessun file locale mancante per i download registrati; 66 immagini con larghezza e altezza pixel. |
| `Get-FileHash -Algorithm SHA256` sui PDF originali e scaricati | PowerShell, workspace | Planimetria: `D02EA08821A74142CEB8857C1485CA03D4BA6821693F02AFF87FD25185254091`, corrispondente. Listino: `2A705A78A0A0B07198F1E2FF702CC23F27D4C69FE92E35E7521CB29158AD3718`, corrispondente. |
| Scansione estensioni applicative/runtime | PowerShell, workspace | Zero file `.php`, `.html`, `.css`, `.js`, `composer.json`, `package.json`. |

## 3. Difetti e remediation

### Bloccanti per una verifica completa

1. **Verifica visiva non disponibile:** acquisire screenshot desktop/tablet/mobile, menu, gallery e consenso cookie quando sarà disponibile un browser controllabile.
2. **Booking non verificato end-to-end:** controllare manualmente la destinazione My-Ticket e i passaggi pubblici senza acquistare né inviare prenotazioni.

### Non bloccanti per la correttezza dell’inventario, ma da risolvere prima del rilascio

- La GIF favicon non è stata scaricata dopo un errore temporaneo; mantenere lo stato registrato o riprovare in una successiva sessione di audit.
- Diritti su fotografie/logo/PDF, testi legali, traduzioni, prezzi/orari della prossima stagione, SMTP/hosting e tracker effettivi richiedono conferma del titolare.
- La query del link WhatsApp va controllata su browser reale; l’HTML estratto contiene caratteri angolari codificati nel parametro del numero.
- Decidere la pagina ristorante canonica e l’eventuale mantenimento/redirect delle pagine sitemap prive di contenuto.

## 4. Elementi non verificabili

- Layout visuale e responsive, accessibilità da tastiera, reduced motion e banner/persistenza consenso cookie: host browser indisponibile.
- Scelta data/posto, disponibilità e conferma booking: My-Ticket senza contenuto leggibile via estrazione web.
- Consegna del modulo email: non inviato, nessuna configurazione di hosting/SMTP disponibile.
- Richieste runtime e cookie realmente impostati: nessun browser/devtools controllabile; la policy Iubenda elenca fornitori ma non prova che siano tutti attivi.
- Diritti di riuso e contenuti approvati per la nuova stagione: informazioni non pubbliche/verificabili.
- Una versione EN/DE pubblica non è stata trovata; non si può dedurre che non esista dietro a funzioni non visibili o pagine private, che non sono state cercate né aggirate.

## 5. File prodotti e stato Git

I deliverable della Fase 1 presenti nel workspace sono `SITE_AUDIT.md`, `CONTENT_INVENTORY.md`, `ASSET_INVENTORY.md`, `INTEGRATIONS_INVENTORY.md`, `DECISIONS.md`, `PROJECT_STATUS.md`, `PROJECT_DOCUMENTATION.md`, `PHASE_01_VERIFICATION.md` e `audit-staging/` con asset/CSV. I file originari in `docs/` sono rimasti intatti. `git status -sb` li mostra non tracciati perché la repository non ha commit iniziali; non è stato fatto alcun commit o reset.

## 6. Esito e decisione richiesta

**Esito: BLOCKED** per i due controlli mancanti di verifica visuale e di visibilità del booking. La documentazione e gli asset censiti sono verificabili, ma il prompt richiede di non dichiarare PASS quando mancano accessi o prove.

Chiedo di indicare se vuoi considerare la Fase 1 approvata con questi limiti documentati, oppure se preferisci completare prima i controlli visuale e My-Ticket quando sarà disponibile un browser. In ogni caso non avvio la Fase 2 senza approvazione esplicita.
