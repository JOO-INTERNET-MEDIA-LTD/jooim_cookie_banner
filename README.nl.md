# Beheer van cookietoestemming

Beheer toestemming en intrekking van cookies, leg toestemmingsbeslissingen vast en integreer met Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Gebruikershandleiding gedeeld door regionale varianten; geen beoordeling door moedertaalsprekers. Extra ontwikkelaarsdetails staan in de Engelse technische referentie.

<!-- user-guide:overview -->
## Overzicht

Cookiekeuzes per winkel en Google Consent Mode v2.

<!-- user-guide:features -->
## Belangrijkste functies

Alles accepteren, optionele cookies weigeren, voorkeuren opslaan en intrekken via de footer. Noodzakelijk, voorkeuren, analyse, marketing, ad_user_data en ad_personalization blijven gescheiden.

<!-- user-guide:requirements -->
## Vereisten

Beheerderstoegang, werkende winkel, JavaScript en thema-hooks vereist. Configureer elke winkel afzonderlijk.

<!-- user-guide:platforms -->
## Ondersteunde versies

Doel: PrestaShop 8.x/9.x. PHP 7.4-compatibele syntaxis; gebruik de PHP-versie die uw PrestaShop vereist en test de installatie.

<!-- user-guide:installation -->
## Installatie

Maak een back-up en test op staging. Download installatie-ZIP en SHA256 uit GitHub-releasebijlagen, controleer de hash en upload via Modulebeheer. Installeer niet de automatische Source code ZIP.

<!-- user-guide:configuration -->
## Configuratie

Stel HTTPS-beleid, revisie, vertaalde inventaris/teksten, uiterlijk/kleuren en optioneel GTM in. Registratie met bewaartermijn/CSV; moduleclassificatie blokkeert niet willekeurige hooks.

<!-- user-guide:consent -->
## Toestemmingsintegratie

Standaard Basic; expliciet Advanced laat beperkte Google-verzoeken vóór toestemming toe. Joobox/Cookiebot/eigen adapter vereist één autoriteit. JOObox Consent API 2.0/protocol 2.1 koppelt GA4, Meta en Heureka.

<!-- user-guide:usage -->
## Gebruik

Footer heropent voorkeuren; intrekken weigert optionele categorieën en opent introductie. Keuzes maximaal 180 dagen. Registratie beschrijft browseracties, geen geverifieerde identiteit; externe CMP’s beheren eigen bewijs.

<!-- user-guide:verification -->
## Testen en controleren

Test onbekende, geweigerde, verleende, herstelde en ingetrokken toestemming; netwerk, opslag, bedragen en winkelscheiding. Diagnostiek bewijst geen ontvangst door de aanbieder.

<!-- user-guide:troubleshooting -->
## Problemen oplossen

Controleer winkel, toestemmingsbron, instellingen, hooks, CSP, advertentieblokkers en cache. Forceer geen toestemming; deel geen sleutels/klantgegevens.

<!-- user-guide:limitations -->
## Compatibiliteit en beperkingen

Geen algemene juridische of platformcertificering. Test thema, checkout, optimalisatie, browsers en multistore. Verzonden gegevens zijn niet terug te halen; SDK-opruiming is aanbiederspecifiek.

<!-- user-guide:faq -->
## Veelgestelde vragen

Geen meting? Controleer eerst daadwerkelijke analysetoestemming. De module configureert geen Google/Heureka-accounts en blokkeert geen andere scripts automatisch.

<!-- user-guide:updates -->
## Updates

Maak een back-up, test de goedgekeurde ZIP en herhaal acceptatie. Versiecontrole installeert updates niet automatisch.

<!-- user-guide:license -->
## Licentie

Eigen MIT-afgeleide licentie, geen standaard-MIT. Behoud een zichtbare klikbare joobox.eu-link in elke winkelfooter; modules delen één link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Auteur en ondersteuning

Deze gratis GitHub-module bevat geen individuele technische ondersteuning. Installatie, configuratie, productietests, updates en probleemoplossing zijn betaalde Joobox PrestaShop Cloud-diensten of overeengekomen met JOO INTERNET MEDIA LTD.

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
