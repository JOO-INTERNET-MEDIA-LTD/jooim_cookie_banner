# Gestionarea consimțământului pentru cookie-uri

Gestionați consimțământul și retragerea cookie-urilor, înregistrați deciziile privind consimțământul și integrați cu Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Ghid comun variantelor regionale; fără revizuire de către vorbitor nativ. Referința tehnică engleză conține detalii suplimentare pentru dezvoltatori.

<!-- user-guide:overview -->
## Prezentare

Decizii cookie pe magazin și Google Consent Mode v2.

<!-- user-guide:features -->
## Funcții principale

Acceptare totală, refuz opționale, salvare preferințe și retragere în subsol. Necesare, preferințe, analiză, marketing, ad_user_data și ad_personalization sunt separate.

<!-- user-guide:requirements -->
## Cerințe

Necesită administrator, magazin funcțional, JavaScript și hook-uri ale temei. Configurați fiecare magazin separat.

<!-- user-guide:platforms -->
## Versiuni acceptate

Țintă: PrestaShop 8.x/9.x. Sintaxă compatibilă PHP 7.4; utilizați PHP cerut de versiunea PrestaShop și testați instalarea.

<!-- user-guide:installation -->
## Instalare

Faceți copie și testați în staging. Descărcați ZIP de instalare și SHA256 din anexele GitHub, verificați suma și încărcați prin managerul modulelor. Nu instalați Source code ZIP automat.

<!-- user-guide:configuration -->
## Configurare

Configurați politica HTTPS, revizia, inventarul/textele traduse, aspectul/culorile și GTM opțional. Jurnal cu retenție/CSV; clasificarea modulelor nu blochează hook-uri arbitrare.

<!-- user-guide:consent -->
## Integrarea consimțământului

Implicit Basic; Advanced explicit permite solicitări Google limitate înainte de consimțământ. Joobox/Cookiebot/adaptor propriu cer o singură autoritate. JOObox Consent API 2.0/protocol 2.1 conectează GA4, Meta și Heureka.

<!-- user-guide:usage -->
## Utilizare

Subsolul redeschide preferințele; retragerea refuză categoriile opționale și afișează introducerea. Alegeri până la 180 zile. Jurnalul descrie acțiuni ale browserului, nu identitate verificată; CMP externe păstrează propriile dovezi.

<!-- user-guide:verification -->
## Testare și verificare

Testați consimțământ necunoscut, refuzat, acordat, restaurat și retras; rețea, stocare, sume și izolarea magazinelor. Diagnosticul nu dovedește acceptarea furnizorului.

<!-- user-guide:troubleshooting -->
## Depanare

Verificați magazinul, sursa consimțământului, setările, hook-urile, CSP, blocatoarele și cache-ul. Nu forțați consimțământul și nu divulgați chei/date clienți.

<!-- user-guide:limitations -->
## Compatibilitate și limite

Fără certificare juridică sau universală a platformei. Testați tema, finalizarea comenzii, optimizarea, browserele și multimagazinul. Datele trimise nu pot fi retrase; curățarea SDK depinde de furnizor.

<!-- user-guide:faq -->
## Întrebări frecvente

Nu măsoară? Verificați întâi consimțământul analitic real. Modulul nu configurează conturi Google/Heureka și nu blochează automat scripturi străine.

<!-- user-guide:updates -->
## Actualizări

Faceți copie, testați ZIP aprobat și repetați acceptarea. Verificarea versiunilor nu instalează automat actualizări.

<!-- user-guide:license -->
## Licență

Licență proprie derivată din MIT, nu MIT standard. Păstrați linkul joobox.eu vizibil și accesibil în subsolul fiecărui magazin; modulele partajează un link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor și asistență

Modulul GitHub gratuit nu include suport tehnic individual. Instalarea, configurarea, testele productive, actualizările și depanarea sunt servicii plătite Joobox PrestaShop Cloud sau convenite cu JOO INTERNET MEDIA LTD.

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
