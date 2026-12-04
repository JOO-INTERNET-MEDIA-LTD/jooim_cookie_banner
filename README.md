# Cookie Consent Management

Manage cookie consent and withdrawal, record consent decisions, and integrate with Google Consent Mode v2.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_cookie_banner` · `1.02.02`

User guide. Regional variants share this language guide; no native-speaker review is claimed. The English technical reference below contains additional developer details.

<!-- user-guide:overview -->
## Overview

Shop-specific cookie decisions and Google Consent Mode v2.

<!-- user-guide:features -->
## Main features

Accept all, reject optional cookies, save individual preferences and withdraw through the footer. Necessary, preferences, analytics, marketing, ad_user_data and ad_personalization remain distinct.

<!-- user-guide:requirements -->
## Requirements

Administrator access, a working shop, JavaScript and the theme hooks are required. Configure each multishop store separately.

<!-- user-guide:platforms -->
## Supported versions

Target: PrestaShop 8.x and 9.x. Runtime syntax is PHP 7.4-compatible; use the PHP version supported by your exact PrestaShop release. Test the actual installation.

<!-- user-guide:installation -->
## Installation

Back up and test on staging. Download the installation ZIP and SHA256 from GitHub release assets, verify the checksum and upload through Module Manager. Do not install the automatic Source code ZIP.

<!-- user-guide:configuration -->
## Configuration

Configure HTTPS policy URL, revision, translated inventory and storefront texts, appearance/colors and optional GTM. Consent records support retention and CSV export; module classification is integration metadata, not arbitrary hook blocking.

<!-- user-guide:consent -->
## Consent integration

Basic is default; explicitly enabled Advanced allows restricted Google requests before consent. Joobox, Cookiebot and custom adapters require one authority. JOObox Consent API 2.0 / protocol 2.1 connects compatible GA4, Meta and Heureka modules.

<!-- user-guide:usage -->
## Usage

Use footer settings to reopen preferences; withdrawal denies optional categories and reopens the introduction. Cookie choices last up to 180 days. Journal records browser-reported decisions, not verified identity; external CMPs keep their own evidence.

<!-- user-guide:verification -->
## Testing and verification

Test unknown, denied, granted, restored and withdrawn consent; inspect actual network requests and browser storage. Check product/order amounts and two-shop isolation. Diagnostics do not prove vendor acceptance.

<!-- user-guide:troubleshooting -->
## Troubleshooting

Check the selected shop, consent source, saved settings, theme hooks, CSP, ad blockers and caches. Never force consent or share keys/customer data in diagnostic output.

<!-- user-guide:limitations -->
## Compatibility and limitations

No blanket legal or platform certification. Test themes, checkout, cache optimizers, browsers and multishop. Already transmitted data cannot be recalled; external SDK cleanup needs vendor-specific handling.

<!-- user-guide:faq -->
## Frequently asked questions

No tracking? Check actual analytics consent first. Installing a module does not configure Google/Heureka accounts or automatically block unrelated scripts.

<!-- user-guide:updates -->
## Updates

Back up, install a reviewed release ZIP on staging and repeat acceptance checks. The update panel checks metadata; it does not install updates automatically.

<!-- user-guide:license -->
## License

Custom MIT-derived license, not standard MIT. Retain the visible clickable joobox.eu footer credit in every shop; installed Joobox modules share one credit.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Author and support

This free GitHub module has no individual technical support. Installation, configuration, production testing, updates and troubleshooting are paid Joobox PrestaShop Cloud services or services expressly agreed with JOO INTERNET MEDIA LTD.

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

<a id="technical-reference"></a>

<!-- preserved-technical-reference -->

# GDPR Cookie Consent & Google Consent Mode v2 for PrestaShop

Give customers control over optional cookies and storage, with shop-specific preferences and consent withdrawal from the storefront footer.

| | |
| --- | --- |
| Module | `jooim_cookie_banner` |
| Version | `1.02.01` |
| Target platforms | PrestaShop 8.x and 9.x |
| PHP | 7.4-compatible module syntax; use the PHP version required by your PrestaShop release |
| Author | JOO INTERNET MEDIA LTD |
| License | [Joobox Module License 1.0](LICENSE), a custom MIT-derived license |

## Features

- Separate configuration and consent records for each shop in a multishop installation.
- Google Consent Mode v2 with early denied defaults, persisted-state restoration and live updates before measurement.
- Basic mode by default, with explicitly enabled Advanced cookieless Google measurement.
- Independent analytics, advertising storage, Google advertising-user-data and personalized-advertising choices.
- Automatic adapters for Joobox GA4, Meta Pixel and Heureka Conversion, with native GTM consent-template source included.
- Equally styled accept and reject buttons, plus granular category selection.
- Persistent footer controls to reopen preferences or withdraw optional consent in one action.
- Consent records scoped to the shop ID, host and shop base path, with a 180-day lifetime and configurable policy revision.
- Automatic rejection of malformed, expired, other-shop or outdated-policy consent records.
- Language-specific disclosures for purposes, vendors, cookie names and storage lifetimes, with fallback to the shop's default language.
- Responsive banner, native preferences dialog and visible keyboard focus styles.
- JavaScript integration API with start and cleanup callbacks, consent events and page reload after consent is reduced, when the decision can be persisted.
- English source text and multilingual catalogs for customer controls and the Joobox support notice.
- Joobox support links and a cached, read-only GitHub release check. Updates are never installed automatically.
- Frontend footer attribution linking to [joobox.eu](https://joobox.eu/).
- No third-party runtime dependencies, external fonts or module telemetry.

## Installation

1. Download the installation ZIP from the assets of a [GitHub release](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner/releases). **Do not use GitHub's automatic “Source code ZIP”.** If no installation asset is published, build one from the source using the instructions below.
2. Verify the ZIP against its accompanying SHA-256 file.
3. Upload the ZIP through **Modules → Module Manager → Upload a module** in PrestaShop, then install it.
4. In multishop mode, select one shop before opening the module configuration.
5. Enter that shop's HTTPS cookie-policy URL, policy revision and translated cookie/vendor inventory, then save the settings.
6. Connect every optional script or service to the consent API. Remove its unconditional loading from themes, modules and tag managers.
7. Test acceptance, rejection, individual categories and withdrawal on a staging shop. Check actual network requests and browser storage before enabling optional integrations in production.

The installation ZIP contains a single `jooim_cookie_banner/` directory with `jooim_cookie_banner.php` inside it. The theme must render `displayFooter` so that consent controls and the required attribution remain visible.

**Installing a banner alone does not establish whole-store cookie compliance.** This module controls integrations deliberately connected to its API; it cannot retroactively block scripts already executed elsewhere.

## Configuration and consent

Configure each shop separately. The configuration page requires access to the selected shop; changes require module-edit permission and a valid security token.

| Setting | Purpose |
| --- | --- |
| HTTPS cookie-policy URL | Links customers to the shop's cookie disclosures. |
| Policy revision | Positive integer identifying the current policy. Increase it when purposes or vendors change so previous choices are no longer accepted on subsequent page loads. |
| Consent source | Native Joobox, Cookiebot or custom adapter. Native Joobox is the default. |
| Publish Google consent signals | Enabled for native Joobox by default; disable when another explicitly configured integration owns Google consent. |
| Google mode | Basic by default. Advanced requires explicit administrator confirmation and allows restricted Google measurement before optional consent. |
| Optional GTM container ID | Validated `GTM-…` ID. Leave empty for direct gtag / Joobox GA4. Do not install the same container elsewhere. |
| Consent wait | `wait_for_update`, from 0 to 2000 milliseconds; default 500. |
| Ads data redaction | Enabled by default; passed to Google using the selected transport. |
| URL passthrough | Disabled by default; optional URL decoration requires review of your disclosures. |
| Translated inventory | Plain-text disclosure of purposes, vendors, cookie/storage names and lifetimes for each configured language. |

The inventory follows the customer's current language, with fallback to the selected shop's default language. The bundled interface text falls back to English for unsupported languages. Shop currency and tax settings are not changed by this module.

### Settings and storefront text tabs

Under the module icon and name, **Settings** contains consent/Google configuration and the per-language vendor inventory. **Storefront texts** lets you select any language installed for the current shop and edit all customer-facing headings, messages, button labels, purpose names, policy-link text, Advanced-mode notice and footer attribution prefix.

Inputs are prefilled with the saved text or the selected language’s default text. Short labels use single-line fields; only the consent message and Advanced-mode notice use textareas. Save each language separately. Texts are plain text and are escaped when displayed. An empty field uses that language's bundled translation, falling back to English for an unsupported locale. **Restore default texts** clears only the selected shop/language overrides. Text saves never change Google settings or policy revision. Increase the policy revision separately when the purposes or vendors change. The required `joobox.eu` link remains intact.

Tabs support keyboard navigation; without JavaScript, both sections and their individual language forms remain accessible. Changes require POST, CSRF, module-edit/configure permission and access to the selected shop.

### One shared Joobox footer attribution

All 12 JOObox modules use the same standalone attribution manager. One visible existing manual module credit with the same localized attribution text takes priority; generic theme, hosting or PrestaShop links do not replace it; otherwise the first visible dedicated module credit remains. Duplicate credits are hidden without removing cookie controls, withdrawal links or other footer content. The manager handles repeated scripts, dynamic footer insertion, hidden containers and replacement of the selected credit. It performs no tracking or storage and has no dependency on an installed banner.

Update the cooperating modules together and clear compiled Smarty/theme caches, especially where a theme overrides module footer templates. Legacy overrides containing their own removal scripts must be updated too. With JavaScript disabled the module credits remain visible as fallback; cross-module deduplication requires JavaScript. `python3 tools/sync-attribution.py --check` verifies the vendored manager copies in the sibling repositories.

### Categories and customer choices

| Category | Default | Behavior |
| --- | --- | --- |
| Necessary | Always active | Represents storage required to operate the shop; it is not an optional integration category. |
| Preferences | Disabled | Enabled only when the customer selects it or accepts all optional categories. |
| Analytics | Disabled | Enabled only when the customer selects it or accepts all optional categories. |
| Marketing | Disabled | Grants advertising storage and the Meta integration; it does not automatically grant Google advertising user data or personalized advertising. |
| Google advertising user data | Disabled | Independently controls `ad_user_data`. |
| Google personalized advertising | Disabled | Independently controls `ad_personalization`. |

Rejecting optional storage keeps every optional category disabled. Closing the preferences dialog without saving does not grant consent. Customers can reopen settings or withdraw optional consent using the footer controls. Withdrawal immediately denies optional categories and reopens the introductory banner, including after its cleanup reload. A minimal denied withdrawal marker prevents an older granted receipt from being reused; explicit rejection instead remembers the refusal and closes the banner.

### Storage and expiry

Consent schema 2 invalidates earlier choices so visitors can decide on the additional purposes after upgrading. The host-only cookie `joo_consent_{id_shop}` stores the shop ID, policy revision, choice timestamp and optional-category flags. Its path is the selected shop's base URI. It uses `SameSite=Lax` and the `Secure` attribute on HTTPS pages.

Acceptance and rejection are remembered for up to **180 days**. Invalid or expired records revert to denied optional consent. The record contains no customer ID, email address or IP address. If cookie writes fail, the engine attempts a shop/path-scoped sessionStorage fallback for this tab. If neither store is writable, the decision remains in memory for the current page and a withdrawal does not reload into an old granted cookie. Persistence is reported in diagnostics; reliable cross-navigation/server consent requires writable first-party cookies.

Consent changes made in another tab are checked when the window receives focus and every second. Reducing consent invokes registered cleanup callbacks and reloads the page to stop running optional integrations.

## Google Consent Mode v2

The synchronous local head engine sets denied optional defaults before measurement configuration. It then validates and restores the current shop's consent. Keep the module's head output before Google tags; do not defer, combine or relocate `consent-core.js` through an optimizer. Existing unconditional theme snippets must be removed.

| Google signal | Banner choice |
| --- | --- |
| `analytics_storage` | Analytics |
| `ad_storage` | Marketing |
| `ad_user_data` | Send advertising user data to Google |
| `ad_personalization` | Personalized advertising by Google |
| `functionality_storage` | Preferences |
| `personalization_storage` | Preferences |
| `security_storage` | Granted for necessary security functions |

**Basic** keeps participating Google loaders blocked until the relevant consent is granted. **Advanced** allows restricted Google requests while optional storage is denied. It is not equivalent to “no requests before consent”; enable it only after reviewing your legal basis and disclosures. Customers see an additional notice in Advanced mode. Neither mode grants Meta or Heureka consent automatically.

Do Not Track denies analytics and advertising; Global Privacy Control denies advertising choices. The GA4 module additionally blocks its Google loader for GPC. These protections override stored or newly selected grants.

For direct Google integration, leave the GTM container ID empty. The banner owns consent commands; `jooim_ga4_v2` 1.01.00 owns its Google tag and ecommerce measurement. Other direct Google tags must be loaded under the matching consent category in Basic mode and only after the banner's defaults in Advanced mode. Configure Google Ads conversion destinations separately; this module does not create Ads conversions, transmit enhanced-conversion customer data or configure Google accounts.

For GTM, enter the container ID and install the [native consent template](gtm/README.md). The included source uses `setDefaultConsentState` and `updateConsentState` on **Consent Initialization – All Pages**, with a live callback. GTM transport does not substitute queued `gtag consent` calls for native APIs. In Basic mode each tag must have category-specific consent checks and triggers; analytics must stay blocked on a marketing-only grant. With Joobox GA4, measurement becomes named data-layer events and GTM owns Google tag configuration. Do not load a second copy of the Google tag or replay historical events.

`window.JooboxConsent.diagnostics()` reports the mode, transport, seven effective signals, privacy overrides and receipt validity without customer identifiers. Validate the actual result using Tag Assistant and browser storage/network tools.

## Automatic Joobox integrations

| Module | Minimum integrated version | Consent gate |
| --- | --- | --- |
| `jooim_ga4_v2` | `1.01.00` | Analytics; optional restricted measurement in Advanced mode |
| `jooim_facebook_pixel` | `1.01.00` | Marketing, in both browser and server event creation |
| `jooim_heureka_conversion` | `1.01.00` | Analytics; never starts merely because Google Advanced is enabled |

The adapters restore existing decisions and react to changes regardless of which module script initializes first. An active Joobox banner takes precedence over legacy standalone flags or cookie adapters. If the expected banner API is unavailable, tracking stays blocked. Existing installations without the Joobox banner retain their documented external-CMP integrations.

Withdrawal sends denied Google states before measurement callbacks, revokes Meta Pixel and attempts removal of known first-party GA, Ads, Meta and Heureka cookies across accessible host/domain/path scopes, then reloads the page. Vendor-specific cleanup is still required for third-party cookies, HttpOnly cookies and other storage. Already sent data cannot be retracted. Meta events already in its delivery queue are not cancelled by this browser-only withdrawal; review the queue before enabling deferred CAPI delivery if immediate cancellation is required.

## Required integration for other optional services

Remove unconditional loading of analytics, advertising, optional embeds and similar services. Register their loading and cleanup callbacks through `window.JooboxConsent` instead:

```js
(function () {
  function registerAnalytics() {
    window.JooboxConsent.register(
      'analytics',
      function () {
        // Load the analytics integration only after consent.
      },
      function () {
        // Stop collection and remove this vendor's known cookies/storage.
      }
    );
  }

  if (window.JooboxConsent) {
    registerAnalytics();
  } else {
    window.addEventListener('joobox:consent-ready', registerAnalytics, { once: true });
  }
}());
```

Replace the comments with vendor-specific integration code. Register each integration once per page. Both callbacks are required; the start callback runs only when its category is allowed. Deleting vendor cookies requires handling their actual names, domains and paths, and third-party cookies may require vendor cooperation.

| API or event | Purpose |
| --- | --- |
| `register(category, start, stop)` | Connect an optional integration to `preferences`, `analytics` or `marketing`. |
| `allowed(category)` | Check whether a known optional category currently has valid consent. |
| `receipt()` | Read a copy of the current consent record, or `null` if none exists. |
| `open()` | Open the preferences dialog. |
| `withdraw()` | Disable all optional categories and run applicable cleanup. |
| `joobox:consent-ready` | Signals that the integration API is available. |
| `joobox:consent` | Reports a consent change through the event's `detail` value. |

This version does not provide automatic discovery or universal blocking of third-party scripts, IAB TCF certification or Google CMP certification. A shop-scoped server journal and CSV export record native browser-reported decisions as described below; this is not verified identity or tamper-proof legal certification. A browser consent record is not a tamper-proof legal evidence register and must never be used for authorization. Merchants must maintain their disclosures, assess how consent is demonstrated and audit the actual storefront integrations.

## Updating and uninstalling

Back up the shop configuration and test module updates on staging before installing them in production. After an update, verify the footer controls, attribution, optional integrations and translated disclosures for every shop.

Increase the policy revision when the purposes or vendors change. Existing consent records with a different revision are rejected when the updated configuration is loaded.

Uninstalling removes the module's stored configuration, including policy settings, inventories and update-check results. Existing browser cookies expire naturally; uninstalling does not remotely delete them. Review any integrations that depend on the module before disabling or uninstalling it.

## Consent sources and interoperability

Choose the same **Consent source** in every participating module for each shop:

| Source | Setup and authority |
| --- | --- |
| Automatic | Existing native Joobox consent takes priority. Without an expected native banner, an unambiguous Cookiebot instance can be detected. |
| jooim Cookie banner | Requires the banner's public API; a missing API keeps optional tracking blocked. |
| Cookiebot | Install and configure Cookiebot separately. Only `hasResponse === true`, `consent.method === 'explicit'` and actual boolean category decisions are mapped. Cookiebot owns Google consent commands. |
| Custom CMP adapter | Connect your CMP's verified decisions using the example below. GA4 owns Basic Google signals; no second banner is displayed. |

The shared interface keeps `JooboxConsent.version === '2.0'` and adds `protocolVersion === '2.1'`. `getState(category)` returns `granted`, `denied` or `unknown`; `allowed(category)` is true only for a grant. Analytics and marketing are independent. Missing categories, unknown sources and conflicting source/shop configurations never grant tracking. Use the matching audit implementation in all modules when using these new provider settings; older release tags may not contain them.

For a custom CMP, configure **Custom CMP adapter** and publish its actual current state after the provider script is available, on restoration and on every change:

```js
// Example only: these states must come from the visitor's actual CMP decision.
window.JooboxConsentProvider.publish('custom', '1', {
  analytics: 'granted',
  marketing: 'denied',
  preferences: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied'
});
```

Replace `1` with the current shop ID. Handle `joobox:provider-open` and `joobox:provider-withdraw` by opening or withdrawing through the real CMP. External CMPs own persistence, cleanup and their consent UI. A native Joobox banner configured for an external provider delegates footer actions and hides its own choice dialog.

External integrations can read `window.JooboxConsent.getState('analytics')`, register lifecycle callbacks with `register(category, start, stop)`, or use `subscribe(callback, {id: 'your-integration'})`; subscriptions immediately receive the restored state and return an unsubscribe function. Repeated IDs retain one subscriber. `diagnostics()` identifies source/shop/conflicts without verifying vendor delivery. Google commands, `gtag` presence or `__tcfapi` presence alone never authorize Meta or Heureka. TCF requires a custom adapter that checks both applicable purposes and the particular vendor's authorization; automatic TCF/GPP adapters are not supplied.

## Staging checks and troubleshooting

1. Test a fresh visitor, stored acceptance, stored refusal, analytics-only, marketing-only and both categories. Check requests and storage in browser developer tools; a configured ID alone is not proof of delivery.
2. Grant consent after page load, then withdraw during a pending request. Confirm future events stop. Already transmitted events cannot be recalled; external SDK-owned retries may continue.
3. Repeat initialization and consent notifications. Review the documented per-page deduplication limits and repeat order confirmation in another tab.
4. Test two shops with different IDs, languages, currencies and tax rules. Confirm each shop uses its own saved settings and authority.
5. If tracking stays blocked, inspect `window.JooboxConsent.diagnostics()`, source selection, privacy signals, CSP, ad blockers and required theme hooks. Never force a grant to make a test pass.
6. Review Back Office duplicate-module warnings and manually inspect theme/GTM tags. Detection covers known enabled module names; it cannot discover every third-party installation or safely disable one.

Back Office diagnostics describe saved configuration. They cannot read arbitrary visitors' decisions or verify remote acceptance. Keep early consent scripts in their documented order; do not combine/defer them through theme optimizers without checking the result.

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian Bokmål, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled for the customer controls and Joobox support notice.

Belgian stores use French, Dutch or German; Canadian stores use English or French. Norwegian `no` maps to the `nb` catalog.

Merchant-authored inventories and storefront texts are configured independently for each shop language. Administration labels, options, help and messages use English source text with the bundled translations. Native-speaker review of bundled translations is recommended before publication.

## Support

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://support.joobox.eu) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner)

The update panel shows the installed module version, the latest stable GitHub release version, the last check time in UTC and the update status. Checks are cached for six hours and store their last result for the selected shop; authorized administrators can request a refresh. There are no storefront requests to GitHub.

An unavailable check is reported as unavailable; it does not imply that the module is up to date. Download and install updates manually using the installation ZIP from the release assets.

## Development and distribution

Run the isolated PHP regression checks:

```sh
php tests/module.php
php tests/texts.php
```

On macOS, run the consent-state JavaScript checks using the system JavaScriptCore framework:

```sh
python3 tests/run-js.py
```

Build an installation archive with Python 3:

```sh
python3 tools/build.py --candidate
```

The build creates:

```text
dist/audit-candidate/jooim_cookie_banner-1.02.01.zip
dist/audit-candidate/jooim_cookie_banner-1.02.01.zip.sha256
```

The local `docs/` and `dist/` directories are ignored by Git. Installation archives exclude project documentation, Git metadata, tests and build tools. The public README and license are included in the installation archive.

### Validation status

Local regression checks use PrestaShop API doubles and browser fixtures. They cover consent, validation, shop isolation and tracking lifecycles; they do not certify real PrestaShop compatibility. Module runtime syntax targets PHP 7.4+, while each PrestaShop release imposes its own PHP requirements. Automated execution in this audit uses PHP 8.4 and macOS JavaScriptCore; PHP 7.4/8.1 execution remains unverified.

**Functionally verified on the tested PrestaShop installation**, based on merchant acceptance with Cookie Banner 1.02.00 and Heureka Conversion 1.01.01 on 23 October 2026. This is not universal compatibility certification. The full PrestaShop/PHP matrix, other installations, upgrades, multishop checkout, themes/CSP/optimizers, all languages and third-party CMPs remain installation-specific verification requirements. Native-speaker translation review remains necessary. Official installation assets are the ZIP and checksum attached to the corresponding GitHub Release; local audit candidates are not published releases.

PHPStan was not run: this repository has no installed analysis environment or platform stubs.

## Official references

- [PrestaShop 8 multistore development](https://devdocs.prestashop-project.org/8/modules/concepts/multistore/)
- [PrestaShop 9 module folder structure](https://devdocs.prestashop-project.org/9/modules/creation/module-file-structure/)
- [PrestaShop 9 displayFooter hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayfooter/)
- [PrestaShop 9 asset management](https://devdocs.prestashop-project.org/9/themes/getting-started/asset-management/)
- [Google Consent Mode implementation](https://developers.google.com/tag-platform/security/guides/consent)
- [Google native GTM consent APIs](https://developers.google.com/tag-platform/tag-manager/templates/consent-apis)
- [Google Tag Assistant consent debugging](https://developers.google.com/tag-platform/security/guides/consent-debugging)
- [EDPB Guidelines 05/2020 on consent](https://www.edpb.europa.eu/documents/guideline/guidelines-052020-on-consent-under-regulation-2016679_en)
- [CNIL: cookies and other trackers — legal requirements](https://www.cnil.fr/fr/cookies-et-autres-traceurs/que-dit-la-loi)

## License and required attribution

This version is distributed under **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license. **It is not the standard MIT License.** Earlier copies distributed under MIT retain their original license terms.

Each online store using this module, including modified versions and every shop in a multishop installation, must retain a visible, readable and clickable footer link with the anchor text **joobox.eu** pointing to **https://joobox.eu/**. Distributors must preserve the attribution condition and functionality. See the license for the full terms.


## Localization and appearance

English is the source language. Bundled JSON dictionaries provide deterministic locale → language → English fallback; native PrestaShop XLIFF dictionaries and literal extraction manifests expose the same wordings under `International > Translations > Installed modules translations`. Installed languages are required for the native editor. Existing classic dictionaries remain available where present. Belgian locales use Dutch, French or German; Canadian locales use English or French. Norwegian Bokmål, Luxembourgish and Icelandic catalogs are included. These regional names do not imply separate languages.

Catalog presence and structural validation do not certify translation quality. Some diagnostic and legacy wordings still fall back to English. Run `python3 tools/check-translations.py` for exact per-locale unchanged-English inventories in the ignored local `docs/appearance-localization/` directory. Native speaker review and installation-level native editor checks remain required.

`Settings`, `Storefront texts` and `Appearance & Colors` are separate keyboard-accessible tabs. Storefront texts are prefilled for each installed language and can be overridden per shop. Empty overrides use the bundled defaults. Short labels use single-line inputs; only descriptive paragraphs use multiline fields.

Appearance offers Light, Dark and Custom palettes, editable six-digit HEX colors and color pickers, individual resets and an explicit global reset. Tokens cover the banner, dialog, category controls, links and each action button in normal, hover and focus states. Position, card/full-width layout, spacing, radius, borders and mobile button arrangement are configurable. Preset changes preserve layout choices. Saved appearance is scoped to one shop through PrestaShop Configuration; no database migration or generated CSS file is required. Inline validated tokens apply immediately to newly rendered pages; clear any external full-page cache after saving.

The sandboxed live preview uses the storefront component styles without loading the consent engine or vendor tags. It supports desktop/mobile widths, banner/dialog and hover/focus inspection. Contrast warnings never silently rewrite merchant colors and are advisory checks of selected pairs, not a WCAG certification. Test actual text, keyboard navigation, themes, CSP and mobile layouts before production use. Site CSP must permit the module's inline token styles and the isolated inline preview script/styles.


## Consent journal and module categories

Open **Consent** in the module settings for the selected shop. Enable **Record consent decisions**, choose a retention period (30–730 days; default 180), and save. Module classifications have their own **Module list** tab and independent save action. Recording is disabled until explicitly enabled. Saving initializes the two module-owned evidence tables for existing installations without changing the module version. No previous browser decisions are retrospectively reconstructed.

The journal records explicit native-banner acceptance, rejection, custom choices and withdrawal. It stores a shop-specific pseudonymous browser reference, the authenticated customer ID **at server receipt** (zero for an anonymous session), browser-reported and server UTC timestamps, category choices, revision, language and a hash-linked snapshot of the current disclosure text, policy URL, vendor inventory and module classifications. A reference identifies a browser; it does not verify a natural person's identity. A delayed record may arrive in a different authenticated session. No names, email addresses, IP addresses or user-agent strings are collected by the journal. The browser receipt remains schema 2; the journal never grants tracking permission.

The Consent tab shows the latest 50 records. **Download CSV** exports the selected UTC dates, including complete policy snapshots, for this shop only. The date interval is inclusive and limited to 367 calendar days. Exports require module configuration/edit access and a valid POST security token. UTF-8 CSV preserves commas, quotes and newlines; spreadsheet formula prefixes are neutralized. Rows are read in bounded batches into a temporary stream and offered for download only after all database reads succeed. Treat downloads and database backups as personal data, restrict access, and apply the shop's retention and data-subject-request procedures.

First-party requests use a dedicated ModuleFrontController with same-origin checks, a cookie-bound shop-specific CSRF challenge and strict payload/rate limits. Cacheable storefront HTML contains no customer identifiers or private request tokens. Explicit actions enter a bounded tab-session queue before a withdrawal can trigger reload; retries keep the same event ID to avoid duplicate rows. Network or browser-storage restrictions can prevent delivery. A visible notice and retry control report failure; denying or withdrawing consent never waits for the journal. Cached pages whose policy digest or revision no longer matches are rejected instead of being attributed to different disclosures. Refresh the storefront and make a new decision in that case. The two recording-status texts can be customized in **Storefront texts**.

Recording applies to the native banner only. Cookiebot and other selected external CMPs own their evidence. Expired evidence is purged when settings are opened, journal settings are saved or a decision is recorded; this is activity-based cleanup, not a background scheduler. Disabling recording preserves unexpired evidence; uninstalling deletes the module's journal tables. Choose retention and update privacy disclosures for the shop's actual processing purposes. A local record is evidence of a browser-reported action, not a legal certification.

In **Module list**, select a card in the available list on the left, then click **Assign here** beside the destination category on the right. Use the **Remove** button on an assigned card (or **Return to list**) to unassign it, and **Save** to apply changes. Search matches display names and technical identifiers. Cards show the localized module display name and a local icon, with a neutral fallback if unavailable. Native category selectors remain usable without JavaScript. Category saves do not alter journal recording or retention.

The list uses the installation-wide catalog of installed modules, including inactive modules. Assignments are saved only for the selected shop. Assign **Unassigned**, **Necessary**, **Preferences**, **Analytics** or **Marketing**. The cookie banner remains Necessary. Defaults classify GA4 and Heureka as Analytics and Meta as Marketing. Changed classifications automatically increase the policy revision, requiring fresh native choices on subsequent page loads; clear external full-page caches after saving. Classification is integration metadata: it does not intercept arbitrary module hooks, unload third-party SDKs or cancel existing server queues. Existing GA4/Meta/Heureka requirements remain enforced. New integrations can use the additive helper after the native/provider API and footer assets have loaded:

```js
const remove = window.JooboxConsentModules.register(
  'my_analytics_module',
  () => startOptionalMeasurement(),
  () => stopOptionalMeasurement()
);
// Stop and remove this registration when the integration is disposed:
// remove();
```

Unassigned/unknown modules fail closed. Mark a module Necessary only for strictly necessary shop functionality. The helper additionally preserves the original category requirement for known GA4/Meta/Heureka integrations even if their classification is changed. Do not load optional scripts before their start callback. Connect server-side processing separately to a verified consent check; this browser helper does not authorize server jobs.

Verification for this feature:

```sh
php tests/journal.php
php tests/module-list.php
python3 tests/export.py
```

The reported merchant acceptance covers the native consent and Heureka integration, not every journal feature. Before production use, test installation/initialization, customer login/logout, CSV download, database permissions and two-shop isolation on the actual PrestaShop installation. API doubles and local browser fixtures do not replace that platform acceptance.

### Reported merchant acceptance

On 23 October 2026, the merchant verified Consent API 2.0 / protocol 2.1 with native source, analytics grant/denial, restoration after reload and withdrawal blocking Heureka on later page loads. Heureka product/order SDK loading and a conversion accepted with HTTP 201 and dashboard confirmation were also reported. This evidence applies to the tested installation; exact platform/PHP/theme versions were not supplied. Absence of duplicate harvest requests, exact XML-feed ITEM_ID matching, Heureka.cz and all external CMPs were not conclusively verified.

## Multilingual user documentation and Back Office Manual

The language selector links to 28 equivalent user guides in root-level `README.<language>.md` files. English remains `README.md`. Regional French/Dutch/German Belgian variants and English/French Canadian variants use their canonical language guides. Norwegian `no`/`nn` use the Bokmål guide; a separate Nynorsk translation is not supplied. Icelandic and Luxembourgish guides are included. The original extended English technical reference is retained here for developer and detailed integration information.

Open the module configuration and choose **Manual** below the module icon/title. The tab caption and its 15 user-guide sections follow the Back Office language, with regional-language and English fallback. It is read-only, works without external requests and shares its source paragraphs with the localized README. Existing configuration permissions, save forms and frontend consent/measurement behavior remain unchanged. The Heureka settings panel now has Settings and Manual tabs; GA4 keeps Measurement, Orders and Advanced plus Manual; the banner appends Manual to its existing tabs.

Documentation maintenance:

```sh
python3 tools/readme/make.py
python3 tools/readme/make.py --check
python3 tools/readme/check.py
php tools/readme/test.php
```

Edit `tools/readme/locales.json`, update every affected language, regenerate README/Manual files and update the internal project records with every functional change. Commit the public user guides, source messages, renderer and runtime Manual JSON together. `check.py` checks required sections/locales, navigation and local links, technical tokens, API spellings, versions, encoding and exact generated content. Identical untranslated English paragraphs are errors; this cannot certify semantic translation quality. Native-speaker review is not claimed. Internal reports remain in ignored `docs/`; they are not runtime documentation.

Installation archives include localized user README files so their language links work after extraction, as well as the local Manual content. They exclude the documentation generator, tests, internal reports and AGENTS.md. Local candidates are not published releases.

## In-place consent lifecycle patch — 1.02.01

Explicit native accept, reject, save and withdraw decisions now update integrated vendors in place instead of forcing a page reload. Google consent updates and the GTM container initialization queue precede integration callbacks. Withdrawal still stops optional integrations and clears known accessible first-party vendor cookies; the introduction is shown immediately. A later explicit grant restarts registered integrations without changing category meanings or granting advertising permission from analytics.

Install together with GA4 1.01.01 for recovery from abandoned cart/identity requests. Older GA4 versions retain their asynchronous limitation. Receipt schema, revision, shop binding, 180-day maximum preference lifetime and server-side consent interpretation are unchanged. Cookie/session/memory persistence fallbacks remain fail-closed. External CMPs still own their own dialogs, storage and withdrawal behavior. Cross-tab changes, expiry/conflicts and BFCache refresh retain the conservative reload policy. No API can universally unload vendor SDKs, remove HttpOnly/third-party cookies or retract events already sent.

Synthetic integration tests cover GA4, Meta and Heureka, Basic/Advanced, GTM initialization ordering, repeated decisions, purchase deduplication and saved-state restoration. They are not proof of real vendor delivery or full PrestaShop/theme certification.

Back up and test on staging, update both modules through Module Manager without uninstalling, and clear PrestaShop/CCC/browser asset caches. No database migration or configuration reset is required. Roll back by restoring both saved module directories and clearing caches; retain consent records and existing shop configuration.
