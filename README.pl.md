# Płatność za pobraniem

Oferuj płatność za pobraniem z konfigurowalnymi opłatami i limitami zamówień według przewoźnika, strefy dostawy i waluty.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Przegląd

Płatność za pobraniem z opłatą zachowywaną podczas edycji zamówienia.

## Główne funkcje

Obowiązuje pierwsza pasująca reguła. Kwoty są w domyślnej walucie sklepu. Limity dostępności używają produktów po rabatach produktowych i koszykowych z podatkiem, bez wysyłki, pakowania prezentowego i opłaty za pobranie. Obliczanie opłaty i próg Bez opłaty od używają pełnej sumy koszyka przed opłatą za pobranie. PrestaShop stosuje kupony natywnie; podzielone przesyłki nadal nie są obsługiwane.

## Obsługiwane wersje

PrestaShop 8.x · PrestaShop 9.x

## Instalacja

Wykonaj kopię i testuj poza produkcją. Pobierz instalacyjny ZIP i SHA256 z załączników wydania GitHub, sprawdź sumę i wgraj przez menedżera modułów. Nie instaluj automatycznego Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfiguracja

Każdy sklep ma własne reguły i produkty opłat. Wybierz sklep, aby skonfigurować płatność za pobraniem.

**Ustawienia → Reguły płatności za pobraniem → Dodaj nową regułę**

- **Dodaj nową regułę**. Dodaj nową regułę otwiera oddzielny pusty formularz i ukrywa tabelę.
- **Przewoźnik**. Wybierz przewoźnika, którego dotyczy reguła. Referencja przewoźnika pozostaje zachowana, gdy PrestaShop tworzy nową wersję przewoźnika. Dla różnych przewoźników utwórz osobne reguły.
- **Strefa przewoźnika**. Wybierz strefę geograficzną adresu dostawy. Regułę można wybrać tylko przy zgodności przewoźnika i strefy; wygrywa pierwsza aktywna pasująca reguła.
- **Dozwolone waluty**. Wybierz aktywne waluty, w których reguła może być oferowana. Wymagana jest co najmniej jedna waluta; pusty wybór nie pasuje do żadnej waluty. Progi pieniężne nadal używają domyślnej waluty sklepu.
- **Aktywne**. Włączenie uaktywnia regułę. Wyłączenie zachowuje regułę, ale wyklucza ją z dopasowania przy zakupie. Sprawdź kolejność, gdy pasuje kilka reguł.

- **Rodzaj opłaty**. Wybierz opłatę stałą lub procentową. Podstawą jest pełna wartość koszyka po rabatach, z podatkiem, dostawą i pakowaniem na prezent, bez opłaty za pobranie; limity dostępności dotyczą osobno tylko produktów. Nominalna opłata jest widoczna przy metodzie płatności za pobraniem w kasie. Zamówienie potwierdzasz standardowym przyciskiem kasy, bez dodatkowej strony potwierdzenia modułu.
  - **Stała kwota**. Dodaj wprowadzoną opłatę pieniężną.
  - **Procent**. Oblicz podany procent kwalifikującej się podstawy koszyka; 2 oznacza dwa procent.
- **Kwota opłaty**. Dla kwoty stałej wpisz kwotę nieujemną, a dla procentu wartość od 0 do 100. Dozwolonych jest do sześciu miejsc po przecinku.
- **Grupa reguł podatkowych opłaty**. Wybierz istniejącą grupę reguł podatkowych PrestaShop dla opłaty; Brak podatku nie stosuje żadnej grupy. Podatek od opłaty określają reguły podatkowe, a nie ta instrukcja.
- **Wprowadzona opłata zawiera podatek**. Włączenie traktuje opłatę jako kwotę z podatkiem. Wyłączenie traktuje ją jako kwotę bez podatku. Wybierz odpowiednią grupę reguł podatkowych i sprawdź końcową cenę przy zakupie.

- **Oferuj od kwoty**. Minimalna suma produktów dla udostępnienia pobrania, z podatkiem i po natywnych rabatach produktowych oraz kuponach koszyka. Wysyłka, pakowanie prezentowe i produkty usługi pobrania są wykluczone. Wprowadź kwotę w domyślnej walucie wybranego sklepu. Kwota równa minimum jest dozwolona; zero wyłącza dodatnią dolną granicę. Przykład: minimum 15 EUR i produkty po rabatach o wartości 10 EUR nie udostępniają pobrania, nawet gdy wysyłka zwiększa sumę zamówienia.
- **Oferuj do kwoty (0 = bez limitu)**. Maksymalna suma produktów dla udostępnienia pobrania, na tej samej podstawie co minimum: wyłącznie produkty po rabatach z podatkiem. Kwota równa maksimum jest dozwolona; wyższa ukrywa pobranie. Wprowadź kwotę w domyślnej walucie sklepu. Zero oznacza brak ograniczenia; dodatnie maksimum nie może być niższe od minimum. Limity i kupony są sprawdzane ponownie przy potwierdzaniu zamówienia.
- **Pobranie bez opłat od kwoty (0 = wyłączone)**. Przy tej pełnej wartości koszyka po rabatach, z podatkiem, dostawą i pakowaniem na prezent, bez opłaty za pobranie, pasująca reguła nie nalicza opłaty za pobranie. Zero wyłącza próg zwolnienia z opłaty, a nie regułę.

- **Zapisz**. Zapisz sprawdza otwartą regułę, zapisuje ją dla wybranego sklepu i przywraca tabelę. Sama zmiana pól lub przełączników niczego nie zapisuje. Powrót do reguł odrzuca niezapisane zmiany.
- **Edytuj**. Ikona ołówka w wierszu reguły otwiera wypełniony formularz bez tabeli. Zapisanie aktualizuje tę regułę na dotychczasowej pozycji i nie tworzy kopii. Jeżeli inny administrator zmieni listę, odśwież ją przed zapisaniem.
- **Usuń wybraną regułę**. Ikona usuwania w wybranym wierszu otwiera okno potwierdzenia. Potwierdzenie trwale usuwa tylko tę regułę z wybranego sklepu; Anuluj lub klawisz Escape pozostawia ją bez zmian. Pozostałe reguły zachowują kolejność. Odśwież listę, jeżeli zmieniła się w innej karcie przeglądarki.
- **Powrót do reguł**. Powrót do reguł przywraca tabelę bez zapisywania otwartego formularza. Niezapisane zmiany zostają odrzucone.

**Instrukcja**. Znajdź tę samą kartę i nazwę ustawienia co w formularzu konfiguracji. Każdy wpis wyjaśnia działanie, wymaganą wartość i dostępne opcje. Zmień ustawienia jednego sklepu, a następnie użyj przycisku Zapisz w danej sekcji.

## Użytkowanie

Zapłać przewoźnikowi pełną kwotę zamówienia przy odbiorze.

**Początkowy status nieopłaconego zamówienia**. Moduł automatycznie stosuje status Zamówienie za pobraniem dla każdego zamówienia za pobraniem, także w istniejących regułach. Potwierdza zamówienie bez oznaczania go jako opłacone, włącza powiadomienia e-mail i przypisuje szablon systemowy order_conf. Nie można tu wybrać innego statusu. Sklepy współdzielą ten status; istniejące zamówienia pozostają bez zmian.

## Testy i weryfikacja

W sklepie testowym złóż jedno zamówienie za pobraniem jako gość, a drugie po zalogowaniu. Sprawdź dokładne wartości graniczne, kupon, koszyk poniżej minimum i zamówienie bez opłaty. Zweryfikuj kwotę końcową, pozycję opłaty, status nieopłaconego pobrania, fakturę i wiadomości e-mail.

## Rozwiązywanie problemów

Jeśli brak pobrania, sprawdź sklep, aktywność i kolejność reguł, przewoźnika, strefę, walutę oraz wartość produktów po rabatach. Jeśli zamówienie nie powstanie, odśwież kasę i spróbuj ponownie z bieżącym koszykiem. Sprawdź najnowszy wpis modułu w Zaawansowane → Logi.

## Aktualizacje

Wykonaj kopię, przetestuj zatwierdzony ZIP i powtórz odbiór. Kontrola wersji nie instaluje aktualizacji automatycznie.

## Licencja

[MIT License](LICENSE)

Moduł PrestaShop od [joobox.eu](https://joobox.eu/)

## Autor i wsparcie

Bezpłatny moduł GitHub nie obejmuje indywidualnej pomocy technicznej. Instalacja, konfiguracja, testy produkcyjne, aktualizacje i naprawy to płatne usługi Joobox PrestaShop Cloud lub uzgodnione z JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
