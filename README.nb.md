# Håndtering av samtykke til informasjonskapsler

Administrer samtykke og tilbaketrekking av informasjonskapsler, registrer samtykkebeslutninger og integrer med Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Brukerveiledning felles for regionale varianter; ikke morsmålsvurdert. Norsk no/nn viser til bokmål, ikke egen nynorsk oversettelse. Flere utviklerdetaljer finnes i engelsk teknisk referanse.

<!-- user-guide:overview -->
## Oversikt

Butikkspesifikke cookievalg og Google Consent Mode v2.

<!-- user-guide:features -->
## Hovedfunksjoner

Godta alle, avslå valgfrie cookies, lagre preferanser og trekk tilbake i bunnteksten. Nødvendige, preferanser, analyse, markedsføring, ad_user_data og ad_personalization holdes atskilt.

<!-- user-guide:requirements -->
## Krav

Krever administrator, fungerende butikk, JavaScript og temahooker. Konfigurer hver butikk separat.

<!-- user-guide:platforms -->
## Støttede versjoner

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntaks; bruk PHP som din PrestaShop-versjon krever og test installasjonen.

<!-- user-guide:installation -->
## Installasjon

Sikkerhetskopier og test i staging. Last ned installasjons-ZIP og SHA256 fra GitHub-utgivelsesvedlegg, kontroller hash og last opp i modulbehandleren. Ikke installer automatisk Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurasjon

Sett HTTPS-policy, revisjon, oversatt oversikt/tekster, utseende/farger og valgfri GTM. Journal med lagringstid/CSV; modulklassifisering blokkerer ikke vilkårlige hooker.

<!-- user-guide:consent -->
## Samtykkeintegrasjon

Basic er standard; uttrykkelig Advanced tillater begrensede Google-forespørsler før samtykke. Joobox/Cookiebot/egen adapter krever én autoritet. JOObox Consent API 2.0/protokoll 2.1 knytter GA4, Meta og Heureka.

<!-- user-guide:usage -->
## Bruk

Bunnteksten åpner preferanser; tilbaketrekking avslår valgfrie kategorier og viser introduksjonen. Valg opptil 180 dager. Journalen beskriver nettleserhandlinger, ikke bekreftet identitet; eksterne CMP-er har egne bevis.

<!-- user-guide:verification -->
## Testing og kontroll

Test ukjent, avslått, gitt, gjenopprettet og trukket samtykke; nettverk, lagring, beløp og butikkisolasjon. Diagnostikk beviser ikke leverandørmottak.

<!-- user-guide:troubleshooting -->
## Feilsøking

Kontroller butikk, samtykkekilde, innstillinger, hooker, CSP, annonseblokkering og hurtigbuffer. Ikke tving samtykke eller del nøkler/kundedata.

<!-- user-guide:limitations -->
## Kompatibilitet og begrensninger

Ingen generell juridisk eller plattformsertifisering. Test tema, kasse, optimalisering, nettlesere og multibutikk. Sendte data kan ikke tilbakekalles; SDK-opprydding er leverandørspesifikk.

<!-- user-guide:faq -->
## Vanlige spørsmål

Ingen måling? Kontroller først faktisk analysesamtykke. Modulen konfigurerer ikke Google/Heureka-kontoer og blokkerer ikke andre skript automatisk.

<!-- user-guide:updates -->
## Oppdateringer

Sikkerhetskopier, test godkjent ZIP og gjenta akseptanse. Versjonskontroll installerer ikke oppdateringer automatisk.

<!-- user-guide:license -->
## Lisens

Egen MIT-avledet lisens, ikke standard-MIT. Behold synlig klikkbar joobox.eu-lenke i hver butikks bunntekst; moduler deler én lenke.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Forfatter og støtte

Denne gratis GitHub-modulen har ikke individuell teknisk støtte. Installasjon, konfigurasjon, produksjonstester, oppdateringer og feilsøking er betalte Joobox PrestaShop Cloud-tjenester eller avtalt med JOO INTERNET MEDIA LTD.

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
