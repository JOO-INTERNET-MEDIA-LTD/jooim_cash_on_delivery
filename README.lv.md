# Apmaksa saņemšanas brīdī

Piedāvājiet skaidru naudu pēc piegādes ar konfigurējamām maksām un pasūtījumu limitiem pēc pārvadātāja, piegādes zonas un valūtas.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Pārskats

Apmaksa saņemot ar maksu, kas saglabājas, rediģējot pasūtījumu.

## Galvenās funkcijas

Piemēro pirmo atbilstošo noteikumu. Summas ir veikala noklusētajā valūtā. Pieejamības ierobežojumi izmanto preces pēc preču un groza atlaidēm ar nodokli, bez piegādes, dāvanu iesaiņošanas vai pēcapmaksas maksas. Maksas aprēķins un bezmaksas slieksnis izmanto pilnu groza kopsummu pirms pēcapmaksas maksas. PrestaShop kuponus piemēro ar savu mehānismu; sadalīti sūtījumi joprojām netiek atbalstīti.

## Atbalstītās versijas

PrestaShop 8.x · PrestaShop 9.x

## Instalēšana

Veidojiet dublējumu un testējiet testa vidē. Lejupielādējiet instalācijas ZIP un SHA256 no GitHub laidiena pielikumiem, pārbaudiet summu un augšupielādējiet moduļu pārvaldniekā. Neizmantojiet automātisko Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigurācija

Katram veikalam ir neatkarīgi noteikumi un maksas produkti. Atlasiet veikalu, lai iestatītu apmaksu saņemot.

**Iestatījumi → Apmaksas saņemot noteikumi → Pievienot jaunu noteikumu**

- **Pievienot jaunu noteikumu**. „Pievienot jaunu noteikumu” atver atsevišķu tukšu noteikuma veidlapu un paslēpj tabulu.
- **Pārvadātājs**. Izvēlieties pārvadātāju, uz kuru attiecas šis noteikums. Pārvadātāja atsauce saglabājas, kad PrestaShop izveido jaunu pārvadātāja versiju. Dažādiem pārvadātājiem izveidojiet atsevišķus noteikumus.
- **Pārvadātāja zona**. Izvēlieties piegādes adreses ģeogrāfisko zonu. Šo noteikumu var atlasīt tikai atbilstošs pārvadātājs un zona; darbojas pirmais aktīvais atbilstošais noteikums.
- **Atļautās valūtas**. Atlasiet aktīvās valūtas, kurās šo noteikumu drīkst piedāvāt. Jāatlasa vismaz viena valūta; tukša izvēle neatbilst nevienai valūtai. Naudas sliekšņi joprojām izmanto veikala noklusējuma valūtu.
- **Aktīvs**. Ieslēgts padara šo noteikumu piemērojamu. Izslēgts saglabā noteikumu, bet izslēdz to no atbilstības noteikšanas norēķinos. Pārbaudiet noteikumu secību, ja atbilst vairāki.

- **Maksas veids**. Izvēlieties fiksētu maksu vai procentus. Aprēķina pamats ir groza kopsumma pēc atlaidēm ar nodokļiem, piegādi un dāvanu iesaiņojumu, bez pēcapmaksas maksas; tas atšķiras no pieejamības ierobežojumiem pēc preču vērtības. Nominālā maksa tiek parādīta blakus maksājuma veidam PrestaShop pasūtījuma noformēšanā. Galvenā poga nosūta parakstītu preču, noteikumu un maksas stāvokļa momentuzņēmumu; serveris pievieno maksas pakalpojuma preci un pārbauda, vai stāvoklis nav mainījies.
  - **Fiksēta summa**. Pievienojiet ievadīto naudas maksu.
  - **Procenti**. Aprēķiniet ievadīto procentuālo daļu no atbilstošās groza bāzes; 2 nozīmē divus procentus.
- **Maksa**. Fiksētai summai ievadiet nenegatīvu summu vai Procentiem vērtību no 0 līdz 100. Atļautas līdz sešām zīmēm aiz komata.
- **Maksas nodokļu noteikumu grupa**. Atlasiet maksai esošu PrestaShop nodokļu noteikumu grupu; Bez nodokļa nepiemēro nodokļu grupu. Iegūto maksas nodokli nosaka nodokļu noteikumi, nevis šī rokasgrāmata.
- **Ievadītā maksa ietver nodokli**. Ieslēgts ievadīto maksu uzskata par summu ar nodokli. Izslēgts to uzskata par summu bez nodokļa. Izvēlieties atbilstošu nodokļu noteikumu grupu un pārbaudiet iegūto norēķinu cenu.

- **Piedāvāt no summas**. Minimālā preču kopsumma pēcapmaksas piedāvāšanai ar nodokli un pēc PrestaShop preču atlaidēm un groza kuponiem. Piegāde, dāvanu iesaiņošana un pēcapmaksas pakalpojuma preces nav iekļautas. Ievadiet summu atlasītā veikala noklusētajā valūtā. Precīzs minimums ir atļauts; nulle izslēdz pozitīvo apakšējo robežu. Piemērs: minimums 15 EUR un preces pēc atlaidēm 10 EUR vērtībā nepiedāvā pēcapmaksu, pat ja piegāde palielina pasūtījuma kopsummu.
- **Piedāvāt līdz summai (0 = neierobežoti)**. Maksimālā preču kopsumma pēcapmaksas piedāvāšanai, tāpat kā minimums izmantojot tikai preces pēc atlaidēm ar nodokli. Precīzs maksimums ir atļauts; lielāka summa paslēpj pēcapmaksu. Ievadiet summu veikala noklusētajā valūtā. Nulle nozīmē neierobežotu; pozitīvs maksimums nedrīkst būt zem minimuma. Ierobežojumus un kuponus atkārtoti pārbauda pasūtījuma apstiprināšanā.
- **Bez maksas no (0 = atspējots)**. Pie šīs groza kopsummas pēc atlaidēm ar nodokļiem, piegādi un dāvanu iesaiņojumu, bez pēcapmaksas maksas, atbilstošais noteikums maksu nepiemēro. Nulle atspējo slieksni, nevis noteikumu.

- **Saglabāt**. „Saglabāt” pārbauda atvērto noteikumu, saglabā to izvēlētajam veikalam un atgriežas tabulā. Tikai lauku vai slēdžu rediģēšana neko nesaglabā. „Atpakaļ uz noteikumiem” atmet nesaglabātās izmaiņas.
- **Rediģēt**. Izmantojiet zīmuļa ikonu noteikuma rindā, lai atvērtu tā aizpildīto veidlapu bez tabulas. Saglabāšana atjaunina noteikumu tā esošajā pozīcijā, nevis izveido kopiju. Ja cits administrators maina sarakstu, pārlādējiet to pirms saglabāšanas.
- **Dzēst atlasīto noteikumu**. Izmantojiet dzēšanas ikonu izvēlētajā rindā, lai atvērtu apstiprinājuma dialogu. Apstiprināšana neatgriezeniski noņem tikai šo noteikumu no izvēlētā veikala; „Atcelt” vai taustiņš Escape atstāj to nemainītu. Pārējo noteikumu secība tiek saglabāta. Pārlādējiet sarakstu, ja tas ir mainīts citā pārlūka cilnē.
- **Atpakaļ uz noteikumiem**. „Atpakaļ uz noteikumiem” atgriežas tabulā, nesaglabājot atvērto veidlapu. Nesaglabātās izmaiņas tiek atmestas.

**Rokasgrāmata**. Atrodiet to pašu cilni un iestatījuma nosaukumu kā konfigurācijas veidlapā. Katrs ieraksts izskaidro ietekmi, ievadāmo vērtību un pieejamās izvēles. Mainiet viena veikala iestatījumus un pēc tam izmantojiet attiecīgās sadaļas pogu Saglabāt.

## Lietošana

Samaksājiet pasūtījuma kopējo summu pārvadātājam piegādes brīdī.

**Neapmaksāta pasūtījuma sākotnējais statuss**. Modulis automātiski izmanto statusu Pasūtījums ar pēcapmaksu visiem šādiem pasūtījumiem, arī esošajiem noteikumiem. Pasūtījums tiek apstiprināts, bet netiek atzīmēts kā apmaksāts. Klienta e-pasta paziņojumi tiek ieslēgti ar sistēmas veidni order_conf. Citu statusu šeit nevar izvēlēties. Veikali izmanto kopīgu statusu; esošie pasūtījumi netiek mainīti.

## Testēšana un pārbaude

Testa veikalā veiciet vienu pasūtījumu ar pēcmaksu kā viesis un otru pēc pierakstīšanās. Pārbaudiet precīzas summu robežas, kuponu, grozu zem minimuma un pasūtījumu bez piemaksas. Pārbaudiet gala summu, piemaksas rindu, neapmaksāto statusu, rēķinu un e-pastus.

## Problēmu novēršana

Ja pēcmaksa nav pieejama, pārbaudiet veikalu, noteikumu aktivitāti un secību, pārvadātāju, piegādes zonu, valūtu un preču kopsummu pēc atlaidēm. Ja pasūtījums netiek izveidots, pārlādējiet apmaksas lapu un mēģiniet ar pašreizējo grozu. Pārbaudiet moduļa jaunāko ierakstu sadaļā Papildu iestatījumi → Žurnāli.

## Atjauninājumi

Dublējiet, testējiet apstiprināto ZIP un atkārtojiet pieņemšanu. Versiju pārbaude automātiski neinstalē atjauninājumus.

## Licence

[MIT License](LICENSE)

PrestaShop moduli izstrādāja [joobox.eu](https://joobox.eu/)

## Autors un atbalsts

Bezmaksas GitHub modulis neietver individuālu tehnisko atbalstu. Instalēšana, konfigurācija, ražošanas testi, atjauninājumi un problēmu novēršana ir maksas Joobox PrestaShop Cloud pakalpojumi vai saskaņoti ar JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
