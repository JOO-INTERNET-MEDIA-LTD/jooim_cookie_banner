# Zarządzanie zgodą na pliki cookie

Zarządzaj zgodą na pliki cookie i jej wycofaniem, rejestruj decyzje dotyczące zgody i integruj z Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Instrukcja użytkownika. Warianty regionalne współdzielą tłumaczenie; nie przeprowadzono weryfikacji przez rodzimego użytkownika języka. Dodatkowe szczegóły techniczne są po angielsku.

<!-- user-guide:overview -->
## Przegląd

Decyzje dotyczące cookies według sklepu i Google Consent Mode v2.

<!-- user-guide:features -->
## Główne funkcje

Akceptacja wszystkich, odrzucenie opcjonalnych, zapis preferencji i wycofanie w stopce. Niezbędne, preferencje, analityka, marketing, ad_user_data i ad_personalization pozostają oddzielne.

<!-- user-guide:requirements -->
## Wymagania

Wymagane: administrator, działający sklep, JavaScript i hooki motywu. Każdy sklep konfiguruj osobno.

<!-- user-guide:platforms -->
## Obsługiwane wersje

Cel: PrestaShop 8.x/9.x. Składnia zgodna z PHP 7.4; użyj PHP wymaganego przez konkretną wersję PrestaShop i przetestuj instalację.

<!-- user-guide:installation -->
## Instalacja

Wykonaj kopię i testuj poza produkcją. Pobierz instalacyjny ZIP i SHA256 z załączników wydania GitHub, sprawdź sumę i wgraj przez menedżera modułów. Nie instaluj automatycznego Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguracja

Ustaw politykę HTTPS, rewizję, tłumaczony wykaz/teksty, wygląd/kolory i opcjonalnie GTM. Rejestr z retencją/CSV; klasyfikacja modułów nie blokuje dowolnych hooków.

<!-- user-guide:consent -->
## Integracja zgody

Domyślnie Basic; jawny Advanced dopuszcza ograniczone żądania Google przed zgodą. Joobox/Cookiebot/własny adapter wymagają jednego źródła nadrzędnego. JOObox Consent API 2.0/protokół 2.1 łączy GA4, Meta i Heurekę.

<!-- user-guide:usage -->
## Użytkowanie

Stopka ponownie otwiera preferencje; wycofanie odrzuca opcjonalne kategorie i pokazuje okno początkowe. Wybory trwają do 180 dni. Rejestr opisuje zgłoszenia przeglądarki, nie zweryfikowaną tożsamość; zewnętrzne CMP mają własne dowody.

<!-- user-guide:verification -->
## Testy i weryfikacja

Sprawdź zgodę nieznaną, odmowę, akceptację, przywrócenie i wycofanie; sieć, pamięć, kwoty i rozdzielenie sklepów. Diagnostyka nie dowodzi przyjęcia przez dostawcę.

<!-- user-guide:troubleshooting -->
## Rozwiązywanie problemów

Sprawdź sklep, źródło zgody, ustawienia, hooki, CSP, blokery i cache. Nie wymuszaj zgody ani nie ujawniaj kluczy lub danych klientów.

<!-- user-guide:limitations -->
## Zgodność i ograniczenia

Brak ogólnej certyfikacji prawnej lub platformowej. Sprawdź motyw, kasę, optymalizacje, przeglądarki i multisklep. Wysłanych danych nie można cofnąć; usuwanie danych SDK zależy od dostawcy.

<!-- user-guide:faq -->
## Częste pytania

Brak pomiaru? Najpierw sprawdź rzeczywistą zgodę analityczną. Moduł nie konfiguruje kont Google/Heureka ani automatycznie nie blokuje obcych skryptów.

<!-- user-guide:updates -->
## Aktualizacje

Wykonaj kopię, przetestuj zatwierdzony ZIP i powtórz odbiór. Kontrola wersji nie instaluje aktualizacji automatycznie.

<!-- user-guide:license -->
## Licencja

Licencja własna oparta na MIT, nie standardowa MIT. Zachowaj widoczny klikalny odnośnik joobox.eu w stopce każdego sklepu; moduły współdzielą jeden odnośnik.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor i wsparcie

Bezpłatny moduł GitHub nie obejmuje indywidualnej pomocy technicznej. Instalacja, konfiguracja, testy produkcyjne, aktualizacje i naprawy to płatne usługi Joobox PrestaShop Cloud lub uzgodnione z JOO INTERNET MEDIA LTD.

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
