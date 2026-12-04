# Maksu toimituksen yhteydessä

Tarjoa postiennakkopalvelua konfiguroitavilla maksuilla ja tilausrajoilla operaattorin, toimitusalueen ja valuutan mukaan.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Yleiskuva

Postiennakkomaksu säilyy tilausta muokattaessa.

## Pääominaisuudet

Ensimmäinen vastaava sääntö ratkaisee. Summat käyttävät kaupan oletusvaluuttaa. Tarjoamisrajat käyttävät tuotteita tuote- ja ostoskorialennusten jälkeen veroineen ilman toimitusta, lahjapakkausta tai postiennakkomaksua. Maksun laskenta ja Maksuton alkaen käyttävät koko ostoskorin summaa ennen postiennakkomaksua. PrestaShop soveltaa kuponkeja omalla toiminnallaan; jaettuja lähetyksiä ei edelleenkään tueta.

## Tuetut versiot

PrestaShop 8.x · PrestaShop 9.x

## Asennus

Varmuuskopioi ja testaa testiympäristössä. Lataa asennus-ZIP ja SHA256 GitHub-julkaisun liitteistä, tarkista summa ja tuo moduulienhallinnasta. Älä asenna automaattista Source code ZIP:iä.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Asetukset

Jokaisella kaupalla on omat sääntönsä ja maksutuotteensa. Valitse kauppa määrittääksesi postiennakon asetukset.

**Asetukset → Postiennakkosäännöt → Lisää uusi sääntö**

- **Lisää uusi sääntö**. Lisää uusi sääntö avaa erillisen tyhjän sääntölomakkeen ja piilottaa taulukon.
- **Kuljetusyhtiö**. Valitse kuljetusliike, johon sääntöä sovelletaan. Kuljetusliikkeen viite säilyy, kun PrestaShop luo uuden version kuljetusliikkeestä. Luo eri kuljetusliikkeille omat säännöt.
- **Kuljetusyhtiön alue**. Valitse toimitusosoitteen maantieteellinen vyöhyke. Sääntö voidaan valita vain kuljetusliikkeen ja vyöhykkeen vastatessa; ensimmäinen aktiivinen vastaava sääntö voittaa.
- **Sallitut valuutat**. Valitse aktiiviset valuutat, joilla sääntö voidaan tarjota. Vähintään yksi valuutta on valittava; tyhjä valinta ei vastaa mitään valuuttaa. Rahamääräiset rajat käyttävät edelleen kaupan oletusvaluuttaa.
- **Aktiivinen**. Päällä tekee säännöstä soveltuvan. Pois säilyttää säännön mutta jättää sen pois kassalla tehtävästä hausta. Tarkista järjestys, jos usea sääntö vastaa.

- **Maksun tyyppi**. Valitse kiinteä maksu tai prosenttiosuus. Laskentaperuste on koko ostoskorin alennettu summa veroineen, toimituksineen ja lahjapakkauksineen ennen postiennakkomaksua; tuotteiden rajat lasketaan erikseen. Nimellinen maksu näkyy maksutavan vieressä tavallisella kassalla. Yksi tilauspainikkeen napsautus lähettää allekirjoitetun tilannekuvan tuotteista, säännöistä ja maksusta.
  - **Kiinteä summa**. Lisää annettu rahamääräinen maksu.
  - **Prosentti**. Laske annettu prosenttiosuus soveltuvasta ostoskorin perusteesta; 2 tarkoittaa kahta prosenttia.
- **Maksu**. Syötä ei-negatiivinen summa kiinteälle summalle tai prosentti 0–100 prosenttivaihtoehdolle. Enintään kuusi desimaalia hyväksytään.
- **Maksun verosääntöryhmä**. Valitse maksulle olemassa oleva PrestaShopin verosääntöryhmä; Ei veroa ei käytä ryhmää. Maksun veron määrittävät verosäännöt, ei tämä ohje.
- **Syötetty maksu sisältää veron**. Päällä tulkitsee maksun verolliseksi. Pois tulkitsee sen verottomaksi. Valitse vastaava verosääntöryhmä ja tarkista lopullinen kassahinta.

- **Tarjoa alkaen**. Tuotteiden vähimmäissumma postiennakon tarjoamiseen veroineen ja PrestaShopin tuotealennusten ja ostoskorikuponkien jälkeen. Toimitus, lahjapakkaus ja postiennakkopalvelutuotteet eivät sisälly. Anna summa valitun kaupan oletusvaluutassa. Tarkka vähimmäissumma sallitaan; nolla poistaa positiivisen alarajan käytöstä. Esimerkki: vähimmäissumma 15 EUR ja alennettuja tuotteita 10 EUR arvosta eivät tarjoa postiennakkoa, vaikka toimitus nostaisi tilaussummaa.
- **Tarjoa enintään (0 = rajoittamaton)**. Tuotteiden enimmäissumma postiennakon tarjoamiseen samalla alennettujen, verollisten tuotteiden perusteella kuin vähimmäissumma. Tarkka enimmäissumma sallitaan; suurempi summa piilottaa postiennakon. Anna summa kaupan oletusvaluutassa. Nolla tarkoittaa rajatonta; positiivinen enimmäissumma ei saa alittaa vähimmäissummaa. Rajat ja kupongit tarkistetaan uudelleen tilausta vahvistettaessa.
- **Ilmainen alkaen (0 = pois käytöstä)**. Kun tämä koko ostoskorin alennettu summa veroineen, toimituksineen ja lahjapakkauksineen mutta ilman postiennakkomaksua saavutetaan, vastaava sääntö ei peri postiennakkomaksua. Nolla poistaa maksuttomuusrajan käytöstä, ei sääntöä.

- **Tallenna**. Tallenna tarkistaa avoimen säännön, tallentaa sen valitulle kaupalle ja palauttaa taulukkoon. Pelkkä kenttien tai kytkinten muuttaminen ei tallenna mitään. Takaisin sääntöihin hylkää tallentamattomat muutokset.
- **Muokkaa**. Avaa säännön täytetty lomake ilman taulukkoa napsauttamalla sääntörivin kynäkuvaketta. Tallenna päivittää säännön sen nykyisellä paikalla eikä luo kopiota. Jos toinen ylläpitäjä muuttaa luetteloa, lataa se uudelleen ennen tallentamista.
- **Poista valittu sääntö**. Avaa vahvistusikkuna napsauttamalla valitun rivin poistokuvaketta. Vahvistus poistaa pysyvästi vain kyseisen säännön valitusta kaupasta. Peruuta tai Escape jättää sen ennalleen. Jäljelle jäävien sääntöjen järjestys säilyy. Lataa luettelo uudelleen, jos sitä on muutettu toisessa selainvälilehdessä.
- **Takaisin sääntöihin**. Takaisin sääntöihin palauttaa taulukkoon tallentamatta avointa lomaketta. Tallentamattomat muutokset hylätään.

**Käyttöohje**. Etsi sama välilehti ja asetuksen nimi kuin määrityslomakkeessa. Kukin kohta selittää vaikutuksen, syötettävän arvon ja vaihtoehdot. Muuta yhden kaupan asetuksia ja paina sitten kyseisen osion Tallenna-painiketta.

## Käyttö

Maksa tilauksen kokonaissumma kuljetusyhtiölle toimituksen yhteydessä.

**Maksamattoman tilauksen alkutila**. Moduuli käyttää automaattisesti Postiennakkotilaus-tilaa kaikissa postiennakkotilauksissa, myös nykyisissä säännöissä. Tilaus vahvistetaan merkitsemättä sitä maksetuksi. Asiakkaan sähköposti-ilmoitukset otetaan käyttöön järjestelmän order_conf-mallilla. Muuta tilaa ei voi valita tässä. Kaupat jakavat saman tilan; nykyisiä tilauksia ei muuteta.

## Testaus ja tarkistus

Tee testikaupassa yksi postiennakkotilaus vieraana ja toinen kirjautuneena asiakkaana. Testaa tarkat summan rajat, alennuskuponki, vähimmäisrajan alittava ostoskori ja kuluton tilaus. Tarkista loppusumma, kulurivi, maksamaton tila, lasku ja sähköpostit.

## Vianmääritys

Jos postiennakko puuttuu, tarkista kauppa, sääntöjen aktiivisuus ja järjestys, kuljetusliike, toimitusalue, valuutta ja tuotteiden summa alennusten jälkeen. Jos tilausta ei luoda, päivitä kassasivu ja yritä uudelleen nykyisellä ostoskorilla. Katso moduulin uusin merkintä kohdasta Lisäasetukset → Lokit.

## Päivitykset

Varmuuskopioi, testaa hyväksytty ZIP ja toista hyväksyntätestit. Versiotarkistus ei asenna päivityksiä automaattisesti.

## Lisenssi

[MIT License](LICENSE)

PrestaShop-moduulin tekijä [joobox.eu](https://joobox.eu/)

## Tekijä ja tuki

Ilmainen GitHub-moduuli ei sisällä henkilökohtaista teknistä tukea. Asennus, asetukset, tuotantotestaus, päivitykset ja vianmääritys ovat maksullisia Joobox PrestaShop Cloud-palveluja tai sovitaan JOO INTERNET MEDIA LTD:n kanssa.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
