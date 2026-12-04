# Betaling ved levering

Tilby postoppkrav med konfigurerbare avgifter og bestillingsgrenser etter transportør, leveringssone og valuta.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Oversikt

Betaling ved levering med et gebyr som beholdes når ordren redigeres.

## Hovedfunksjoner

Første samsvarende regel gjelder. Beløp bruker butikkens standardvaluta. Tilgjengelighetsgrenser bruker produkter etter produkt- og handlekurvrabatter inkludert avgifter, uten frakt, gaveinnpakning eller oppkravsgebyr. Gebyrberegning og Gratis fra bruker hele handlekurvtotalen før oppkravsgebyret. PrestaShop bruker kuponger gjennom sin innebygde funksjon; delte forsendelser støttes fortsatt ikke.

## Støttede versjoner

PrestaShop 8.x · PrestaShop 9.x

## Installasjon

Sikkerhetskopier og test i staging. Last ned installasjons-ZIP og SHA256 fra GitHub-utgivelsesvedlegg, kontroller hash og last opp i modulbehandleren. Ikke installer automatisk Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigurasjon

Hver butikk har egne regler og gebyrprodukter. Velg en butikk for å konfigurere betaling ved levering.

**Innstillinger → Regler for betaling ved levering → Legg til ny regel**

- **Legg til ny regel**. Legg til ny regel åpner et eget, tomt regelskjema og skjuler tabellen.
- **Transportør**. Velg transportøren regelen gjelder for. Transportørreferansen beholdes når PrestaShop oppretter en ny transportørversjon. Opprett separate regler for ulike transportører.
- **Transportørsone**. Velg leveringsadressens geografiske sone. Bare en samsvarende transportør og sone kan velge regelen; første aktive samsvarende regel vinner.
- **Tillatte valutaer**. Velg aktive valutaer regelen kan tilbys i. Minst én valuta må velges; et tomt valg samsvarer ikke med noen valuta. Beløpsgrensene bruker fortsatt butikkens standardvaluta.
- **Aktiv**. På gjør regelen kvalifisert. Av beholder regelen, men utelukker den fra matching i kassen. Kontroller rekkefølgen når flere regler samsvarer.

- **Gebyrtype**. Velg et fast gebyr eller en prosentsats. Grunnlaget er hele handlekurvens rabatterte total inkludert merverdiavgift, frakt og gaveinnpakning før oppkravsgebyret; produktgrensene beregnes separat. Det nominelle gebyret vises ved betalingsmåten i den vanlige kassen. Ett klikk på bestillingsknappen sender et signert øyeblikksbilde av produkter, regler og gebyr.
  - **Fast beløp**. Legg til det angitte pengebeløpet som gebyr.
  - **Prosent**. Beregn angitt prosent av det kvalifiserende handlekurvgrunnlaget; 2 betyr to prosent.
- **Gebyr**. Angi et ikke-negativt beløp for Fast beløp eller en prosent fra 0 til 100 for Prosent. Opptil seks desimaler godtas.
- **Avgiftsregelgruppe for gebyret**. Velg en eksisterende avgiftsregelgruppe i PrestaShop for gebyret; Ingen avgift bruker ingen gruppe. Avgiftsreglene bestemmer avgiften på gebyret, ikke denne veiledningen.
- **Det angitte gebyret inkluderer avgifter**. På tolker angitt gebyr som inkludert avgift. Av tolker det som ekskludert avgift. Velg riktig avgiftsregelgruppe og kontroller sluttprisen i kassen.

- **Tilby fra**. Minste produkttotal for å tilby oppkrav, inkludert avgifter og etter innebygde produktrabatter og handlekurvkuponger. Frakt, gaveinnpakning og oppkravstjenesteprodukter er utelatt. Angi beløpet i den valgte butikkens standardvaluta. Nøyaktig minimum er tillatt; null deaktiverer en positiv nedre grense. Eksempel: minimum 15 EUR og rabatterte produkter verdt 10 EUR gir ikke oppkrav selv om frakt øker ordretotalen.
- **Tilby opptil (0 = ubegrenset)**. Største produkttotal for å tilby oppkrav, på samme grunnlag med bare rabatterte produkter inkludert avgifter som minimum. Nøyaktig maksimum er tillatt; et høyere beløp skjuler oppkrav. Angi beløpet i butikkens standardvaluta. Null betyr ubegrenset; et positivt maksimum kan ikke være under minimum. Grenser og kuponger kontrolleres igjen når ordren bekreftes.
- **Gratis fra (0 = deaktivert)**. Ved denne fulle rabatterte handlekurvsummen inkludert merverdiavgift, frakt og gaveinnpakning, men uten oppkravsgebyret, krever den samsvarende regelen ikke noe oppkravsgebyr. Null deaktiverer grensen for gebyrfritak, ikke regelen.

- **Lagre**. Lagre validerer den åpne regelen, lagrer den for den valgte butikken og viser tabellen igjen. Endring av felt eller brytere lagrer ingenting automatisk. Tilbake til regler forkaster ulagrede endringer.
- **Rediger**. Bruk blyantikonet på en regelrad for å åpne det utfylte skjemaet uten tabellen. Lagre oppdaterer regelen på dens nåværende plass og oppretter ingen kopi. Hvis en annen administrator endrer listen, må du laste den inn på nytt før du lagrer.
- **Slett valgt regel**. Bruk sletteikonet på den valgte raden for å åpne en bekreftelsesdialog. En bekreftelse fjerner bare denne regelen permanent fra den valgte butikken. Avbryt eller Escape lar den være uendret. De gjenværende reglene beholder rekkefølgen sin. Last inn listen på nytt hvis den er endret i en annen nettleserfane.
- **Tilbake til regler**. Tilbake til regler viser tabellen igjen uten å lagre det åpne skjemaet. Ulagrede endringer forkastes.

**Brukerveiledning**. Finn samme fane og innstillingsnavn som i konfigurasjonsskjemaet. Hver oppføring forklarer virkningen, hva du skal angi og tilgjengelige valg. Endre innstillingene for én butikk, og bruk deretter Lagre i den aktuelle delen.

## Bruk

Betal bestillingens totalbeløp til transportøren ved levering.

**Innledende status for ubetalt ordre**. Modulen bruker automatisk statusen Postoppkravsordre for alle slike bestillinger, også med eksisterende regler. Ordren bekreftes uten å merkes som betalt. Kundemeldinger aktiveres med systemmalen order_conf. Ingen annen status kan velges her. Butikker deler denne statusen; eksisterende ordrer endres ikke.

## Testing og kontroll

Legg inn én postoppkravsordre som gjest og én som innlogget kunde i en testbutikk. Prøv de nøyaktige beløpsgrensene, en rabattkupong, en handlekurv under minimum og en ordre uten gebyr. Kontroller sluttsummen, gebyrlinjen, ubetalt status, fakturaen og e-postene.

## Feilsøking

Hvis postoppkrav mangler, kontroller butikken, reglenes aktivering og rekkefølge, transportør, leveringssone, valuta og varebeløpet etter rabatt. Hvis ordren ikke opprettes, last inn kassen på nytt og prøv med oppdatert handlekurv. Se siste moduloppføring under Avanserte parametere → Logger.

## Oppdateringer

Sikkerhetskopier, test godkjent ZIP og gjenta akseptanse. Versjonskontroll installerer ikke oppdateringer automatisk.

## Lisens

[MIT License](LICENSE)

PrestaShop-modul fra [joobox.eu](https://joobox.eu/)

## Forfatter og støtte

Denne gratis GitHub-modulen har ikke individuell teknisk støtte. Installasjon, konfigurasjon, produksjonstester, oppdateringer og feilsøking er betalte Joobox PrestaShop Cloud-tjenester eller avtalt med JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
