# Integrazioni — Cayo Blanco

Rilevazione del 9 dicembre 2026. “Verificato” qui significa che il link o il servizio è presente nella pagina pubblica; non significa che l’intero servizio o una transazione sia stata collaudata.

| Integrazione | Evidenza / URL | Stato e note |
|---|---|---|
| Booking spiaggia/piscina | `https://biglietteria.my-ticket.it/?store=cayoblanco` | Link presente in header e sulle pagine di spiaggia/piscina. La destinazione è My-Ticket; il contenuto del flusso non è stato leggibile con l’estrazione web. Nessuna prenotazione avviata o inviata. Verificare disponibilità e aree prenotabili in un controllo manuale. |
| WhatsApp | Header “CHAT WHATSAPP”; numero pubblico `+39 392 0167040`; markup Wix espone link `api.whatsapp.com/send` | Link e numero confermati; il query `phone` estratto appare con caratteri angolari codificati. Da verificare manualmente il deep-link prima di riutilizzarlo. |
| Email | `info@cayoblanco.it` | Presente nel footer e Contatti. Non è stato inviato alcun messaggio. |
| Modulo contatti Wix | `/contatti` | Campi visibili nell’estrazione; invio non provato e nessun dato immesso. Il messaggio di successo nell’HTML non dimostra l’invio. La specifica richiederà SMTP/backend se si decide di ricostruirlo in PHP. |
| Menu ristorante | `https://www.primeonde.it/menu` | Link “MENU DEL GIORNO” sulla pagina duplicata `/copia-di-ristorante`; destinazione pubblica verificata come URL, contenuto non approfondito. |
| Google Maps / Street View | Link Maps dalla pagina Home, coordinate viste nel link: circa `45.2225, 12.2985`; seconda vista panoramica `45.2224, 12.3003` | Link esterni presenti. Incorporamento/mappa interattiva e accuratezza dell’indirizzo da confermare. |
| Facebook | `https://www.facebook.com/CayoBlanco015` | Link in pagina. Feed e contenuti non verificati. |
| Instagram | `https://www.instagram.com/cayoblancosottomarina/` | Link in pagina. Feed e contenuti non verificati. |
| Privacy / Cookie | Iubenda ID policy `55453565` | Link footer. La privacy policy dichiara, tra gli altri, GTM, Google Cloud, Meta/WhatsApp, Vertigo Media, Wix, Bunny CDN e Sentry. Queste sono dichiarazioni della policy; non sono state tutte confermate come richieste attive nel browser. Cookie banner e preferenze non sono stati visualmente verificati. |
| CMS / CDN | Wix (`meta generator="Wix.com Website Builder"`, static.wixstatic.com e static.parastorage.com) | Confermato da HTML. La nuova architettura PHP non erediterà automaticamente app, CMS o raccolte dati Wix. |

## Flussi non eseguiti

Non inviate prenotazioni, messaggi, moduli, adesioni, pagamenti o richieste di autorizzazione. I link esterni sono stati aperti/analizzati solo fino al contenuto pubblico leggibile.
