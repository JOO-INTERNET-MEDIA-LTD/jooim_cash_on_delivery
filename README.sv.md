# Betalning vid leverans

Erbjud postförskott med konfigurerbara avgifter och ordergränser per transportör, leveranszon och valuta.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Översikt

Betalning mot postförskott med en avgift som bevaras när ordern redigeras.

## Huvudfunktioner

Första matchande regeln gäller. Belopp använder butikens standardvaluta. Tillgänglighetsgränser använder produkter efter produkt- och varukorgsrabatter inklusive skatt, utan frakt, presentinslagning eller postförskottsavgift. Avgiftsberäkning och Gratis från använder hela varukorgens total före postförskottsavgiften. PrestaShop tillämpar kuponger med sin inbyggda funktion; delade leveranser stöds fortfarande inte.

## Versioner som stöds

PrestaShop 8.x · PrestaShop 9.x

## Installation

Säkerhetskopiera och testa i staging. Hämta installations-ZIP och SHA256 från GitHub-releasebilagor, kontrollera hash och ladda upp via modulhanteraren. Installera inte automatiskt Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfiguration

Varje butik har egna regler och avgiftsprodukter. Välj en butik för att konfigurera postförskott.

**Inställningar → Regler för postförskott → Lägg till ny regel**

- **Lägg till ny regel**. Lägg till ny regel öppnar ett separat, tomt regelformulär och döljer tabellen.
- **Transportör**. Välj den transportör som regeln gäller för. Transportörsreferensen behålls när PrestaShop skapar en ny transportörsversion. Skapa separata regler för olika transportörer.
- **Transportörszon**. Välj leveransadressens geografiska zon. Endast en matchande transportör och zon kan välja regeln; den första aktiva matchande regeln gäller.
- **Tillåtna valutor**. Välj de aktiva valutor som regeln får erbjudas i. Minst en valuta måste väljas; ett tomt val matchar ingen valuta. Beloppsgränser använder fortfarande butikens standardvaluta.
- **Aktiv**. På gör regeln tillämplig. Av behåller regeln men utesluter den från matchningen i kassan. Kontrollera regelordningen när flera regler matchar.

- **Avgiftstyp**. Välj en fast avgift eller en procentsats. Underlaget är hela varukorgens rabatterade summa inklusive moms, frakt och presentinslagning före postförskottsavgiften; produktgränserna beräknas separat. Den nominella avgiften visas vid betalningsmetoden i den vanliga kassan. Ett klick på beställningsknappen skickar en signerad ögonblicksbild av produkter, regler och avgift.
  - **Fast belopp**. Lägg till den angivna avgiften i pengar.
  - **Procent**. Beräkna den angivna procentsatsen av det berättigade varukorgsunderlaget; 2 betyder två procent.
- **Avgift**. Ange ett icke-negativt belopp för Fast belopp eller en procentsats mellan 0 och 100 för Procent. Upp till sex decimaler accepteras.
- **Skatteregelgrupp för avgiften**. Välj en befintlig PrestaShop-skatteregelgrupp för avgiften; Ingen skatt tillämpar ingen skattegrupp. Skattereglerna bestämmer avgiftens skatt, inte denna handbok.
- **Den angivna avgiften inkluderar skatt**. På behandlar den angivna avgiften som inklusive skatt. Av behandlar den som exklusive skatt. Välj motsvarande skatteregelgrupp och kontrollera det resulterande kassapriset.

- **Erbjud från**. Minsta produktsumma för att erbjuda postförskott, inklusive skatt och efter inbyggda produktrabatter och varukorgskuponger. Frakt, presentinslagning och tjänsteprodukter för postförskott ingår inte. Ange beloppet i den valda butikens standardvaluta. Exakt minimibelopp tillåts; noll inaktiverar en positiv nedre gräns. Exempel: minimum 15 EUR och rabatterade produkter värda 10 EUR erbjuder inte postförskott även om frakten ökar ordertotalen.
- **Erbjud upp till (0 = obegränsat)**. Högsta produktsumma för att erbjuda postförskott, på samma grund med endast rabatterade produkter inklusive skatt som minimum. Exakt maximibelopp tillåts; högre belopp döljer postförskott. Ange beloppet i butikens standardvaluta. Noll betyder obegränsat; ett positivt maximum får inte understiga minimum. Gränser och kuponger kontrolleras igen när ordern bekräftas.
- **Gratis från (0 = inaktiverat)**. Vid denna fullständiga rabatterade varukorgssumma inklusive moms, frakt och presentinslagning, men utan postförskottsavgiften, tar den matchande regeln inte ut någon postförskottsavgift. Noll inaktiverar gränsen för avgiftsbefrielse, inte regeln.

- **Spara**. Spara validerar den öppna regeln, sparar den för den valda butiken och visar tabellen igen. Att ändra fält eller reglage sparar inget automatiskt. Tillbaka till regler kastar osparade ändringar.
- **Redigera**. Använd pennikonen på en regelrad för att öppna det ifyllda formuläret utan tabellen. Spara uppdaterar regeln på dess nuvarande plats och skapar ingen kopia. Om en annan administratör ändrar listan ska du läsa in den igen innan du sparar.
- **Ta bort vald regel**. Använd borttagningsikonen på den valda raden för att öppna en bekräftelsedialog. En bekräftelse tar permanent bort endast denna regel från den valda butiken. Avbryt eller Escape lämnar regeln oförändrad. De återstående reglerna behåller sin ordning. Läs in listan igen om den har ändrats i en annan webbläsarflik.
- **Tillbaka till regler**. Tillbaka till regler visar tabellen igen utan att spara det öppna formuläret. Osparade ändringar kastas.

**Handbok**. Hitta samma flik och inställningsnamn som i konfigurationsformuläret. Varje post förklarar effekten, vad som ska anges och tillgängliga val. Ändra inställningarna för en butik och använd sedan avsnittets Spara-knapp.

## Användning

Betala beställningens totalbelopp till transportören vid leverans.

**Inledande status för obetald order**. Modulen använder automatiskt statusen Postförskottsorder för alla sådana beställningar, även med befintliga regler. Beställningen bekräftas utan att markeras som betald. Kundmeddelanden aktiveras med systemmallen order_conf. Ingen annan status kan väljas här. Butiker delar samma status; befintliga beställningar ändras inte.

## Test och verifiering

Lägg en postförskottsorder som gäst och en som inloggad kund i en testbutik. Prova de exakta beloppsgränserna, en rabattkod, en varukorg under minimibeloppet och en avgiftsfri order. Kontrollera slutsumman, avgiftsraden, den obetalda statusen, fakturan och e-postmeddelandena.

## Felsökning

Om postförskott saknas, kontrollera butik, reglernas aktivering och ordning, transportör, leveranszon, valuta och varuvärde efter rabatt. Om ingen order skapas, ladda om kassan och försök igen med den aktuella varukorgen. Se den senaste modulposten under Avancerade parametrar → Loggar.

## Uppdateringar

Säkerhetskopiera, testa godkänd ZIP och upprepa acceptans. Versionskontrollen installerar inte uppdateringar automatiskt.

## Licens

[MIT License](LICENSE)

PrestaShop-modul från [joobox.eu](https://joobox.eu/)

## Författare och support

Denna kostnadsfria GitHub-modul saknar individuell teknisk support. Installation, konfiguration, produktionstester, uppdateringar och felsökning är betalda Joobox PrestaShop Cloud-tjänster eller avtalas med JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
