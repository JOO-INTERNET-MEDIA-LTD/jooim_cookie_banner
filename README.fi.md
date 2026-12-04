# Evästesuostumuksen hallinta

Hallinnoi evästeiden suostumusta ja peruuttamista, tallenna suostumuspäätökset ja integroi Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Aluevarianttien yhteinen käyttöopas; ei äidinkielisen tarkistusta. Englanninkielinen tekninen viite sisältää kehittäjien lisätiedot.

<!-- user-guide:overview -->
## Yleiskuva

Kauppakohtaiset evästevalinnat ja Google Consent Mode v2.

<!-- user-guide:features -->
## Pääominaisuudet

Hyväksy kaikki, hylkää valinnaiset, tallenna asetukset ja peru alatunnisteesta. Välttämättömät, asetukset, analytiikka, markkinointi, ad_user_data ja ad_personalization ovat erillisiä.

<!-- user-guide:requirements -->
## Vaatimukset

Tarvitaan ylläpitäjä, toimiva kauppa, JavaScript ja teeman hookit. Määritä kukin kauppa erikseen.

<!-- user-guide:platforms -->
## Tuetut versiot

Kohde: PrestaShop 8.x/9.x. PHP 7.4-yhteensopiva syntaksi; käytä PrestaShop-versiosi edellyttämää PHP:tä ja testaa asennus.

<!-- user-guide:installation -->
## Asennus

Varmuuskopioi ja testaa testiympäristössä. Lataa asennus-ZIP ja SHA256 GitHub-julkaisun liitteistä, tarkista summa ja tuo moduulienhallinnasta. Älä asenna automaattista Source code ZIP:iä.

<!-- user-guide:configuration -->
## Asetukset

Määritä HTTPS-käytäntö, versio, käännetty luettelo/tekstit, ulkoasu/värit ja valinnainen GTM. Lokissa säilytys/CSV; moduuliluokittelu ei estä mielivaltaisia hookeja.

<!-- user-guide:consent -->
## Suostumuksen integrointi

Basic oletuksena; erikseen sallittu Advanced mahdollistaa rajoitetut Google-pyynnöt ennen suostumusta. Joobox/Cookiebot/oma sovitin edellyttää yhtä auktoriteettia. JOObox Consent API 2.0/protokolla 2.1 yhdistää GA4:n, Metan ja Heurekan.

<!-- user-guide:usage -->
## Käyttö

Alatunniste avaa asetukset; peruminen kieltää valinnaiset kategoriat ja näyttää aloituksen. Valinnat enintään 180 päivää. Loki kuvaa selaimen ilmoituksia, ei varmennettua henkilöllisyyttä; ulkoiset CMP:t pitävät omat todisteensa.

<!-- user-guide:verification -->
## Testaus ja tarkistus

Testaa tuntematon, evätty, myönnetty, palautettu ja peruttu suostumus; verkko, tallennus, summat ja kauppojen eristys. Diagnostiikka ei todista toimittajan vastaanottoa.

<!-- user-guide:troubleshooting -->
## Vianmääritys

Tarkista kauppa, suostumuslähde, asetukset, hookit, CSP, mainosestot ja välimuisti. Älä pakota suostumusta tai jaa avaimia/asiakastietoja.

<!-- user-guide:limitations -->
## Yhteensopivuus ja rajoitukset

Ei yleistä oikeudellista tai alustasertifiointia. Testaa teema, kassa, optimointi, selaimet ja monikauppa. Lähetettyjä tietoja ei voi perua; SDK:n siivous riippuu toimittajasta.

<!-- user-guide:faq -->
## Usein kysytyt kysymykset

Ei mittausta? Tarkista ensin todellinen analytiikkasuostumus. Moduuli ei määritä Google/Heureka-tilejä eikä estä muita skriptejä automaattisesti.

<!-- user-guide:updates -->
## Päivitykset

Varmuuskopioi, testaa hyväksytty ZIP ja toista hyväksyntätestit. Versiotarkistus ei asenna päivityksiä automaattisesti.

<!-- user-guide:license -->
## Lisenssi

Oma MIT-johdannaislisenssi, ei tavallinen MIT. Säilytä näkyvä napsautettava joobox.eu-linkki jokaisen kaupan alatunnisteessa; moduulit jakavat yhden linkin.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Tekijä ja tuki

Ilmainen GitHub-moduuli ei sisällä henkilökohtaista teknistä tukea. Asennus, asetukset, tuotantotestaus, päivitykset ja vianmääritys ovat maksullisia Joobox PrestaShop Cloud-palveluja tai sovitaan JOO INTERNET MEDIA LTD:n kanssa.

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
