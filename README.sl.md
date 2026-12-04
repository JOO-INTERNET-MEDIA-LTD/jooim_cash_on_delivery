# Plačilo po povzetju

Ponudite gotovino ob dostavi z nastavljivimi pristojbinami in omejitvami naročil glede na prevoznika, območje dostave in valuto.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Pregled

Plačilo po povzetju s pristojbino, ki se ohrani pri urejanju naročila.

## Glavne funkcije

Velja prvo ujemajoče se pravilo. Zneski so v privzeti valuti trgovine. Meje ponudbe uporabljajo izdelke po popustih na izdelke in košarico z davkom, brez dostave, darilnega zavijanja ali provizije za povzetje. Izračun provizije in prag brezplačnosti uporabljata celoten znesek košarice pred provizijo za povzetje. PrestaShop kupone uporabi izvorno; razdeljene pošiljke ostajajo nepodprte.

## Podprte različice

PrestaShop 8.x · PrestaShop 9.x

## Namestitev

Varnostno kopirajte in testirajte izven produkcije. Prenesite namestitveni ZIP in SHA256 iz prilog GitHub izdaje, preverite vsoto in naložite z upraviteljem modulov. Ne uporabljajte samodejnega Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Nastavitve

Vsaka trgovina ima ločena pravila in izdelke za pristojbine. Izberite trgovino za nastavitev plačila po povzetju.

**Nastavitve → Pravila za plačilo po povzetju → Dodaj novo pravilo**

- **Dodaj novo pravilo**. »Dodaj novo pravilo« odpre ločen prazen obrazec pravila in skrije tabelo.
- **Dostavljavec**. Izberite dostavljavca, za katerega velja pravilo. Njegova referenca se ohrani, ko PrestaShop ustvari novo različico dostavljavca. Ustvarite ločena pravila za različne dostavljavce.
- **Območje dostavljavca**. Izberite geografsko območje naslova dostave. Ujemati se morata dostavljavec in območje; uporabi se prvo aktivno ujemajoče pravilo.
- **Dovoljene valute**. Izberite aktivne valute, v katerih je mogoče ponuditi pravilo. Izbrana mora biti vsaj ena; prazen izbor se ne ujema z nobeno valuto. Denarni pragovi še vedno uporabljajo privzeto valuto trgovine.
- **Aktivno**. Vključeno omogoči uporabo pravila. Izključeno ga ohrani, a izloči iz izbire pri zaključku nakupa. Preverite vrstni red, kadar se ujema več pravil.

- **Vrsta pristojbine**. Izberite fiksno nadomestilo ali odstotek. Osnova izračuna je skupni znesek košarice po popustih, z davkom, dostavo in darilnim zavijanjem, brez nadomestila za plačilo po povzetju; razlikuje se od omejitev razpoložljivosti glede na vrednost izdelkov. Nominalno nadomestilo je prikazano ob načinu plačila v blagajni PrestaShop. Glavni gumb pošlje podpisan posnetek izdelkov, pravil in nadomestila; strežnik doda storitveni izdelek nadomestila in preveri, da posnetek ostane nespremenjen.
  - **Fiksni znesek**. Dodajte vneseno denarno pristojbino.
  - **Odstotek**. Izračunajte vneseni odstotek upravičene osnove košarice; 2 pomeni dva odstotka.
- **Pristojbina**. Vnesite nenegativen znesek za Fiksni znesek ali odstotek od 0 do 100 za Odstotek. Dovoljenih je do šest decimalnih mest.
- **Skupina davčnih pravil za pristojbino**. Izberite obstoječo skupino davčnih pravil PrestaShopa za pristojbino; Brez davka ne uporabi skupine. Davčna pravila določajo davek pristojbine, ne ta priročnik.
- **Vnesena pristojbina vključuje davek**. Vključeno obravnava vneseno pristojbino kot znesek z davkom. Izključeno kot znesek brez davka. Izberite ustrezno skupino davčnih pravil in preverite končno ceno pri zaključku nakupa.

- **Ponudi od zneska**. Najnižji skupni znesek izdelkov za ponudbo povzetja, z davkom in po izvornih popustih na izdelke ter kuponih košarice. Dostava, darilno zavijanje in storitveni izdelki povzetja so izključeni. Vnesite znesek v privzeti valuti izbrane trgovine. Točni minimum je dovoljen; nič izklopi pozitivno spodnjo mejo. Primer: minimum 15 EUR in izdelki po popustih za 10 EUR ne omogočajo povzetja, tudi če dostava zviša skupni znesek naročila.
- **Ponudi do zneska (0 = neomejeno)**. Najvišji skupni znesek izdelkov za ponudbo povzetja, na isti osnovi samo izdelkov po popustih z davkom kot minimum. Točni maksimum je dovoljen; višji znesek skrije povzetje. Vnesite znesek v privzeti valuti trgovine. Nič pomeni neomejeno; pozitivni maksimum ne sme biti pod minimumom. Meje in kuponi se ponovno preverijo ob potrditvi naročila.
- **Brezplačno od (0 = onemogočeno)**. Pri tem skupnem znesku košarice po popustih, z davkom, dostavo in darilnim zavijanjem, brez nadomestila za plačilo po povzetju, ustrezno pravilo ne zaračuna nadomestila. Nič izklopi prag, ne pravila.

- **Shrani**. »Shrani« preveri odprto pravilo, ga shrani za izbrano trgovino in vas vrne v tabelo. Samo urejanje polj ali stikal ne shrani ničesar. »Nazaj na pravila« zavrže neshranjene spremembe.
- **Uredi**. Z ikono svinčnika v vrstici pravila odprite njegov izpolnjeni obrazec brez tabele. Shranjevanje posodobi pravilo na obstoječem mestu in ne ustvari kopije. Če drug skrbnik spremeni seznam, ga pred shranjevanjem znova naložite.
- **Izbriši izbrano pravilo**. Z ikono za brisanje v izbrani vrstici odprite potrditveno pogovorno okno. Potrditev trajno odstrani samo to pravilo iz izbrane trgovine; »Prekliči« ali tipka Escape ga pusti nespremenjenega. Preostala pravila ohranijo svoj vrstni red. Seznam znova naložite, če je bil spremenjen v drugem zavihku brskalnika.
- **Nazaj na pravila**. »Nazaj na pravila« vas vrne v tabelo brez shranjevanja odprtega obrazca. Neshranjene spremembe se zavržejo.

**Priročnik**. Poiščite isti zavihek in ime nastavitve kot v konfiguracijskem obrazcu. Vsak vnos razloži učinek, kaj vnesti in razpoložljive možnosti. Spremenite nastavitve ene trgovine, nato uporabite gumb Shrani v ustreznem razdelku.

## Uporaba

Celoten znesek naročila plačajte dostavljavcu ob dostavi.

**Začetno stanje neplačanega naročila**. Modul samodejno uporablja stanje Naročilo po povzetju za vsa takšna naročila, tudi pri obstoječih pravilih. Naročilo potrdi, ne da bi ga označil kot plačanega. Vključi e-poštna obvestila kupcu s sistemsko predlogo order_conf. Drugega stanja tukaj ni mogoče izbrati. Trgovine uporabljajo skupno stanje; obstoječa naročila se ne spreminjajo.

## Testiranje in preverjanje

V preizkusni trgovini oddajte eno naročilo po povzetju kot gost in drugo kot prijavljeni kupec. Preizkusite točne mejne vrednosti, kupon, košarico pod najnižjim zneskom in naročilo brez doplačila. Preverite končni znesek, postavko doplačila, stanje neplačanega naročila, račun in e-pošto.

## Odpravljanje težav

Če plačila po povzetju ni, preverite trgovino, aktivnost in vrstni red pravil, prevoznika, območje dostave, valuto in vrednost izdelkov po popustu. Če naročilo ni ustvarjeno, osvežite blagajno in poskusite s trenutno košarico. Zadnji zapis modula poiščite v Napredni parametri → Dnevniki.

## Posodobitve

Varnostno kopirajte, testirajte odobren ZIP in ponovite prevzem. Preverjanje različic ne namešča posodobitev samodejno.

## Licenca

[MIT License](LICENSE)

Modul PrestaShop ponudnika [joobox.eu](https://joobox.eu/)

## Avtor in podpora

Brezplačni GitHub modul nima individualne tehnične podpore. Namestitev, nastavitve, produkcijski preizkusi, posodobitve in odpravljanje težav so plačljive storitve Joobox PrestaShop Cloud ali dogovorjene z JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
