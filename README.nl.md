# Betaling onder rembours

Bied rembours aan met configureerbare kosten en bestellimieten per vervoerder, bezorgzone en valuta.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Overzicht

Betalen onder rembours met kosten die bij het bewerken van bestellingen behouden blijven.

## Belangrijkste functies

De eerste passende regel geldt. Bedragen gebruiken de standaardvaluta van de winkel. Aanbiedingslimieten gebruiken producten na product- en winkelwagenkortingen inclusief belasting, zonder verzending, cadeauverpakking of rembourskosten. Kostenberekening en Kosteloos vanaf gebruiken het volledige winkelwagentotaal vóór rembourskosten. PrestaShop past coupons rechtstreeks toe; gesplitste zendingen blijven niet ondersteund.

## Ondersteunde versies

PrestaShop 8.x · PrestaShop 9.x

## Installatie

Maak een back-up en test op staging. Download installatie-ZIP en SHA256 uit GitHub-releasebijlagen, controleer de hash en upload via Modulebeheer. Installeer niet de automatische Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configuratie

Elke winkel heeft eigen regels en kostenproducten. Selecteer een winkel om betalen onder rembours in te stellen.

**Instellingen → Remboursregels → Nieuwe regel toevoegen**

- **Nieuwe regel toevoegen**. Nieuwe regel toevoegen opent een apart leeg formulier en verbergt de tabel.
- **Vervoerder**. Kies de vervoerder waarop deze regel van toepassing is. De vervoerdersreferentie blijft behouden wanneer PrestaShop een nieuwe vervoerdersversie maakt. Maak afzonderlijke regels voor verschillende vervoerders.
- **Vervoerderszone**. Kies de geografische zone van het afleveradres. Alleen een overeenkomende vervoerder en zone kunnen deze regel selecteren; de eerste actieve overeenkomende regel geldt.
- **Toegestane valuta’s**. Selecteer de actieve valuta waarin deze regel mag worden aangeboden. Er moet minstens één valuta zijn geselecteerd; een lege selectie komt met geen enkele valuta overeen. Geldelijke drempels gebruiken nog steeds de standaardvaluta van de winkel.
- **Actief**. Aan maakt deze regel toepasbaar. Uit bewaart de regel maar sluit deze uit van selectie bij het afrekenen. Controleer de regelvolgorde wanneer meerdere regels overeenkomen.

- **Kostentype**. Kies een vaste toeslag of een percentage. De grondslag is het volledige winkelwagentotaal na kortingen, inclusief belasting, verzending en cadeauverpakking, zonder rembourstoeslag; de beschikbaarheidsgrenzen gelden afzonderlijk alleen voor producten. De nominale toeslag staat direct bij de betaalmethode rembours in de checkout. Je bevestigt de bestelling met de gewone bestelknop, zonder extra bevestigingspagina van de module.
  - **Vast bedrag**. Voeg de ingevoerde geldelijke toeslag toe.
  - **Percentage**. Bereken het ingevoerde percentage van de in aanmerking komende winkelwagengrondslag; 2 betekent twee procent.
- **Kosten**. Voer voor Vast bedrag een niet-negatief bedrag in of voor Percentage een percentage van 0 tot 100. Maximaal zes decimalen worden geaccepteerd.
- **Belastingregelgroep voor de kosten**. Selecteer de bestaande PrestaShop-belastingregelgroep voor de toeslag; Geen belasting past geen belastinggroep toe. De belastingregels bepalen de resulterende belasting op de toeslag, niet deze handleiding.
- **Ingevoerde kosten zijn inclusief belasting**. Aan behandelt de ingevoerde toeslag als inclusief belasting. Uit behandelt deze als exclusief belasting. Kies de bijpassende belastingregelgroep en controleer de resulterende afrekenprijs.

- **Aanbieden vanaf**. Minimaal producttotaal om rembours aan te bieden, inclusief belasting en na oorspronkelijke productkortingen en winkelwagencoupons. Verzending, cadeauverpakking en remboursserviceproducten zijn uitgesloten. Voer het bedrag in de standaardvaluta van de geselecteerde winkel in. Het exacte minimum is toegestaan; nul schakelt een positieve ondergrens uit. Voorbeeld: een minimum van 15 EUR en afgeprijsde producten ter waarde van 10 EUR bieden geen rembours, ook niet als verzending het besteltotaal verhoogt.
- **Aanbieden tot (0 = onbeperkt)**. Maximaal producttotaal om rembours aan te bieden, op dezelfde basis van alleen afgeprijsde producten inclusief belasting als het minimum. Het exacte maximum is toegestaan; een hoger bedrag verbergt rembours. Voer het bedrag in de standaardvaluta van de winkel in. Nul betekent onbeperkt; een positief maximum mag niet lager zijn dan het minimum. Limieten en coupons worden bij de bestelbevestiging opnieuw gecontroleerd.
- **Gratis vanaf (0 = uitgeschakeld)**. Bij dit volledige winkelwagentotaal na kortingen, inclusief belasting, verzending en cadeauverpakking, zonder rembourstoeslag, rekent de passende regel geen rembourstoeslag. Nul schakelt de grens voor vrijstelling van de toeslag uit, niet de regel.

- **Opslaan**. Opslaan controleert de geopende regel, slaat deze op voor de geselecteerde winkel en toont de tabel weer. Alleen velden of schakelaars wijzigen slaat niets op. Terug naar regels verwerpt niet-opgeslagen wijzigingen.
- **Bewerken**. Het potloodpictogram in een regelrij opent het ingevulde formulier zonder de tabel. Opslaan werkt deze regel op de bestaande positie bij en maakt geen kopie. Als een andere beheerder de lijst wijzigt, vernieuw deze dan voordat u opslaat.
- **Geselecteerde regel verwijderen**. Het verwijderpictogram in de geselecteerde rij opent een bevestigingsvenster. Bevestigen verwijdert alleen deze regel definitief uit de geselecteerde winkel; Annuleren of de Escape-toets laat deze ongewijzigd. De overige regels behouden hun volgorde. Vernieuw de lijst als deze in een ander browsertabblad is gewijzigd.
- **Terug naar regels**. Terug naar regels toont de tabel weer zonder het geopende formulier op te slaan. Niet-opgeslagen wijzigingen worden verworpen.

**Handleiding**. Zoek hetzelfde tabblad en dezelfde instellingsnaam als in het configuratieformulier. Elke vermelding beschrijft het effect, wat u moet invoeren en de beschikbare keuzes. Wijzig instellingen voor één winkel en gebruik vervolgens de knop Opslaan van dat onderdeel.

## Gebruik

Betaal het totale bestelbedrag bij aflevering aan de vervoerder.

**Beginstatus van de onbetaalde bestelling**. De module gebruikt automatisch de status Bestelling onder rembours voor elke remboursbestelling, ook bij bestaande regels. De bestelling wordt bevestigd maar niet als betaald gemarkeerd. Klantmeldingen per e-mail zijn ingeschakeld met systeemsjabloon order_conf. Hier kunt u geen andere status kiezen. Winkels delen dezelfde status; bestaande bestellingen blijven ongewijzigd.

## Testen en controleren

Plaats in een testwinkel één remboursbestelling als gast en één met een account. Test de exacte grensbedragen, een kortingsbon, een winkelwagen onder het minimum en een bestelling zonder toeslag. Controleer het eindbedrag, de toeslagregel, de onbetaalde status, de factuur en de e-mails.

## Problemen oplossen

Ontbreekt rembours, controleer dan de winkel, de activering en volgorde van de regels, de vervoerder, de bezorgzone, de valuta en het productbedrag na korting. Wordt de bestelling niet aangemaakt, laad de betaalpagina opnieuw en probeer het met de actuele winkelwagen. Bekijk de laatste modulemelding onder Geavanceerde instellingen → Logs.

## Updates

Maak een back-up, test de goedgekeurde ZIP en herhaal acceptatie. Versiecontrole installeert updates niet automatisch.

## Licentie

[MIT License](LICENSE)

PrestaShop-module van [joobox.eu](https://joobox.eu/)

## Auteur en ondersteuning

Deze gratis GitHub-module bevat geen individuele technische ondersteuning. Installatie, configuratie, productietests, updates en probleemoplossing zijn betaalde Joobox PrestaShop Cloud-diensten of overeengekomen met JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
