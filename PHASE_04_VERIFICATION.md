# Verifica Fase 4 — Homepage

**Data:** 10 dicembre 2026  
**Branch:** `master`; nessun commit iniziale. I file precedenti erano già non tracciati nelle fasi precedenti.  
**Esito complessivo:** **BLOCKED** — homepage IT/EN/DE e gallery implementate; la nuova versione con gallery non è ancora stata verificata visivamente e il flusso My-Ticket non è stato collaudato end-to-end.

## Criteri e prove

| Criterio | Esito | Prova |
|---|---|---|
| Homepage integrata e localizzata | PASS statico/HTTP | `app/pages/home_content.php`; copie separate in `app/data/{it,en,de}/home.php`; HTTP 200 in tutte le route. |
| Hero video locale, muted, inline | PASS statico/HTTP; playback BLOCKED | `assets/videos/hero.mp4`, 851.592 byte e HTTP `video/mp4` 200. Analisi file: MP4 H.264/AAC, 15,04 s, verticale 360×640. Player muta il media, rispetta reduced motion e ha comando pausa/ripresa. La riproduzione non è stata testata in modo indipendente. |
| Fallback per autoplay/video non disponibile | PASS statico; resa da ricontrollare | Fondo CSS basato sulla palette Fase 3 resta visibile quando il video non parte o reduced motion è attivo. |
| Gallery con asset della Home originale | PASS statico/HTTP | Sei immagini selezionate in `audit-staging/ASSET_INVENTORY.csv`, ottimizzate e copiate in `assets/images/home/`. L’utente ha chiesto esplicitamente di inserirle nella homepage il 10 dicembre 2026. Gli originali sono rimasti intatti. |
| Alt text localizzato e caricamento immagini | PASS statico | Ogni immagine ha `alt` IT/EN/DE, `loading="lazy"`, `decoding="async"` e dimensioni esplicite nel template `home_content.php`. |
| Contenuti IT/EN/DE non inventati | PASS statico | Copie basate sui fatti censiti; nessun prezzo/orario stagionale. Virtual Tour escluso perché non ha destinazione verificata. |
| CTA | PASS destinazioni / booking E2E non testato | My-Ticket usa l’URL già presente nell’inventario; email e telefono corrispondono ai contatti pubblici censiti. La prenotazione non è stata inviata. |
| Responsive e accessibilità | PARZIALE/BLOCKED | CSS mobile-first, immagini responsive, alt text e controllo movimento presenti. L’utente ha riferito che il controllo manuale della versione precedente alla gallery sembra corretto e ha confermato che il video verticale a destra su desktop è accettabile temporaneamente. La versione aggiornata con gallery non è stata controllata manualmente; screenshot/viewport e playback restano non disponibili via CUA. |
| SEO/pubblicazione | PARZIALE | `noindex, nofollow` conservato; canonical/hreflang assoluti non sono emessi senza `APP_CANONICAL_ORIGIN`. |
| Stack/runtime | PASS statico | PHP MPA, HTML/CSS e JS Vanilla; nessun framework o runtime Node/Composer introdotto. |

## Test eseguiti

| Comando/azione | Ambiente | Esito |
|---|---|---|
| `php tests/smoke.php` | PHP Laragon 8.1.10 | PASS: tre lingue, hero, 4 aree, 6 immagini, CTA, video e file gallery. |
| `php tests/config_smoke.php` | PHP Laragon 8.1.10 | PASS: base path, canonical configurato, hreflang. |
| `php -l` su tutti i file PHP | PHP Laragon 8.1.10 | PASS, tutti senza errori sintattici. |
| `node --check assets/js/home-video.js` e `node --check assets/js/menu.js` | Node locale | PASS, sintassi valida; Node non è richiesto a runtime. |
| Server temporaneo e richieste HTTP | `127.0.0.1:8089` | PASS: route IT/EN/DE, CSS, JS e MP4 HTTP 200; server fermato dopo i controlli. |
| Inventario immagini e ottimizzazione | PowerShell/System.Drawing | PASS: 6 output JPEG locali 1400×934, qualità 84; totale circa 1,45 MiB. File originali di staging non modificati. |
| Browser viewport, interazione video e nuova gallery | Browser locale | BLOCKED: automazione browser indisponibile; Chrome è usato manualmente dall’utente. Il feedback utente sulla versione precedente è registrato separatamente e non viene esteso alla gallery appena aggiunta. |

## Difetti e verifiche mancanti

**Bloccanti per una verifica indipendente completa:** controllare la nuova gallery e i viewport mobile/tablet/desktop, provare playback/pausa/ripresa e reduced motion, verificare contrasto/overflow sui frame reali. Confermare anche che la destinazione My-Ticket consenta il flusso desiderato.

**Limite media osservato:** il video sorgente è verticale a 360×640; su desktop è un pannello verticale a destra, come l’utente ha confermato essere accettabile in via temporanea. Le sei foto sono ridotte a output da 1400×934; gli alt descrivono gli elementi osservati.

## Requisiti non verificabili

- Resa visiva della gallery dopo il suo inserimento e misure dei viewport.
- Playback effettivo su browser, blocco autoplay, pausa/ripresa e cambio della preferenza motion.
- Booking My-Ticket end-to-end e comportamento degli URL in ambiente pubblico.

La sessione Chrome risultava sotto input utente durante il precedente tentativo CUA e non è stata forzata. L’utente ha successivamente svolto controlli manuali sulla pagina prima dell’inserimento gallery e ha riferito che sembrava funzionare; la nuova gallery richiede un controllo dopo aggiornamento.

## File modificati o aggiunti in Fase 4

- Modificati: `app/includes/layout.php`, `app/pages/home.php`, `app/data/it/home.php`, `app/data/en/home.php`, `app/data/de/home.php`, `app/pages/home_content.php`, `assets/css/home.css`, `assets/js/home-video.js`, `tests/smoke.php`, `ASSET_INVENTORY.md`, `PROJECT_STATUS.md`, `PROJECT_DOCUMENTATION.md`, `PHASE_04_VERIFICATION.md`.
- Aggiunte copie ottimizzate: `assets/images/home/beach-path.jpg`, `pool-seaside.jpg`, `restaurant.jpg`, `hammock.jpg`, `beach-lounge.jpg`, `entrance.jpg`.
- Video fornito dall’utente: `assets/videos/hero.mp4`.
- I file originali in staging non sono stati eliminati o modificati; nessuna operazione Git distruttiva/commit effettuata.

## Rischi e raccomandazioni

- L’utente ha autorizzato l’inserimento delle sei immagini; questa è un’autorizzazione d’uso nel progetto e non una verifica indipendente della titolarità. L’autorizzazione è documentata in `ASSET_INVENTORY.md`.
- Prezzi e orari non sono stati aggiunti perché stagionali; Virtual Tour e WhatsApp sono esclusi per destinazione/flusso non sufficientemente verificato.
- La pagina resta `noindex`; l’indicizzazione va attivata dopo convalida contenuti, dominio canonico e controlli pre-release.

## Decisione richiesta

Controlla la nuova gallery e la pagina aggiornata ai viewport che stai usando; il tuo feedback manuale sul video verticale è registrato. Vuoi approvare la Fase 4 oppure correggere la gallery o il layout? La Fase 5 non è iniziata.
