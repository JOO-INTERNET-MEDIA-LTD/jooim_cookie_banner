# Správa souhlasu se soubory cookie

Spravujte souhlas se soubory cookie a jeho odvolání, evidujte rozhodnutí návštěvníků a využijte integraci s Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Uživatelská příručka. Regionální varianty sdílejí jazykový návod; kontrola rodilým mluvčím neproběhla. Další vývojářské podrobnosti obsahuje anglická technická reference.

<!-- user-guide:overview -->
## Přehled

Rozhodnutí o cookies pro jednotlivé obchody a Google Consent Mode v2.

<!-- user-guide:features -->
## Hlavní funkce

Přijetí všeho, odmítnutí volitelných cookies, uložení předvoleb a odvolání v zápatí. Oddělené nezbytné, předvolby, analytika, marketing, ad_user_data a ad_personalization.

<!-- user-guide:requirements -->
## Požadavky

Vyžaduje se správce, funkční obchod, JavaScript a hooky tématu. Každý obchod nastavte samostatně.

<!-- user-guide:platforms -->
## Podporované verze

Cíl: PrestaShop 8.x/9.x. Syntax odpovídá PHP 7.4; použijte PHP podporované konkrétní verzí PrestaShop a ověřte instalaci.

<!-- user-guide:installation -->
## Instalace

Zálohujte a testujte mimo produkci. Stáhněte instalační ZIP a SHA256 z příloh vydání GitHub, ověřte součet a nahrajte přes správce modulů. Nepoužívejte automatický Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurace

Nastavte HTTPS zásady, revizi, přeložený inventář/texty, vzhled/barvy a volitelně GTM. Záznamy mají uchovávání a CSV; kategorizace modulů neblokuje libovolné hooky.

<!-- user-guide:consent -->
## Integrace souhlasu

Výchozí Basic; výslovný Advanced dovoluje omezené požadavky Google před souhlasem. Joobox/Cookiebot/vlastní adaptér musí mít jednoho správce souhlasu. JOObox Consent API 2.0/protokol 2.1 propojuje GA4, Meta a Heureku.

<!-- user-guide:usage -->
## Použití

Zápatí otevírá předvolby; odvolání zakáže volitelné kategorie a otevře úvod. Volby platí nejvýše 180 dní. Záznam dokládá hlášení prohlížeče, nikoli ověřenou totožnost; externí CMP vede vlastní evidenci.

<!-- user-guide:verification -->
## Testování a ověření

Ověřte neznámý, odmítnutý, udělený, obnovený a odvolaný souhlas, síťové požadavky, úložiště, částky a oddělení obchodů. Diagnostika nepotvrzuje přijetí poskytovatelem.

<!-- user-guide:troubleshooting -->
## Řešení problémů

Zkontrolujte obchod, zdroj souhlasu, nastavení, hooky, CSP, blokování reklam a cache. Nevynucujte souhlas; nesdílejte klíče ani zákaznické údaje.

<!-- user-guide:limitations -->
## Kompatibilita a omezení

Bez všeobecné právní či platformové certifikace. Otestujte téma, pokladnu, optimalizace, prohlížeče a multishop. Odeslaná data nelze odvolat; úklid SDK závisí na poskytovateli.

<!-- user-guide:faq -->
## Časté dotazy

Nefunguje měření? Nejdříve ověřte skutečný analytický souhlas. Modul nenastavuje účty Google/Heureka ani automaticky neblokuje cizí skripty.

<!-- user-guide:updates -->
## Aktualizace

Zálohujte, ověřený ZIP nejdříve vyzkoušejte a zopakujte akceptační testy. Kontrola vydání neinstaluje aktualizace automaticky.

<!-- user-guide:license -->
## Licence

Vlastní licence odvozená od MIT, nikoli standardní MIT. V každém obchodě ponechte viditelný klikací odkaz joobox.eu v zápatí; moduly sdílejí jeden odkaz.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor a podpora

Bezplatný modul nemá individuální technickou podporu. Instalace, konfigurace, produkční testy, aktualizace a řešení problémů jsou placené služby Joobox PrestaShop Cloud nebo služby výslovně dohodnuté s JOO INTERNET MEDIA LTD.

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
