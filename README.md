# Valutazioni_logopedia

Plugin WordPress per l'app **DDE-2, Prove MT, BDE-2, BVL 4-12 e Rustioni, correzione clinica**: calcolo di velocità, accuratezza, punteggi z e fasce di prestazione per la lettura e la scrittura (DDE-2, Prove MT), punteggi grezzi, percentile e fasce di prestazione per le Prove MT superiori (Avanzate-3-Clinica, MT 16-19), fascia clinica, percentile, punteggio ponderato e quozienti calcolati in automatico per il calcolo (BDE-2), punteggio z e distanza dalla media in deviazioni standard dai punteggi grezzi per la BVL 4-12, punteggio ponderato P (0–100), classe di merito ed errori per le Rustioni (che nel manuale non hanno z né DS), con archivio e report stampabile in PDF.

L'app gira interamente nel browser del dispositivo: nell'app autonoma, nel plugin e nell'APK i dati clinici non lasciano il dispositivo e nessuna connessione è richiesta. Il plugin non ha account; il tema «Portale» aggiunge un account per logopedista (email e password, salvate in WordPress) per entrare nella propria area privata e **custodisce l'archivio delle valutazioni nel database del sito, per account**, sincronizzato tra telefono e PC (le bozze non salvate e la copia offline restano nel browser).

Versione corrente: plugin **1.7.1**, tema **2.7.1** («Valutazioni Logopedia — Portale»), app inclusa allineata a web app e APK **2.0.1** (nel tema-portale l'archivio delle valutazioni è custodito nel database del sito, per account, e sincronizzato tra dispositivi; app 2.0.1: referto in stile Word; app 2.0: schede BVL 4-12 e Rustioni; service worker `dde2mt-v12`). Dettagli nel README della consegna.

**Novità — Referto in stile Word (plugin 1.7.1 · tema 2.7.1 · app 2.0.1)**: il report generato da «Report / PDF → Stampa / Salva PDF» è impaginato come un documento Word: Calibri 11 con interlinea 1,15, titolo e sezioni in maiuscolo blu `#2F5496`, tabelle con intestazione blu `#4472C4` e testo bianco in grassetto, righe alternate azzurre `#D9E2F3`, bordi `#8EAADB`, esiti neri nella norma, arancio `#ED7D31` («Borderline», «Sotto la norma», «R.A.») o rossi `#EE0000` («Fascia clinica», «R.I.I.», z ≤ −5, «<5° %ile»); pagina A4 con i margini del documento (2,5 cm in alto, 2 cm laterali e in basso) e riga di intestazione ripetuta nelle pagine successive. Non è un file `.docx`: è il PDF dello stesso stile; il pulsante resta «Stampa / Salva PDF». Corretto anche il testo «(oltre il max …)» del referto BVL 4-12. Service worker `dde2mt-v12`. Dettagli nel README della consegna.

**Novità — BVL 4-12 e Rustioni (plugin 1.7.0 · tema 2.7.0 · app 2.0)**: due nuove schede. **BVL 4-12** (Batteria per la Valutazione del Linguaggio, 4;0–11;11, 16 fasce d'età, 29 prove dell'Appendice A): si inserisce il punteggio grezzo e l'app restituisce il **punteggio z** e la **distanza dalla media in deviazioni standard** (es. 125 in A-1 → z −0,69, 0,69 DS sotto la media; interpolazione lineare tra i valori stampati, z più basso per i grezzi ripetuti ai limiti, «z < −2» / «z > +2» fuori dagli estremi tabulati). **Rustioni** (comprensione linguistica, 3;6–8;0, protocolli P3–P5B e 6/7): si spuntano le frasi comprese e l'app calcola il **punteggio ponderato P (0–100)**, la **classe di merito** (Tabella 5) e gli **errori** rispetto al limite accettabile (Tabella 4, con nota ±1 e passaggio/retrocessione di protocollo). Il manuale Rustioni non riporta medie, deviazioni standard, punteggi z né percentili: per questo test z e DS non esistono e l'app lo dichiara. Archivio (anche nel database del tema-portale, tipi `bvl` e `rust`), report e pannello del portale aggiornati (marchio «DDE-2 · MT · BDE-2 · BVL · Rustioni»; etichetta del launcher APK «DDE-2 · MT · BVL»); service worker `dde2mt-v11`. Dettagli ed eventuali informazioni mancanti nel README della consegna.

**Novità — Archivio nel database, sincronizzato tra dispositivi (plugin 1.6.2 · tema 2.6.0 · app 1.9)**: nel tema-portale ogni valutazione salvata (DDE-2, Prove MT, Superiori, BDE-2) viene inviata all'API REST del tema (`valutazioni-logopedia-tema/v1/archivio`) e custodita nel database di WordPress fra i dati dell'account (metadato utente `vl_tema_archivio`): lo stesso account ritrova le schede da telefono, da PC o da qualsiasi browser. L'app tiene una copia locale e una coda per l'uso offline, con la barra di stato e **Riprova** sopra l'elenco; la nota diventa «Salvato nel tuo account». Nel plugin, nell'app autonoma e nell'APK l'archivio resta solo sul dispositivo. Service worker `dde2mt-v10`. Dettagli nel README della consegna.

**Novità — Esperienza d'uso e animazioni (plugin 1.6.1 · tema 2.5.0 · app 1.8)**: micro-animazioni «carta e penna» che rispondono solo a quello che si scrive o si preme: l'evidenziatore passa sotto il titolo della scheda aperta, i numeri degli esiti scorrono da un valore all'altro, il timbro della fascia batte quando compare o cambia (con una vibrazione breve sul telefono, permesso `VIBRATE` nel solo APK), il punto cade sulla campana dello z, la riga nuova del quadro sintetico si accende, il conteggio dell'Archivio salta al salvataggio, l'archivio vuoto mostra foglio, timbro e matita disegnati a mano. Tutto si spegne con «Riduci movimento» e in stampa. Service worker `dde2mt-v9`. Dettagli nel README della consegna.

**Novità — Quozienti BDE-2 automatici e sillabe del brano (plugin 1.6.0 · tema 2.4.0 · app 1.7)**: dal manuale BDE2 (p. 23) l'app ricava la composizione dei quozienti (QN = Conteggio + Lettura di numeri + Scrittura di numeri; QC = Moltiplicazioni a mente + Calcolo a mente + Calcolo rapido; QSN = Triplette + Inserzioni + Calcolo approssimativo; QT = le 9 prove obbligatorie), somma i PP da sola e dà la fascia del quoziente (sotto 70 fascia clinica, 70–84 sotto la norma, 85–115 nella norma); per la 3ª primaria il manuale non prevede i quozienti (p. 22). Con i protocolli studente MT Avanzate-3-Clinica «Sillabe lette» del brano è precompilato (1ª superiore 1118, 2ª superiore 1281). Service worker `dde2mt-v8`. Dettagli e incongruenze dei documenti nel README della consegna.

**Novità — Prove MT superiori (plugin 1.5.0 · tema 2.3.0 · app 1.6)**: nuova scheda **Superiori** con le Prove MT per le scuole secondarie di secondo grado: **Avanzate-3-Clinica** (1ª–2ª superiore) e **MT 16-19** (3ª–5ª superiore), dai manuali «Prove MT Avanzate_3_Clinica Manuale.pdf» e «mt 16 19 Manuale.PDF». Punteggi grezzi, punteggi derivati (rapidità in sill/sec, % errori, totali), percentile e fasce di prestazione (RII, RA, PS, CCR). Archivio e report includono le valutazioni «Superiori». Service worker `dde2mt-v7`. Dettagli e note sui manuali nel README della consegna.

**Novità — BDE-2, Batteria Discalculia Evolutiva (plugin 1.4.0 · tema 2.2.0 · app 1.5)**: l'app ha una nuova scheda **BDE-2** con i dati normativi di `Taratura BDE2.pdf` (Appendici A–D): classe dalla 3ª primaria alla 3ª secondaria, fascia clinica, percentile, punteggio ponderato (PP) e quozienti QN, QC, QSN e QT (somma dei PP inserita a mano). Archivio e report includono le valutazioni BDE-2; il pannello del portale mostra il marchio DDE-2 · MT · BDE-2. Service worker `dde2mt-v6`. Dettagli e informazioni mancanti del documento nel README della consegna.

## Contenuto del repository

| Percorso | Cos'è |
|---|---|
| `valutazioni-logopedia/` | Sorgente del plugin WordPress (cartella da caricare in `wp-content/plugins/`). |
| `valutazioni-logopedia/valutazioni-logopedia.php` | File principale del plugin: shortcode, modalità «solo app», istruzioni e opzione in bacheca, stili del riquadro. |
| `valutazioni-logopedia/app/` | L'app web (stessa della 2.0.1): `index.html` in un unico file, `manifest.webmanifest`, `sw.js` per l'uso offline, `icons/`. Nel plugin, senza account, l'archivio resta solo sul dispositivo. |
| `valutazioni-logopedia/readme.txt` | Scheda del plugin. |
| `valutazioni-logopedia.zip` | Plugin pronto da caricare da WordPress (Plugin → Aggiungi nuovo → Carica plugin). |
| `valutazioni-logopedia-tema/` | Tema WordPress **«Valutazioni Logopedia — Portale»**: portale di registrazione/accesso e area privata di ogni logopedista con l'app a tutto schermo. Contiene anche una copia dell'app in `app/` e i font in `fonts/`. |
| `valutazioni-logopedia-tema/style.css` | Intestazione del tema (nome, descrizione, versione 2.7.1). |
| `valutazioni-logopedia-tema/index.php` | Router del tema: ospite → pagina di accesso; collegato → area privata (barra account + app in un riquadro a tutto schermo). |
| `valutazioni-logopedia-tema/app/index.php` | L'app servita dal tema: la stessa pagina dell'app preceduta da un controllo di accesso PHP. Senza accesso risponde **403** con la pagina «Accesso richiesto» e il collegamento al portale; con l'accesso invia l'app e, subito dopo `<head>`, la configurazione dell'archivio nel database (`vl_tema_db_script()`). |
| `valutazioni-logopedia-tema/portale.php`, `portale.css` | Pagina di accesso/registrazione e suo stile. |
| `valutazioni-logopedia-tema/functions.php` | Backend del portale: registrazione, accesso, uscita, codice account (`u`), limiti tentativi, honeypot, nonce; **API REST dell'archivio** (`valutazioni-logopedia-tema/v1/archivio`: `GET` elenco, `POST` inserisce/aggiorna, `DELETE` elimina o svuota; solo utente collegato con nonce `wp_rest`; metadato utente `vl_tema_archivio`; limiti 400 schede, 256 kB per scheda, 8 MB per archivio); `vl_tema_db_script()` stampa `window.VL_TEMA_DB` (indirizzo, nonce, codice account) solo per gli utenti collegati; svuota la cache Aruba HiSpeed al cambio di versione del tema; avviso in bacheca se è attivo il vecchio plugin. |
| `valutazioni-logopedia-tema/screenshot.png` | Anteprima del tema (1200×900, la pagina di accesso). |
| `valutazioni-logopedia-tema.zip` | Tema pronto da caricare da WordPress (Aspetto → Temi → Aggiungi nuovo tema → Carica tema). |

## Installazione

1. In WordPress: **Plugin → Aggiungi nuovo → Carica plugin**, scegli `valutazioni-logopedia.zip`, poi **Installa ora** e **Attiva**.
2. In una pagina o articolo inserisci lo shortcode:

   ```
   [valutazioni_logopedia align="full"]
   ```

3. Pubblica. Le istruzioni sono anche in **Impostazioni → Valutazioni Logopedia**.

Per usare l'app per tutto il sito, invece dello shortcode, spunta **«Mostra solo l'app in tutto il sito»** in **Impostazioni → Valutazioni Logopedia** e salva.

## Shortcode

| Shortcode | Effetto |
|---|---|
| `[valutazioni_logopedia align="full"]` | Riquadro a tutta larghezza (consigliato). |
| `[valutazioni_logopedia align="wide"]` | Larghezza «larga» del tema. |
| `[valutazioni_logopedia]` | Larghezza della colonna del tema (in molti temi circa 640 px). |
| `[valutazioni_logopedia height="900px"]` | Altezza su misura: numero in px, oppure `px`, `em`, `rem`, `vh`, `svh`, `dvh`, `%`. |
| `[valutazioni_logopedia fullscreen="si"]` | L'app occupa tutto lo schermo, sopra intestazione e piè di pagina del tema (per usarla come homepage). |
| `[valutazioni_logopedia title="..."]` | Titolo del riquadro per l'accessibilità. |

Senza `height` il riquadro è alto l'88% della finestra (minimo 640 px; 560 px su schermi piccoli).

## Usarla come homepage del sito

1. Crea una pagina (per esempio «Home») con lo shortcode `[valutazioni_logopedia fullscreen="si"]` e pubblicala.
2. In **Impostazioni → Lettura** scegli **Una pagina statica** come homepage e indica quella pagina; salva.

Con `fullscreen="si"` l'app copre intestazione e piè di pagina del tema e riempie la finestra (la barra di amministrazione di WordPress resta visibile per chi è collegato). Le altre pagine restano raggiungibili dai loro indirizzi o dalla bacheca.

## Tutto il sito per l'app (modalità «solo app»)

In **Impostazioni → Valutazioni Logopedia** c'è l'opzione **«Mostra solo l'app in tutto il sito»**. Quando è attiva, qualunque indirizzo pubblico del sito (homepage, pagine, articoli, indirizzi inesistenti) risponde con una pagina minima che contiene solo l'app a tutto schermo: niente intestazione, menu o piè di pagina del tema, niente pagine da creare e nessuno shortcode da inserire.

Restano di WordPress: la bacheca (`/wp-admin`), la pagina di accesso (`/wp-login.php`), `robots.txt`, la mappa del sito (`/wp-sitemap.xml`), i feed, l'API REST (`/wp-json/`) e l'icona del sito (`/favicon.ico`). Togliendo la spunta e salvando si torna al sito normale. L'opzione è indipendente da `fullscreen="si"` e dalle impostazioni di Lettura: se è attiva, anche la homepage fatta con lo shortcode mostra solo l'app.

## Tema «Valutazioni Logopedia — Portale» (2.7.1)

Il tema trasforma il sito in un **portale di accesso per logopedisti**: si carica da **Aspetto → Temi → Aggiungi nuovo tema → Carica tema** scegliendo `valutazioni-logopedia-tema.zip`, poi **Installa ora** e **Attiva**. È autonomo (contiene l'app in `valutazioni-logopedia-tema/app/` e i font in `fonts/`): funziona anche con il plugin disattivato o non installato.

**Novità 2.7.1 — Referto in stile Word.** Il tema include l'app 2.0.1: il report è impaginato come il documento Word (Calibri 11, titoli blu in maiuscolo, tabelle con intestazione blu e righe alternate azzurre, esiti nero/arancio/rosso, margini A4 del documento, riga di intestazione ripetuta nelle pagine successive); service worker `dde2mt-v12`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.7.0 — BVL 4-12 e Rustioni.** Il tema include l'app 2.0 con le schede BVL 4-12 (grezzo → z e distanza dalla media in DS) e Rustioni (P, classe di merito, errori; niente z né DS); l'archivio nel database accetta anche i tipi `bvl` e `rust`; il pannello del portale mostra il marchio DDE-2 · MT · BDE-2 · BVL · Rustioni e le etichette BVL 4-12 e Rustioni; l'anteprima `screenshot.png` è rifatta con la nuova pagina di accesso e il service worker è `dde2mt-v11`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.6.0 — Archivio nel database, sincronizzato tra dispositivi.** L'archivio delle valutazioni è custodito nel database di WordPress fra i dati dell'account (metadato utente `vl_tema_archivio`), letto e aggiornato dall'app con l'API REST del tema (`valutazioni-logopedia-tema/v1/archivio`, utente collegato + nonce `wp_rest`): lo stesso account ritrova le schede da telefono, da PC o da qualsiasi browser. L'app tiene una copia locale e una coda per l'uso offline, con la barra di stato e **Riprova** sopra l'elenco. Il tema include l'app 1.9 e il service worker `dde2mt-v10`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.5.0 — Esperienza d'uso e animazioni.** Il tema include l'app 1.8 con le micro-animazioni «carta e penna» legate alle azioni e il service worker `dde2mt-v9`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.4.0 — Quozienti BDE-2 automatici e sillabe del brano.** Il tema include l'app 1.7 con i quozienti BDE-2 calcolati in automatico e le sillabe del brano precompilate, e il service worker `dde2mt-v8`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.3.0 — Prove MT superiori.** Il tema include l'app 1.6 con la scheda Superiori (Avanzate-3-Clinica e MT 16-19) e il service worker `dde2mt-v7`; l'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.2.0 — BDE-2.** Il tema include l'app 1.5 con la sezione BDE-2; il pannello del portale mostra il marchio DDE-2 · MT · BDE-2 e le tre batterie (DDE-2, Prove MT, BDE-2), l'anteprima `screenshot.png` è rifatta e il service worker è `dde2mt-v6`. L'accesso obbligatorio resta quello della 2.1.0.

**Novità 2.1.0 — l'accesso è obbligatorio anche per l'app.** Prima la pagina dell'app (`app/index.html`) era un file statico raggiungibile da chiunque conoscesse l'indirizzo, senza passare dal portale. Ora l'app del tema è `app/index.php`: senza un utente collegato risponde **403** con la pagina «Accesso richiesto» (fondo carta, riquadro bianco, pulsante «Vai all'accesso» verso il portale); con l'accesso invia l'app come prima. Il file statico `app/index.html` non c'è più. Il service worker (`dde2mt-v5`) ora chiede la pagina prima alla rete e usa la copia in cache solo quando manca la connessione, così dopo un'uscita l'app non resta visibile dalla cache. Al primo caricamento dopo l'aggiornamento il tema chiede ad Aruba lo svuotamento della cache (HiSpeed Cache); se il sito è su Aruba e la homepage mostra ancora la vecchia pagina, si può anche svuotare a mano dal pannello Aruba → **HiSpeed Cache** → **Cancella cache** (la cache Aruba tiene le pagine fino a 12 ore).

**Chi non è collegato** vede il portale su qualunque indirizzo pubblico (homepage, pagine, articoli, indirizzi inesistenti), con due schede:

- **Accedi** — email (o nome utente) e password; sotto, il collegamento «Password dimenticata?» porta alla pagina standard di WordPress.
- **Registrati** — nome e cognome, email, password (almeno 8 caratteri, ripetuta) e consenso all'informativa. La registrazione è libera: l'account nasce subito come utente WordPress **Sottoscrittore** (nessun accesso alla bacheca) e si entra direttamente nell'area privata.

**Chi è collegato** trova la propria **area privata**: barra scura in alto con «Area privata di *Nome Cognome*» e **Esci**, sotto l'app DDE-2 · MT · BDE-2 · BVL · Rustioni a tutto schermo. Anche l'amministratore, visitando il sito, vede la propria area privata; la bacheca resta raggiungibile da `/wp-login.php` → `/wp-admin/`.

**Dati.** Nel database di WordPress ci sono nome, email e password cifrata dell'account e **l'archivio delle valutazioni** (tipo di prova, paziente o codice, data della prova, valori inseriti, esiti calcolati, data di salvataggio, identificativo), legato all'utente e visibile solo al suo account; il consenso e l'informativa del portale lo dicono esplicitamente. **Restano nel browser del dispositivo** le bozze non ancora salvate, il paziente e la data della sessione in corso, la copia locale dell'archivio (per l'uso offline e come coda delle modifiche non ancora inviate) e il report. L'archivio locale è comunque **separato per account**: l'app riceve `?u=<codice>` (16 caratteri, derivato dall'ID utente con i sali di `wp-config.php`) e salva sotto `dde2mt.v1:<codice>`. Due account nello stesso browser non condividono nulla; con lo stesso account su un altro dispositivo si ritrova l'archivio del database. Se si cambiano i sali di `wp-config.php` il codice locale cambia: l'archivio del database resta all'account e viene riscaricato al primo accesso.

**Sicurezza.** Nonce di WordPress sui moduli, campo esca (honeypot) invisibile, limite di tentativi per visitatore (10 accessi falliti ogni 15 minuti, 6 registrazioni ogni ora; nessun IP salvato), password minimo 8 caratteri, messaggi di errore generici sull'accesso, pagine con `no-cache` e `X-Robots-Tag: noindex, nofollow`.

**Con il plugin attivo.** Se il plugin Valutazioni Logopedia è attivo con l'opzione «Mostra solo l'app in tutto il sito», il tema-portale la neutralizza: l'ospite vede comunque il portale. Attenzione: il plugin contiene una **propria** copia dell'app in `wp-content/plugins/valutazioni-logopedia/app/index.html`, raggiungibile senza accesso. Con il tema-portale il vecchio plugin non serve più: disattivalo da **Plugin** (in bacheca, se è attivo, il tema mostra un avviso che lo ricorda).

Restano di WordPress: la bacheca (`/wp-admin`), la pagina di accesso (`/wp-login.php`), il recupero password e la gestione utenti. Per tornare al sito normale basta attivare un altro tema da Aspetto → Temi.

## Note

- Con il **plugin**, l'app è raggiungibile anche da sola: `https://<sito>/wp-content/plugins/valutazioni-logopedia/app/index.html` (aperta così, senza `?u=`, usa l'archivio «senza account», `dde2mt.v1`).
- Con il **tema-portale** l'app è in `https://<sito>/wp-content/themes/valutazioni-logopedia-tema/app/index.php` e richiede l'accesso: senza utente collegato risponde 403 «Accesso richiesto». Nella barra dell'indirizzo del browser è comunque calcolata allo stesso indirizzo del sito (scope delle PWA: cartella `app/`).
- Paziente, data e bozze restano nel `localStorage` del browser. Con il plugin, con l'app aperta da sola (senza tema-portale) e nell'APK resta solo sul dispositivo anche l'archivio; con il tema-portale l'archivio è nel database del sito, per account, e si sincronizza tra dispositivi (nel browser ne resta una copia locale per l'uso offline e la coda delle modifiche da inviare).
- Il service worker agisce solo sulla cartella `app/` del plugin (o del tema).

## Aggiornare l'app dentro il plugin (e nel tema)

Sostituisci i file in `valutazioni-logopedia/app/` (e, se usi il tema, anche in `valutazioni-logopedia-tema/app/`; nel tema allinea anche `Version:` in `style.css`) con quelli della nuova versione (e allinea `Version:` nel file PHP e `Stable tag` in `readme.txt`), poi ricrea gli zip dalla cartella superiore, in modo che ogni archivio contenga la propria cartella (`valutazioni-logopedia/`, `valutazioni-logopedia-tema/`):

```
cd ..
zip -r valutazioni-logopedia.zip valutazioni-logopedia -x '.*' -x '*/.*'
zip -r valutazioni-logopedia-tema.zip valutazioni-logopedia-tema -x '.*' -x '*/.*'
```

Su Windows: clic destro sulla cartella `valutazioni-logopedia` (o `valutazioni-logopedia-tema`) → «Comprimi nella cartella» (il nome del file va cambiato in `valutazioni-logopedia.zip`, o `valutazioni-logopedia-tema.zip`), senza aprire la cartella prima di comprimere.
