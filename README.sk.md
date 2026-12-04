# Platba na dobierku

Ponúknite platbu na dobierku s nastaviteľnými poplatkami a limitmi objednávky podľa dopravcu, zóny doručenia a meny.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Prehľad

Ponúknite dobierku s pevným poplatkom alebo percentom, limitmi objednávky a samostatnými pravidlami pre každý obchod. Poplatok sa uloží ako položka objednávky a faktúry.

## Hlavné funkcie

Pri pokladni platí prvé aktívne pravidlo, ktoré zodpovedá dopravcovi, zóne, mene a sume. Limity dobierky vychádzajú z ceny tovaru po zľavách vrátane dane. Percentuálny poplatok a hranica bezplatnej dobierky vychádzajú z celého košíka po zľavách pred poplatkom za dobierku.

## Podporované verzie

PrestaShop 8.x · PrestaShop 9.x

## Inštalácia

Zálohujte obchod a inštaláciu najprv vyskúšajte v testovacom prostredí. Z príloh vydania stiahnite inštalačný ZIP a súbor SHA-256. Po overení kontrolného súčtu nahrajte ZIP cez Správcu modulov.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigurácia

Každý obchod má samostatné pravidlá a poplatkové produkty. Vyberte obchod, v ktorom chcete nastaviť dobierku.

**Nastavenia → Pravidlá dobierky → Pridať nové pravidlo**

- **Pridať nové pravidlo**. Pridať nové pravidlo otvorí samostatný prázdny formulár a skryje tabuľku.
- **Dopravca**. Vyberte dopravcu, pre ktorého pravidlo platí. Ukladá sa referencia dopravcu, ktorá zostáva aj pri vytvorení novej verzie dopravcu v PrestaShop. Pre iných dopravcov vytvorte samostatné pravidlá.
- **Zóna dopravcu**. Vyberte geografickú zónu doručovacej adresy. Pravidlo sa vyberie iba pri zhode dopravcu a zóny; použije sa prvé aktívne vyhovujúce pravidlo.
- **Povolené meny**. Vyberte aktívne meny, v ktorých sa môže pravidlo ponúkať. Vyberte aspoň jednu menu; prázdny výber nevyhovuje žiadnej mene. Peňažné hranice sa naďalej vyhodnocujú v predvolenej mene obchodu.
- **Aktívne**. Zapnutie povolí použitie pravidla. Vypnutie ho ponechá uložené, ale vylúči z výberu pri objednávke. Ak vyhovuje viac pravidiel, skontrolujte ich poradie.

- **Typ príplatku**. Vyberte pevný poplatok alebo percento. Základom je celková suma košíka po zľavách vrátane dane, dopravy a darčekového balenia, bez poplatku za dobierku; limity ponuky sa počítajú samostatne iba z produktov. Nominálny poplatok sa zobrazuje pri platbe dobierkou priamo v pokladni. Objednávku potvrdíte štandardným tlačidlom pokladne bez ďalšej potvrdzovacej stránky modulu.
  - **Pevná suma**. Pripočíta zadanú peňažnú sumu.
  - **Percento**. Vypočíta zadané percento zo základu košíka, ktorý spĺňa podmienky; 2 znamená dve percentá.
- **Suma dobierky**. Pri pevnej sume zadajte nezápornú sumu, pri percentách hodnotu 0 až 100. Povolených je najviac šesť desatinných miest.
- **Daňová skupina poplatku**. Vyberte existujúcu skupinu daňových pravidiel PrestaShop pre poplatok; Bez dane nepriradí daňovú skupinu. Výslednú daň poplatku určujú daňové pravidlá, nie tento návod.
- **Zadaný poplatok je s daňou**. Zapnuté znamená poplatok zadaný s daňou, vypnuté bez dane. Vyberte príslušnú skupinu daňových pravidiel a overte výslednú cenu v objednávke.

- **Dobierku ponúkať od sumy**. Minimálna celková cena produktov na ponúknutie dobierky vrátane dane a po pôvodných produktových zľavách a kupónoch košíka. Doprava, darčekové balenie a produkty služby dobierky sa nezapočítavajú. Zadajte sumu v predvolenej mene vybraného obchodu. Presná minimálna suma je povolená; nula vypne kladnú dolnú hranicu. Príklad: pri minime 15 EUR a produktoch po zľavách v hodnote 10 EUR sa dobierka neponúkne, ani keď doprava zvýši celkovú sumu objednávky.
- **Dobierku ponúkať do sumy (0 = bez obmedzenia)**. Maximálna celková cena produktov na ponúknutie dobierky s rovnakým základom ako minimum: iba produkty po zľavách vrátane dane. Presná maximálna suma je povolená; vyššia suma dobierku skryje. Zadajte sumu v predvolenej mene obchodu. Nula znamená bez obmedzenia; kladné maximum nesmie byť nižšie ako minimum. Limity a kupóny sa znova kontrolujú pri potvrdení objednávky.
- **Dobierka zadarmo od sumy (0 = vypnuté)**. Pri tejto celkovej sume košíka po zľavách vrátane dane, dopravy a darčekového balenia, bez poplatku za dobierku, vyhovujúce pravidlo neúčtuje poplatok za dobierku. Nula vypne hranicu oslobodenia od poplatku, nie pravidlo.

- **Uložiť**. Uložiť overí otvorené pravidlo, uloží ho pre vybraný obchod a vráti zobrazenie tabuľky. Samotná úprava polí alebo prepínačov nič neuloží. Späť na pravidlá zahodí neuložené zmeny.
- **Upraviť**. Ikona ceruzky v riadku pravidla otvorí jeho predvyplnený formulár bez tabuľky. Uloženie upraví toto pravidlo na jeho pôvodnom mieste; nevytvorí kópiu. Ak iný správca zmení zoznam, pred uložením ho obnovte.
- **Odstrániť vybrané pravidlo**. Ikona vymazania vo vybranom riadku otvorí potvrdzovacie okno. Potvrdenie natrvalo odstráni iba toto pravidlo z vybraného obchodu; Zrušiť alebo kláves Escape ho ponechá bez zmeny. Ostatné pravidlá si zachovajú poradie. Ak sa zoznam zmenil v inej karte prehliadača, obnovte ho.
- **Späť na pravidlá**. Späť na pravidlá vráti zobrazenie tabuľky bez uloženia otvoreného formulára. Neuložené zmeny sa zahodia.

**Manuál**. Nájdite rovnaký tab a názov voľby ako vo formulári nastavení. Pri každej voľbe je vysvetlený účinok, čo zadať a význam dostupných možností. Vyberte konkrétny obchod a zmeny potvrďte tlačidlom Uložiť v danej časti.

## Používanie

Celkovú sumu objednávky zaplaťte dopravcovi pri doručení.

**Počiatočný stav nezaplatenej objednávky**. Modul automaticky používa stav Objednávka s dobierkou pre každú objednávku na dobierku vrátane existujúcich pravidiel. Objednávku potvrdí, ale neoznačí ju za zaplatenú; zapne e-mailové upozornenie zákazníkovi a priradí systémovú šablónu order_conf. Tu nemožno vybrať iný stav. Rovnaký systémový stav používajú všetky obchody; existujúce objednávky sa nemenia.

## Testovanie a overenie

V testovacom obchode vytvorte jednu objednávku na dobierku ako hosť a druhú ako prihlásený zákazník. Skúste presnú dolnú aj hornú hranicu, zľavový kupón, košík pod minimom a košík s dobierkou bez poplatku. Skontrolujte sumu, riadok poplatku, nezaplatený stav dobierky, faktúru a doručené e-maily.

## Riešenie problémov

Ak dobierka chýba, skontrolujte obchod, aktiváciu a poradie pravidiel, dopravcu, zónu doručenia, menu a cenu tovaru po zľavách. Ak vás pokladňa vráti späť bez vytvorenia objednávky, obnovte ju a skúste to s aktuálnym košíkom. Pozrite posledný záznam modulu v časti Rozšírené nastavenia → Protokoly.

## Aktualizácie

Nový ZIP najprv overte a vyskúšajte v testovacom obchode. Panel Kontrola aktualizácií zobrazí stav vydania na GitHube. Aktualizáciu vykonáte nahratím inštalačného balíka.

## Licencia

[MIT License](LICENSE)

PrestaShop modul od [joobox.eu](https://joobox.eu/)

## Autor a podpora

Bezplatný GitHub modul sa poskytuje bez individuálnej technickej podpory. Inštalácia, konfigurácia, produkčné testovanie, aktualizácie a riešenie problémov sú platené služby Joobox PrestaShop Cloud alebo služby výslovne dohodnuté s JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
