# Plaćanje pouzećem

Ponudite gotovinu pri isporuci s podesivim naknadama i ograničenjima narudžbe prema prijevozniku, zoni isporuke i valuti.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Pregled

Plaćanje pouzećem s naknadom koja se zadržava pri izmjeni narudžbe.

## Glavne značajke

Primjenjuje se prvo podudarno pravilo. Iznosi su u zadanoj valuti trgovine. Ograničenja dostupnosti koriste proizvode nakon popusta na proizvode i košaricu s porezom, bez dostave, poklon-pakiranja ili naknade za pouzeće. Izračun naknade i prag besplatnosti koriste ukupni iznos košarice prije naknade za pouzeće. PrestaShop primjenjuje kupone izvornim mehanizmom; podijeljene pošiljke i dalje nisu podržane.

## Podržane verzije

PrestaShop 8.x · PrestaShop 9.x

## Instalacija

Izradite sigurnosnu kopiju i testirajte izvan produkcije. Preuzmite instalacijski ZIP i SHA256 iz priloga GitHub izdanja, provjerite sažetak i učitajte kroz upravitelj modula. Ne koristite automatski Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Postavke

Svaka trgovina ima zasebna pravila i proizvode za naknade. Odaberite trgovinu za postavljanje plaćanja pouzećem.

**Postavke → Pravila za plaćanje pouzećem → Dodaj novo pravilo**

- **Dodaj novo pravilo**. „Dodaj novo pravilo” otvara zaseban prazan obrazac pravila i skriva tablicu.
- **Dostavljač**. Odaberite dostavljača na kojeg se pravilo odnosi. Referenca dostavljača zadržava se kad PrestaShop stvori novu verziju dostavljača. Izradite zasebna pravila za različite dostavljače.
- **Zona dostavljača**. Odaberite geografsku zonu adrese dostave. Moraju odgovarati i dostavljač i zona; primjenjuje se prvo aktivno odgovarajuće pravilo.
- **Dopuštene valute**. Odaberite aktivne valute u kojima se ovo pravilo može ponuditi. Mora biti odabrana barem jedna valuta; prazan odabir ne odgovara nijednoj. Novčani pragovi i dalje upotrebljavaju zadanu valutu trgovine.
- **Aktivno**. Uključeno čini pravilo prihvatljivim. Isključeno ga zadržava, ali isključuje iz odabira pri naplati. Provjerite redoslijed pravila kad ih odgovara više.

- **Vrsta naknade**. Odaberite fiksnu naknadu ili postotak. Osnova izračuna je ukupan iznos košarice nakon popusta, s porezom, dostavom i darovnim pakiranjem, bez naknade za pouzeće; razlikuje se od granica dostupnosti prema vrijednosti proizvoda. Nominalna naknada prikazuje se uz način plaćanja u PrestaShopovoj naplati. Glavni gumb šalje potpisani presjek proizvoda, pravila i naknade; poslužitelj dodaje uslužni proizvod naknade i provjerava da se presjek nije promijenio.
  - **Fiksni iznos**. Dodajte uneseni novčani iznos naknade.
  - **Postotak**. Izračunajte uneseni postotak prihvatljive osnovice košarice; 2 znači dva posto.
- **Naknada**. Unesite nenegativan iznos za Fiksni iznos ili postotak od 0 do 100 za Postotak. Prihvaća se do šest decimalnih mjesta.
- **Grupa poreznih pravila za naknadu**. Odaberite postojeću skupinu poreznih pravila PrestaShopa za naknadu; Bez poreza ne primjenjuje skupinu. Porezna pravila određuju konačni porez naknade, a ne ovaj priručnik.
- **Unesena naknada uključuje porez**. Uključeno smatra da unesena naknada uključuje porez. Isključeno je smatra naknadom bez poreza. Odaberite odgovarajuću skupinu poreznih pravila i provjerite dobivenu cijenu pri naplati.

- **Ponudi od iznosa**. Najmanji ukupni iznos proizvoda za dostupnost pouzeća, s porezom i nakon izvornih popusta na proizvode i kupona košarice. Dostava, poklon-pakiranje i uslužni proizvodi pouzeća isključeni su. Unesite iznos u zadanoj valuti odabrane trgovine. Točan minimum je dopušten; nula isključuje pozitivnu donju granicu. Primjer: minimum 15 EUR i proizvodi nakon popusta vrijedni 10 EUR ne omogućuju pouzeće čak ni kad dostava povećava ukupni iznos narudžbe.
- **Ponudi do iznosa (0 = neograničeno)**. Najveći ukupni iznos proizvoda za dostupnost pouzeća, na istoj osnovi proizvoda nakon popusta s porezom kao minimum. Točan maksimum je dopušten; viši iznos skriva pouzeće. Unesite iznos u zadanoj valuti trgovine. Nula znači neograničeno; pozitivan maksimum ne smije biti manji od minimuma. Ograničenja i kuponi ponovno se provjeravaju pri potvrdi narudžbe.
- **Besplatno od (0 = isključeno)**. Pri ovom ukupnom iznosu košarice nakon popusta, s porezom, dostavom i darovnim pakiranjem, bez naknade za pouzeće, odgovarajuće pravilo ne naplaćuje naknadu. Nula isključuje prag, a ne pravilo.

- **Spremi**. „Spremi” provjerava otvoreno pravilo, sprema ga za odabranu trgovinu i vraća vas na tablicu. Samo uređivanje polja ili prekidača ne sprema ništa. „Natrag na pravila” odbacuje nespremljene promjene.
- **Uredi**. Ikonom olovke u retku pravila otvorite njegov popunjeni obrazac bez tablice. Spremanje ažurira pravilo na postojećem mjestu i ne izrađuje kopiju. Ako drugi administrator promijeni popis, ponovno ga učitajte prije spremanja.
- **Izbriši odabrano pravilo**. Ikonom za brisanje u odabranom retku otvorite dijaloški okvir za potvrdu. Potvrđivanje trajno uklanja samo to pravilo iz odabrane trgovine; „Odustani” ili tipka Escape ostavlja ga nepromijenjenim. Preostala pravila zadržavaju svoj redoslijed. Ponovno učitajte popis ako je promijenjen u drugoj kartici preglednika.
- **Natrag na pravila**. „Natrag na pravila” vraća vas na tablicu bez spremanja otvorenog obrasca. Nespremljene promjene odbacuju se.

**Priručnik**. Pronađite istu karticu i naziv postavke kao u konfiguracijskom obrascu. Svaka stavka objašnjava učinak, što unijeti i dostupne mogućnosti. Promijenite postavke za jednu trgovinu pa upotrijebite gumb Spremi u tom odjeljku.

## Upotreba

Platite ukupni iznos narudžbe dostavljaču prilikom dostave.

**Početni status neplaćene narudžbe**. Modul automatski koristi status Narudžba pouzećem za sve takve narudžbe, uključujući postojeća pravila. Potvrđuje narudžbu bez označavanja da je plaćena. Obavijesti kupcu uključene su uz sistemski predložak order_conf. Ovdje se ne može odabrati drugi status. Trgovine dijele isti status; postojeće narudžbe ostaju nepromijenjene.

## Testiranje i provjera

U testnoj trgovini naručite jednom kao gost, a drugi put kao prijavljeni kupac, uz plaćanje pouzećem. Provjerite točne granične iznose, kupon, košaricu ispod minimuma i narudžbu bez naknade. Provjerite konačni iznos, stavku naknade, status neplaćene narudžbe, račun i e-poruke.

## Rješavanje problema

Ako pouzeće nedostaje, provjerite trgovinu, aktivnost i redoslijed pravila, dostavljača, zonu, valutu i vrijednost proizvoda nakon popusta. Ako narudžba nije stvorena, ponovno učitajte naplatu i pokušajte s ažuriranom košaricom. Pogledajte zadnji zapis modula u Napredni parametri → Zapisi.

## Ažuriranja

Izradite kopiju, testirajte odobreni ZIP i ponovite prihvat. Provjera verzija ne instalira ažuriranja automatski.

## Licenca

[MIT License](LICENSE)

PrestaShop modul tvrtke [joobox.eu](https://joobox.eu/)

## Autor i podrška

Besplatni GitHub modul nema pojedinačnu tehničku podršku. Instalacija, postavke, produkcijski testovi, ažuriranja i rješavanje problema plaćene su usluge Joobox PrestaShop Cloud ili dogovorene s JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
