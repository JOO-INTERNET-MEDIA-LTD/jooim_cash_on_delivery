{extends file='page.tpl'}
{block name='page_title'}{l s='Cash on delivery' mod='jooim_cash_on_delivery'}{/block}
{block name='page_content'}
  <p>{l s='Pay the order total to the carrier on delivery.' mod='jooim_cash_on_delivery'}</p>
  <p>{l s='Cash on delivery fee (including applicable tax):' mod='jooim_cash_on_delivery'} <strong>{$cod_fee|escape:'html':'UTF-8'}</strong></p>
  <p>{l s='Total to pay:' mod='jooim_cash_on_delivery'} <strong>{$cod_total|escape:'html':'UTF-8'}</strong></p>
  <form method="post" action="{$cod_action|escape:'html':'UTF-8'}">
    <input type="hidden" name="cod_token" value="{$cod_token|escape:'html':'UTF-8'}">
    <input type="hidden" name="quote_signature" value="{$quote_signature|escape:'html':'UTF-8'}">
    <button class="btn btn-primary" type="submit" name="confirm_cod" value="1">{l s='Confirm my order with obligation to pay' mod='jooim_cash_on_delivery'}</button>
    <a class="btn btn-secondary" href="{$cod_back|escape:'html':'UTF-8'}">{l s='Back to checkout' mod='jooim_cash_on_delivery'}</a>
  </form>
{/block}
