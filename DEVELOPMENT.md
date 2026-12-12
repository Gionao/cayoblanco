# Avvio locale — Cayo Blanco

La Fase 2 fornisce una base PHP nativa senza dipendenze esterne. In questo workspace è disponibile PHP CLI 8.1.10 tramite Laragon; la specifica raccomanda PHP 8.2 o superiore per l’ambiente finale. Il codice della base è mantenuto compatibile con PHP 8.1 per poterlo controllare localmente, ma la versione target va confermata con l’hosting.

## Server di sviluppo

Da PowerShell nella root del progetto:

```powershell
& 'C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe' -S 127.0.0.1:8080 -t .
```

Apri `http://127.0.0.1:8080/it/`, `/en/` o `/de/`. La root `/` inoltra temporaneamente a `/it/`. Le tre pagine sono prove tecniche marcate `noindex`; non sono homepage pubblicabili e non contengono i testi del sito.

## Configurazione opzionale

- `APP_BASE_PATH`: prefisso URL se l’app viene servita da una sottocartella, ad esempio `/cayoblanco`.
- `APP_CANONICAL_ORIGIN`: origine HTTP(S) pubblica approvata, solo schema e host (eventuale porta), ad esempio `https://www.example.it`. Senza questa variabile non vengono emessi canonical assoluti, `hreflang` assoluti o `og:url`.

Non mettere segreti o credenziali nel repository. In questa fase non esistono form, invio email o collegamento database.

## Controlli

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & 'C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe' -l $_.FullName }
& 'C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe' tests/smoke.php
```

Il server integrato PHP è solo per sviluppo. In hosting usare il web server PHP configurato dal provider e impostare `APP_CANONICAL_ORIGIN` al dominio approvato. Non è stato aggiunto `.htaccess`: il deployment/hosting non è stato scelto e le URL di prova funzionano come directory con `index.php`.
