# Plată ramburs

Oferiți ramburs la livrare cu taxe configurabile și limite de comandă în funcție de operator, zonă de livrare și monedă.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Prezentare

Plată ramburs cu o taxă păstrată la modificarea comenzii.

## Funcții principale

Se aplică prima regulă corespunzătoare. Sumele folosesc moneda implicită a magazinului. Limitele de disponibilitate folosesc produsele după reducerile de produs și coș, cu taxe incluse, fără livrare, ambalaj cadou sau taxa de ramburs. Calculul taxei și pragul de gratuitate folosesc totalul integral al coșului înainte de taxa de ramburs. PrestaShop aplică nativ cupoanele; livrările divizate rămân neacceptate.

## Versiuni acceptate

PrestaShop 8.x · PrestaShop 9.x

## Instalare

Faceți copie și testați în staging. Descărcați ZIP de instalare și SHA256 din anexele GitHub, verificați suma și încărcați prin managerul modulelor. Nu instalați Source code ZIP automat.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configurare

Fiecare magazin are reguli și produse aferente taxelor independente. Selectați un magazin pentru a configura plata ramburs.

**Setări → Reguli pentru plata ramburs → Adaugă o regulă nouă**

- **Adaugă o regulă nouă**. „Adaugă regulă nouă” deschide un formular separat, gol, pentru regulă și ascunde tabelul.
- **Transportator**. Alegeți transportatorul căruia i se aplică regula. Referința transportatorului se păstrează când PrestaShop creează o nouă versiune a acestuia. Creați reguli separate pentru transportatori diferiți.
- **Zona transportatorului**. Alegeți zona geografică a adresei de livrare. Trebuie să corespundă atât transportatorul, cât și zona; se aplică prima regulă activă corespunzătoare.
- **Monede permise**. Selectați monedele active în care poate fi oferită această regulă. Trebuie selectată cel puțin una; o selecție goală nu corespunde niciunei monede. Pragurile monetare folosesc în continuare moneda implicită a magazinului.
- **Activă**. Activat face regula eligibilă. Dezactivat o păstrează, dar o exclude din selecția la finalizarea comenzii. Verificați ordinea regulilor dacă mai multe corespund.

- **Tipul taxei**. Alegeți o taxă fixă sau un procent. Baza de calcul este totalul coșului după reduceri, inclusiv taxele, transportul și ambalarea cadou, fără taxa de ramburs; aceasta diferă de limitele de disponibilitate bazate pe valoarea produselor. Taxa nominală este afișată lângă metoda de plată în finalizarea comenzii PrestaShop. Butonul principal trimite o captură semnată a produselor, regulilor și taxei; serverul adaugă produsul de serviciu pentru taxă și verifică dacă starea a rămas neschimbată.
  - **Sumă fixă**. Adăugați comisionul monetar introdus.
  - **Procent**. Calculați procentul introdus din baza eligibilă a coșului; 2 înseamnă două procente.
- **Taxă**. Introduceți o sumă nenegativă pentru Sumă fixă sau un procent de la 0 la 100 pentru Procent. Sunt acceptate până la șase zecimale.
- **Grup de reguli fiscale pentru taxă**. Selectați grupul existent de reguli fiscale PrestaShop pentru comision; Fără taxe nu aplică niciun grup. Regulile fiscale determină taxa rezultată a comisionului, nu acest manual.
- **Taxa introdusă include impozitul**. Activat consideră comisionul introdus ca incluzând taxe. Dezactivat îl consideră fără taxe. Alegeți grupul corespunzător de reguli fiscale și verificați prețul rezultat la finalizarea comenzii.

- **Oferă de la suma**. Totalul minim al produselor pentru oferirea rambursului, cu taxe incluse și după reducerile native de produs și cupoanele coșului. Livrarea, ambalajul cadou și produsele de serviciu pentru ramburs sunt excluse. Introduceți suma în moneda implicită a magazinului selectat. Minimul exact este permis; zero dezactivează limita inferioară pozitivă. Exemplu: minimum 15 EUR și produse reduse de 10 EUR nu oferă ramburs chiar dacă livrarea mărește totalul comenzii.
- **Oferă până la suma (0 = nelimitat)**. Totalul maxim al produselor pentru oferirea rambursului, pe aceeași bază exclusiv de produse după reduceri, cu taxe incluse, ca minimul. Maximul exact este permis; o sumă mai mare ascunde rambursul. Introduceți suma în moneda implicită a magazinului. Zero înseamnă nelimitat; un maxim pozitiv nu poate fi sub minim. Limitele și cupoanele se verifică din nou la confirmarea comenzii.
- **Gratuit de la (0 = dezactivat)**. La acest total al coșului după reduceri, inclusiv taxele, transportul și ambalarea cadou, fără taxa de ramburs, regula corespunzătoare nu percepe taxa. Zero dezactivează pragul, nu regula.

- **Salvează**. „Salvează” validează regula deschisă, o salvează pentru magazinul selectat și revine la tabel. Simpla editare a câmpurilor sau comutatoarelor nu salvează nimic. „Înapoi la reguli” abandonează modificările nesalvate.
- **Editează**. Folosiți pictograma creion din rândul unei reguli pentru a deschide formularul completat al acesteia fără tabel. Salvarea actualizează regula în poziția existentă; nu creează o copie. Dacă un alt administrator modifică lista, reîncărcați-o înainte de salvare.
- **Șterge regula selectată**. Folosiți pictograma de ștergere din rândul selectat pentru a deschide dialogul de confirmare. Confirmarea elimină definitiv doar acea regulă din magazinul selectat; „Anulează” sau tasta Escape o lasă neschimbată. Regulile rămase își păstrează ordinea. Reîncărcați lista dacă a fost modificată într-o altă filă a browserului.
- **Înapoi la reguli**. „Înapoi la reguli” revine la tabel fără a salva formularul deschis. Modificările nesalvate sunt abandonate.

**Manual**. Găsiți aceeași filă și denumire a setării ca în formularul de configurare. Fiecare intrare explică efectul, ce trebuie introdus și opțiunile disponibile. Modificați setările unui magazin, apoi folosiți butonul Salvare din secțiunea respectivă.

## Utilizare

Achitați transportatorului suma totală a comenzii la livrare.

**Starea inițială a comenzii neachitate**. Modulul utilizează automat starea Comandă cu plata ramburs pentru toate aceste comenzi, inclusiv regulile existente. Confirmă comanda fără a o marca drept plătită. Activează notificările clientului cu șablonul de sistem order_conf. Aici nu se poate alege altă stare. Magazinele folosesc aceeași stare; comenzile existente nu se modifică.

## Testare și verificare

Într-un magazin de test, plasează o comandă cu plata ramburs ca vizitator și alta cu un cont. Încearcă valorile exacte ale limitelor, un cupon, un coș sub minim și o comandă fără taxă. Verifică totalul final, poziția taxei, starea de comandă neplătită, factura și mesajele e-mail.

## Depanare

Dacă opțiunea ramburs lipsește, verifică magazinul, activarea și ordinea regulilor, transportatorul, zona, moneda și valoarea produselor după reduceri. Dacă nu se creează comanda, reîncarcă pagina de finalizare și încearcă din nou cu coșul actualizat. Consultă ultimul eveniment al modulului în Parametri avansați → Jurnale.

## Actualizări

Faceți copie, testați ZIP aprobat și repetați acceptarea. Verificarea versiunilor nu instalează automat actualizări.

## Licență

[MIT License](LICENSE)

Modul PrestaShop realizat de [joobox.eu](https://joobox.eu/)

## Autor și asistență

Modulul GitHub gratuit nu include suport tehnic individual. Instalarea, configurarea, testele productive, actualizările și depanarea sunt servicii plătite Joobox PrestaShop Cloud sau convenite cu JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
