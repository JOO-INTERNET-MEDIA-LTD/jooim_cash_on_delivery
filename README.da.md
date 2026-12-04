# Betaling ved levering

Tilbyd efterkrav med konfigurerbare gebyrer og ordregrænser efter transportør, leveringszone og valuta.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Oversigt

Betaling pr. efterkrav med et gebyr, der bevares ved redigering af ordren.

## Vigtigste funktioner

Den første matchende regel gælder. Beløb bruger butikkens standardvaluta. Tilbudsgrænser bruger produkter efter produkt- og kurvrabatter inklusive moms, uden fragt, gaveindpakning eller efterkravsgebyr. Gebyrberegning og Gratis fra bruger hele kurvens total før efterkravsgebyret. PrestaShop anvender kuponer via sin egen funktionalitet; opdelte forsendelser understøttes fortsat ikke.

## Understøttede versioner

PrestaShop 8.x · PrestaShop 9.x

## Installation

Sikkerhedskopiér og test i staging. Hent installations-ZIP og SHA256 fra GitHub-releasebilag, kontrollér hash og upload via moduladministrationen. Brug ikke automatisk Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfiguration

Hver butik har uafhængige regler og gebyrprodukter. Vælg en butik for at konfigurere efterkrav.

**Indstillinger → Regler for efterkrav → Tilføj ny regel**

- **Tilføj ny regel**. Tilføj ny regel åbner en separat, tom regelformular og skjuler tabellen.
- **Transportør**. Vælg den fragtfører, som reglen gælder for. Fragtførerreferencen bevares, når PrestaShop opretter en ny fragtførerversion. Opret separate regler for forskellige fragtførere.
- **Transportørzone**. Vælg leveringsadressens geografiske zone. Kun en matchende fragtfører og zone kan vælge reglen; den første aktive matchende regel gælder.
- **Tilladte valutaer**. Vælg de aktive valutaer, som reglen må tilbydes i. Mindst én valuta skal vælges; et tomt valg matcher ingen valuta. Beløbsgrænser bruger stadig butikkens standardvaluta.
- **Aktiv**. Til gør reglen anvendelig. Fra bevarer reglen, men udelukker den fra matchning ved kassen. Kontrollér rækkefølgen, når flere regler matcher.

- **Gebyrtype**. Vælg et fast gebyr eller en procentdel. Grundlaget er hele kurvens total efter rabat inklusive moms, fragt og gaveindpakning før efterkravsgebyret; produktgrænserne beregnes særskilt. Det nominelle gebyr vises ved betalingsmetoden i den almindelige kasse. Ét klik på bestillingsknappen sender en signeret oversigt over produkter, regler og gebyr.
  - **Fast beløb**. Tilføj det indtastede gebyrbeløb.
  - **Procent**. Beregn den indtastede procentdel af det kvalificerede kurvegrundlag; 2 betyder to procent.
- **Gebyr**. Angiv et ikke-negativt beløb for Fast beløb eller en procentdel fra 0 til 100 for Procent. Op til seks decimaler accepteres.
- **Afgiftsregelgruppe for gebyret**. Vælg en eksisterende PrestaShop-afgiftsregelgruppe til gebyret; Ingen afgift anvender ingen afgiftsgruppe. Afgiftsreglerne bestemmer gebyrets resulterende afgift, ikke denne vejledning.
- **Det indtastede gebyr inkluderer afgifter**. Til behandler det indtastede gebyr som inklusive moms. Fra behandler det som eksklusive moms. Vælg den tilsvarende afgiftsregelgruppe, og kontrollér den resulterende pris ved kassen.

- **Tilbyd fra**. Mindste produkttotal for at tilbyde efterkrav, inklusive moms og efter PrestaShops produktrabatter og kurvkuponer. Fragt, gaveindpakning og serviceprodukter til efterkrav medregnes ikke. Angiv beløbet i den valgte butiks standardvaluta. Præcis minimumsbeløbet accepteres; nul deaktiverer en positiv nedre grænse. Eksempel: minimum 15 EUR og produkter efter rabat til 10 EUR giver ikke mulighed for efterkrav, selv når fragt øger ordretotalen.
- **Tilbyd op til (0 = ubegrænset)**. Største produkttotal for at tilbyde efterkrav, på samme grundlag med kun produkter efter rabat inklusive moms som minimumsgrænsen. Præcis maksimumsbeløbet accepteres; et højere beløb skjuler efterkrav. Angiv beløbet i butikkens standardvaluta. Nul betyder ubegrænset; et positivt maksimum må ikke være under minimum. Grænser og kuponer kontrolleres igen, når ordren bekræftes.
- **Gratis fra (0 = deaktiveret)**. Ved denne fulde kurvtotal efter rabat inklusive moms, fragt og gaveindpakning, men uden efterkravsgebyret, opkræver den matchende regel intet efterkravsgebyr. Nul deaktiverer gebyrfrihedsgrænsen, ikke reglen.

- **Gem**. Gem validerer den åbne regel, gemmer den for den valgte butik og viser tabellen igen. Ændringer af felter eller kontakter bliver ikke gemt automatisk. Tilbage til regler kasserer ikke-gemte ændringer.
- **Rediger**. Brug blyantsikonet i en regelrække til at åbne den udfyldte formular uden tabellen. Gem opdaterer reglen på dens nuværende plads og opretter ikke en kopi. Hvis en anden administrator ændrer listen, skal du genindlæse den, før du gemmer.
- **Slet den valgte regel**. Brug sletteikonet i den valgte række til at åbne en bekræftelsesdialog. En bekræftelse sletter kun denne regel permanent fra den valgte butik. Annuller eller Escape lader den være uændret. De øvrige regler bevarer deres rækkefølge. Genindlæs listen, hvis den er ændret i en anden browserfane.
- **Tilbage til regler**. Tilbage til regler viser tabellen igen uden at gemme den åbne formular. Ikke-gemte ændringer kasseres.

**Vejledning**. Find samme fane og indstillingsnavn som i konfigurationsformularen. Hver post forklarer virkningen, hvad der skal indtastes, og de tilgængelige valg. Ret indstillinger for én butik, og brug derefter afsnittets Gem-knap.

## Brug

Betal ordrens samlede beløb til transportøren ved levering.

**Indledende status for ubetalte ordrer**. Modulet bruger automatisk status Ordre pr. efterkrav for alle efterkravsordrer, også med eksisterende regler. Ordren bekræftes uden at blive markeret som betalt. Kundemails aktiveres med systemskabelonen order_conf. En anden status kan ikke vælges her. Butikker deler denne status; eksisterende ordrer ændres ikke.

## Test og kontrol

Afgiv én ordre med efterkrav som gæst og én som indlogget kunde i en testbutik. Afprøv de nøjagtige beløbsgrænser, en rabatkupon, en kurv under minimum og en ordre uden gebyr. Kontrollér slutbeløbet, gebyrlinjen, den ubetalte efterkravsstatus, fakturaen og e-mails.

## Fejlfinding

Hvis efterkrav mangler, så kontrollér butik, reglernes aktivering og rækkefølge, fragtfirma, leveringszone, valuta og varebeløb efter rabat. Hvis ordren ikke oprettes, så genindlæs betalingssiden og prøv med den opdaterede kurv. Se modulets seneste post under Avancerede parametre → Logfiler.

## Opdateringer

Sikkerhedskopiér, test den godkendte ZIP og gentag accept. Versionskontrol installerer ikke opdateringer automatisk.

## Licens

[MIT License](LICENSE)

PrestaShop-modul fra [joobox.eu](https://joobox.eu/)

## Forfatter og support

Dette gratis GitHub-modul har ingen individuel teknisk support. Installation, konfiguration, produktionstest, opdateringer og fejlfinding er betalte Joobox PrestaShop Cloud-tjenester eller aftalt med JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
