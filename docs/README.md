# Cayo Blanco — Prompt pack OpenCode / Codex

Pacchetto operativo per il restyling completo del sito Cayo Blanco, da usare in un **workspace/repository già esistente**.

## Contenuto
- `01_documentazione/SPECIFICA_TECNICA_DEFINITIVA.md`: requisiti, architettura, design system, sicurezza, SEO, criteri di accettazione e piano.
- `02_prompt_operativi/00_ANALISI_INIZIALE.md`: analisi del repository e del sito pubblico, sia visiva sia tecnica.
- `02_prompt_operativi/01` … `08`: prompt di implementazione delle otto fasi.
- `03_verifiche_fase/VERIFICA_FASE_01` … `08`: prompt separati da lanciare al termine di ogni fase.

## Ordine d'uso
1. Apri OpenCode/Codex nella root del repository esistente.
2. Leggi `SPECIFICA_TECNICA_DEFINITIVA.md`.
3. Lancia `00_ANALISI_INIZIALE.md`.
4. Esamina il rapporto prodotto e approva esplicitamente l'avvio della Fase 1.
5. Per ogni fase:
   - lancia il prompt di implementazione corrispondente;
   - poi lancia il prompt `VERIFICA_FASE_XX`;
   - correggi tutti i problemi bloccanti e ripeti la verifica;
   - passa alla fase successiva solo dopo approvazione esplicita dell'utente.
6. Non saltare le verifiche anche se Codex dichiara che la fase è completata.

## Workflow a fasi
Il workflow scelto è **una fase alla volta con verifica e approvazione dell'utente prima di proseguire**. Il prompt non autorizza l'agente a iniziare la fase successiva automaticamente.

## Workspace esistente: precauzioni
- Ispezionare prima struttura, branch, stato Git, modifiche non committate, stack e convenzioni.
- Non cancellare, rinominare in massa, sovrascrivere o riformattare file preesistenti senza necessità dimostrata e senza chiedere.
- Non fare `reset --hard`, `clean`, force push, riscritture della history o operazioni distruttive.
- Non creare un nuovo progetto parallelo se il repository esistente è già il progetto.
- Se il repository contiene già una soluzione o decisioni incompatibili con la specifica, fermarsi e proporre un piano di riconciliazione.

## Uso dei prompt di verifica
Ogni prompt di verifica è autonomo. Eseguilo dopo il prompt di implementazione della fase corrispondente. Chiede di controllare il codice e le prove, non di fidarsi del riepilogo dell'agente. La verifica deve riportare PASS / FAIL / BLOCKED per ogni criterio, file coinvolti, test eseguiti e difetti residui.

## Regola fondamentale sui contenuti
Il sito pubblico e le sue risorse devono essere esaminati. Non inventare pagine, servizi, prezzi, orari, recapiti, provider di prenotazione, testi o asset. Se un dato non è verificabile, registrarlo come `DA_VERIFICARE` e non pubblicarlo come fatto.

## Requisiti runtime
Il sito deve essere eseguibile su hosting PHP/Apache tradizionale senza richiedere Node.js, npm o Composer sul server. Eventuali strumenti di build usati in sviluppo devono produrre asset statici già compilati e inclusi nel progetto.
