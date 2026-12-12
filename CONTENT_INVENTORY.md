# Content inventory — Cayo Blanco

Data rilevazione: 9 dicembre 2026. Le pagine sono state lette tramite il sito pubblico e, dove raggiungibile, tramite HTML e sitemap. Il testo e i prezzi sono contenuti dinamici del sito: non vanno considerati automaticamente aggiornati per una nuova stagione.

## Pagine e contenuti

| URL | Lingua | Presenza | Contenuto osservato | CTA / destinazioni |
|---|---|---|---|---|
| [/] (homepage root) | IT | In sitemap; canonical root | Nel testo estratto emergono soprattutto menu e footer; distinta da `/home` | Booking, WhatsApp, navigazione, social, policy |
| [/home](https://www.cayoblanco.it/home) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Presentazione stabilimento, zona San Felice, spiaggia, bamboo, sport/eventi/pet, blocco “Virtual Tour” con “Piscina e Ristorante” e “Spiaggia” | Booking My-Ticket, WhatsApp, Google Maps/Street View, navigazione |
| [/piscina](https://www.cayoblanco.it/piscina) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Piscina con idromassaggio; ingresso/lettino e ombrellone; servizi docce, bagni, lounge, aperitivo, Wi-Fi | “Prenota online” verso My-Ticket |
| [/spiaggia](https://www.cayoblanco.it/spiaggia) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Attrezzature, servizi, lounge, Wi-Fi e docce; prezzi per giorno feriale/festivo | “Prenota online” verso My-Ticket |
| [/ristorante](https://www.cayoblanco.it/ristorante) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Ristorante, asporto, orario dichiarato 12–15; snack bar, colazioni dalle 8, piadine/toast/panini/pizza | Nessun flusso booking del ristorante identificato |
| [/copia-di-ristorante](https://www.cayoblanco.it/copia-di-ristorante) | IT | In sitemap; `hreflang` `it-it`, `x-default`; raggiunta dal menu | Pagina distinta e quasi priva di testo: galleria, “Menu del giorno” e link PrimeOnde | Menu giornaliero: `https://www.primeonde.it/menu` |
| [/amici-a-4-zampe](https://www.cayoblanco.it/amici-a-4-zampe) | IT | Pubblica e linkata dal menu; non nella sitemap | Accesso cani al guinzaglio in tutte le aree tranne piscina; spiaggia attrezzata e accesso libero al mare | CTA non rilevata |
| [/eventi](https://www.cayoblanco.it/eventi) | IT | In sitemap; `hreflang` `it-it`, `x-default` | DJ set nei weekend; eventi gratuiti, solo maggiorenni; documenti “Piantina Tavoli” e “Lista Cambusa” | PDF pubblici linkati in pagina |
| [/contatti](https://www.cayoblanco.it/contatti) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Email, WhatsApp e modulo. Campi rilevati: nome/email obbligatori, telefono e oggetto; testo “messaggio inviato” rilevato nell’HTML, non verificato con invio | `mailto`, WhatsApp, modulo; non inviato |
| [/faq](https://www.cayoblanco.it/faq) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Orari e prezzi; FAQ sul parcheggio moto e riferimento al parcheggio “Dal Padoan” | Ricerca FAQ |
| [/servizi](https://www.cayoblanco.it/servizi) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Nessun contenuto specifico oltre alla shell condivisa rilevato | Menu e CTA globali |
| [/social](https://www.cayoblanco.it/social) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Etichette Facebook e Instagram; nessuna sezione editoriale leggibile | Facebook, Instagram |
| [/store](https://www.cayoblanco.it/store) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Nessun contenuto specifico rilevato | Menu e CTA globali |
| [/partener](https://www.cayoblanco.it/partener) | IT | In sitemap; slug scritto “partener”; `hreflang` `it-it`, `x-default` | Pagina Partner/collaborazioni; il testo estratto non mostra contenuti; link esterno Noah for Beauty | `http://www.noahforbeauty.com`, Facebook Noah for Beauty |
| [/informazioni](https://www.cayoblanco.it/informazioni) | IT | In sitemap; `hreflang` `it-it`, `x-default` | Solo “CLICCA qui” rilevato; scopo e destinazione da chiarire | Link non ricostruito dal testo estratto |
| Privacy e Cookie | IT | Link esterni dal footer | Policy Iubenda. La privacy policy è intestata a “Il Girasole S.r.l.”, espone `info@cayoblanco.it`; ultima modifica indicata 16 aprile 2026 | Iubenda |

## Lingue

Le pagine principali dichiarano `lang="it"` e alternate `it-it`/`x-default`. Non è stata trovata una versione EN o DE né un selettore lingua. La pagina `/amici-a-4-zampe` non dichiara hreflang nei tag ispezionati. Le lingue IT/EN/DE nella specifica sono un requisito di progetto, non una traduzione già disponibile nel sito originale.

## Dati variabili e incongruenze da non pubblicare senza conferma

- Spiaggia: 7 euro per pezzo nei feriali, 9 euro nel fine settimana/festivi.
- Piscina: 14 euro/persona feriali, 18 euro/persona fine settimana/festivi; ombrellone 7/9 euro.
- FAQ orari: feriali 8:30–20:00; sabato/domenica/festivi 8:00–20:00. Ristorante dichiara 12:00–15:00 e snack bar dalle 8:00.
- I prezzi e gli orari sono stagionali e la sitemap riporta lastmod 18 aprile 2026. Confermare i dati della stagione di rilancio.
- `/` e `/home` sono entrambe in sitemap e hanno canonical distinte; la home testuale completa è `/home`, ma la navigazione “HOME” è linkata a `/home` mentre il dominio root è anch’esso raggiungibile.
- La voce menu “RISTORANTE” punta a `/copia-di-ristorante`, non alla pagina descrittiva `/ristorante`.
- “Virtual Tour” compare come blocco/ancora nella Home; non è stata censita una pagina autonoma né una CTA funzionante identificabile.
- La sitemap contiene `/servizi`, `/social`, `/store`, `/partener`, `/informazioni` con contenuto scarso o non rilevato; la pagina cani, invece, non è in sitemap.

## Esito implementazione Fase 5 (12 dicembre 2026)

Implementate in IT/EN/DE: Spiaggia, Piscina, Ristorante, Amici a quattro zampe, Eventi, Contatti e FAQ. I testi descrivono fatti non stagionali riportati sopra; prezzi e orari non sono stati trasferiti. Gli eventi sono descritti in termini generali e senza date correnti. La pagina FAQ risponde soltanto usando fatti già censiti.

Non realizzate in questa fase: `/servizi`, `/social`, `/store`, `/partener`, `/informazioni` (contenuto insufficiente o scopo da chiarire); pagine legali interne (policy Iubenda esistenti restano link esterni). La pagina Menu del giorno è collegata al link PrimeOnde censito dalla pagina Ristorante. La pagina Contatti ha CTA mailto e telefono ma nessun modulo, in assenza di backend/destinatario approvati.
