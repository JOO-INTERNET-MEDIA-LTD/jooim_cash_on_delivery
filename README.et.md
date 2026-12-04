# Tasumine kauba kättesaamisel

Paku sularahas kättetoimetamist koos konfigureeritavate tasude ja tellimislimiitidega vedaja, tarnepiirkonna ja valuuta järgi.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Ülevaade

Lunamakse tasuga, mis säilib tellimuse muutmisel.

## Põhifunktsioonid

Kehtib esimene sobiv reegel. Summad on poe vaikevaluutas. Pakkumise piirangud kasutavad tooteid pärast toote- ja ostukorvisoodustusi koos maksudega, ilma tarne, kingipakendi ja lunamaksutasuta. Tasu arvutus ja tasuvabastuse lävi kasutavad ostukorvi kogusummat enne lunamaksutasu. PrestaShop rakendab kuponge oma mehhanismiga; jagatud saadetisi endiselt ei toetata.

## Toetatud versioonid

PrestaShop 8.x · PrestaShop 9.x

## Paigaldamine

Varundage ja testige katsekeskkonnas. Laadige GitHubi väljalaske manustest paigaldus-ZIP ja SHA256, kontrollige räsi ning laadige moodulihaldurisse. Ärge kasutage automaatset Source code ZIP-i.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Seadistamine

Igal poel on eraldi reeglid ja tasutooted. Lunamakse seadistamiseks valige pood.

**Seaded → Lunamakse reeglid → Lisa uus reegel**

- **Lisa uus reegel**. „Lisa uus reegel” avab eraldi tühja reeglivormi ja peidab tabeli.
- **Vedaja**. Valige vedaja, kellele reegel rakendub. Vedaja viide säilib, kui PrestaShop loob uue vedajaversiooni. Looge eri vedajatele eraldi reeglid.
- **Vedaja tsoon**. Valige tarneaadressi geograafiline tsoon. Selle reegli saavad valida ainult sobiv vedaja ja tsoon; rakendub esimene aktiivne sobiv reegel.
- **Lubatud valuutad**. Valige aktiivsed valuutad, milles reeglit võib pakkuda. Vähemalt üks valuuta peab olema valitud; tühi valik ei sobi ühegi valuutaga. Rahalised piirmäärad kasutavad endiselt poe vaikevaluutat.
- **Aktiivne**. Sees muudab reegli rakendatavaks. Väljas säilitab reegli, kuid jätab selle kassas sobitamisest välja. Kontrollige reeglite järjestust, kui sobib mitu reeglit.

- **Tasu liik**. Valige kindel tasu või protsent. Arvutuse aluseks on ostukorvi allahindluste järgne kogusumma koos maksude, tarne ja kinkepakendiga, ilma lunamaksuta; see erineb toodete väärtusel põhinevatest saadavuspiiridest. Nominaalne tasu kuvatakse PrestaShopi kassas makseviisi kõrval. Peamine nupp saadab toodete, reeglite ja tasu allkirjastatud olekutõmmise; server lisab tasu teenusetoote ning kontrollib, et olek ei muutunud.
  - **Kindel summa**. Lisage sisestatud rahaline tasu.
  - **Protsent**. Arvutage sisestatud protsent sobivast ostukorvi alusest; 2 tähendab kahte protsenti.
- **Tasu**. Sisestage Fikseeritud summa jaoks mittenegatiivne summa või Protsendi jaoks väärtus 0 kuni 100. Lubatud on kuni kuus komakohta.
- **Tasu maksureeglite rühm**. Valige tasule olemasolev PrestaShopi maksureeglite rühm; Maksuta ei rakenda maksugruppi. Tasu lõpliku maksu määravad maksureeglid, mitte see juhend.
- **Sisestatud tasu sisaldab maksu**. Sees käsitleb sisestatud tasu koos maksudega. Väljas käsitleb seda ilma maksudeta. Valige vastav maksureeglite rühm ja kontrollige saadud kassahinda.

- **Paku alates summast**. Toodete miinimumsumma lunamaksu pakkumiseks koos maksudega ning pärast PrestaShopi tootesoodustusi ja ostukorvikuponge. Tarne, kingipakend ja lunamaksu teenusetooted on välistatud. Sisestage summa valitud poe vaikevaluutas. Täpne miinimum on lubatud; null keelab positiivse alampiiri. Näide: 15 EUR miinimum ja 10 EUR soodustustega tooteid ei võimalda lunamaksu isegi siis, kui tarne suurendab tellimuse kogusummat.
- **Paku kuni summani (0 = piiramatu)**. Toodete maksimumsumma lunamaksu pakkumiseks samal ainult soodustustega ja maksudega toodete alusel nagu miinimum. Täpne maksimum on lubatud; suurem summa peidab lunamaksu. Sisestage summa poe vaikevaluutas. Null tähendab piiranguta; positiivne maksimum ei tohi olla miinimumist väiksem. Piiranguid ja kuponge kontrollitakse tellimuse kinnitamisel uuesti.
- **Tasuta alates (0 = keelatud)**. Selle ostukorvi allahindluste järgse kogusumma juures koos maksude, tarne ja kinkepakendiga, ilma lunamaksuta, sobiv reegel tasu ei rakenda. Null lülitab välja lävendi, mitte reegli.

- **Salvesta**. „Salvesta” kontrollib avatud reeglit, salvestab selle valitud poe jaoks ja naaseb tabelisse. Ainult väljade või lülitite muutmine ei salvesta midagi. „Tagasi reeglite juurde” jätab salvestamata muudatused kõrvale.
- **Muuda**. Reegli rea pliiatsiikoon avab selle eeltäidetud vormi ilma tabelita. Salvestamine uuendab reeglit olemasoleval kohal ega loo koopiat. Kui teine administraator muudab loendit, laadige see enne salvestamist uuesti.
- **Kustuta valitud reegel**. Valitud rea kustutamisikoon avab kinnitusdialoogi. Kinnitamine eemaldab valitud poest jäädavalt ainult selle reegli; „Tühista” või Escape-klahv jätab selle muutmata. Ülejäänud reeglite järjestus säilib. Laadige loend uuesti, kui seda on teisel brauserivahekaardil muudetud.
- **Tagasi reeglite juurde**. „Tagasi reeglite juurde” naaseb tabelisse avatud vormi salvestamata. Salvestamata muudatused jäetakse kõrvale.

**Juhend**. Leidke sama vahekaart ja seadistuse nimi nagu seadistusvormil. Iga kirje selgitab mõju, sisestatavat väärtust ja valikuid. Muutke ühe poe seadistusi ning kasutage seejärel vastava jaotise nuppu Salvesta.

## Kasutamine

Tasuge tellimuse kogusumma vedajale kättetoimetamisel.

**Tasumata tellimuse esialgne olek**. Moodul kasutab automaatselt olekut Lunamaksuga tellimus kõigi selliste tellimuste puhul, ka olemasolevate reeglitega. Tellimus kinnitatakse, kuid seda ei märgita makstuks. Kliendi meiliteavitused lubatakse süsteemimalliga order_conf. Muud olekut siin valida ei saa. Poed jagavad sama olekut; olemasolevad tellimused ei muutu.

## Testimine ja kontroll

Tee testpoes üks lunamaksega tellimus külalisena ja teine sisselogitud kliendina. Proovi täpseid piirsummasid, kupongi, alla miinimumi jäävat ostukorvi ja tasuta lunamaksega tellimust. Kontrolli lõppsummat, tasurida, tasumata tellimuse olekut, arvet ja e-kirju.

## Tõrkeotsing

Kui lunamakse puudub, kontrolli poodi, reeglite aktiivsust ja järjestust, vedajat, tarnepiirkonda, valuutat ning toodete summat pärast allahindlusi. Kui tellimust ei teki, laadi kassa uuesti ja proovi ajakohase ostukorviga. Vaata mooduli viimast kirjet jaotises Täpsemad parameetrid → Logid.

## Uuendused

Varundage, testige heakskiidetud ZIP-i ja korrake vastuvõtuteste. Versioonikontroll ei paigalda uuendusi automaatselt.

## Litsents

[MIT License](LICENSE)

PrestaShopi mooduli autor [joobox.eu](https://joobox.eu/)

## Autor ja tugi

Tasuta GitHubi moodul ei sisalda individuaalset tehnilist tuge. Paigaldus, seadistus, tootmistestid, uuendused ja tõrkeotsing on tasulised Joobox PrestaShop Cloudi teenused või kokku lepitud JOO INTERNET MEDIA LTD-ga.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
