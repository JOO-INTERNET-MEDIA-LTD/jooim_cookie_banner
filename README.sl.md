# Upravljanje soglasja za piškotke

Upravljanje soglasja in umika piškotkov, beleženje odločitev o soglasju in integracija z Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Uporabniški priročnik za regionalne različice; brez pregleda maternega govorca. Dodatne razvojne podrobnosti so v angleški tehnični dokumentaciji.

<!-- user-guide:overview -->
## Pregled

Odločitve o piškotkih po trgovini in Google Consent Mode v2.

<!-- user-guide:features -->
## Glavne funkcije

Sprejmi vse, zavrni neobvezne, shrani nastavitve in umakni v nogi. Nujni, nastavitve, analitika, trženje, ad_user_data in ad_personalization so ločeni.

<!-- user-guide:requirements -->
## Zahteve

Potrebni so skrbnik, delujoča trgovina, JavaScript in kljuke teme. Vsako trgovino nastavite posebej.

<!-- user-guide:platforms -->
## Podprte različice

Cilj: PrestaShop 8.x/9.x. Sintaksa združljiva s PHP 7.4; uporabite PHP, ki ga zahteva vaš PrestaShop, in preverite namestitev.

<!-- user-guide:installation -->
## Namestitev

Varnostno kopirajte in testirajte izven produkcije. Prenesite namestitveni ZIP in SHA256 iz prilog GitHub izdaje, preverite vsoto in naložite z upraviteljem modulov. Ne uporabljajte samodejnega Source code ZIP.

<!-- user-guide:configuration -->
## Nastavitve

Nastavite HTTPS pravilnik, revizijo, preveden seznam/besedila, videz/barve in neobvezni GTM. Dnevnik s hrambo/CSV; razvrščanje ne blokira poljubnih kljuk.

<!-- user-guide:consent -->
## Integracija soglasja

Privzeto Basic; izrecni Advanced omogoča omejene Google zahteve pred soglasjem. Joobox/Cookiebot/lastni adapter potrebujejo en vir odločanja. JOObox Consent API 2.0/protokol 2.1 povezuje GA4, Meta in Heureko.

<!-- user-guide:usage -->
## Uporaba

Noga odpre nastavitve; umik zavrne neobvezne kategorije in vrne uvod. Izbire največ 180 dni. Dnevnik opisuje dejanja brskalnika, ne potrjene identitete; zunanji CMP hranijo lastne dokaze.

<!-- user-guide:verification -->
## Testiranje in preverjanje

Preverite neznano, zavrnjeno, dano, obnovljeno in umaknjeno soglasje; omrežje, shrambo, zneske in ločevanje trgovin. Diagnostika ne dokazuje prejema pri ponudniku.

<!-- user-guide:troubleshooting -->
## Odpravljanje težav

Preverite trgovino, vir soglasja, nastavitve, kljuke, CSP, blokatorje in predpomnilnik. Ne vsiljujte soglasja ali delite ključev/podatkov strank.

<!-- user-guide:limitations -->
## Združljivost in omejitve

Brez splošnega pravnega ali platformnega certifikata. Preizkusite temo, blagajno, optimizacijo, brskalnike in več trgovin. Poslanih podatkov ni mogoče priklicati; čiščenje SDK je odvisno od ponudnika.

<!-- user-guide:faq -->
## Pogosta vprašanja

Ni meritev? Najprej preverite dejansko analitično soglasje. Modul ne nastavlja računov Google/Heureka in ne blokira tujih skript samodejno.

<!-- user-guide:updates -->
## Posodobitve

Varnostno kopirajte, testirajte odobren ZIP in ponovite prevzem. Preverjanje različic ne namešča posodobitev samodejno.

<!-- user-guide:license -->
## Licenca

Lastna licenca na osnovi MIT, ne standardni MIT. V nogi vsake trgovine ohranite vidno povezavo joobox.eu; moduli delijo eno povezavo.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Avtor in podpora

Brezplačni GitHub modul nima individualne tehnične podpore. Namestitev, nastavitve, produkcijski preizkusi, posodobitve in odpravljanje težav so plačljive storitve Joobox PrestaShop Cloud ali dogovorjene z JOO INTERNET MEDIA LTD.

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
