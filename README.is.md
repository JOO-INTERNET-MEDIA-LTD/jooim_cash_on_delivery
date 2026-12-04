# Greiðsla við afhendingu

Bjóða reiðufé við afhendingu með stillanlegum gjöldum og pöntunarmörkum eftir flutningsaðila, afhendingarsvæði og gjaldmiðli.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Yfirlit

Einingin bætir póstkröfu við greiðslumáta í PrestaShop og skráir gjaldið sem sérlið í pöntuninni.

## Helstu eiginleikar

Fyrsta reglan sem passar gildir. Upphæðir nota sjálfgefinn gjaldmiðil verslunar. Framboðsmörk nota vörur eftir vöru- og körfuafslætti með skatti, án sendingar, gjafapökkunar eða póstkröfugjalds. Gjaldreikningur og Gjaldfrjálst frá nota alla heildarupphæð körfu fyrir póstkröfugjald. PrestaShop notar afsláttarmiða með innbyggðri virkni; skiptar sendingar eru áfram ekki studdar.

## Studdar útgáfur

PrestaShop 8.x · PrestaShop 9.x

## Uppsetning

Takið afrit og prófið í prófunarumhverfi. Sækið uppsetningar-ZIP og SHA256 úr GitHub-útgáfuviðhengjum, staðfestið gátsummu og hlaðið upp í einingastjóra. Ekki setja upp sjálfvirkt Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Stillingar

Hver verslun hefur eigin reglur og gjaldavörur. Veldu verslun til að stilla póstkröfu.

**Stillingar → Reglur um greiðslu við afhendingu → Bæta við nýrri reglu**

- **Bæta við nýrri reglu**. Bæta við nýrri reglu opnar sérstakt, autt reglueyðublað og felur töfluna.
- **Flutningsaðili**. Veldu flutningsaðilann sem reglan gildir um. Tilvísun hans helst þegar PrestaShop býr til nýja útgáfu flutningsaðilans. Búðu til sérstakar reglur fyrir mismunandi flutningsaðila.
- **Svæði flutningsaðila**. Veldu landsvæði afhendingarheimilisins. Bæði flutningsaðili og svæði verða að passa; fyrsta virka samsvarandi reglan er notuð.
- **Leyfðir gjaldmiðlar**. Veldu virka gjaldmiðla sem bjóða má regluna í. Velja verður að minnsta kosti einn; tómt val passar ekki við neinn gjaldmiðil. Fjárhæðarmörk nota áfram sjálfgefinn gjaldmiðil verslunarinnar.
- **Virkt**. Kveikt gerir regluna gjaldgenga. Slökkt varðveitir hana en útilokar úr vali við greiðslu. Athugaðu röð reglna þegar fleiri en ein passa.

- **Tegund gjalds**. Veldu fast gjald eða prósentu. Grunnurinn er heildarupphæð körfunnar eftir afslætti, með skatti, sendingu og gjafapökkun en án póstkröfugjaldsins; vörumörkin reiknast sérstaklega. Nafnverð gjaldsins birtist við greiðslumátann í venjulegu greiðsluferli verslunarinnar. Einn smellur á pöntunarhnappinn sendir undirritaða stöðumynd af vörum, reglum og gjaldi.
  - **Föst upphæð**. Bættu innslættu gjaldi við.
  - **Prósenta**. Reiknaðu innslátt hlutfall af gjaldgengum grunni körfunnar; 2 merkir tvö prósent.
- **Gjald**. Sláðu inn upphæð sem er ekki neikvæð fyrir Föst upphæð eða prósentu frá 0 til 100 fyrir Prósenta. Allt að sex aukastafir eru leyfðir.
- **Skattaregluflokkur gjalds**. Veldu fyrirliggjandi PrestaShop-skattaregluflokk fyrir gjaldið; Enginn skattur notar engan flokk. Skattareglurnar ákvarða skatt gjaldsins, ekki þessi handbók.
- **Innslátt gjald inniheldur skatt**. Kveikt lítur á innslátt gjald sem skattinnifalið. Slökkt lítur á það sem gjald án skatts. Veldu samsvarandi skattaregluflokk og staðfestu endanlegt verð við greiðslu.

- **Bjóða frá**. Lágmarksheild vara til að bjóða póstkröfu, með skatti og eftir innbyggða vöruafslætti og afsláttarmiða körfu. Sending, gjafapökkun og póstkröfuþjónustuvörur eru undanskilin. Sláðu inn upphæð í sjálfgefnum gjaldmiðli valinnar verslunar. Nákvæmt lágmark er leyft; núll slekkur á jákvæðum neðri mörkum. Dæmi: lágmark 15 EUR og afsláttarvörur að verðmæti 10 EUR bjóða ekki póstkröfu þótt sending hækki heildarpöntun.
- **Bjóða upp að (0 = ótakmarkað)**. Hámarksheild vara til að bjóða póstkröfu á sama grunni og lágmarkið: aðeins afsláttarverð vara með skatti. Nákvæmt hámark er leyft; hærri upphæð felur póstkröfu. Sláðu inn upphæð í sjálfgefnum gjaldmiðli verslunar. Núll merkir ótakmarkað; jákvætt hámark má ekki vera undir lágmarki. Mörk og afsláttarmiðar eru athuguð aftur þegar pöntunin er staðfest.
- **Gjaldfrjálst frá (0 = óvirkt)**. Þegar þessi heildarupphæð körfunnar eftir afslætti, með skatti, sendingu og gjafapökkun en án póstkröfugjaldsins, næst innheimtir samsvarandi regla ekkert póstkröfugjald. Núll gerir gjaldfríu mörkin óvirk, ekki regluna.

- **Vista**. Vista sannreynir opnu regluna, vistar hana fyrir valda verslun og sýnir töfluna aftur. Breytingar á reitum eða rofum vistast ekki sjálfkrafa. Til baka í reglur hendir óvistuðum breytingum.
- **Breyta**. Notaðu blýantstáknið í reglulínu til að opna útfyllt eyðublað hennar án töflunnar. Vista uppfærir regluna á núverandi stað og býr ekki til afrit. Ef annar stjórnandi breytir listanum skaltu endurhlaða hann áður en þú vistar.
- **Eyða valinni reglu**. Notaðu eyðingartáknið í valinni línu til að opna staðfestingarglugga. Staðfesting eyðir aðeins þessari reglu varanlega úr valinni verslun. Hætta við eða Escape lætur hana haldast óbreytta. Reglurnar sem eftir eru halda röð sinni. Endurhladdu listann ef honum hefur verið breytt í öðrum vafraflipa.
- **Til baka í reglur**. Til baka í reglur sýnir töfluna aftur án þess að vista opna eyðublaðið. Óvistuðum breytingum er hent.

**Handbók**. Finndu sama flipa og heiti stillingar og í uppsetningareyðublaðinu. Hver færsla útskýrir áhrif, hvað skal slá inn og tiltæka valkosti. Breyttu stillingum einnar verslunar og notaðu síðan Vista-hnapp þess hluta.

## Notkun

Greiddu flutningsaðilanum heildarupphæð pöntunarinnar við afhendingu.

**Upphafleg ógreidd pöntunarstaða**. Einingin notar sjálfkrafa stöðuna Póstkröfupöntun fyrir allar slíkar pantanir, einnig með gildandi reglum. Pöntunin er staðfest án þess að vera merkt greidd. Tölvupósttilkynningar eru virkjaðar með kerfissniðmátinu order_conf. Ekki er hægt að velja aðra stöðu hér. Verslanir deila stöðunni; eldri pantanir breytast ekki.

## Prófanir og staðfesting

Gerðu eina pöntun með póstkröfu sem gestur og aðra sem innskráður viðskiptavinur í prófunarverslun. Prófaðu nákvæm upphæðarmörk, afsláttarmiða, körfu undir lágmarki og pöntun án gjalds. Athugaðu lokaupphæð, gjaldalið, ógreidda stöðu, reikning og tölvupóst.

## Úrræðaleit

Ef póstkrafa birtist ekki skaltu athuga verslun, virkni og röð reglna, flutningsaðila, afhendingarsvæði, gjaldmiðil og vöruverð eftir afslátt. Ef pöntunin verður ekki til skaltu endurhlaða greiðslusíðuna og reyna aftur með uppfærða körfu. Skoðaðu nýjustu færslu einingarinnar í atvikaskrá PrestaShop.

## Uppfærslur

Takið afrit, prófið samþykkt ZIP og endurtakið samþykkisprófanir. Útgáfuathugun setur ekki upp uppfærslur sjálfkrafa.

## Leyfi

[MIT License](LICENSE)

PrestaShop-eining frá [joobox.eu](https://joobox.eu/)

## Höfundur og aðstoð

Þessi ókeypis GitHub-eining býður ekki einstaklingsbundna tækniaðstoð. Uppsetning, stillingar, framleiðsluprófanir, uppfærslur og úrræðaleit eru gjaldskyld Joobox PrestaShop Cloud-þjónusta eða sérstaklega samið við JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
