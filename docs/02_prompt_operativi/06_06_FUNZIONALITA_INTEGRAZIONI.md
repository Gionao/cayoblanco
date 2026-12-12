# PROMPT FASE 06 — Fase 6 — Funzionalità e integrazioni

Leggi la specifica tecnica definitiva, il relativo audit approvato e lo stato del progetto. Questa autorizzazione riguarda **solo la Fase 6**.

## Regole comuni obbligatorie
- Controlla `git status`, branch e modifiche non committate prima di agire.
- Non sovrascrivere il lavoro preesistente o dell'utente.
- Non eseguire operazioni Git distruttive, non fare commit/push senza richiesta.
- Non inventare contenuti, prezzi, orari, contatti, asset o servizi.
- Nessuna tecnologia vietata: PHP nativo MPA, HTML/CSS, Tailwind con CSS statico, JavaScript Vanilla.
- Nessun framework/CMS, nessun requisito Node/npm/Composer a runtime.
- Rispetta multilingua IT/EN/DE, mobile-first e direzione Tropical Luxury.
- Ogni funzionalità dichiarata completata deve avere una prova di test.
- Se un prerequisito manca, segnala BLOCKED e chiedi chiarimenti; non aggirare il problema.
- Non iniziare la fase successiva.

## Obiettivo e attività
Implementa i flussi approvati: prenotazione online tramite provider verificato, WhatsApp/telefono, form contatti, gallery/lightbox, mappe, eventi, newsletter o altri servizi solo se realmente presenti e approvati. Non simulare booking, disponibilità o conferme. Per i form implementa validazione server-side, CSRF, anti-spam ragionevole e gestione errori; l'invio email richiede configurazione SMTP/hosting esterna e non deve contenere segreti nel repository. Cookie consent: inventaria tracker reali e blocca gli script non essenziali prima del consenso quando richiesto. Verifica ogni flusso in ambiente test senza inviare comunicazioni reali. Se manca una credenziale o un provider, documenta BLOCKED e non dichiarare completato. Aggiorna documentazione e fermati.

## Chiusura obbligatoria
Aggiorna `PROJECT_STATUS.md` e `PROJECT_DOCUMENTATION.md` (o gli equivalenti esistenti). Elenca file creati/modificati, test eseguiti con esito, difetti residui, rischi, decisioni richieste. Non dichiarare PASS senza prove. Attendi la verifica di fase e l'approvazione esplicita dell'utente.
