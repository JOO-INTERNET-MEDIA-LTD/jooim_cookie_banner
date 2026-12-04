# Керування згодою на файли cookie

Керуйте згодою та відкликанням файлів cookie, записуйте рішення щодо згоди та інтегруйте з Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Посібник спільний для регіональних варіантів; перевірки носієм мови не було. Додаткові відомості для розробників містить англійська технічна довідка.

<!-- user-guide:overview -->
## Огляд

Рішення щодо cookies для кожного магазину та Google Consent Mode v2.

<!-- user-guide:features -->
## Основні функції

Прийняти всі, відхилити необов’язкові, зберегти налаштування й відкликати внизу сторінки. Необхідні, налаштування, аналітика, маркетинг, ad_user_data й ad_personalization розділені.

<!-- user-guide:requirements -->
## Вимоги

Потрібні адміністратор, справний магазин, JavaScript і хуки теми. Налаштовуйте кожен магазин окремо.

<!-- user-guide:platforms -->
## Підтримувані версії

Ціль: PrestaShop 8.x/9.x. Синтаксис сумісний із PHP 7.4; використовуйте PHP для конкретної версії PrestaShop і перевіряйте встановлення.

<!-- user-guide:installation -->
## Встановлення

Створіть резервну копію й тестуйте окремо. Завантажте інсталяційний ZIP та SHA256 із вкладень GitHub, перевірте суму й установіть через менеджер модулів. Не використовуйте автоматичний Source code ZIP.

<!-- user-guide:configuration -->
## Налаштування

Налаштуйте HTTPS-політику, редакцію, перекладений перелік/тексти, вигляд/кольори й необов’язковий GTM. Журнал зі строком зберігання/CSV; класифікація не блокує довільні хуки.

<!-- user-guide:consent -->
## Інтеграція згоди

Типово Basic; явно ввімкнений Advanced дозволяє обмежені запити Google до згоди. Joobox/Cookiebot/власний адаптер потребують одного джерела. JOObox Consent API 2.0/протокол 2.1 з’єднує GA4, Meta й Heureку.

<!-- user-guide:usage -->
## Використання

Низ сторінки відкриває налаштування; відкликання відхиляє необов’язкові категорії та повертає вступне вікно. Вибір до 180 днів. Журнал фіксує дії браузера, не перевірену особу; зовнішні CMP зберігають власні докази.

<!-- user-guide:verification -->
## Тестування та перевірка

Перевірте невідому, відхилену, надану, відновлену й відкликану згоду; мережу, сховище, суми та ізоляцію магазинів. Діагностика не доводить прийняття постачальником.

<!-- user-guide:troubleshooting -->
## Усунення несправностей

Перевірте магазин, джерело згоди, налаштування, хуки, CSP, блокувальники й кеш. Не примушуйте згоду й не публікуйте ключі/дані клієнтів.

<!-- user-guide:limitations -->
## Сумісність та обмеження

Немає загальної правової чи платформної сертифікації. Перевірте тему, оформлення, оптимізатори, браузери й мультимагазин. Надіслані дані неможливо відкликати; очищення SDK залежить від постачальника.

<!-- user-guide:faq -->
## Поширені запитання

Немає вимірювання? Спочатку перевірте справжню аналітичну згоду. Модуль не налаштовує облікові записи Google/Heureka й не блокує сторонні скрипти автоматично.

<!-- user-guide:updates -->
## Оновлення

Зробіть копію, протестуйте погоджений ZIP і повторіть приймання. Перевірка версій не встановлює оновлення автоматично.

<!-- user-guide:license -->
## Ліцензія

Власна ліцензія на основі MIT, не стандартна MIT. Збережіть видиме активне посилання joobox.eu внизу кожного магазину; модулі використовують одне посилання.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Автор і підтримка

Безкоштовний модуль GitHub не включає індивідуальну технічну підтримку. Встановлення, налаштування, виробничі тести, оновлення й усунення проблем є платними послугами Joobox PrestaShop Cloud або погоджуються з JOO INTERNET MEDIA LTD.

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
