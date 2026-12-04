# Hantering av samtycke till kakor

Hantera samtycke och återkallande av cookies, registrera samtyckesbeslut och integrera med Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Användarhandbok gemensam för regionala varianter; ingen modersmålsgranskning. Fler utvecklardetaljer finns i den engelska tekniska referensen.

<!-- user-guide:overview -->
## Översikt

Butiksspecifika cookieval och Google Consent Mode v2.

<!-- user-guide:features -->
## Huvudfunktioner

Acceptera alla, neka valfria cookies, spara preferenser och återkalla i sidfoten. Nödvändiga, preferenser, analys, marknadsföring, ad_user_data och ad_personalization är åtskilda.

<!-- user-guide:requirements -->
## Krav

Kräver administratör, fungerande butik, JavaScript och temahookar. Konfigurera varje butik separat.

<!-- user-guide:platforms -->
## Versioner som stöds

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntax; använd PHP-versionen som din PrestaShop kräver och testa installationen.

<!-- user-guide:installation -->
## Installation

Säkerhetskopiera och testa i staging. Hämta installations-ZIP och SHA256 från GitHub-releasebilagor, kontrollera hash och ladda upp via modulhanteraren. Installera inte automatiskt Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguration

Ställ in HTTPS-policy, revision, översatt inventering/texter, utseende/färger och valfri GTM. Journal med lagringstid/CSV; modulklassificering blockerar inte godtyckliga hookar.

<!-- user-guide:consent -->
## Samtyckesintegration

Basic är standard; uttryckligt Advanced tillåter begränsade Google-anrop före samtycke. Joobox/Cookiebot/egen adapter kräver en auktoritet. JOObox Consent API 2.0/protokoll 2.1 kopplar GA4, Meta och Heureka.

<!-- user-guide:usage -->
## Användning

Sidfoten öppnar preferenser; återkallelse nekar valfria kategorier och visar introduktionen. Val högst 180 dagar. Journalen beskriver webbläsarhandlingar, inte verifierad identitet; externa CMP:er har egna bevis.

<!-- user-guide:verification -->
## Test och verifiering

Testa okänt, nekat, givet, återställt och återkallat samtycke; nätverk, lagring, belopp och butiksisolering. Diagnostik bevisar inte mottagande hos leverantören.

<!-- user-guide:troubleshooting -->
## Felsökning

Kontrollera butik, samtyckeskälla, inställningar, hookar, CSP, annonsblockerare och cache. Tvinga inte samtycke; dela inte nycklar/kunddata.

<!-- user-guide:limitations -->
## Kompatibilitet och begränsningar

Ingen generell juridisk eller plattformscertifiering. Testa tema, kassa, optimering, webbläsare och multibutik. Skickade data kan inte återtas; SDK-rensning är leverantörsspecifik.

<!-- user-guide:faq -->
## Vanliga frågor

Ingen mätning? Kontrollera först verkligt analyssamtycke. Modulen konfigurerar inte Google/Heureka-konton och blockerar inte andra skript automatiskt.

<!-- user-guide:updates -->
## Uppdateringar

Säkerhetskopiera, testa godkänd ZIP och upprepa acceptans. Versionskontrollen installerar inte uppdateringar automatiskt.

<!-- user-guide:license -->
## Licens

Egen MIT-härledd licens, inte standard-MIT. Behåll synlig klickbar joobox.eu-länk i varje butiks sidfot; moduler delar en länk.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Författare och support

Denna kostnadsfria GitHub-modul saknar individuell teknisk support. Installation, konfiguration, produktionstester, uppdateringar och felsökning är betalda Joobox PrestaShop Cloud-tjänster eller avtalas med JOO INTERNET MEDIA LTD.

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
