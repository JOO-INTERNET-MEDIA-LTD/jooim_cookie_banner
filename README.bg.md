# Управление на съгласието за бисквитки

Управлявайте съгласието и оттеглянето на бисквитки, записвайте решенията за съгласие и интегрирайте с Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Ръководство, общо за регионалните варианти; без проверка от носител на езика. Допълнителни технически подробности има на английски.

<!-- user-guide:overview -->
## Общ преглед

Решения за cookies по магазин и Google Consent Mode v2.

<!-- user-guide:features -->
## Основни функции

Приемане на всички, отказ на незадължителните, запазване на предпочитания и оттегляне от долната част. Необходими, предпочитания, анализ, маркетинг, ad_user_data и ad_personalization са отделни.

<!-- user-guide:requirements -->
## Изисквания

Нужни са администратор, работещ магазин, JavaScript и куки на темата. Настройвайте всеки магазин отделно.

<!-- user-guide:platforms -->
## Поддържани версии

Цел: PrestaShop 8.x/9.x. Синтаксисът е съвместим с PHP 7.4; използвайте PHP за конкретния PrestaShop и тествайте инсталацията.

<!-- user-guide:installation -->
## Инсталиране

Архивирайте и тествайте в тестова среда. Изтеглете инсталационния ZIP и SHA256 от приложенията на GitHub, проверете сумата и качете през управлението на модули. Не използвайте автоматичния Source code ZIP.

<!-- user-guide:configuration -->
## Настройки

Настройте HTTPS политика, ревизия, преведен списък/текстове, изглед/цветове и незадължителен GTM. Дневник със срок/CSV; класифицирането не блокира произволни куки.

<!-- user-guide:consent -->
## Интеграция на съгласието

Basic по подразбиране; изричен Advanced позволява ограничени заявки Google преди съгласие. Joobox/Cookiebot/собствен адаптер изискват един източник. JOObox Consent API 2.0/протокол 2.1 свързва GA4, Meta и Heureka.

<!-- user-guide:usage -->
## Употреба

Долната част отваря предпочитанията; оттеглянето отказва незадължителните категории и показва началото. Избори до 180 дни. Дневникът отчита действия на браузъра, не проверена самоличност; външните CMP пазят свои доказателства.

<!-- user-guide:verification -->
## Тестове и проверка

Проверете неизвестно, отказано, дадено, възстановено и оттеглено съгласие; мрежа, хранилище, суми и изолация на магазини. Диагностиката не доказва приемане от доставчика.

<!-- user-guide:troubleshooting -->
## Отстраняване на проблеми

Проверете магазин, източник на съгласие, настройки, куки, CSP, блокиране на реклами и кеш. Не налагайте съгласие и не споделяйте ключове/клиентски данни.

<!-- user-guide:limitations -->
## Съвместимост и ограничения

Няма общ правен или платформен сертификат. Тествайте тема, поръчки, оптимизация, браузъри и мултимагазин. Изпратените данни не могат да се оттеглят; почистването на SDK зависи от доставчика.

<!-- user-guide:faq -->
## Често задавани въпроси

Няма измерване? Първо проверете реалното аналитично съгласие. Модулът не настройва акаунти Google/Heureka и не блокира автоматично чужди скриптове.

<!-- user-guide:updates -->
## Актуализации

Архивирайте, тествайте одобрен ZIP и повторете приемането. Проверката на версии не инсталира автоматично актуализации.

<!-- user-guide:license -->
## Лиценз

Собствен лиценз на основата на MIT, не стандартен MIT. Запазете видимата активна връзка joobox.eu в долната част на всеки магазин; модулите споделят една връзка.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Автор и поддръжка

Безплатният GitHub модул няма индивидуална техническа поддръжка. Инсталация, конфигурация, производствени тестове, актуализации и отстраняване на проблеми са платени услуги Joobox PrestaShop Cloud или договорени с JOO INTERNET MEDIA LTD.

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
