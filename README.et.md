# Küpsiste nõusoleku haldamine

Küpsiste nõusoleku ja tagasivõtmise haldamine, nõusolekuotsuste salvestamine ja Google Consent Mode v2 integreerimine.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Piirkondlike variantide ühine kasutusjuhend; emakeelse kõneleja kontrolli pole tehtud. Täiendavad arendajadetailid on ingliskeelses tehnilises viites.

<!-- user-guide:overview -->
## Ülevaade

Poepõhised küpsisevalikud ja Google Consent Mode v2.

<!-- user-guide:features -->
## Põhifunktsioonid

Nõustuge kõigega, keelduge valikulistest, salvestage eelistused ja võtke nõusolek jaluses tagasi. Vajalikud, eelistused, analüütika, turundus, ad_user_data ja ad_personalization on eraldi.

<!-- user-guide:requirements -->
## Nõuded

Vajalikud on administraator, töötav pood, JavaScript ja teema hook’id. Seadistage iga pood eraldi.

<!-- user-guide:platforms -->
## Toetatud versioonid

Siht: PrestaShop 8.x/9.x. PHP 7.4-ga ühilduv süntaks; kasutage konkreetsele PrestaShopile sobivat PHP-d ja testige paigaldust.

<!-- user-guide:installation -->
## Paigaldamine

Varundage ja testige katsekeskkonnas. Laadige GitHubi väljalaske manustest paigaldus-ZIP ja SHA256, kontrollige räsi ning laadige moodulihaldurisse. Ärge kasutage automaatset Source code ZIP-i.

<!-- user-guide:configuration -->
## Seadistamine

Määrake HTTPS-poliitika, redaktsioon, tõlgitud loend/tekstid, välimus/värvid ja valikuline GTM. Logi säilitustähtaja/CSV-ga; moodulite liigitamine ei blokeeri suvalisi hook’e.

<!-- user-guide:consent -->
## Nõusoleku integreerimine

Vaikimisi Basic; selgesõnaline Advanced lubab piiratud Google’i päringuid enne nõusolekut. Joobox/Cookiebot/oma adapter nõuavad üht autoriteeti. JOObox Consent API 2.0/protokoll 2.1 ühendab GA4, Meta ja Heureka.

<!-- user-guide:usage -->
## Kasutamine

Jalus avab eelistused; tagasivõtmine keelab valikulised kategooriad ja avab sissejuhatuse. Valikud kuni 180 päeva. Logi kajastab brauseriteateid, mitte kinnitatud isikut; välised CMP-d peavad oma tõendeid.

<!-- user-guide:verification -->
## Testimine ja kontroll

Testige tundmatut, keelatud, antud, taastatud ja tagasi võetud nõusolekut; võrku, salvestust, summasid ja poodide eraldamist. Diagnostika ei tõenda teenusepakkuja vastuvõttu.

<!-- user-guide:troubleshooting -->
## Tõrkeotsing

Kontrollige poodi, nõusolekuallikat, seadeid, hook’e, CSP-d, reklaamiblokeerijaid ja vahemälu. Ärge sundige nõusolekut ega jagage võtmeid/kliendiandmeid.

<!-- user-guide:limitations -->
## Ühilduvus ja piirangud

Üldine õigus- või platvormisertifikaat puudub. Testige teemat, kassat, optimeerimist, brausereid ja mitut poodi. Saadetud andmeid ei saa tagasi kutsuda; SDK puhastus sõltub teenusepakkujast.

<!-- user-guide:faq -->
## Korduvad küsimused

Mõõtmine puudub? Kontrollige esmalt tegelikku analüütikanõusolekut. Moodul ei seadista Google/Heureka kontosid ega blokeeri automaatselt võõraid skripte.

<!-- user-guide:updates -->
## Uuendused

Varundage, testige heakskiidetud ZIP-i ja korrake vastuvõtuteste. Versioonikontroll ei paigalda uuendusi automaatselt.

<!-- user-guide:license -->
## Litsents

Kohandatud MIT-põhine litsents, mitte tavaline MIT. Säilitage iga poe jaluses nähtav klõpsatav joobox.eu link; moodulid jagavad ühte linki.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor ja tugi

Tasuta GitHubi moodul ei sisalda individuaalset tehnilist tuge. Paigaldus, seadistus, tootmistestid, uuendused ja tõrkeotsing on tasulised Joobox PrestaShop Cloudi teenused või kokku lepitud JOO INTERNET MEDIA LTD-ga.

[JOO INTERNET MEDIA LTD](https://joobox.eu/) · [Joobox](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner)

<!-- user-guide:example -->
```text
PrestaShop 8.x / 9.x
jooim_cookie_banner 1.02.02
```

```js
window.JooboxConsent.getState('analytics');
window.JooboxConsent.open();
window.JooboxConsent.withdraw();
```

[English](README.md#technical-reference)
