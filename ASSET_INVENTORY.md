# Asset inventory — Cayo Blanco

I file scaricati sono in [audit-staging](audit-staging/). L’elenco riga per riga, con URL fonte, pagina di provenienza, formato, dimensione del file locale, stato e nota sui diritti, è in [ASSET_INVENTORY.csv](audit-staging/ASSET_INVENTORY.csv).

## Risultato

- Censiti 67 ID media Wix distinti sulle 15 pagine pubbliche esaminate. Scaricate 66 immagini (54 JPEG, 10 PNG, 2 GIF) e selezionata una sola variante per ID, con preferenza per una variante fino a 2400 px. Una variante GIF (favicon animata) ha restituito un errore temporaneo di rete; fonte e stato sono indicati nel CSV. Le righe immagine includono larghezza/altezza pixel rilevate localmente e dimensione file. Gli asset scaricati occupano circa 23,8 MB insieme ai PDF e al CSV.
- Scaricati dalla pagina Eventi `CAYO BLANCO_PIANTINA TAVOLI` e `CAYO BLANCO_LISTINO BOTTIGLIE` (PDF). Entrambi coincidono byte per byte con i PDF già presenti in `docs/`: SHA-256 rispettivamente `D02EA08821A74142CEB8857C1485CA03D4BA6821693F02AFF87FD25185254091` e `2A705A78A0A0B07198F1E2FF702CC23F27D4C69FE92E35E7521CB29158AD3718`.
- Il PDF del listino dichiara “Cayo Blanco Season 2026”; non riutilizzarlo come listino corrente senza conferma.
- Marchio/logo osservato in HTML Wix: `Logo-02-01_edited.png`; favicon GIF e icone social sono pubblici. Non tutti gli elementi di interfaccia / script del builder sono asset da migrare.
- Non è stato individuato un file video hero (`mp4`, `webm` o `mov`) nei riferimenti grezzi ricercati. Il blocco Virtual Tour non è stato recuperato come file video locale.
- Font locali o nomi/licenze specifiche non sono stati verificati. La pagina usa risorse Wix; controllare i font effettivamente caricati e la licenza prima di scegliere sostituti.

## Diritti e impiego

La pubblicazione del sito rende i file scaricabili, ma non prova da sola la titolarità o l’autorizzazione al riuso nel restyling. Il 10 dicembre 2026 l’utente ha chiesto di inserire nella homepage le fotografie di staging: questo autorizza l’impiego nel progetto delle sei immagini elencate sotto, ma non costituisce una verifica indipendente della titolarità. Le altre foto restano in staging e non sono integrate.

## Asset aggiunto per la homepage

- `assets/videos/hero.mp4` — fornito dall’utente il 10 dicembre 2026 per la hero. MP4, 360×640, 15,04 s, H.264 (video) + AAC (audio), 851.592 byte; SHA-256 `186466DA5DDB0F8DFC8DE79394E4C61A3F7A0252B7E0A3EAA5F89B6455A0842D`.
- Il player lo avvia silenziato e inline, con controllo pausa/ripresa; la preferenza di sistema per movimento ridotto disabilita la riproduzione automatica.
- Il file è stato fornito direttamente per questo progetto; provenienza/diritti oltre alla fornitura non sono verificati. Le foto in staging restano escluse finché il titolare non conferma il riuso.
- Foto integrate nella gallery Home, ottimizzate localmente da asset originali `/home` (dimensioni originali 1736×1158; output 1400×934, JPEG qualità 84; totale circa 1,45 MiB):
  - `assets/images/home/beach-path.jpg` ← `2fcda2_21d8b48133bf43dab3ba0b64a637fcca~mv2.jpg.jpg`
  - `assets/images/home/pool-seaside.jpg` ← `2fcda2_2498ac4a7a874ceea34ccbaa1fec1e8b~mv2.jpg.jpg`
  - `assets/images/home/restaurant.jpg` ← `2fcda2_4c7da2868d3c48ee9a5fb9e29888b0dd~mv2.jpg.jpg`
  - `assets/images/home/hammock.jpg` ← `2fcda2_19eccfb375054035ada1e1286170361d~mv2.jpg.jpg`
  - `assets/images/home/beach-lounge.jpg` ← `2fcda2_50fa5aa24c124136a20342496f3356b3~mv2.jpg.jpg`
  - `assets/images/home/entrance.jpg` ← `2fcda2_e3c1c0a024054e7c9bc4e2b1ad6d92da~mv2.jpg.jpg`
