# Font locali

I font sono distribuiti localmente per evitare richieste a servizi font esterni durante la visita.

- `CormorantGaramond-Latin-VF.woff2`: Cormorant Garamond, subset Latin; licenza SIL Open Font License 1.1 in `OFL-CormorantGaramond.txt`.
- `DMSans-Latin-VF.woff2`: DM Sans, subset Latin; licenza SIL Open Font License 1.1 in `OFL-DMSans.txt`.

Font upstream e licenze consultati il 10 dicembre 2026:

- https://github.com/google/fonts/tree/main/ofl/cormorantgaramond
- https://github.com/google/fonts/tree/main/ofl/dmsans
- https://raw.githubusercontent.com/google/fonts/main/ofl/cormorantgaramond/OFL.txt
- https://raw.githubusercontent.com/google/fonts/main/ofl/dmsans/OFL.txt

Il CSS usa fallback di sistema e `font-display: swap`. Sono presenti i caratteri latini; eventuali alfabeti aggiuntivi richiedono subset ulteriori.
