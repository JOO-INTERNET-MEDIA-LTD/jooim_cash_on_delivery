# Platba na dobírku

Nabídněte platbu na dobírku s nastavitelnými poplatky a limity objednávek podle dopravce, zóny doručení a měny.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Přehled

Platba dobírkou s poplatkem zachovaným při úpravách objednávky.

## Hlavní funkce

Platí první vyhovující pravidlo. Částky jsou ve výchozí měně obchodu. Limity nabídky používají produkty po produktových slevách a slevách košíku včetně daně, bez dopravy, dárkového balení a poplatku za dobírku. Výpočet poplatku a hranice Bez poplatku od používají celkovou částku košíku před poplatkem za dobírku. Kupóny uplatňuje přímo PrestaShop; rozdělené zásilky zůstávají nepodporované.

## Podporované verze

PrestaShop 8.x · PrestaShop 9.x

## Instalace

Zálohujte a testujte mimo produkci. Stáhněte instalační ZIP a SHA256 z příloh vydání GitHub, ověřte součet a nahrajte přes správce modulů. Nepoužívejte automatický Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigurace

Každý obchod má samostatná pravidla a produkty poplatků. Vyberte obchod, ve kterém chcete nastavit dobírku.

**Nastavení → Pravidla dobírky → Přidat nové pravidlo**

- **Přidat nové pravidlo**. Přidat nové pravidlo otevře samostatný prázdný formulář a skryje tabulku.
- **Dopravce**. Vyberte dopravce, na kterého se toto pravidlo vztahuje. Reference dopravce zůstane zachována, když PrestaShop vytvoří novou verzi dopravce. Pro různé dopravce vytvořte samostatná pravidla.
- **Zóna dopravce**. Vyberte zeměpisnou zónu doručovací adresy. Odpovídat musí dopravce i zóna; použije se první aktivní odpovídající pravidlo.
- **Povolené měny**. Vyberte aktivní měny, ve kterých lze toto pravidlo nabídnout. Musí být vybrána alespoň jedna měna; prázdný výběr neodpovídá žádné měně. Peněžní limity stále používají výchozí měnu obchodu.
- **Aktivní**. Zapnuto umožní použití pravidla. Vypnuto pravidlo zachová, ale vyloučí je z výběru při dokončování nákupu. Pokud odpovídá více pravidel, zkontrolujte jejich pořadí.

- **Typ příplatku**. Vyberte pevný poplatek nebo procento. Základem je celková částka košíku po slevách včetně daně, dopravy a dárkového balení, bez poplatku za dobírku; limity nabídky se počítají samostatně pouze z produktů. Nominální poplatek se zobrazuje u platby dobírkou přímo v pokladně. Objednávku potvrdíte standardním tlačítkem pokladny bez další potvrzovací stránky modulu.
  - **Pevná částka**. Přičtěte zadanou peněžní částku poplatku.
  - **Procento**. Vypočtěte zadané procento způsobilého základu košíku; 2 znamená dvě procenta.
- **Částka dobírky**. Pro Pevnou částku zadejte nezápornou částku, pro Procento hodnotu od 0 do 100. Přijímá se až šest desetinných míst.
- **Daňová skupina poplatku**. Vyberte existující skupinu daňových pravidel PrestaShopu pro poplatek; Bez daně nepoužije žádnou skupinu. Výslednou daň poplatku určují daňová pravidla, nikoli tento návod.
- **Zadaný poplatek zahrnuje daň**. Zapnuto považuje zadaný poplatek za částku včetně daně. Vypnuto za částku bez daně. Vyberte odpovídající skupinu daňových pravidel a ověřte výslednou cenu při dokončování nákupu.

- **Dobírku nabízet od částky**. Minimální celková cena produktů pro nabídnutí dobírky včetně daně a po původních produktových slevách a kupónech košíku. Doprava, dárkové balení a produkty služby dobírky se nezapočítávají. Zadejte částku ve výchozí měně vybraného obchodu. Přesná minimální částka je povolena; nula vypne kladnou dolní hranici. Příklad: při minimu 15 EUR a produktech po slevách v hodnotě 10 EUR se dobírka nenabídne, ani když doprava zvýší celkovou částku objednávky.
- **Dobírku nabízet do částky (0 = bez omezení)**. Maximální celková cena produktů pro nabídnutí dobírky se stejným základem jako minimum: pouze produkty po slevách včetně daně. Přesná maximální částka je povolena; vyšší částka dobírku skryje. Zadejte částku ve výchozí měně obchodu. Nula znamená bez omezení; kladné maximum nesmí být nižší než minimum. Limity a kupóny se znovu kontrolují při potvrzení objednávky.
- **Dobírka zdarma od částky (0 = vypnuto)**. Při této celkové částce košíku po slevách včetně daně, dopravy a dárkového balení, bez poplatku za dobírku, odpovídající pravidlo neúčtuje poplatek za dobírku. Nula vypne hranici osvobození od poplatku, nikoli pravidlo.

- **Uložit**. Uložit ověří otevřené pravidlo, uloží jej pro vybraný obchod a vrátí zobrazení tabulky. Samotná úprava polí nebo přepínačů nic neuloží. Zpět na pravidla zahodí neuložené změny.
- **Upravit**. Ikona tužky v řádku pravidla otevře jeho předvyplněný formulář bez tabulky. Uložení upraví toto pravidlo na původním místě; nevytvoří kopii. Pokud jiný správce změní seznam, před uložením jej obnovte.
- **Odstranit vybrané pravidlo**. Ikona smazání ve vybraném řádku otevře potvrzovací okno. Potvrzení trvale odstraní pouze toto pravidlo z vybraného obchodu; Zrušit nebo klávesa Escape jej ponechá beze změny. Ostatní pravidla si zachovají pořadí. Pokud se seznam změnil v jiné kartě prohlížeče, obnovte jej.
- **Zpět na pravidla**. Zpět na pravidla vrátí zobrazení tabulky bez uložení otevřeného formuláře. Neuložené změny budou zahozeny.

**Manuál**. Najděte stejnou záložku a název nastavení jako v konfiguračním formuláři. Každá položka vysvětluje její účinek, co zadat a dostupné možnosti. Změňte nastavení jednoho obchodu a pak použijte tlačítko Uložit v příslušné části.

## Použití

Celkovou částku objednávky zaplaťte dopravci při doručení.

**Počáteční stav nezaplacené objednávky**. Modul automaticky používá stav Objednávka na dobírku pro každou dobírkovou objednávku včetně existujících pravidel. Objednávku potvrdí, ale neoznačí ji jako zaplacenou; zapne e-mailové oznámení zákazníkovi a přiřadí systémovou šablonu order_conf. Jiný stav zde nelze vybrat. Stav sdílejí obchody; existující objednávky se nemění.

## Testování a ověření

V testovacím obchodě vytvořte jednu objednávku na dobírku jako host a druhou po přihlášení. Vyzkoušejte přesné hranice, slevový kupón, košík pod minimem a košík s dobírkou zdarma. Zkontrolujte konečnou částku, řádek poplatku, neuhrazený stav dobírky, fakturu a e-maily.

## Řešení problémů

Pokud dobírka chybí, ověřte vybraný obchod, aktivaci a pořadí pravidel, dopravce, zónu doručení, měnu a cenu zboží po slevách. Pokud se objednávka nevytvoří, obnovte pokladnu a zopakujte krok s aktuálním košíkem. Poslední záznam modulu najdete v Pokročilé nastavení → Protokoly.

## Aktualizace

Zálohujte, ověřený ZIP nejdříve vyzkoušejte a zopakujte akceptační testy. Kontrola vydání neinstaluje aktualizace automaticky.

## Licence

[MIT License](LICENSE)

PrestaShop modul od [joobox.eu](https://joobox.eu/)

## Autor a podpora

Bezplatný modul nemá individuální technickou podporu. Instalace, konfigurace, produkční testy, aktualizace a řešení problémů jsou placené služby Joobox PrestaShop Cloud nebo služby výslovně dohodnuté s JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
