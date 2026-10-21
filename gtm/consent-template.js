// Paste into a GTM Web Tag Template. Fire once on Consent Initialization - All Pages.
const setDefaultConsentState = require('setDefaultConsentState');
const updateConsentState = require('updateConsentState');
const callInWindow = require('callInWindow');
const copyFromWindow = require('copyFromWindow');
const gtagSet = require('gtagSet');
const settings = copyFromWindow('JooboxConsent.settings') || {};
// Only the selected native publisher may update this container.
if (settings.googleOwner !== 'joobox') {
  data.gtmOnSuccess();
} else {
setDefaultConsentState({
  analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied',
  ad_personalization: 'denied', functionality_storage: 'denied',
  personalization_storage: 'denied', security_storage: 'granted',
  wait_for_update: settings.wait || 0
});
gtagSet({ads_data_redaction: settings.adsDataRedaction !== false, url_passthrough: settings.urlPassthrough === true});
if (copyFromWindow('JooboxConsent.version') === '2.0') {
  // Callback immediately restores the validated state and then receives every change.
  callInWindow('JooboxConsent.onGoogleConsent', function (state) { updateConsentState(state); });
  data.gtmOnSuccess();
} else {
  // Defaults stay denied when the CMP is missing; never manufacture a grant.
  data.gtmOnFailure();
}
}
