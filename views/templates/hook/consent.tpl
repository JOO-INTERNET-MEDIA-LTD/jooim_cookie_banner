<div id="joo-consent" data-journal-url="{$joo_journal_url|escape:'htmlall':'UTF-8'}" data-policy-hash="{$joo_policy_hash|escape:'htmlall':'UTF-8'}" data-modules="{$joo_modules|escape:'htmlall':'UTF-8'}" style="{$joo_appearance_css|escape:'htmlall':'UTF-8'}" data-position="{$joo_appearance.position|escape:'htmlall':'UTF-8'}" data-layout="{$joo_appearance.layout|escape:'htmlall':'UTF-8'}" data-spacing="{$joo_appearance.spacing|escape:'htmlall':'UTF-8'}" data-buttons="{$joo_appearance.buttons|escape:'htmlall':'UTF-8'}" data-mobile-buttons="{$joo_appearance.mobile_buttons|escape:'htmlall':'UTF-8'}" data-shop="{$joo_shop|intval}" data-path="{$joo_path|escape:'htmlall':'UTF-8'}" data-revision="{$joo_revision|intval}">
  <div class="joo-footer">
    <div class="joo-footer-actions">
      <button type="button" data-joo="open">{$joo_labels.settings|escape:'htmlall':'UTF-8'}</button>
      <button type="button" data-joo="withdraw">{$joo_labels.withdraw|escape:'htmlall':'UTF-8'}</button>
    </div>
    <span class="jooim-joobox-attribution" data-jooim-attribution="jooim_cookie_banner">{$joo_labels.attribution|escape:'htmlall':'UTF-8'} <a href="https://joobox.eu/" target="_blank" rel="noopener noreferrer">joobox.eu</a></span>
  </div>
  <div class="joo-audit-status" role="status" aria-live="polite"><span data-joo-audit-status hidden>{$joo_journal_error|escape:'htmlall':'UTF-8'}</span><button type="button" data-joo-audit-retry hidden>{$joo_retry|escape:'htmlall':'UTF-8'}</button></div>
  <section id="joo-banner" aria-label="{$joo_labels.title|escape:'htmlall':'UTF-8'}" hidden>
    <h2>{$joo_labels.title|escape:'htmlall':'UTF-8'}</h2>
    <p>{$joo_labels.message|escape:'htmlall':'UTF-8'}</p>
    {if $joo_advanced}<p>{$joo_labels.advanced_notice|escape:'htmlall':'UTF-8'}</p>{/if}
    <button type="button" data-joo="reject">{$joo_labels.reject|escape:'htmlall':'UTF-8'}</button>
    <button type="button" data-joo="accept">{$joo_labels.accept|escape:'htmlall':'UTF-8'}</button>
    <button type="button" data-joo="open">{$joo_labels.settings|escape:'htmlall':'UTF-8'}</button>
  </section>
  <dialog id="joo-dialog" aria-labelledby="joo-title">
    <h2 id="joo-title">{$joo_labels.title|escape:'htmlall':'UTF-8'}</h2>
    <p>{$joo_labels.message|escape:'htmlall':'UTF-8'}</p>
    {if $joo_advanced}<p>{$joo_labels.advanced_notice|escape:'htmlall':'UTF-8'}</p>{/if}
    {if $joo_policy}<p><a href="{$joo_policy|escape:'htmlall':'UTF-8'}">{$joo_labels.policy|escape:'htmlall':'UTF-8'}</a></p>{/if}
    <p class="joo-inventory">{$joo_inventory|escape:'htmlall':'UTF-8'}</p>
    <p><label><input type="checkbox" checked disabled> {$joo_labels.necessary|escape:'htmlall':'UTF-8'}</label></p>
    {foreach ['preferences', 'analytics', 'marketing', 'ad_user_data', 'ad_personalization'] as $category}
    <p><label><input type="checkbox" data-category="{$category|escape:'htmlall':'UTF-8'}"> {$joo_labels[$category]|escape:'htmlall':'UTF-8'}</label></p>
    {/foreach}
    <button type="button" data-joo="reject">{$joo_labels.reject|escape:'htmlall':'UTF-8'}</button>
    <button type="button" data-joo="accept">{$joo_labels.accept|escape:'htmlall':'UTF-8'}</button>
    <button type="button" data-joo="save">{$joo_labels.save|escape:'htmlall':'UTF-8'}</button>
    <button type="button" data-joo="close">{$joo_labels.close|escape:'htmlall':'UTF-8'}</button>
  </dialog>
  <noscript><p>{$joo_labels.message|escape:'htmlall':'UTF-8'}</p>
    {if $joo_advanced}<p>{$joo_labels.advanced_notice|escape:'htmlall':'UTF-8'}</p>{/if}{if $joo_policy}<a href="{$joo_policy|escape:'htmlall':'UTF-8'}">{$joo_labels.policy|escape:'htmlall':'UTF-8'}</a>{/if}</noscript>
</div>
{include file='module:jooim_cookie_banner/views/templates/hook/joobox-attribution-script.tpl'}
