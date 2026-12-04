# Apmokėjimas pristatymo metu

Siūlykite grynuosius pristatymo metu su konfigūruojamais mokesčiais ir užsakymų limitais pagal vežėją, pristatymo zoną ir valiutą.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Apžvalga

Apmokėjimas pristatymo metu su mokesčiu, kuris išsaugomas redaguojant užsakymą.

## Pagrindinės funkcijos

Taikoma pirmoji atitinkanti taisyklė. Sumos nurodomos numatytąja parduotuvės valiuta. Pasiūlymo ribos naudoja prekes po prekių ir krepšelio nuolaidų su mokesčiais, be pristatymo, dovanų pakavimo ar mokėjimo pristatymo metu mokesčio. Mokesčio skaičiavimas ir nemokamumo slenkstis naudoja visą krepšelio sumą prieš šį mokestį. PrestaShop kuponus taiko savo mechanizmu; padalytos siuntos vis dar nepalaikomos.

## Palaikomos versijos

PrestaShop 8.x · PrestaShop 9.x

## Diegimas

Sukurkite kopiją ir testuokite bandomojoje aplinkoje. Atsisiųskite diegimo ZIP ir SHA256 iš GitHub laidos priedų, patikrinkite sumą ir įkelkite per modulių valdymą. Nenaudokite automatinio Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigūracija

Kiekviena parduotuvė turi atskiras taisykles ir mokesčio prekes. Pasirinkite parduotuvę, kad nustatytumėte apmokėjimą pristatymo metu.

**Nustatymai → Apmokėjimo pristatymo metu taisyklės → Pridėti naują taisyklę**

- **Pridėti naują taisyklę**. „Pridėti naują taisyklę“ atveria atskirą tuščią taisyklės formą ir paslepia lentelę.
- **Vežėjas**. Pasirinkite vežėją, kuriam taikoma taisyklė. Vežėjo nuorodos identifikatorius išlieka, kai PrestaShop sukuria naują jo versiją. Skirtingiems vežėjams kurkite atskiras taisykles.
- **Vežėjo zona**. Pasirinkite pristatymo adreso geografinę zoną. Turi atitikti ir vežėjas, ir zona; naudojama pirmoji aktyvi atitinkanti taisyklė.
- **Leidžiamos valiutos**. Pasirinkite aktyvias valiutas, kuriomis ši taisyklė gali būti siūloma. Būtina bent viena valiuta; tuščias pasirinkimas neatitinka jokios valiutos. Piniginės ribos vis tiek naudoja numatytąją parduotuvės valiutą.
- **Aktyvi**. Įjungta leidžia taikyti taisyklę. Išjungta ją išsaugo, bet neįtraukia į pasirinkimą atsiskaitant. Patikrinkite taisyklių tvarką, kai atitinka kelios.

- **Mokesčio tipas**. Pasirinkite fiksuotą mokestį arba procentą. Skaičiavimo pagrindas yra visa krepšelio suma po nuolaidų su mokesčiais, pristatymu ir dovanų pakavimu, be mokėjimo pristatymo metu mokesčio; jis skiriasi nuo prieinamumo ribų pagal prekių vertę. Nominalus mokestis rodomas šalia mokėjimo būdo PrestaShop atsiskaitymo puslapyje. Pagrindinis mygtukas siunčia pasirašytą prekių, taisyklių ir mokesčio būsenos momentinę kopiją; serveris prideda mokesčio paslaugos prekę ir patikrina, ar būsena nepasikeitė.
  - **Fiksuota suma**. Pridėkite įvestą piniginį mokestį.
  - **Procentai**. Apskaičiuokite įvestą tinkamos krepšelio bazės procentą; 2 reiškia du procentus.
- **Mokestis**. Fiksuotai sumai įveskite neneigiamą sumą, o Procentui – nuo 0 iki 100 procentų. Priimama iki šešių skaitmenų po kablelio.
- **Mokesčio apmokestinimo taisyklių grupė**. Pasirinkite esamą PrestaShop mokesčių taisyklių grupę rinkliavai; Be mokesčių netaiko jokios grupės. Gautą rinkliavos mokestį nustato mokesčių taisyklės, ne šis vadovas.
- **Įvesta suma apima mokesčius**. Įjungta laiko įvestą mokestį suma su mokesčiais. Išjungta – suma be mokesčių. Pasirinkite atitinkamą mokesčių taisyklių grupę ir patikrinkite galutinę atsiskaitymo kainą.

- **Siūlyti nuo sumos**. Mažiausia prekių suma mokėjimui pristatymo metu siūlyti, su mokesčiais ir po pradinių prekių nuolaidų bei krepšelio kuponų. Pristatymas, dovanų pakavimas ir šio mokėjimo paslaugos prekės neįtraukiami. Įveskite sumą pasirinktos parduotuvės numatytąja valiuta. Tikslus minimumas leidžiamas; nulis išjungia teigiamą apatinę ribą. Pavyzdys: esant 15 EUR minimumui ir 10 EUR vertės prekėms po nuolaidų toks mokėjimas nesiūlomas, net jei pristatymas padidina bendrą užsakymo sumą.
- **Siūlyti iki sumos (0 = neribota)**. Didžiausia prekių suma mokėjimui pristatymo metu siūlyti, tuo pačiu kaip minimumas tik prekių po nuolaidų su mokesčiais pagrindu. Tikslus maksimumas leidžiamas; didesnė suma paslepia šį mokėjimą. Įveskite sumą parduotuvės numatytąja valiuta. Nulis reiškia neribotai; teigiamas maksimumas negali būti mažesnis už minimumą. Ribos ir kuponai dar kartą tikrinami patvirtinant užsakymą.
- **Nemokamai nuo (0 = išjungta)**. Pasiekus šią visą krepšelio sumą po nuolaidų su mokesčiais, pristatymu ir dovanų pakavimu, be mokėjimo pristatymo metu mokesčio, atitinkama taisyklė mokesčio netaiko. Nulis išjungia slenkstį, o ne taisyklę.

- **Išsaugoti**. „Išsaugoti“ patikrina atvertą taisyklę, išsaugo ją pasirinktai parduotuvei ir grąžina į lentelę. Vien laukų ar jungiklių redagavimas nieko neišsaugo. „Grįžti į taisykles“ atmeta neišsaugotus pakeitimus.
- **Redaguoti**. Taisyklės eilutėje esančia pieštuko piktograma atverkite užpildytą jos formą be lentelės. Išsaugojus atnaujinama taisyklė esamoje vietoje, o ne sukuriama kopija. Jei kitas administratorius pakeičia sąrašą, prieš išsaugodami įkelkite jį iš naujo.
- **Ištrinti pasirinktą taisyklę**. Pasirinktos eilutės trynimo piktograma atveria patvirtinimo dialogo langą. Patvirtinus visam laikui pašalinama tik ši taisyklė iš pasirinktos parduotuvės; „Atšaukti“ arba klavišas Escape palieka ją nepakeistą. Likusių taisyklių eilės tvarka išlieka. Įkelkite sąrašą iš naujo, jei jis pakeistas kitame naršyklės skirtuke.
- **Grįžti į taisykles**. „Grįžti į taisykles“ grąžina į lentelę neišsaugant atvertos formos. Neišsaugoti pakeitimai atmetami.

**Vadovas**. Raskite tą patį skirtuką ir nustatymo pavadinimą kaip konfigūracijos formoje. Kiekvienas įrašas paaiškina poveikį, ką įvesti ir galimus pasirinkimus. Pakeiskite vienos parduotuvės nustatymus, tada naudokite tos skilties mygtuką Išsaugoti.

## Naudojimas

Sumokėkite visą užsakymo sumą vežėjui pristatymo metu.

**Pradinė neapmokėto užsakymo būsena**. Modulis automatiškai naudoja būseną Užsakymas mokant pristatymo metu visiems tokiems užsakymams, įskaitant esamas taisykles. Užsakymas patvirtinamas, bet nepažymimas apmokėtu. Įjungiami el. pašto pranešimai klientui su sistemos šablonu order_conf. Kitos būsenos čia pasirinkti negalima. Parduotuvės dalijasi būsena; esami užsakymai nekeičiami.

## Testavimas ir patikra

Bandomojoje parduotuvėje pateikite vieną užsakymą su apmokėjimu pristatymo metu kaip svečias, o kitą prisijungę. Išbandykite tikslias ribas, kuponą, krepšelį žemiau minimumo ir užsakymą be priemokos. Patikrinkite galutinę sumą, priemokos eilutę, neapmokėto užsakymo būseną, sąskaitą ir el. laiškus.

## Trikčių šalinimas

Jei apmokėjimo pristatymo metu nėra, patikrinkite parduotuvę, taisyklių aktyvumą ir eilę, vežėją, zoną, valiutą ir prekių sumą po nuolaidų. Jei užsakymas nesukurtas, atnaujinkite atsiskaitymo puslapį ir bandykite dar kartą su naujausiu krepšeliu. Peržiūrėkite paskutinį modulio įrašą išplėstinių parametrų žurnale.

## Atnaujinimai

Kopijuokite, testuokite patvirtintą ZIP ir pakartokite priėmimą. Versijų tikrinimas automatiškai nediegia atnaujinimų.

## Licencija

[MIT License](LICENSE)

PrestaShop modulio kūrėjas [joobox.eu](https://joobox.eu/)

## Autorius ir pagalba

Nemokamas GitHub modulis neteikia individualios techninės pagalbos. Diegimas, konfigūracija, gamybiniai testai, atnaujinimai ir trikčių šalinimas yra mokamos Joobox PrestaShop Cloud paslaugos arba sutartos su JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
