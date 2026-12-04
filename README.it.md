# Pagamento in contrassegno

Offri il pagamento in contrassegno con tariffe configurabili e limiti di ordine per corriere, zona di consegna e valuta.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Panoramica

Pagamento in contrassegno con commissione mantenuta durante le modifiche all’ordine.

## Funzioni principali

Si applica la prima regola corrispondente. Gli importi usano la valuta predefinita del negozio. I limiti di disponibilità usano prodotti dopo sconti prodotto e carrello, incluse imposte, senza spedizione, confezione regalo o commissione contrassegno. Il calcolo della commissione e Senza commissione a partire da usano il totale completo del carrello prima della commissione contrassegno. PrestaShop applica i buoni nativamente; le spedizioni suddivise restano non supportate.

## Versioni supportate

PrestaShop 8.x · PrestaShop 9.x

## Installazione

Eseguire backup e test in staging. Scaricare ZIP installabile e SHA256 dagli allegati GitHub, verificare l’hash e importare dal gestore moduli. Non installare Source code ZIP automatico.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configurazione

Ogni negozio dispone di regole e prodotti delle commissioni indipendenti. Seleziona un negozio per configurare il contrassegno.

**Impostazioni → Regole del contrassegno → Aggiungi nuova regola**

- **Aggiungi nuova regola**. Aggiungi nuova regola apre un modulo vuoto separato e nasconde la tabella.
- **Corriere**. Scegliere il corriere a cui si applica questa regola. Il riferimento del corriere viene mantenuto quando PrestaShop crea una nuova versione del corriere. Creare regole separate per corrieri diversi.
- **Zona del corriere**. Scegliere la zona geografica dell'indirizzo di consegna. Solo un corriere e una zona corrispondenti possono selezionare questa regola; prevale la prima regola attiva corrispondente.
- **Valute consentite**. Selezionare le valute attive nelle quali questa regola può essere proposta. Occorre selezionare almeno una valuta; una selezione vuota non corrisponde ad alcuna valuta. Le soglie monetarie usano comunque la valuta predefinita del negozio.
- **Attivo**. Attivo rende applicabile questa regola. Disattivo conserva la regola ma la esclude dalla selezione al checkout. Controllare l'ordine delle regole quando ne corrispondono diverse.

- **Tipo di commissione**. Scegliere un supplemento fisso o una percentuale. La base è il totale del carrello dopo gli sconti, comprensivo di imposte, spedizione e confezione regalo, escluso il supplemento per contrassegno; i limiti di disponibilità riguardano separatamente solo i prodotti. Il supplemento nominale viene mostrato accanto al metodo di pagamento in contrassegno nel checkout. L’ordine si conferma con il normale pulsante del negozio, senza un’ulteriore pagina di conferma del modulo.
  - **Importo fisso**. Aggiungere la commissione monetaria inserita.
  - **Percentuale**. Calcolare la percentuale inserita della base del carrello ammissibile; 2 significa due percento.
- **Commissione**. Inserire un importo non negativo per Importo fisso o una percentuale da 0 a 100 per Percentuale. Sono accettate fino a sei cifre decimali.
- **Gruppo di regole fiscali della commissione**. Selezionare il gruppo di regole fiscali PrestaShop esistente per la commissione; Nessuna imposta non applica alcun gruppo fiscale. Le regole fiscali determinano l'imposta risultante sulla commissione, non questo manuale.
- **La commissione inserita include le imposte**. Attivo considera la commissione inserita comprensiva di imposte. Disattivo la considera al netto delle imposte. Scegliere il gruppo di regole fiscali corrispondente e verificare il prezzo risultante al checkout.

- **Offri a partire da**. Totale minimo dei prodotti per offrire il contrassegno, incluse imposte e dopo sconti prodotto nativi e buoni carrello. Spedizione, confezione regalo e prodotti del servizio contrassegno sono esclusi. Inserisci l’importo nella valuta predefinita del negozio selezionato. Il minimo esatto è consentito; zero disattiva un limite inferiore positivo. Esempio: un minimo di 15 EUR e prodotti scontati da 10 EUR non rendono disponibile il contrassegno anche se la spedizione aumenta il totale dell’ordine.
- **Offri fino a (0 = illimitato)**. Totale massimo dei prodotti per offrire il contrassegno, sulla stessa base del minimo: solo prodotti scontati incluse imposte. Il massimo esatto è consentito; un importo superiore nasconde il contrassegno. Inserisci l’importo nella valuta predefinita del negozio. Zero significa illimitato; un massimo positivo non deve essere inferiore al minimo. Limiti e buoni vengono ricontrollati alla conferma dell’ordine.
- **Gratuito a partire da (0 = disattivato)**. Al raggiungimento di questo totale del carrello dopo gli sconti, comprensivo di imposte, spedizione e confezione regalo, escluso il supplemento per contrassegno, la regola corrispondente non addebita tale supplemento. Zero disattiva la soglia di esenzione, non la regola.

- **Salva**. Salva verifica la regola aperta, la memorizza per il negozio selezionato e mostra nuovamente la tabella. La sola modifica di campi o interruttori non salva nulla. Torna alle regole scarta le modifiche non salvate.
- **Modifica**. L’icona della matita nella riga di una regola apre il relativo modulo precompilato senza la tabella. Salva aggiorna la regola nella posizione esistente e non crea una copia. Se un altro amministratore modifica l’elenco, ricaricalo prima di salvare.
- **Elimina la regola selezionata**. L’icona di eliminazione nella riga selezionata apre una finestra di conferma. La conferma elimina definitivamente solo quella regola dal negozio selezionato; Annulla o il tasto Esc la lascia invariata. Le altre regole mantengono il loro ordine. Ricarica l’elenco se è cambiato in un’altra scheda del browser.
- **Torna alle regole**. Torna alle regole mostra nuovamente la tabella senza salvare il modulo aperto. Le modifiche non salvate vengono scartate.

**Manuale**. Individuare la stessa scheda e lo stesso nome dell'impostazione presenti nel modulo di configurazione. Ogni voce spiega l'effetto, cosa inserire e le opzioni disponibili. Modificare le impostazioni per un negozio, quindi usare il pulsante Salva della sezione.

## Utilizzo

Paga l’importo totale dell’ordine al corriere alla consegna.

**Stato iniziale dell’ordine non pagato**. Il modulo usa automaticamente lo stato Ordine in contrassegno per ogni ordine in contrassegno, anche con regole esistenti. Conferma l’ordine senza segnarlo come pagato, attiva le notifiche al cliente e assegna il modello di sistema order_conf. Qui non è possibile scegliere un altro stato. I negozi condividono lo stesso stato; gli ordini esistenti non cambiano.

## Test e verifica

In un negozio di prova, effettua un ordine in contrassegno come ospite e uno con un account. Prova gli importi esatti delle soglie, un buono sconto, un carrello sotto il minimo e un ordine senza supplemento. Controlla il totale, la riga del supplemento, lo stato non pagato, la fattura e le e-mail.

## Risoluzione dei problemi

Se il contrassegno non appare, controlla il negozio, l’attivazione e l’ordine delle regole, il corriere, la zona, la valuta e il totale dei prodotti scontati. Se l’ordine non viene creato, ricarica la pagina di pagamento e riprova con il carrello aggiornato. Cerca l’ultima voce del modulo in Parametri avanzati → Log.

## Aggiornamenti

Eseguire backup, provare lo ZIP approvato e ripetere l’accettazione. Il controllo versioni non installa aggiornamenti automaticamente.

## Licenza

[MIT License](LICENSE)

Modulo PrestaShop di [joobox.eu](https://joobox.eu/)

## Autore e assistenza

Questo modulo GitHub gratuito non offre supporto tecnico individuale. Installazione, configurazione, test produttivi, aggiornamenti e risoluzione problemi sono servizi a pagamento Joobox PrestaShop Cloud o concordati con JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
