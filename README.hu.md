# Utánvétes fizetés

Kínáljon utánvéttel konfigurálható díjakat és rendelési limiteket szállító, szállítási zóna és pénznem szerint.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Áttekintés

Utánvét, amelynek díja a rendelés szerkesztésekor is megmarad.

## Fő funkciók

Az első illeszkedő szabály érvényesül. Az összegek az áruház alapértelmezett pénznemében értendők. Az elérhetőségi korlátok a termék- és kosárkedvezmények utáni, adót tartalmazó termékösszeget használják, szállítás, ajándékcsomagolás és utánvéti díj nélkül. A díjszámítás és az ingyenességi küszöb a teljes kosárösszeget használja az utánvéti díj előtt. A PrestaShop saját mechanizmusával alkalmazza a kuponokat; osztott szállítás továbbra sem támogatott.

## Támogatott verziók

PrestaShop 8.x · PrestaShop 9.x

## Telepítés

Készítsen mentést és teszteljen tesztkörnyezetben. Töltse le a telepítő ZIP-et és SHA256-ot a GitHub kiadási mellékleteiből, ellenőrizze az összeget és töltse fel a modulkezelőben. Ne az automatikus Source code ZIP-et használja.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Beállítások

Minden áruháznak saját szabályai és díjtermékei vannak. Az utánvét beállításához válasszon áruházat.

**Beállítások → Utánvételi szabályok → Új szabály hozzáadása**

- **Új szabály hozzáadása**. Az „Új szabály hozzáadása” külön, üres szabályűrlapot nyit meg, és elrejti a táblázatot.
- **Fuvarozó**. Válassza ki a szabályhoz tartozó fuvarozót. A fuvarozó hivatkozása megmarad, amikor a PrestaShop új fuvarozóverziót hoz létre. Különböző fuvarozókhoz hozzon létre külön szabályokat.
- **Fuvarozó zónája**. Válassza ki a szállítási cím földrajzi zónáját. A szabály csak megfelelő fuvarozó és zóna esetén választható; az első aktív, megfelelő szabály érvényesül.
- **Engedélyezett pénznemek**. Válassza ki az aktív pénznemeket, amelyekben a szabály felajánlható. Legalább egy pénznem kötelező; az üres választás egyetlen pénznemhez sem illeszkedik. A pénzösszegű küszöbök továbbra is az üzlet alapértelmezett pénznemét használják.
- **Aktív**. A bekapcsolás alkalmazhatóvá teszi a szabályt. A kikapcsolás megőrzi, de kizárja a pénztári illesztésből. Több megfelelő szabály esetén ellenőrizze a sorrendet.

- **Díj típusa**. Válasszon rögzített díjat vagy százalékot. A számítás alapja a kedvezmények utáni teljes kosárérték adóval, szállítással és ajándékcsomagolással, az utánvét díja nélkül; ez eltér a termékértékre vonatkozó elérhetőségi korlátoktól. A névleges díj a fizetési mód mellett jelenik meg a PrestaShop pénztárában. A fő gomb elküldi a termékek, szabályok és díj aláírt állapotképét; a szerver hozzáadja a díj szolgáltatástermékét, majd ellenőrzi az állapotkép változatlanságát.
  - **Fix összeg**. Adja hozzá a megadott pénzösszegű díjat.
  - **Százalék**. Számítsa ki a jogosult kosáralap megadott százalékát; a 2 két százalékot jelent.
- **Díj**. A Rögzített összeghez nem negatív összeget, a Százalékhoz 0 és 100 közötti százalékot adjon meg. Legfeljebb hat tizedesjegy engedélyezett.
- **Díj adószabálycsoportja**. Válassza ki a díj meglévő PrestaShop-adószabálycsoportját; az Adó nélkül nem alkalmaz csoportot. A díj adóját az adószabályok határozzák meg, nem ez az útmutató.
- **A megadott díj tartalmazza az adót**. Bekapcsolva a díj adót tartalmazó összeg. Kikapcsolva adó nélküli összeg. Válassza ki a megfelelő adószabálycsoportot, és ellenőrizze a kapott pénztári árat.

- **Felajánlás ettől az összegtől**. Az utánvét felajánlásához szükséges minimális termékösszeg, adóval, a PrestaShop termékkedvezményei és kosárkuponjai után. A szállítás, ajándékcsomagolás és utánvéti szolgáltatástermékek kimaradnak. Az összeget a kiválasztott áruház alapértelmezett pénznemében adja meg. A pontos minimum megengedett; a nulla kikapcsolja a pozitív alsó határt. Példa: 15 EUR minimum és 10 EUR kedvezményes termékérték esetén az utánvét nem elérhető, akkor sem, ha a szállítás növeli a rendelés végösszegét.
- **Felajánlás eddig az összegig (0 = korlátlan)**. Az utánvét felajánlásának maximális termékösszege, a minimummal azonos, kedvezményes és adót tartalmazó, kizárólag termékeken alapuló számítással. A pontos maximum megengedett; nagyobb összeg elrejti az utánvétet. Az összeget az áruház alapértelmezett pénznemében adja meg. A nulla korlátlant jelent; pozitív maximum nem lehet a minimum alatt. A korlátokat és kuponokat a rendelés megerősítésekor újra ellenőrzi.
- **Ingyenes ettől az összegtől (0 = kikapcsolva)**. Ennél a kedvezmények utáni teljes kosárértéknél, adóval, szállítással és ajándékcsomagolással, az utánvét díja nélkül, az illeszkedő szabály nem számít fel díjat. A nulla a küszöböt kapcsolja ki, nem a szabályt.

- **Mentés**. A „Mentés” ellenőrzi a megnyitott szabályt, menti a kiválasztott áruházhoz, és visszatér a táblázathoz. Önmagában a mezők vagy kapcsolók módosítása semmit nem ment el. A „Vissza a szabályokhoz” elveti a nem mentett módosításokat.
- **Szerkesztés**. A szabály sorában lévő ceruzaikonnal megnyithatja a kitöltött űrlapot a táblázat nélkül. A mentés a meglévő helyén frissíti a szabályt, nem készít másolatot. Ha egy másik adminisztrátor módosítja a listát, mentés előtt töltse újra.
- **Kijelölt szabály törlése**. A kijelölt sor törlésikonjával megnyithatja a megerősítő párbeszédablakot. A megerősítés véglegesen csak ezt a szabályt távolítja el a kiválasztott áruházból; a „Mégse” gomb vagy az Escape billentyű változatlanul hagyja. A többi szabály sorrendje megmarad. Töltse újra a listát, ha azt egy másik böngészőlapon módosították.
- **Vissza a szabályokhoz**. A „Vissza a szabályokhoz” a megnyitott űrlap mentése nélkül visszatér a táblázathoz. A nem mentett módosítások elvesznek.

**Kézikönyv**. Keresse meg a konfigurációs űrlappal azonos lapot és beállításnevet. Minden bejegyzés ismerteti a hatást, a megadandó értéket és a lehetőségeket. Egy üzlet beállításait módosítsa, majd használja az adott rész Mentés gombját.

## Használat

A rendelés teljes összegét kézbesítéskor fizesse ki a fuvarozónak.

**Kifizetetlen rendelés kezdeti állapota**. A modul automatikusan az Utánvétes rendelés állapotot használja minden utánvétes rendeléshez, a meglévő szabályoknál is. Visszaigazolja a rendelést, de nem jelöli fizetettnek. Bekapcsolja az ügyfél e-mailes értesítését az order_conf rendszersablonnal. Itt más állapot nem választható. Az üzletek közös állapotot használnak; a meglévő rendelések nem változnak.

## Tesztelés és ellenőrzés

A tesztáruházban adjon le egy utánvétes rendelést vendégként, egyet pedig bejelentkezve. Próbálja ki a pontos határértékeket, egy kupont, a minimum alatti kosarat és a díjmentes rendelést. Ellenőrizze a végösszeget, a díjtételt, a fizetetlen rendelési állapotot, a számlát és az e-maileket.

## Hibaelhárítás

Ha az utánvét nem jelenik meg, ellenőrizze az áruházat, a szabályok állapotát és sorrendjét, a szállítót, a zónát, a pénznemet és a termékek kedvezményes összegét. Ha nem jön létre rendelés, töltse újra a pénztárat, és próbálja újra a friss kosárral. Nézze meg a modul utolsó bejegyzését a Speciális beállítások → Naplók alatt.

## Frissítések

Mentsen, tesztelje a jóváhagyott ZIP-et és ismételje meg az átvételt. A verzióellenőrzés nem telepít automatikusan frissítést.

## Licenc

[MIT License](LICENSE)

PrestaShop-modul készítője [joobox.eu](https://joobox.eu/)

## Szerző és támogatás

Az ingyenes GitHub-modulhoz nincs egyéni műszaki támogatás. Telepítés, beállítás, éles tesztelés, frissítés és hibaelhárítás fizetős Joobox PrestaShop Cloud-szolgáltatás vagy a JOO INTERNET MEDIA LTD-vel egyeztetett szolgáltatás.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
