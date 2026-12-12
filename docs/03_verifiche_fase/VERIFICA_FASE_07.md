# PROMPT VERIFICA FASE 07 — Fase 7 — QA, hardening e ottimizzazione

Agisci come auditor indipendente e non fidarti delle dichiarazioni di completamento dell'agente che ha implementato la fase. Verifica direttamente file, codice e risultati. Non implementare la fase successiva. Puoi correggere solo problemi minori se l'utente ha autorizzato esplicitamente la correzione; altrimenti prepara una lista di remediation.

## Controlli specifici
Esegui QA trasversale: PHP lint, test JS/CSS, link crawl, test responsive, accessibilità da tastiera, reduced motion, SEO, sicurezza e performance. Cerca XSS, output non escaped, POST senza CSRF, segreti esposti, log pubblici, directory sensibili, errori in produzione e dipendenze obsolete. Registra metriche e ambiente di test. Ripeti i test dopo eventuali correzioni.

## Controlli trasversali
- Confronta il risultato con `SPECIFICA_TECNICA_DEFINITIVA.md`, audit e decisioni approvate.
- Controlla `git status` e verifica che non siano stati persi cambiamenti preesistenti.
- Verifica che non siano stati introdotti framework/CMS o requisiti runtime vietati.
- Cerca contenuti inventati, link morti, placeholder e dipendenze non motivate.
- Esegui i test pertinenti e riporta i comandi e gli esiti reali.
- Se un test non è eseguibile, indica esattamente perché: non marcarlo PASS.

## Formato del rapporto
Crea/aggiorna `PHASE_07_VERIFICATION.md` con:
1. **Esito complessivo:** PASS / FAIL / BLOCKED.
2. Tabella criteri: criterio, esito, prova, file/riga o URL.
3. Test eseguiti: comando, ambiente, risultato.
4. Difetti bloccanti e non bloccanti.
5. Requisiti non verificabili e motivo.
6. File modificati rispetto allo stato iniziale.
7. Rischi e raccomandazioni.
8. Decisione richiesta all'utente.

## Regola di passaggio
- PASS solo se tutti i criteri obbligatori sono dimostrati.
- FAIL se esistono difetti correggibili o requisiti non rispettati.
- BLOCKED se mancano accessi, dati o ambiente necessari.
- Non passare automaticamente alla fase successiva.
- Concludi chiedendo all'utente se approva la fase o vuole correggere i punti elencati.
