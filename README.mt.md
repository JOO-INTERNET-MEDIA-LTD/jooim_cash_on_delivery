# Ħlas mal-kunsinna

Offri flus kontanti mal-kunsinna bi tariffi konfigurabbli u limiti tal-ordnijiet skont it-trasportatur, iż-żona tal-kunsinna u l-munita.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Ħarsa ġenerali

Ħlas mal-kunsinna b’tariffa li tinżamm meta tiġi editjata l-ordni.

## Karatteristiċi ewlenin

Tapplika l-ewwel regola li taqbel. L-ammonti jużaw il-munita awtomatika tal-ħanut. Il-limiti tal-offerta jużaw prodotti wara skontijiet tal-prodotti u tal-karrettun inkluża t-taxxa, mingħajr tbaħħir, tgeżwir tar-rigali jew tariffa tal-ħlas mal-kunsinna. Il-kalkolu tat-tariffa u Bla ħlas minn jużaw it-total sħiħ tal-karrettun qabel it-tariffa tal-ħlas mal-kunsinna. PrestaShop japplika l-kupuni b'mod nattiv; vjeġġi maqsuma għadhom mhux appoġġjati.

## Verżjonijiet appoġġjati

PrestaShop 8.x · PrestaShop 9.x

## Installazzjoni

Agħmel kopja u ttestja f’ambjent ta’ prova. Niżżel ZIP tal-installazzjoni u SHA256 mill-annessi tar-rilaxx GitHub, ivverifika s-somma u tella’ mill-maniġer tal-moduli. Tinstallax Source code ZIP awtomatiku.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfigurazzjoni

Kull ħanut għandu regoli u prodotti tat-tariffi indipendenti. Agħżel ħanut biex tikkonfigura l-ħlas mal-kunsinna.

**Konfigurazzjoni → Regoli tal-ħlas mal-kunsinna → Żid regola ġdida**

- **Żid regola ġdida**. Żid regola ġdida tiftaħ formola separata u vojta għal regola u taħbi t-tabella.
- **Trasportatur**. Agħżel it-trasportatur li għalih tapplika r-regola. Ir-referenza tat-trasportatur tinżamm meta PrestaShop joħloq verżjoni ġdida tiegħu. Oħloq regoli separati għal trasportaturi differenti.
- **Żona tat-trasportatur**. Agħżel iż-żona ġeografika tal-indirizz tal-kunsinna. Trasportatur u żona li jaqblu biss jistgħu jagħżlu din ir-regola; tirbaħ l-ewwel regola attiva li taqbel.
- **Muniti permessi**. Agħżel il-muniti attivi li fihom tista’ tiġi offruta din ir-regola. Trid tintgħażel tal-inqas munita waħda; għażla vojta ma taqbel ma’ ebda munita. Il-limiti monetarji xorta jużaw il-munita predefinita tal-ħanut.
- **Attiv**. Mixgħul jagħmel ir-regola eliġibbli. Mitfi jżommha iżda jeskludiha mit-tqabbil waqt iċ-checkout. Iċċekkja l-ordni meta jaqblu diversi regoli.

- **Tip ta’ tariffa**. Agħżel tariffa fissa jew perċentwal. Il-kalkolu juża t-total kollu tal-karrettun wara l-iskontijiet, inklużi t-taxxa, it-tbaħħir u t-tgeżwir tar-rigali, qabel it-tariffa għall-ħlas mal-kunsinna; il-limiti tal-prodotti jiġu kkalkulati separatament. It-tariffa nominali tidher ħdejn il-metodu ta’ ħlas fil-checkout normali tal-ħanut. Klikk waħda fuq il-buttuna tal-ordni tibgħat stampa ffirmata tal-prodotti, tar-regoli u tat-tariffa.
  - **Ammont fiss**. Żid it-tariffa monetarja mdaħħla.
  - **Perċentwal**. Ikkalkula l-perċentwal imdaħħal tal-bażi eliġibbli tal-basket; 2 ifisser tnejn fil-mija.
- **Tariffa**. Daħħal ammont mhux negattiv għal Ammont fiss jew perċentwal minn 0 sa 100 għal Perċentwal. Jiġu aċċettati sa sitt ċifri deċimali.
- **Grupp ta’ regoli tat-taxxa għat-tariffa**. Agħżel grupp eżistenti tar-regoli tat-taxxa ta’ PrestaShop għat-tariffa; Ebda taxxa ma japplika ebda grupp. Ir-regoli tat-taxxa jiddeterminaw it-taxxa tat-tariffa, mhux dan il-manwal.
- **It-tariffa mdaħħla tinkludi t-taxxa**. Mixgħul iqis it-tariffa mdaħħla bħala li tinkludi t-taxxa. Mitfi jqisha mingħajr taxxa. Agħżel il-grupp xieraq tar-regoli tat-taxxa u vverifika l-prezz finali fiċ-checkout.

- **Offri minn**. Total minimu tal-prodotti biex jiġi offrut ħlas mal-kunsinna, inkluża t-taxxa u wara skontijiet nattivi tal-prodotti u kupuni tal-karrettun. Tbaħħir, tgeżwir tar-rigali u prodotti tas-servizz tal-ħlas mal-kunsinna huma esklużi. Daħħal l-ammont fil-munita awtomatika tal-ħanut magħżul. Il-minimu eżatt huwa permess; żero jiddiżattiva limitu inferjuri pożittiv. Eżempju: minimu ta' 15 EUR u prodotti skontati li jiswew 10 EUR ma joffrux ħlas mal-kunsinna anki meta t-tbaħħir iżid it-total tal-ordni.
- **Offri sa (0 = bla limitu)**. Total massimu tal-prodotti biex jiġi offrut ħlas mal-kunsinna, fuq l-istess bażi tal-prodotti biss skontati u inkluża t-taxxa bħall-minimu. Il-massimu eżatt huwa permess; ammont ogħla jaħbi l-ħlas mal-kunsinna. Daħħal l-ammont fil-munita awtomatika tal-ħanut. Żero jfisser bla limitu; massimu pożittiv ma jistax ikun taħt il-minimu. Il-limiti u l-kupuni jerġgħu jiġu ċċekkjati meta tiġi kkonfermata l-ordni.
- **Bla ħlas minn (0 = diżattivat)**. Meta jintlaħaq dan it-total kollu tal-karrettun wara l-iskontijiet, inklużi t-taxxa, it-tbaħħir u t-tgeżwir tar-rigali iżda mingħajr it-tariffa għall-ħlas mal-kunsinna, ir-regola li taqbel ma titlob ebda tariffa għall-ħlas mal-kunsinna. Żero jiddiżattiva l-limitu għall-eżenzjoni mit-tariffa, mhux ir-regola.

- **Issejvja**. Issejvja jivvalida r-regola miftuħa, isalvaha għall-ħanut magħżul u jerġa’ juri t-tabella. Il-bdil ta’ oqsma jew swiċċijiet waħdu ma jsalva xejn. Lura għar-regoli jarmi l-bidliet mhux salvati.
- **Editja**. Uża l-ikona tal-lapes fir-ringiela tar-regola biex tiftaħ il-formola tagħha mimlija mingħajr it-tabella. Issejvja jaġġorna r-regola fil-pożizzjoni attwali tagħha u ma joħloqx kopja. Jekk amministratur ieħor ibiddel il-lista, erġa’ tellagħha qabel ma tissejvja.
- **Ħassar ir-regola magħżula**. Uża l-ikona tat-tħassir fir-ringiela magħżula biex tiftaħ djalogu ta’ konferma. Il-konferma tħassar b’mod permanenti dik ir-regola biss mill-ħanut magħżul. Ikkanċella jew Escape iħalliha kif inhi. Ir-regoli li jifdal iżommu l-ordni tagħhom. Erġa’ tella’ l-lista jekk inbidlet f’tab oħra tal-brawżer.
- **Lura għar-regoli**. Lura għar-regoli jerġa’ juri t-tabella mingħajr ma jsalva l-formola miftuħa. Bidliet mhux salvati jintremew.

**Manwal**. Sib l-istess tab u isem tas-setting bħal fil-formola tal-konfigurazzjoni. Kull entrata tispjega l-effett, x’għandek iddaħħal u l-għażliet disponibbli. Ibdel is-settings għal ħanut wieħed, imbagħad uża l-buttuna Issejvja ta’ dik it-taqsima.

## Użu

Ħallas l-ammont totali tal-ordni lit-trasportatur mal-kunsinna.

**Stat inizjali tal-ordni mhux imħallsa**. Il-modulu juża awtomatikament l-istatus Ordni bi ħlas mal-kunsinna għal dawn l-ordnijiet kollha, inklużi r-regoli eżistenti. Jikkonferma l-ordni mingħajr ma jimmarkaha bħala mħallsa. Jattiva n-notifiki lill-klijent bil-mudell tas-sistema order_conf. Ma jistax jintgħażel status ieħor hawn. Il-ħwienet jaqsmu l-istess status; l-ordnijiet eżistenti ma jinbidlux.

## Testijiet u verifika

F’ħanut ta’ prova, agħmel ordni waħda bi ħlas mal-kunsinna bħala mistieden u oħra b’kont. Ittestja l-limiti eżatti, kupun, karrettun taħt il-minimu u ordni bla tariffa. Ivverifika t-total, il-linja tat-tariffa, l-istat mhux imħallas, il-fattura u l-emails.

## Soluzzjoni tal-problemi

Jekk il-ħlas mal-kunsinna ma jidhirx, iċċekkja l-ħanut, l-attivazzjoni u l-ordni tar-regoli, it-trasportatur, iż-żona, il-munita u l-valur tal-prodotti wara l-iskontijiet. Jekk l-ordni ma tinħoloqx, erġa’ tella’ l-paġna tal-ħlas u pprova bil-karrettun aġġornat. Ara l-aħħar entrata tal-modulu fir-reġistri ta’ PrestaShop.

## Aġġornamenti

Agħmel kopja, ittestja ZIP approvat u rrepeti l-aċċettazzjoni. Il-kontroll tal-verżjonijiet ma jinstallax aġġornamenti awtomatikament.

## Liċenzja

[MIT License](LICENSE)

Modulu PrestaShop minn [joobox.eu](https://joobox.eu/)

## Awtur u appoġġ

Dan il-modulu GitHub b’xejn ma jinkludix appoġġ tekniku individwali. Installazzjoni, konfigurazzjoni, testijiet fil-produzzjoni, aġġornamenti u soluzzjoni tal-problemi huma servizzi mħallsa Joobox PrestaShop Cloud jew miftiehma ma’ JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
