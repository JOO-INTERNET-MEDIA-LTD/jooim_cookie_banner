# Sīkdatņu piekrišanas pārvaldība

Pārvaldiet sīkfailu piekrišanu un atsaukšanu, ierakstiet lēmumus par piekrišanu un integrējiet ar Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Reģionālajiem variantiem kopīga lietotāja rokasgrāmata; dzimtās valodas pārbaude nav veikta. Papildu izstrādātāju informācija angļu tehniskajā atsaucē.

<!-- user-guide:overview -->
## Pārskats

Sīkdatņu izvēles katram veikalam un Google Consent Mode v2.

<!-- user-guide:features -->
## Galvenās funkcijas

Pieņemt visu, noraidīt izvēles sīkdatnes, saglabāt preferences un atsaukt kājenē. Nepieciešamās, preferences, analītika, mārketings, ad_user_data un ad_personalization ir atsevišķi.

<!-- user-guide:requirements -->
## Prasības

Nepieciešams administrators, strādājošs veikals, JavaScript un tēmas āķi. Katru veikalu konfigurējiet atsevišķi.

<!-- user-guide:platforms -->
## Atbalstītās versijas

Mērķis: PrestaShop 8.x/9.x. Ar PHP 7.4 saderīga sintakse; izmantojiet konkrētā PrestaShop prasīto PHP un pārbaudiet instalāciju.

<!-- user-guide:installation -->
## Instalēšana

Veidojiet dublējumu un testējiet testa vidē. Lejupielādējiet instalācijas ZIP un SHA256 no GitHub laidiena pielikumiem, pārbaudiet summu un augšupielādējiet moduļu pārvaldniekā. Neizmantojiet automātisko Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurācija

Iestatiet HTTPS politiku, redakciju, tulkotu sarakstu/tekstus, izskatu/krāsas un izvēles GTM. Žurnāls ar glabāšanas termiņu/CSV; moduļu klasifikācija nebloķē patvaļīgus āķus.

<!-- user-guide:consent -->
## Piekrišanas integrācija

Pēc noklusējuma Basic; skaidri ieslēgts Advanced atļauj ierobežotus Google pieprasījumus pirms piekrišanas. Joobox/Cookiebot/pašu adapterim vajag vienu autoritāti. JOObox Consent API 2.0/protokols 2.1 savieno GA4, Meta un Heureka.

<!-- user-guide:usage -->
## Lietošana

Kājene atver preferences; atsaukšana noraida izvēles kategorijas un atver sākumu. Izvēles līdz 180 dienām. Žurnāls fiksē pārlūka darbības, ne pārbaudītu identitāti; ārējie CMP glabā savus pierādījumus.

<!-- user-guide:verification -->
## Testēšana un pārbaude

Pārbaudiet nezināmu, noraidītu, dotu, atjaunotu un atsauktu piekrišanu; tīklu, glabāšanu, summas un veikalu izolāciju. Diagnostika nepierāda pieņemšanu piegādātāja pusē.

<!-- user-guide:troubleshooting -->
## Problēmu novēršana

Pārbaudiet veikalu, piekrišanas avotu, iestatījumus, āķus, CSP, reklāmu bloķētājus un kešatmiņu. Neuzspiediet piekrišanu un neizpaudiet atslēgas/klientu datus.

<!-- user-guide:limitations -->
## Saderība un ierobežojumi

Nav vispārējas juridiskas vai platformas sertifikācijas. Testējiet tēmu, kasi, optimizāciju, pārlūkus un vairākus veikalus. Nosūtītos datus nevar atsaukt; SDK tīrīšana atkarīga no piegādātāja.

<!-- user-guide:faq -->
## Bieži jautājumi

Nav mērījumu? Vispirms pārbaudiet īsto analītikas piekrišanu. Modulis nekonfigurē Google/Heureka kontus un automātiski nebloķē svešus skriptus.

<!-- user-guide:updates -->
## Atjauninājumi

Dublējiet, testējiet apstiprināto ZIP un atkārtojiet pieņemšanu. Versiju pārbaude automātiski neinstalē atjauninājumus.

<!-- user-guide:license -->
## Licence

Pielāgota MIT atvasināta licence, nevis standarta MIT. Katrā veikala kājenē saglabājiet redzamu klikšķināmu joobox.eu saiti; moduļi koplieto vienu saiti.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autors un atbalsts

Bezmaksas GitHub modulis neietver individuālu tehnisko atbalstu. Instalēšana, konfigurācija, ražošanas testi, atjauninājumi un problēmu novēršana ir maksas Joobox PrestaShop Cloud pakalpojumi vai saskaņoti ar JOO INTERNET MEDIA LTD.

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
