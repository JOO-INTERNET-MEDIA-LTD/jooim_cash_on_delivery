# Bezuelung bei der Liwwerung

Bitt Bezuelung bei der Liwwerung mat astellbare Fraisen a Bestellgrenzen nom Transportdéngscht, der Liwwerzon an der Wärung un.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Iwwersiicht

Bezuelung per Nohuel mat enger Gebühr, déi beim Ännere vun der Bestellung erhale bleift.

## Haaptfunktiounen

Déi éischt passend Reegel gëllt. Beträg benotzen d'Standardwährung vum Buttek. Offerlimitte benotzen Produiten no Produit- a Weenchenrabatter inklusiv Steier, ouni Liwwerung, Kaddosverpakung oder Nohuelungsfrais. D'Fraisberechnung an Gratis ab benotzen de ganze Weenchegesamtbetrag virun der Nohuelungsfrais. PrestaShop applizéiert Bonge mat senger agebauter Funktioun; gedeelt Sendunge bleiwen net ënnerstëtzt.

## Ënnerstëtzt Versiounen

PrestaShop 8.x · PrestaShop 9.x

## Installatioun

Sécherheetskopie maachen an am Testbuttek testen. Installatiouns-ZIP a SHA256 aus de GitHub-Release-Annexen eroflueden, Hash kontrolléieren an am Modulmanager eroplueden. Net den automatesche Source code ZIP installéieren.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Astellungen

All Buttek huet eege Reegelen a Gebühreprodukter. Wielt e Buttek aus, fir d’Bezuelung per Nohuel ze konfiguréieren.

**Astellungen → Reegele fir d’Bezuelung per Nohuel → Nei Reegel derbäisetzen**

- **Nei Reegel derbäisetzen**. Nei Reegel derbäisetzen mécht e separat, eidelt Formulaire fir eng Reegel op a verstoppt d’Tabell.
- **Transporteur**. Wielt den Transporteur, fir deen dës Reegel gëllt. D'Transporteurreferenz bleift erhalen, wann PrestaShop eng nei Versioun vum Transporteur erstellt. Erstellt separat Reegele fir verschidden Transporteuren.
- **Zon vum Transporteur**. Wielt déi geografesch Zon vun der Liwweradress. Nëmmen e passenden Transporteur an eng passend Zon kënnen dës Reegel auswielen; déi éischt aktiv passend Reegel gewënnt.
- **Erlaabte Wärungen**. Wielt déi aktiv Währungen, an deenen dës Reegel ugebuede ka ginn. Mindestens eng Währung ass néideg; eng eidel Auswiel passt op keng Währung. Monetär Schwelle benotzen nach ëmmer d'Standardwährung vum Buttek.
- **Aktiv**. Un mécht d'Reegel uwendbar. Aus behält se, schléisst se awer vum Ofgläich an der Kees aus. Kontrolléiert d'Reiefolleg, wa méi Reegele passen.

- **Typ vun der Gebühr**. Wielt eng fest Frais oder e Prozentsaz. D’Berechnung benotzt de ganze reduzéierte Wuerekuerftotal inklusiv Steier, Versand a Kaddosverpakung virun der Nohnamefrais; d’Produktgrenze ginn getrennt berechent. Déi nominell Frais gëtt nieft der Bezuelmethod an der normaler Keess gewisen. Ee Klick op de Bestellknäppchen schéckt eng ënnerschriwwe Momentopnam vun de Produkter, Reegelen a Fraisen.
  - **Feste Betrag**. Füügt déi aginn monetär Frais dobäi.
  - **Prozentsaz**. Berechent den aginne Prozentsaz vun der berechtegter Wuerekuerfbasis; 2 heescht zwee Prozent.
- **Gebühr**. Gitt en net-negative Betrag fir Fest Betrag oder e Prozentsaz vun 0 bis 100 fir Prozentsaz an. Bis zu sechs Dezimalstelle ginn akzeptéiert.
- **Steierreegelgrupp vun der Gebühr**. Wielt eng bestoend PrestaShop-Steierreegelgrupp fir d'Frais; Keng Steier applizéiert keng Grupp. D'Steierreegele bestëmmen déi resultéierend Fraissteier, net dëst Handbuch.
- **Déi aginn Gebühr enthält Steieren**. Un behandelt déi aginne Frais als inklusiv Steier. Aus behandelt se als exklusiv Steier. Wielt déi passend Steierreegelgrupp a kontrolléiert de resultéierende Präis an der Kees.

- **Ubidde vun**. Mindestgesamtbetrag vun de Produite fir Nohuelung unzebidden, inklusiv Steier an no agebaute Produitrabatter a Weenchebongen. Liwwerung, Kaddosverpakung an Nohuelungsserviceproduite sinn ausgeschloss. Gitt de Betrag an der Standardwährung vum gewielte Buttek an. De geneeë Mindestbetrag ass erlaabt; null deaktivéiert eng positiv ënnescht Limitt. Beispill: Minimum 15 EUR a reduzéiert Produite fir 10 EUR bidden keng Nohuelung, och wann d'Liwwerung de Bestellungsgesamtbetrag erhéicht.
- **Ubidde bis (0 = onlimitéiert)**. Maximalgesamtbetrag vun de Produite fir Nohuelung unzebidden, op där selwechter Basis vu just reduzéierte Produiten inklusiv Steier wéi de Minimum. De geneeë Maximum ass erlaabt; e méi héije Betrag verstoppt Nohuelung. Gitt de Betrag an der Standardwährung vum Buttek an. Null bedeit onlimitéiert; e positive Maximum däerf net ënner dem Minimum leien. Limitten a Bonge ginn nei gepréift wann d'Bestellung bestätegt gëtt.
- **Gratis ab (0 = desaktivéiert)**. Wann dëse ganze reduzéierte Wuerekuerftotal inklusiv Steier, Versand a Kaddosverpakung, awer ouni Nohnamefrais, erreecht ass, verrechent déi passend Reegel keng Nohnamefrais. Null deaktivéiert d’Grenz fir d’Befreiung vun der Frais, net d’Reegel.

- **Späicheren**. Späicheren iwwerpréift déi oppe Reegel, späichert se fir de gewielte Buttek a weist d’Tabell nees. Eleng d’Felder oder Schalter z’änneren späichert näischt. Zréck bei d’Reegelen verwërft net gespäichert Ännerungen.
- **Änneren**. Benotzt d’Bläistëftsymbol an enger Reegelzeil, fir hiren ausgefëllte Formulaire ouni d’Tabell opzemaachen. Späicheren aktualiséiert d’Reegel op hirer aktueller Plaz a mécht keng Kopie. Wann en aneren Administrateur d’Lëscht ännert, luet se nei, ier Dir späichert.
- **Ausgewielte Reegel läschen**. Benotzt d’Läschsymbol an der gewielter Zeil, fir e Bestätegungsdialog opzemaachen. D’Bestätegung läscht nëmmen dës Reegel permanent aus dem gewielte Buttek. Ofbriechen oder Escape léisst se onverännert. Déi verbleiwend Reegele behalen hir Reiefolleg. Luet d’Lëscht nei, wann se an engem anere Browser-Tab geännert gouf.
- **Zréck bei d’Reegelen**. Zréck bei d’Reegelen weist d’Tabell nees, ouni den oppene Formulaire ze späicheren. Net gespäichert Ännerunge gi verworf.

**Handbuch**. Sicht déi selwecht Tab an Astellungsbezeechnung wéi am Konfiguratiounsformular. All Entrée erkläert d'Wierkung, wat anzeginn ass an déi verfügbar Optiounen. Ännert d'Astellunge fir ee Buttek a benotzt duerno de Späicheren-Knäppche vun där Sektioun.

## Benotzung

Bezuelt de Gesamtbetrag vun der Bestellung beim Liwweren un den Transporteur.

**Ufanksstatus vun der onbezuelter Bestellung**. De Modul benotzt automatesch de Status Bestellung géint Noremboursement fir all esou Bestellung, och bei bestoende Reegelen. D’Bestellung gëtt bestätegt, awer net als bezuelt markéiert. E-Mail-Notifikatioune benotzen d’Systemvirlag order_conf. Hei ass keen anere Status auswielbar. Geschäfter deelen dëse Status; bestoend Bestellunge bleiwen onverännert.

## Tester a Kontroll

Maacht am Testbuttek eng Bestellung per Nohuel als Gaascht an eng zweet mat engem Kont. Test déi genee Betragsgrenzen, e Bong, e Wuerekuerf ënner dem Minimum an eng Bestellung ouni Tax. Kontrolléiert de Schlussbetrag, d’Taxenzeil, den onbezuelte Status, d’Rechnung an d’E-Mailen.

## Problemer léisen

Wann d’Nohuel feelt, kontrolléiert de Buttek, d’Aktivéierung an d’Reiefolleg vun de Reegelen, den Transporteur, d’Liwwerzon, d’Wärung an de Wuerewäert no Remisen. Wann d’Bestellung net ugeluecht gëtt, luet d’Bezuelssäit nei a probéiert et mam aktuelle Wuerekuerf. Kuckt déi lescht Modulmeldung am PrestaShop-Protokoll.

## Aktualiséierungen

Sécherheetskopie maachen, approuvéierten ZIP testen an Ofnam widderhuelen. Versiounskontroll installéiert keng Aktualiséierungen automatesch.

## Lizenz

[MIT License](LICENSE)

PrestaShop-Modul vun [joobox.eu](https://joobox.eu/)

## Auteur an Ënnerstëtzung

Dëse gratis GitHub-Modul huet keng individuell technesch Ënnerstëtzung. Installatioun, Astellungen, Produktiounstester, Aktualiséierungen a Problemléisung si bezuelte Joobox PrestaShop Cloud-Servicer oder mat JOO INTERNET MEDIA LTD ofgemaach.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
