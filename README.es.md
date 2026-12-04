# Gestión del consentimiento de cookies

Administre el consentimiento y la retirada de cookies, registre las decisiones de consentimiento e integre con el Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

Guía de usuario compartida por variantes regionales; sin revisión de hablante nativo. La referencia técnica inglesa contiene detalles adicionales para desarrolladores.

<!-- user-guide:overview -->
## Descripción

Decisiones de cookies por tienda y Google Consent Mode v2.

<!-- user-guide:features -->
## Funciones principales

Aceptar todo, rechazar opcionales, guardar preferencias y retirar desde el pie. Necesarias, preferencias, analítica, marketing, ad_user_data y ad_personalization permanecen separadas.

<!-- user-guide:requirements -->
## Requisitos

Requiere administrador, tienda funcional, JavaScript y hooks del tema. Configure cada tienda por separado.

<!-- user-guide:platforms -->
## Versiones compatibles

Objetivo: PrestaShop 8.x/9.x. Sintaxis compatible con PHP 7.4; utilice el PHP exigido por su versión de PrestaShop y pruebe la instalación.

<!-- user-guide:installation -->
## Instalación

Haga copia y pruebe en preproducción. Descargue ZIP de instalación y SHA256 de los adjuntos de GitHub, compruebe la suma e importe con el gestor de módulos. No instale el Source code ZIP automático.

<!-- user-guide:configuration -->
## Configuración

Configure política HTTPS, revisión, inventario/textos traducidos, apariencia/colores y GTM opcional. Registro con retención/CSV; clasificar módulos no bloquea cualquier hook.

<!-- user-guide:consent -->
## Integración del consentimiento

Basic predeterminado; Advanced explícito permite solicitudes Google restringidas antes del consentimiento. Joobox/Cookiebot/adaptador propio requieren una autoridad. JOObox Consent API 2.0/protocolo 2.1 conecta GA4, Meta y Heureka.

<!-- user-guide:usage -->
## Uso

El pie reabre preferencias; retirar deniega categorías opcionales y muestra la introducción. Decisiones hasta 180 días. El registro recoge acciones del navegador, no identidad verificada; las CMP externas mantienen pruebas propias.

<!-- user-guide:verification -->
## Pruebas y verificación

Pruebe consentimiento desconocido, rechazado, concedido, restaurado y retirado; red, almacenamiento, importes y separación de tiendas. El diagnóstico no demuestra recepción del proveedor.

<!-- user-guide:troubleshooting -->
## Solución de problemas

Revise tienda, fuente de consentimiento, ajustes, hooks, CSP, bloqueadores y caché. No fuerce consentimiento ni divulgue claves/datos de clientes.

<!-- user-guide:limitations -->
## Compatibilidad y límites

Sin certificación jurídica o universal de plataforma. Pruebe tema, pago, optimizadores, navegadores y multitienda. Los datos enviados no se pueden recuperar; la limpieza del SDK depende del proveedor.

<!-- user-guide:faq -->
## Preguntas frecuentes

¿Sin medición? Compruebe primero el consentimiento analítico real. El módulo no configura cuentas Google/Heureka ni bloquea automáticamente scripts ajenos.

<!-- user-guide:updates -->
## Actualizaciones

Haga copia, pruebe el ZIP aprobado y repita la aceptación. La comprobación de versiones no instala actualizaciones automáticamente.

<!-- user-guide:license -->
## Licencia

Licencia propia derivada de MIT, no MIT estándar. Mantenga el enlace joobox.eu visible y pulsable en el pie de cada tienda; los módulos comparten un enlace.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor y asistencia

Este módulo GitHub gratuito no incluye asistencia técnica individual. Instalación, configuración, pruebas productivas, actualizaciones y resolución de problemas son servicios de pago Joobox PrestaShop Cloud o acordados con JOO INTERNET MEDIA LTD.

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
