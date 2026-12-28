{*
 * Invitation to log in, opened in a window or a drawer by the scripts of the module.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}
<div class="spinocchio-promo"
     data-spinocchio-promo="{$spinocchio.campaign_id|escape:'htmlall':'UTF-8'}"
     data-display="{$spinocchio.display|escape:'htmlall':'UTF-8'}"
     data-title="{l s='Promotional wheel' d='Modules.Spinocchiopromo.Shop'}"
     data-guest-text="{$spinocchio.message|escape:'htmlall':'UTF-8'}"
     data-guest-url="{$spinocchio.login_url|escape:'htmlall':'UTF-8'}">
  <p class="spinocchio-promo-guest">
    {if $spinocchio.message}{$spinocchio.message|escape:'htmlall':'UTF-8'}{else}{l s='Log in to your account to spin the wheel.' d='Modules.Spinocchiopromo.Shop'}{/if}
    <a href="{$spinocchio.login_url|escape:'htmlall':'UTF-8'}">{l s='Log in' d='Modules.Spinocchiopromo.Shop'}</a>
  </p>
</div>
<script src="{$spinocchio.scripts|escape:'htmlall':'UTF-8'}shell.js?v={$spinocchio.version|escape:'htmlall':'UTF-8'}" defer></script>
<script src="{$spinocchio.scripts|escape:'htmlall':'UTF-8'}guest.js?v={$spinocchio.version|escape:'htmlall':'UTF-8'}" defer></script>
