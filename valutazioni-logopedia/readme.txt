=== Valutazioni Logopedia ===
Contributors: valutazioni-logopedia
Tags: logopedia, dde-2, prove mt, bde-2, bvl 4-12, rustioni, discalculia, lettura, scrittura, calcolo, linguaggio, valutazione
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

App offline per la correzione del DDE-2 (lettura e scrittura), delle Prove MT (rapidità e correttezza; anche superiori: Avanzate-3-Clinica e MT 16-19), del BDE-2 (discalculia evolutiva), della BVL 4-12 (linguaggio: punteggi z e distanza dalla media) e delle Rustioni (comprensione linguistica: punteggio ponderato, classi di merito, errori), inseribile in pagine e articoli con lo shortcode [valutazioni_logopedia].

== Description ==

Il plugin porta nel sito l'app **DDE-2, Prove MT, BDE-2, BVL 4-12 e Rustioni, correzione clinica**, pensata per logopediste e logopedisti. Funziona interamente nel browser del dispositivo: nessun dato viene inviato al sito, nessun account, nessun server.

* **DDE-2, lettura e scrittura**: lettura di parole e di non parole, dettati di parole, non parole e omofone non omografe. Per ogni prova velocità in sill/sec, accuratezza, punteggio z e fascia percentile; classi dalla II elementare alla III media.
* **Prove MT, rapidità e correttezza**: brani di ingresso, intermedia e finale; velocità, errori corretti, punteggi z, fasce CPR, PS, RA, RII; legenda sempre visibile.
* **Prove MT superiori, per i licei e gli istituti superiori**: biennio con Avanzate-3-Clinica (1ª–2ª superiore, sillabe del brano precompilate dal protocollo studente), triennio con MT 16-19 (3ª–5ª superiore); lettura di brano, parole e non parole, comprensione, dettati, scrittura, produzione del testo e prove di calcolo. Per ogni misura punteggio, percentile e fascia di prestazione (RII, RA, PS, CCR).
* **BDE-2, discalculia evolutiva**: batteria per la discalculia evolutiva dalla 3ª primaria alla 3ª secondaria. Per ogni prova fascia clinica (Appendice A), percentile (Appendice B) e punteggio ponderato PP (Appendice C); quozienti QN, QC, QSN e QT calcolati in automatico dalle somme dei PP delle prove indicate dal manuale (Appendice D; composizione p. 23), con la fascia del quoziente (fascia clinica, sotto la norma, nella norma).
* **BVL 4-12, linguaggio dai 4 ai 12 anni**: si inserisce il punteggio grezzo di ogni prova e l'app lo converte nel punteggio z dell'Appendice A (tabelle dei punteggi standardizzati per fascia semestrale d'età, con interpolazione lineare e uso dello z più basso quando il grezzo è ripetuto) e dice di quante deviazioni standard si allontana dalla media; produzione, comprensione, ripetizione e profilo degli errori (eloquio narrativo).
* **Rustioni, comprensione linguistica 3;6–8;0**: si spuntano le frasi comprese; l'app calcola il punteggio ponderato P (0–100), la classe di merito (Tabella 5) e l'accettabilità degli errori con i passaggi tra protocolli (Tabella 4). Il manuale non riporta medie, deviazioni standard né z: per questo test non esistono z né DS.
* **Archivio e report**: salvataggio delle valutazioni nel browser e referto A4 stampabile in PDF dal dialogo di stampa, con la struttura del documento di esempio «Valutazione degli apprendimenti»: paragrafo introduttivo, sezioni LETTURA, SCRITTURA, CALCOLO e LINGUAGGIO con testo narrativo, profili in tabella (Prova · Punteggio · Esito; Area e prova · Grezzi · %ili · F. prestaz. per il BDE-2) e paragrafo di sintesi finale.
* **Grafica**: impostazione «cartoleria clinica» (penna blu, evidenziatore giallo, carta a quadretti), mobile-first.
* **Offline**: da un sito in HTTPS il service worker memorizza l'app alla prima apertura.

Lo shortcode è `[valutazioni_logopedia]`. Attributi facoltativi: `align="full"` o `align="wide"` (larghezza piena o larga del tema), `height="900px"` (altezza del riquadro), `fullscreen="si"` (l'app occupa tutto lo schermo, per usarla come homepage del sito), `title="..."` (titolo per l'accessibilità).

In alternativa allo shortcode, l'opzione **«Mostra solo l'app in tutto il sito»** (Impostazioni → Valutazioni Logopedia) fa mostrare soltanto l'app, a tutto schermo e senza il tema, su qualunque indirizzo pubblico del sito. Bacheca, accesso a WordPress, feed, robots.txt, mappa del sito e API restano quelli di WordPress.

== Installation ==

1. Nel pannello di WordPress vai su **Plugin → Aggiungi nuovo → Carica plugin**, scegli il file `valutazioni-logopedia.zip`, poi **Installa ora** e **Attiva**.
2. Crea una pagina (o aprine una esistente) e inserisci lo shortcode:

   `[valutazioni_logopedia align="full"]`
3. Pubblica la pagina.

Per usare l'app per tutto il sito, invece dello shortcode, spunta **«Mostra solo l'app in tutto il sito»** in **Impostazioni → Valutazioni Logopedia** e salva.

Le istruzioni complete sono anche in **Impostazioni → Valutazioni Logopedia**.

== Frequently Asked Questions ==

= Dove finiscono i dati dei pazienti? =

Nel `localStorage` del browser del dispositivo che usa l'app. Non vengono trasmessi al sito né a terzi. L'archivio non è condiviso tra dispositivi o browser diversi: per conservare un esito si usa il report stampabile in PDF.

= Perché il BDE-2 non mostra il PP per la 3ª primaria? =

Il documento di taratura (Taratura BDE2.pdf) non riporta la tabella dei punteggi ponderati (Appendice C) per la classe 3ª primaria: per quella classe l'app calcola fascia clinica e percentile e indica il PP come «n.d.». Per la 3ª primaria il manuale BDE2 non prevede il calcolo dei quozienti (p. 22). Per le altre classi i quozienti QN, QC, QSN e QT si calcolano da soli sommando i PP delle prove indicate dal manuale (p. 23); la fascia segue il manuale (p. 23): inferiore a 70 fascia clinica, 70–84 sotto la norma, 85–115 nella norma.

= L'app funziona senza connessione? =

Sì. Da un sito in HTTPS il service worker memorizza l'app (cartella `app/` del plugin) alla prima apertura; poi resta disponibile offline. In HTTP semplice l'app funziona, ma il service worker non viene registrato dal browser.

= Posso aprirla a tutto schermo o installarla sulla schermata Home? =

Sì: l'indirizzo diretto è `.../wp-content/plugins/valutazioni-logopedia/app/index.html` (il collegamento esatto è in Impostazioni → Valutazioni Logopedia). Da lì il browser può aggiungerla alla schermata Home.

= Posso cambiare l'altezza del riquadro? =

Sì: `[valutazioni_logopedia height="900px"]` (oppure `80vh`, `50rem`, `100%`).

= Il riquadro occupa poca larghezza? =

Senza attributi rispetta la colonna del tema (in molti temi circa 640 px). Aggiungi `align="full"` (oppure `align="wide"`) per usare tutta la larghezza, come i blocchi a tutta larghezza.

= Come metto l'app come homepage del sito? =

Crea una pagina con lo shortcode `[valutazioni_logopedia fullscreen="si"]` e pubblicala; poi in Impostazioni → Lettura scegli «Una pagina statica» come homepage e indica quella pagina. Con `fullscreen="si"` l'app copre intestazione e piè di pagina del tema e riempie la finestra.

= Come faccio a mostrare solo l'app in tutto il sito? =

In **Impostazioni → Valutazioni Logopedia** spunta «Mostra solo l'app in tutto il sito» e salva: da quel momento qualunque indirizzo pubblico del sito mostra soltanto l'app a tutto schermo, senza intestazione, menu e piè di pagina del tema. Non servono pagine né shortcode. La bacheca (`/wp-admin`) e la pagina di accesso restano normali per gestire il sito. Togliendo la spunta si torna al sito normale.

== Changelog ==

= 1.7.2 =
* **Referto «Valutazione degli apprendimenti»**: il report PDF non è più una tabella di esiti per singola batteria ma un documento unico, con la struttura del Word di esempio: titolo, paragrafo introduttivo, sezioni LETTURA, SCRITTURA, CALCOLO e LINGUAGGIO con testo narrativo generato dai dati inseriti, profili in tabella con le colonne del modello (Prova · Punteggio · Esito; per il BDE-2 Area e prova · Grezzi · %ili · F. prestaz., con righe di gruppo «Area del numero / TOTALE PP= … QN= …») e paragrafo finale di sintesi. Il referto raccoglie tutte le batterie compilate al momento della generazione.
* Service worker aggiornato (`dde2mt-v13`).

= 1.7.1 =
* **Referto in stile Word**: font Calibri 11, titoli in blu (#2F5496) maiuscoli, tabelle con intestazione blu e righe alternate azzurre, esiti colorati come nel modello Word; stampa A4 con margini del documento Word (2,5 cm in alto, 2 cm laterali e in basso) e riga di intestazione ripetuta a ogni pagina. Corretto il testo «(oltre il max …)» nel referto BVL 4-12.
* Service worker aggiornato (`dde2mt-v12`).

= 1.7.0 =
* **BVL 4-12**: nuova scheda con tutte le prove dell'Appendice A (A-1…A-29) per fascia d'età semestrale (4;0–11;11): dal grezzo l'app ricava lo z (interpolazione lineare tra i valori stampati, z più basso se il grezzo è ripetuto in tabella, limiti «z < …» / «z > +2» alle estremità) e la distanza dalla media in deviazioni standard. Il profilo degli errori segue lo z crescente con gli errori.
* **Rustioni**: nuova scheda 3;6–8;0 con i protocolli P3, P4A, P4B, P5A, P5B e P6/7 (pesi p6 / p7): punteggio ponderato P, classe di merito (Tabella 5), errori accettabili e passaggi tra protocolli (Tabella 4 e nota ±1).
* Archivio, report PDF e sincronizzazione con il tema-portale aggiornati per le nuove schede; service worker `dde2mt-v11`.

= 1.6.2 =
* App inclusa allineata alla versione 1.9: nell'app del tema-portale l'archivio è custodito nel database del sito, per account, e sincronizzato tra telefono e PC; qui nel plugin, senza account, l'archivio resta solo sul dispositivo come prima.
* Service worker aggiornato (`dde2mt-v10`).

= 1.6.1 =
* **Grafica e animazioni**: nuova esperienza d'uso «carta e penna» — l'evidenziatore passa sotto il titolo della scheda, i numeri degli esiti scorrono da un valore all'altro, il timbro della fascia «batte» quando compare o cambia, il punto cade sulla campana dello z, la riga appena comparsa nel quadro sintetico si evidenzia, il salvataggio fa saltare il contatore dell'Archivio e (sul telefono) dà una vibrazione breve; archivio vuoto con foglio, timbro e matita disegnati a mano. Tutto rispetta l'impostazione «riduci movimento» del sistema.
* Service worker aggiornato (`dde2mt-v9`).

= 1.6.0 =
* **BDE-2, quozienti calcolati in automatico**: dal manuale BDE2 (p. 23) l'app ricava la composizione dei quozienti — QN = PP di Conteggio, Lettura di numeri e Scrittura di numeri; QC = PP di Moltiplicazioni a mente, Calcolo a mente e Calcolo rapido; QSN = PP di Triplette, Inserzioni e Calcolo approssimativo; QT = somma dei PP delle 9 prove obbligatorie — e somma i PP da sola: non si inserisce più la somma a mano. La fascia del quoziente segue il manuale (p. 23): inferiore a 70 fascia clinica, 70–84 sotto la norma, 85–115 nella norma (oltre 115 il manuale non definisce una fascia). Per la 3ª primaria il manuale non prevede il calcolo dei quozienti (p. 22).
* **Prove MT Avanzate-3-Clinica, sillabe del brano precompilate**: con i protocolli studente di 1ª e 2ª superiore il campo «Sillabe lette» parte con il totale del brano («26 DICEMBRE 2004»: 1118 sillabe; «LE ORIGINI DELLA TECNOLOGIA»: 1281 sillabe) e resta modificabile.
* Archivio e report aggiornati (quozienti BDE-2 con composizione, somma dei PP e fascia calcolate).
* Service worker aggiornato (`dde2mt-v8`).

= 1.5.0 =
* Integrata la nuova scheda **Superiori** con le Prove MT per la scuola secondaria di secondo grado: **Prove MT Avanzate-3-Clinica** (biennio, 1ª–2ª superiore) e **Prove MT 16-19** (triennio, 3ª–5ª superiore), dai manuali «Prove MT Avanzate_3_Clinica Manuale» e «mt 16 19 Manuale». Punteggi grezzi, punteggi derivati (rapidità in sill/sec, % errori, totali), percentile e fasce di prestazione RII, RA, PS, CCR con i valori soglia stampati nei manuali. Archivio e report includono le valutazioni «Superiori».
* Service worker aggiornato (`dde2mt-v7`).

= 1.4.0 =
* Integrata nell'app la nuova sezione **BDE-2 — Batteria Discalculia Evolutiva**, con i dati normativi di «Taratura BDE2.pdf» (Appendici A–D): scelta della classe, risposte esatte per prova, fascia clinica, percentile, punteggio ponderato (PP) e quozienti QN, QC, QSN e QT (somma dei PP inserita a mano). Archivio e report includono le valutazioni BDE-2.
* Service worker aggiornato (`dde2mt-v6`).

= 1.3.2 =
* Service worker aggiornato: la pagina dell'app viene chiesta prima alla rete (la copia offline resta per quando manca la connessione). Serve al tema-portale, che senza accesso risponde «Accesso richiesto».

= 1.3.1 =
* Allineata l'app inclusa all'ultima versione (stessa app del tema-portale e della web app): l'archivio locale può essere separato per account tramite il parametro `?u=` nell'indirizzo, usato dal tema «Valutazioni Logopedia — Portale». Senza `?u=` l'app si comporta come prima.

= 1.3.0 =
* Aggiornata l'app inclusa alla versione 1.3 con la revisione di interfaccia e usabilità: riepilogo MT nella schermata di inserimento, barra dei pulsanti fissa in basso su mobile, classi a scorrimento orizzontale, report leggibile a schede su telefono, navigazione da tastiera delle schede (frecce, Home/Fine), Invio che passa al campo successivo, gestione del focus nelle finestre di report e informazioni.

= 1.2.1 =
* Aggiunto l'attributo `fullscreen="si"` per usare l'app come homepage a tutto schermo; istruzioni aggiornate in Impostazioni → Valutazioni Logopedia.
* Aggiunta l'opzione «Mostra solo l'app in tutto il sito»: qualunque indirizzo pubblico mostra soltanto l'app, senza il tema (bacheca, login, feed, robots.txt, mappa del sito e API restano di WordPress).

= 1.2.0 =
* Prima versione pubblicata. Include l'app DDE-2 · MT versione 1.2 con la nuova grafica «cartoleria clinica».
