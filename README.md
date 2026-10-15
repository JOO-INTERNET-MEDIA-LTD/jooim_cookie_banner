# Joobox Cookie Banner

Privacy-first cookie consent controls for **PrestaShop 8.x and 9.x** by [joobox.eu](https://joobox.eu/).

## Features

- Equal accept, reject and save controls; optional preferences, analytics and marketing disabled by default.
- Persistent footer controls to change or withdraw consent, plus mandatory Joobox attribution.
- Shop-isolated consent receipts, configurable policy revision, six-month maximum lifetime and automatic expiry.
- Accessible native preferences dialog, keyboard controls and responsive design.
- Per-shop cookie-policy URL and vendor/cookie disclosures, with language-specific text.
- Explicit, authenticated GitHub release checks; no storefront calls to GitHub.
- English fallback and bundled language catalogs. No runtime dependencies, telemetry or external fonts.

## Installation

Download **jooim_cookie_banner-VERSION.zip** from the repository's release assets and upload it in Module Manager. Do **not** install GitHub's automatic “Source code ZIP”. Verify the adjacent SHA-256 file before installation. Configure each shop separately, publish your cookie inventory and connect every optional integration before enabling it.

The local `dist/` directory contains installation packages; `docs/` contains project documentation and validation notes. Both are ignored by Git and excluded from installation ZIPs.

## Consent integration — required

This module controls only integrations deliberately connected to it. It cannot retroactively block scripts already executed by a theme, tag manager or another module. Remove unconditional optional scripts and load them through the API:

```js
window.addEventListener('joobox:consent-ready', function () {
  window.JooboxConsent.register('analytics', function () {
    // Load your analytics script here, only after consent.
  }, function () {
    // Stop collection; remove your known cookies/storage for every domain/path.
  });
});
```

Register before the event, or immediately when `window.JooboxConsent` already exists. Categories are `preferences`, `analytics`, `marketing`. The API also provides `allowed(category)`, `open()` and `withdraw()`. Every change emits `joobox:consent` with the receipt. Revocation invokes registered cleanup and reloads the page to stop running integrations. Third-party cookie deletion requires vendor-specific integration. No Google Consent Mode or IAB TCF certification is claimed.

## Shop configuration

Select one shop in the multistore selector. Enter an HTTPS policy URL and a translated inventory of purposes, vendors, cookie/storage names and lifetimes. Increment the positive policy revision whenever purposes/vendors change; existing choices then expire. Consent is stored in a host-only cookie scoped to the shop base path and shop ID; it does not travel between shops. Currency and VAT settings are unaffected: this is not an XML feed module.

## Support and updates

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://joobox.eu/) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner)

Update checks contact only the fixed GitHub releases endpoint when an administrator requests a check. Failures are displayed as unavailable, never as “up to date”. Installation remains manual.

## Compatibility and validation

Designed for PrestaShop 8/9 using documented legacy module hooks. Run `php tests/module.php` and `python3 tools/build.py`; lint all PHP files before release. Real PrestaShop 8 and 9 installation, multistore and browser/network acceptance tests are release requirements. A banner alone does not guarantee compliance: audit all cookies, embeds, storage and third-party requests on the actual shop.

## Languages

English is the source language. Requested national labels are mapped to real locales: Belgium uses French/Dutch/German, Canada uses English/French; Luxembourgish is `lb`, Norwegian Bokmål is `nb`. Translation status and release limitations are recorded in local documentation.

## License

[Joobox Module License 1.0](LICENSE), derived from MIT with a mandatory visible footer link to **[joobox.eu](https://joobox.eu/)** on each store. This is a custom license, **not standard MIT**. Earlier MIT-licensed copies retain their original terms.
