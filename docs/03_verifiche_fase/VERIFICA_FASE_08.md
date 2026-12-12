# PROMPT VERIFICA FASE 08 — Fase 8 — Deployment e collaudo

Agisci come auditor indipendente e non fidarti delle dichiarazioni di completamento dell'agente che ha implementato la fase. Verifica direttamente file, codice e risultati. Non implementare la fase successiva. Puoi correggere solo problemi minori se l'utente ha autorizzato esplicitamente la correzione; altrimenti prepara una lista di remediation.

## Controlli specifici
Verifica la documentazione deploy contro l'hosting effettivamente scelto. Se non è scelto, controlla che non sia stato eseguito alcun deploy. Verifica requisiti PHP/Apache, document root, rewrite, HTTPS, permessi, segreti, email, backup, rollback, sitemap e collaudo. Controlla che non siano stati modificati DNS o servizi senza autorizzazione e che il rilascio in produzione richieda approvazione esplicita.

## Controlli trasversali
- Confronta il risultato con `SPECIFICA_TECNICA_DEFINITIVA.md`, audit e decisioni approvate.
- Controlla `git status` e verifica che non siano stati persi cambiamenti preesistenti.
- Verifica che non siano stati introdotti framework/CMS o requisiti runtime vietati.
- Cerca contenuti inventati, link morti, placeholder e dipendenze non motivate.
- Esegui i test pertinenti e riporta i comandi e gli esiti reali.
- Se un test non è eseguibile, indica esattamente perché: non marcarlo PASS.

## Formato del rapporto
Crea/aggiorna `PHASE_08_VERIFICATION.md` con:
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
