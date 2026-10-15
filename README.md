# Cookie Banner for PrestaShop

Give customers control over optional cookies and storage, with shop-specific preferences and consent withdrawal from the storefront footer.

| | |
| --- | --- |
| Module | `jooim_cookie_banner` |
| Version | `1.0.0` |
| Target platforms | PrestaShop 8.x and 9.x |
| Author | JOO INTERNET MEDIA LTD |
| License | [Joobox Module License 1.0](LICENSE), a custom MIT-derived license |

## Features

- Separate configuration and consent records for each shop in a multishop installation.
- Optional preferences, analytics and marketing categories disabled until the customer explicitly chooses them.
- Equally styled accept and reject buttons, plus granular category selection.
- Persistent footer controls to reopen preferences or withdraw optional consent in one action.
- Consent records scoped to the shop ID, host and shop base path, with a 180-day lifetime and configurable policy revision.
- Automatic rejection of malformed, expired, other-shop or outdated-policy consent records.
- Language-specific disclosures for purposes, vendors, cookie names and storage lifetimes, with fallback to the shop's default language.
- Responsive banner, native preferences dialog and visible keyboard focus styles.
- JavaScript integration API with start and cleanup callbacks, consent events and page reload after consent is reduced.
- English source text and 27 bundled language catalogs for customer controls and the Joobox support notice.
- Joobox support links and a manual, read-only GitHub release check. Updates are never installed automatically.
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
| Translated inventory | Plain-text disclosure of purposes, vendors, cookie/storage names and lifetimes for each configured language. |

The inventory follows the customer's current language, with fallback to the selected shop's default language. The bundled interface text falls back to English for unsupported languages. Shop currency and tax settings are not changed by this module.

### Categories and customer choices

| Category | Default | Behavior |
| --- | --- | --- |
| Necessary | Always active | Represents storage required to operate the shop; it is not an optional integration category. |
| Preferences | Disabled | Enabled only when the customer selects it or accepts all optional categories. |
| Analytics | Disabled | Enabled only when the customer selects it or accepts all optional categories. |
| Marketing | Disabled | Enabled only when the customer selects it or accepts all optional categories. |

Rejecting optional storage keeps every optional category disabled. Closing the preferences dialog without saving does not grant consent. Customers can reopen settings or withdraw optional consent using the footer controls.

### Storage and expiry

The host-only cookie `joo_consent_{id_shop}` stores the shop ID, policy revision, choice timestamp and optional-category flags. Its path is the selected shop's base URI. It uses `SameSite=Lax` and the `Secure` attribute on HTTPS pages.

Acceptance and rejection are remembered for up to **180 days**. Invalid or expired records revert to denied optional consent. The record contains no customer ID, email address or IP address. When cookie storage is unavailable, choices cannot be reliably remembered across navigation.

Consent changes made in another tab are checked when the window receives focus and every 30 seconds. Reducing consent invokes registered cleanup callbacks and reloads the page to stop running optional integrations.

## Required integration for optional services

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

This version does not provide automatic discovery or universal blocking of third-party scripts, Google Consent Mode, IAB TCF certification or a server-side consent audit log. A browser consent record is not a tamper-proof legal evidence register and must never be used for authorization. Merchants must maintain their disclosures, assess how consent is demonstrated and audit the actual storefront integrations.

## Updating and uninstalling

Back up the shop configuration and test module updates on staging before installing them in production. After an update, verify the footer controls, attribution, optional integrations and translated disclosures for every shop.

Increase the policy revision when the purposes or vendors change. Existing consent records with a different revision are rejected when the updated configuration is loaded.

Uninstalling removes the module's stored configuration, including policy settings, inventories and update-check results. Existing browser cookies expire naturally; uninstalling does not remotely delete them. Review any integrations that depend on the module before disabling or uninstalling it.

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian Bokmål, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled for the customer controls and Joobox support notice.

Belgian stores use French, Dutch or German; Canadian stores use English or French. Norwegian `no` maps to the `nb` catalog.

Merchant-authored inventories are configured independently for each shop language. General administration labels and runtime diagnostics remain in English. Native-speaker review of bundled translations is recommended before publication.

## Support

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://joobox.eu/prestashop-moduly/) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cookie_banner)

The update panel shows the installed module version, the latest stable GitHub release version, the last check time in UTC and the update status. The check runs only when requested by an authorized administrator and stores its last result for the selected shop. There are no storefront requests to GitHub.

An unavailable check is reported as unavailable; it does not imply that the module is up to date. Download and install updates manually using the installation ZIP from the release assets.

## Development and distribution

Run the isolated PHP regression checks:

```sh
php tests/module.php
```

On macOS, run the consent-state JavaScript checks using the system JavaScriptCore framework:

```sh
python3 tests/run-js.py
```

Build an installation archive with Python 3:

```sh
python3 tools/build.py
```

The build creates:

```text
dist/jooim_cookie_banner-1.0.0.zip
dist/jooim_cookie_banner-1.0.0.zip.sha256
```

The local `docs/` and `dist/` directories are ignored by Git. Installation archives exclude project documentation, Git metadata, tests and build tools. The public README and license are included in the installation archive.

### Validation status

Version 1.0.0 passed isolated PHP checks covering hooks, CSRF protection, permissions, policy URL validation, shop isolation, inventories, translations and uninstall cleanup. JavaScriptCore checks cover default denial, acceptance, rejection, granular saving, withdrawal, cleanup, reload and consent-record validation. PHP syntax, local documentation links, package integrity and SHA-256 were also checked.

These checks use PrestaShop API doubles and a minimal DOM fixture; they do not establish full platform or browser compatibility.

**Real PrestaShop 8/9 installation, theme rendering, checkout, multishop and browser/network acceptance testing remain pending.** PHPStan was not run because the project did not have the required tooling and dependencies. Vendor-specific cleanup, accessibility, content security policies and translated text also need validation on the target shop.

## Official references

- [PrestaShop 8 multistore development](https://devdocs.prestashop-project.org/8/modules/concepts/multistore/)
- [PrestaShop 9 module folder structure](https://devdocs.prestashop-project.org/9/modules/creation/module-file-structure/)
- [PrestaShop 9 displayFooter hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayfooter/)
- [PrestaShop 9 asset management](https://devdocs.prestashop-project.org/9/themes/getting-started/asset-management/)
- [EDPB Guidelines 05/2020 on consent](https://www.edpb.europa.eu/documents/guideline/guidelines-052020-on-consent-under-regulation-2016679_en)
- [CNIL: cookies and other trackers — legal requirements](https://www.cnil.fr/fr/cookies-et-autres-traceurs/que-dit-la-loi)

## License and required attribution

This version is distributed under **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license. **It is not the standard MIT License.** Earlier copies distributed under MIT retain their original license terms.

Each online store using this module, including modified versions and every shop in a multishop installation, must retain a visible, readable and clickable footer link with the anchor text **joobox.eu** pointing to **https://joobox.eu/**. Distributors must preserve the attribution condition and functionality. See the license for the full terms.
