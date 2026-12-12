# PROMPT FASE 07 — Fase 7 — QA, hardening e ottimizzazione

Leggi la specifica tecnica definitiva, il relativo audit approvato e lo stato del progetto. Questa autorizzazione riguarda **solo la Fase 7**.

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
Esegui un audit completo del sito implementato. Testa tutte le pagine e le lingue, link, CTA, booking, form in modalità sicura, menu, gallery, media, 404, SEO, responsive, tastiera, focus, contrasto e reduced motion. Esegui lint PHP, controlli JS/CSS, test automatici disponibili e Lighthouse o equivalenti se disponibili. Controlla escaping, CSRF, validazione, segreti, directory private, log, header e configurazioni. Ottimizza immagini, font, video, lazy loading, dimensioni e layout shift. Non rimuovere funzionalità per far passare i test. Correggi i difetti trovati, ripeti i test e registra risultati, metriche e limiti. Nessuna dichiarazione di conformità/certificazione non verificata. Aggiorna PROJECT_STATUS.md e PROJECT_DOCUMENTATION.md. Fermati.

## Chiusura obbligatoria
Aggiorna `PROJECT_STATUS.md` e `PROJECT_DOCUMENTATION.md` (o gli equivalenti esistenti). Elenca file creati/modificati, test eseguiti con esito, difetti residui, rischi, decisioni richieste. Non dichiarare PASS senza prove. Attendi la verifica di fase e l'approvazione esplicita dell'utente.
