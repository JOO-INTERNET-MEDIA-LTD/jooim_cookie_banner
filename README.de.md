# Verwaltung der Cookie-Einwilligung

Verwalten Sie die Einwilligung und den Widerruf von Cookies, zeichnen Sie Einwilligungsentscheidungen auf und integrieren Sie sie in den Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Benutzerhandbuch. Regionale Varianten verwenden dieselbe Sprachfassung; keine muttersprachliche Prüfung. Weitere Entwicklerdetails stehen in der englischen technischen Referenz.

<!-- user-guide:overview -->
## Überblick

Shopbezogene Cookie-Entscheidungen und Google Consent Mode v2.

<!-- user-guide:features -->
## Hauptfunktionen

Alle akzeptieren, optionale Cookies ablehnen, Einstellungen speichern und im Footer widerrufen. Notwendig, Präferenzen, Analyse, Marketing, ad_user_data und ad_personalization bleiben getrennt.

<!-- user-guide:requirements -->
## Voraussetzungen

Administratorzugriff, funktionsfähiger Shop, JavaScript und Theme-Hooks erforderlich. Jeden Multishop getrennt konfigurieren.

<!-- user-guide:platforms -->
## Unterstützte Versionen

Ziel: PrestaShop 8.x/9.x. PHP 7.4-kompatible Syntax; die PHP-Vorgaben der jeweiligen PrestaShop-Version gelten. Installation testen.

<!-- user-guide:installation -->
## Installation

Sichern und im Testshop prüfen. Installations-ZIP und SHA256 aus den GitHub-Release-Anlagen laden, Prüfsumme kontrollieren und im Modulmanager hochladen. Nicht das automatische Source code ZIP installieren.

<!-- user-guide:configuration -->
## Konfiguration

HTTPS-Richtlinie, Revision, übersetztes Verzeichnis/Texte, Darstellung/Farben und optional GTM einstellen. Einwilligungsprotokoll mit Aufbewahrung/CSV; Modulklassifizierung blockiert nicht beliebige Hooks.

<!-- user-guide:consent -->
## Einwilligungsintegration

Basic ist Standard; ausdrücklich aktiviertes Advanced erlaubt eingeschränkte Google-Anfragen vor Einwilligung. Joobox/Cookiebot/eigene Adapter benötigen eine zuständige Quelle. JOObox Consent API 2.0/Protokoll 2.1 verbindet GA4, Meta und Heureka.

<!-- user-guide:usage -->
## Verwendung

Footer öffnet Einstellungen; Widerruf verweigert optionale Kategorien und öffnet den Einstieg erneut. Entscheidungen gelten höchstens 180 Tage. Protokolle belegen Browsermeldungen, keine geprüfte Identität; externe CMPs führen eigene Nachweise.

<!-- user-guide:verification -->
## Tests und Prüfung

Unbekannte, verweigerte, erteilte, wiederhergestellte und widerrufene Einwilligung testen; Netzwerk, Speicher, Beträge und Shop-Trennung prüfen. Diagnose bestätigt keinen Anbieterempfang.

<!-- user-guide:troubleshooting -->
## Fehlerbehebung

Shop, Einwilligungsquelle, Einstellungen, Hooks, CSP, Werbeblocker und Cache prüfen. Einwilligung nicht erzwingen; keine Schlüssel oder Kundendaten veröffentlichen.

<!-- user-guide:limitations -->
## Kompatibilität und Grenzen

Keine allgemeine Rechts- oder Plattformzertifizierung. Theme, Checkout, Optimierung, Browser und Multishop testen. Gesendete Daten sind nicht rückholbar; SDK-Bereinigung ist anbieterspezifisch.

<!-- user-guide:faq -->
## Häufige Fragen

Keine Messung? Zuerst tatsächliche Analyse-Einwilligung prüfen. Das Modul konfiguriert keine Google/Heureka-Konten und blockiert keine fremden Skripte automatisch.

<!-- user-guide:updates -->
## Aktualisierungen

Sichern, geprüftes ZIP zunächst testen und Abnahme wiederholen. Die Versionsprüfung installiert keine Updates automatisch.

<!-- user-guide:license -->
## Lizenz

Eigene MIT-abgeleitete Lizenz, keine Standard-MIT. Sichtbaren anklickbaren joobox.eu-Link im Footer jedes Shops behalten; Joobox-Module teilen einen Link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor und Support

Dieses kostenlose GitHub-Modul bietet keinen individuellen technischen Support. Installation, Konfiguration, Produktionstests, Updates und Fehlerbehebung sind kostenpflichtige Joobox-PrestaShop-Cloud-Leistungen oder ausdrücklich mit JOO INTERNET MEDIA LTD vereinbarte Dienste.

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
