# Joobox native Consent Mode v2 template for GTM Web

Create Templates → Tag Templates → New → menu → Import and select `joobox-consent.tpl`. The template includes the sandbox source and the minimal permissions below. Alternatively paste `consent-template.js` into Code and configure the permissions manually. No fields are needed. Review permissions, then save:

- Accesses consent state: write `analytics_storage`, `ad_storage`, `ad_user_data`, `ad_personalization`, `functionality_storage`, `personalization_storage`, `security_storage`.
- Accesses global variables: read `JooboxConsent.settings` and `JooboxConsent.version`; execute `JooboxConsent.onGoogleConsent`.
- Writes data layer (`write_data_layer`): allow only `ads_data_redaction` and `url_passthrough` for `gtagSet`.

Enable native Google signal publication in the Joobox banner. The template does nothing when publication is disabled or an external CMP owns consent.

Create one tag with this template on **Consent Initialization – All Pages**, once per page. Do not implement consent with a Custom HTML tag or gtag commands. Remove conflicting CMP/default tags. The banner's head engine must execute before the container. The banner can load the configured GTM container itself; remove duplicate theme/GTM-module loaders and do not add a noscript iframe that contacts Google without consent.

Basic: add additional consent checks to Google tags so denied categories never cause measurement. Use a custom event trigger `joobox_consent_update` with conditions on `joobox_consent.analytics_storage` or the relevant advertising signal, as well as any necessary page triggers. A marketing-only grant must not trigger analytics. Non-Google tags always require their own category checks, including in Advanced mode.

Advanced: Google tags may run on normal page triggers with their built-in consent checks. They can send cookieless requests while denied. The container must not override the native consent state. Meta and Heureka remain strictly opt-in.

When using jooim_ga4_v2 with a GTM container, the module pushes named events with an `ecommerce` object instead of loading a second Google tag. Configure the GA4 property and event tags in GTM, using these events, and disable duplicate GA4 page/ecommerce tags. In Basic mode require `analytics_storage`; do not replay historical events merely because consent changes.

Preview the container and test all seven signals, persisted consent, analytics-only, marketing-only, advertising-data-only, personalization-only, refusal and withdrawal using Tag Assistant. Validate that native consent updates precede triggered tags. Import/editor permissions and actual container publication remain staging acceptance steps; this source is not a certified Community Template Gallery listing.
