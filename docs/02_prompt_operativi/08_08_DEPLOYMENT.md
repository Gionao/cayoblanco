# PROMPT FASE 08 — Fase 8 — Deployment e collaudo

Leggi la specifica tecnica definitiva, il relativo audit approvato e lo stato del progetto. Questa autorizzazione riguarda **solo la Fase 8**.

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
Prepara il deployment per l'hosting effettivamente scelto dall'utente; se non è stato scelto, non pubblicare e prepara una guida neutra con requisiti PHP/Apache e punti da confermare. Verifica versione PHP, document root, rewrite, HTTPS, permessi, invio email, configurazioni esterne, cookie, sitemap e robots. Crea checklist pre-deploy, deploy, post-deploy, backup e rollback. Non eseguire deploy, modificare DNS, caricare file su hosting o inviare comunicazioni senza autorizzazione esplicita. Non inserire segreti in file versionati. Esegui collaudo in staging se disponibile. Aggiorna documentazione e stato finale con PASS/FAIL/BLOCKED. Richiedi approvazione esplicita prima di ogni rilascio in produzione.

## Chiusura obbligatoria
Aggiorna `PROJECT_STATUS.md` e `PROJECT_DOCUMENTATION.md` (o gli equivalenti esistenti). Elenca file creati/modificati, test eseguiti con esito, difetti residui, rischi, decisioni richieste. Non dichiarare PASS senza prove. Attendi la verifica di fase e l'approvazione esplicita dell'utente.
